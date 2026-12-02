<?php
require __DIR__ . '/../app/Auth.php';
require __DIR__ . '/../app/Functions.php';
require __DIR__ . '/../app/UserStore.php';
Auth::start();

if (Auth::check()) {
    redirect('dashboard.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['full_name'] ?? '');
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (!csrf_verify()) {
        $errors['form'] = 'Your session expired. Please try again.';
    }

    // Server-side validation
    if ($name === '') {
        $errors['full_name'] = 'Full name is required.';
    } elseif (mb_strlen($name) > 100) {
        $errors['full_name'] = 'Full name must be 100 characters or fewer.';
    }

    if ($email === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Password rule: at least 8 characters, with a letter and a number.
    if ($password === '') {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
        $errors['password'] = 'Password must be at least 8 characters and include a letter and a number.';
    }

    if ($confirm === '') {
        $errors['confirm_password'] = 'Please confirm your password.';
    } elseif ($password !== $confirm) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    if (!$errors) {
        try {
            // Hash the password, then save the record to storage/users.json.
            $saved = (new UserStore())->create($name, $email, password_hash($password, PASSWORD_DEFAULT));

            if ($saved === null) {
                $errors['email'] = 'This email is already registered.';
            } else {
                set_flash('success', 'Account created successfully. You can now sign in.');
                redirect('login.php');
            }
        } catch (RuntimeException $ex) {
            $errors['form'] = 'Storage error: ' . $ex->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Create account · UM Student Portal</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <main class="card">
    <p class="eyebrow">Create account</p>
    <h1 class="title">UM STUDENT PORTAL</h1>
    <p class="subtitle">Register with your university account.</p>

    <?php if (isset($errors['form'])): ?>
      <div class="alert error"><?= e($errors['form']) ?></div>
    <?php endif; ?>

    <form method="post" action="register.php" id="authForm" novalidate>
      <?= csrf_field() ?>

      <label for="full_name">Full name</label>
      <input type="text" id="full_name" name="full_name" placeholder="Full name"
             value="<?= old('full_name') ?>" class="<?= isset($errors['full_name']) ? 'invalid' : '' ?>">
      <?php field_error($errors, 'full_name'); ?>

      <label for="email">University email</label>
      <input type="email" id="email" name="email" placeholder="Campus email address"
             value="<?= old('email') ?>" class="<?= isset($errors['email']) ? 'invalid' : '' ?>">
      <?php field_error($errors, 'email'); ?>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Password"
             class="<?= isset($errors['password']) ? 'invalid' : '' ?>">
      <?php field_error($errors, 'password'); ?>

      <label for="confirm_password">Confirm password</label>
      <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm password"
             class="<?= isset($errors['confirm_password']) ? 'invalid' : '' ?>">
      <?php field_error($errors, 'confirm_password'); ?>

      <button type="submit" class="btn-signin">Create account</button>

      <div class="links">
        <a href="login.php">Already have an account? Sign in</a>
      </div>

      <button type="submit" class="pill">REGISTER</button>
    </form>

    <p class="footer-note">University of Mindanao</p>
  </main>
  <script src="assets/js/script.js"></script>
</body>
</html>
