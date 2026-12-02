<?php
// Helper functions: output escaping, redirects, flash messages, CSRF.

/** Escape text before printing it in HTML (XSS protection). */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $page): void
{
    header('Location: ' . $page);
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

/** Re-show a typed NON-sensitive value after an error. Never used for passwords. */
function old(string $field): string
{
    return e($_POST[$field] ?? '');
}

function field_error(array $errors, string $field): void
{
    if (isset($errors[$field])) {
        echo '<p class="field-error">' . e($errors[$field]) . '</p>';
    }
}

/* ---- CSRF: each form carries a secret token that must match the session ---- */
function csrf_field(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
}

function csrf_verify(): bool
{
    $sent = $_POST['csrf_token'] ?? '';
    return is_string($sent) && hash_equals($_SESSION['csrf_token'] ?? '', $sent);
}
