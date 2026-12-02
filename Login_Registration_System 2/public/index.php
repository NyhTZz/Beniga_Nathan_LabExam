<?php
require __DIR__ . '/../app/Auth.php';
Auth::start();
header('Location: ' . (Auth::check() ? 'dashboard.php' : 'login.php'));
exit;
