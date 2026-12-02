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
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (!csrf_verify()) {
        $errors['form'] = 'Your session expired. Please try again.';
    }

    // Server-side validation
    if ($email === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    if ($password === '') {
        $errors['password'] = 'Password is required.';
    }

    if (!$errors) {
        try {
            $user = (new UserStore())->findByEmail($email);

            // password_verify() compares the typed password with the saved hash.
            if ($user && password_verify($password, $user['password'])) {
                Auth::login($user);
                redirect('dashboard.php');
            }
            // Same message for unknown email and wrong password.
            $errors['form'] = 'Invalid email or password.';
        } catch (RuntimeException $ex) {
            $errors['form'] = 'Storage error: ' . $ex->getMessage();
        }
    }
}
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Welcome &amp; login · UM Student Portal</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <main class="card">
    <p class="eyebrow">Welcome &amp; login</p>
    <h1 class="title">UM STUDENT PORTAL</h1>
    <p class="subtitle">Sign in with your university account.</p>

    <?php if ($flash): ?>
      <div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>
    <?php if (isset($errors['form'])): ?>
      <div class="alert error"><?= e($errors['form']) ?></div>
    <?php endif; ?>

    <form method="post" action="login.php" id="authForm" novalidate>
      <?= csrf_field() ?>

      <label for="email">University email</label>
      <input type="email" id="email" name="email" placeholder="Campus email address"
             value="<?= old('email') ?>" class="<?= isset($errors['email']) ? 'invalid' : '' ?>">
      <?php field_error($errors, 'email'); ?>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Password"
             class="<?= isset($errors['password']) ? 'invalid' : '' ?>">
      <?php field_error($errors, 'password'); ?>

      <button type="submit" class="btn-signin">Sign in</button>

      <div class="links">
        <a href="#" id="forgotLink">Forgot password?</a>
        <a href="register.php">Create an account</a>
      </div>

      <button type="submit" class="pill">LOGIN</button>
    </form>

    <p class="footer-note">University of Mindanao</p>
  </main>
  <script src="assets/js/script.js"></script>
</body>
</html>
