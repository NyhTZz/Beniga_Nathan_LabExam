<?php
/**
 * UserStore: saves and reads accounts in storage/users.json (no database).
 *
 * Every read/write happens while holding a lock on storage/users.lock (flock),
 * so two requests at the same moment cannot overwrite each other's changes.
 * NOTE: this is file storage for a local demo, not production account storage.
 */
class UserStore
{
    private string $file;
    private string $lockFile;

    public function __construct(?string $dir = null)
    {
        $dir = $dir ?? __DIR__ . '/../storage';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $this->file     = $dir . '/users.json';
        $this->lockFile = $dir . '/users.lock';
        $this->ensureFileExists();
    }

    /** Create an empty users.json ("[]") the first time the app runs. */
    private function ensureFileExists(): void
    {
        $this->withLock(LOCK_EX, function () {
            if (!file_exists($this->file)) {
                file_put_contents($this->file, '[]');
            }
        });
    }

    /** Run $action while holding a shared (read) or exclusive (write) lock. */
    private function withLock(int $mode, callable $action)
    {
        $handle = fopen($this->lockFile, 'c');
        if ($handle === false) {
            throw new RuntimeException('Cannot open the lock file in storage/.');
        }
        try {
            flock($handle, $mode);
            return $action();
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    /** Read all users. Throws if the JSON is damaged so we never overwrite it by accident. */
    private function readAll(): array
    {
        $raw = file_get_contents($this->file);
        if ($raw === false) {
            throw new RuntimeException('Cannot read storage/users.json.');
        }
        if (trim($raw) === '') {
            return [];
        }
        $users = json_decode($raw, true);
        if (!is_array($users)) {
            throw new RuntimeException('storage/users.json is not valid JSON.');
        }
        return $users;
    }

    public function findByEmail(string $email): ?array
    {
        $email = strtolower($email);
        return $this->withLock(LOCK_SH, function () use ($email) {
            foreach ($this->readAll() as $user) {
                if (strtolower($user['email']) === $email) {
                    return $user;
                }
            }
            return null;
        });
    }

    /**
     * Add a new user. Returns the saved record, or null if the email already exists.
     * The duplicate check and the save happen under ONE exclusive lock.
     */
    public function create(string $name, string $email, string $passwordHash): ?array
    {
        $email = strtolower($email);
        return $this->withLock(LOCK_EX, function () use ($name, $email, $passwordHash) {
            $users = $this->readAll();   // existing accounts are loaded first, so they are kept

            $maxId = 0;
            foreach ($users as $user) {
                if (strtolower($user['email']) === $email) {
                    return null;         // duplicate email
                }
                $maxId = max($maxId, (int) $user['id']);
            }

            $record = [
                'id'         => $maxId + 1,
                'name'       => $name,
                'email'      => $email,
                'password'   => $passwordHash,   // hash from password_hash(), never plain text
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $users[] = $record;

            $json = json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            if (file_put_contents($this->file, $json) === false) {
                throw new RuntimeException('Cannot write storage/users.json.');
            }
            return $record;
        });
    }
}
