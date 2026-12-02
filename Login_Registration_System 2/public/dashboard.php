<?php
require __DIR__ . '/../app/Auth.php';
require __DIR__ . '/../app/Functions.php';
Auth::start();
Auth::requireLogin();   // visitors who are not logged in are sent to login.php
$user = Auth::user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard · UM Student Portal</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <main class="card">
    <p class="eyebrow">Dashboard</p>
    <h1 class="title">UM STUDENT PORTAL</h1>
    <p class="subtitle">Welcome, <?= e($user['name']) ?>!</p>
    <p class="meta">Signed in as <?= e($user['email']) ?></p>
    <a class="pill" href="logout.php">LOGOUT</a>
    <p class="footer-note">University of Mindanao</p>
  </main>
</body>
</html>
