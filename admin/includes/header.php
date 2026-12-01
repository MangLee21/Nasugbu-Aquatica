<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$baseUrl = $baseUrl ?? '../';
$currentPage = $currentPage ?? 'dashboard';
$pageTitle = $pageTitle ?? 'Dashboard';
$adminDisplayName = 'Store Owner';

// Include Theme Engine
require_once __DIR__ . '/../../includes/functions.php';
$current_theme = currentTheme();

// Optional: check admin login; if not logged in, set default preview session for store owner
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['full_name'] = 'Store Owner';
    $_SESSION['email'] = 'admin@aquatica.ph';
    $_SESSION['role'] = 'admin';
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($current_theme) ?>" data-bs-theme="<?= htmlspecialchars($current_theme) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> – Nasugbu Aquatica Admin</title>
    <!-- Immediate theme check before DOM render -->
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
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Admin Stylesheet & Theme System -->
    <link rel="stylesheet" href="<?= $baseUrl ?>assets/css/admin.css">
    <link rel="stylesheet" href="<?= $baseUrl ?>assets/css/theme.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="admin-body">

<!-- Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">
    <a href="<?= $baseUrl ?>admin/dashboard.php" class="sidebar-brand">
        <img src="<?= $baseUrl ?>assets/images/logo/logo.png" alt="Nasugbu Aquatica Logo" class="sidebar-brand-logo">
        <div class="sidebar-brand-text">
            <span class="sidebar-brand-title">Nasugbu</span>
            <span class="sidebar-brand-badge">ADMIN</span>
        </div>
    </a>

    <nav class="sidebar-menu">
        <a href="<?= $baseUrl ?>admin/dashboard.php" class="sidebar-nav-item <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>
        <a href="<?= $baseUrl ?>admin/products/manage_products.php" class="sidebar-nav-item <?= $currentPage === 'products' ? 'active' : '' ?>">
            <i class="bi bi-box-seam"></i>
            <span>Products</span>
        </a>
        <a href="<?= $baseUrl ?>admin/categories/manage_categories.php" class="sidebar-nav-item <?= $currentPage === 'categories' ? 'active' : '' ?>">
            <i class="bi bi-tags"></i>
            <span>Categories</span>
        </a>
        <a href="<?= $baseUrl ?>admin/orders/manage_orders.php" class="sidebar-nav-item <?= $currentPage === 'orders' ? 'active' : '' ?>">
            <i class="bi bi-receipt"></i>
            <span>Orders</span>
        </a>
        <a href="<?= $baseUrl ?>admin/customers/manage_customers.php" class="sidebar-nav-item <?= $currentPage === 'customers' ? 'active' : '' ?>">
            <i class="bi bi-people"></i>
            <span>Customers</span>
        </a>
        <a href="<?= $baseUrl ?>admin/monitoring/aquarium_monitoring.php" class="sidebar-nav-item <?= $currentPage === 'monitoring' ? 'active' : '' ?>">
            <i class="bi bi-activity"></i>
            <span>Aquarium Monitoring</span>
        </a>
        <a href="<?= $baseUrl ?>admin/reports/index.php" class="sidebar-nav-item <?= $currentPage === 'reports' ? 'active' : '' ?>">
            <i class="bi bi-bar-chart"></i>
            <span>Reports</span>
        </a>
        <a href="<?= $baseUrl ?>admin/settings/settings.php" class="sidebar-nav-item <?= $currentPage === 'settings' ? 'active' : '' ?>">
            <i class="bi bi-gear"></i>
            <span>Settings</span>
        </a>

        <div class="sidebar-label">Account</div>
        <a href="<?= $baseUrl ?>authentication/logout.php" class="sidebar-nav-item">
            <i class="bi bi-box-arrow-left"></i>
            <span>Logout</span>
        </a>
        <a href="<?= $baseUrl ?>customer/index.php" target="_blank" class="sidebar-nav-item">
            <i class="bi bi-shop"></i>
            <span>View Store</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        Nasugbu Aquatica · v1.0
    </div>
</aside>

<!-- Backdrop behind the sidebar drawer (phone view only) -->
<div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>

<!-- Main Container -->
<main class="admin-main">
    <!-- Topbar -->
    <header class="admin-topbar">
        <div class="topbar-left">
            <!-- Opens the sidebar drawer. Hidden on PC view where the sidebar is always visible. -->
            <button type="button" class="btn-menu-toggle" id="sidebarToggle"
                    aria-label="Open menu" aria-controls="adminSidebar" aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>
            <h1 class="page-title"><?= htmlspecialchars($pageTitle) ?></h1>
        </div>

        <div class="topbar-actions">
            <!-- Dynamic Theme Toggle (Sun / Moon Switcher) -->
            <button type="button" class="btn-icon-top theme-toggle-btn <?= $current_theme === 'dark' ? 'is-dark' : 'is-light' ?>" id="themeToggleBtn" onclick="toggleTheme()"
                    aria-label="<?= $current_theme === 'dark' ? 'Dark Mode active — Click to switch to Light Mode' : 'Light Mode active — Click to switch to Dark Mode' ?>"
                    title="<?= $current_theme === 'dark' ? 'Dark Mode active — Click to switch to Light Mode' : 'Light Mode active — Click to switch to Dark Mode' ?>">
                <i class="theme-toggle-icon bi <?= $current_theme === 'dark' ? 'bi-moon-stars-fill theme-icon-dark' : 'bi-sun-fill theme-icon-light' ?>"></i>
            </button>

            <!-- Notification Bell with Popup Trigger -->
            <button type="button" class="btn-icon-top" onclick="openModal('notificationModal')" title="Notifications">
                <i class="bi bi-bell"></i>
                <span class="badge-count">1</span>
            </button>

            <!-- Store Owner Pill with Popup Trigger -->
            <div class="user-profile-pill" onclick="openModal('profileModal')" title="Account Profile">
                <div class="user-avatar-circle">S</div>
                <span class="user-name-text"><?= htmlspecialchars($adminDisplayName) ?></span>
            </div>
        </div>
    </header>
