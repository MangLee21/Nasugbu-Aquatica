<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../includes/functions.php';
$current_theme = currentTheme();

if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($current_theme) ?>" data-bs-theme="<?= htmlspecialchars($current_theme) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Nasugbu Aquatica</title>
    <!-- Immediate theme check before DOM render to prevent any flash -->
    <script>
      (function () {
        try {
          var t = localStorage.getItem('nasugbu_theme') || (document.cookie.match(/(?:^|;\s*)nasugbu_theme=([^;]+)/) || [])[1];
          if (t === 'dark' || t === 'light') {
            document.documentElement.setAttribute('data-theme', t);
            document.documentElement.setAttribute('data-bs-theme', t);
          }
        } catch (e) {}
      })();
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/auth.css">
    <link rel="stylesheet" href="../assets/css/theme.css">
</head>
<body class="auth-body">

<!-- Floating Theme Toggle for Auth Pages -->
<div class="auth-theme-toggle">
    <button type="button" class="theme-floating-btn <?= $current_theme === 'dark' ? 'is-dark' : 'is-light' ?>" onclick="toggleTheme()"
            aria-label="<?= $current_theme === 'dark' ? 'Dark Mode active — Click to switch to Light Mode' : 'Light Mode active — Click to switch to Dark Mode' ?>"
            title="<?= $current_theme === 'dark' ? 'Dark Mode active — Click to switch to Light Mode' : 'Light Mode active — Click to switch to Dark Mode' ?>">
        <span class="theme-icon-circle">
            <i class="theme-toggle-icon bi <?= $current_theme === 'dark' ? 'bi-moon-stars-fill theme-icon-dark' : 'bi-sun-fill theme-icon-light' ?>"></i>
        </span>
        <span class="theme-label-text"><?= $current_theme === 'dark' ? 'Dark Mode' : 'Light Mode' ?></span>
    </button>
</div>

<div class="auth-box">
    <!-- Brand: icon, title, subtitle -->
    <div class="auth-brand">
        <div class="auth-logo-box">
            <img src="../assets/images/logo/logo.png" alt="Nasugbu Aquatica Logo" class="auth-logo-img">
        </div>
        <h2>Welcome to Nasugbu Aquatica</h2>
        <p>Log in or create an account</p>
    </div>

    <!-- Tabs: Login / Register -->
    <div class="auth-tabs">
        <a href="login.php" class="auth-tab active">Login</a>
        <a href="register.php" class="auth-tab">Register</a>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <!-- Login Form -->
    <form action="process/login_process.php" method="POST">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
        </div>

        <button type="submit" name="login_btn" class="btn-submit">Login</button>
    </form>

    <!-- Demo accounts -->
    <div class="demo-accounts">
        <strong>Demo accounts</strong>
        <p>Customer: <b>customer@aquatica.ph</b> / <b>customer123</b></p>
        <p>Admin/Owner: <b>admin@aquatica.ph</b> / <b>admin123</b></p>
    </div>
</div>

<script src="../assets/js/theme.js"></script>
</body>
</html>
