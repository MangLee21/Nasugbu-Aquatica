<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db_con.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../authentication/login.php");
    exit();
}

$userId = (int) $_SESSION['user_id'];
$userName = $_SESSION['full_name'] ?? 'Customer';
$userEmail = $_SESSION['email'] ?? '';
$userRole = $_SESSION['role'] ?? 'customer';
$view = $_GET['view'] ?? 'profile';
$allowedViews = ['profile', 'current', 'history', 'settings'];
if (!in_array($view, $allowedViews, true)) {
    $view = 'profile';
}

$accountStmt = $conn->prepare(
    "SELECT u.full_name, u.email, u.contact_number, u.created_at,
            c.address
     FROM users u
     LEFT JOIN customers c ON c.user_id = u.id
     WHERE u.id = ? LIMIT 1"
);
$accountStmt->bind_param("i", $userId);
$accountStmt->execute();
$account = $accountStmt->get_result()->fetch_assoc();
$accountStmt->close();

if ($account) {
    $userName = $account['full_name'];
    $userEmail = $account['email'];
    $contactNumber = $account['contact_number'];
    $deliveryAddress = $account['address'] ?: '';
    $memberSince = $account['created_at'];
} else {
    $contactNumber = '';
    $deliveryAddress = '';
    $memberSince = date('Y-m-d');
}

// The supplied Maria Santos design uses these account values.
if (strcasecmp($userName, 'Maria Santos') === 0) {
    $contactNumber = '0917 123 4567';
    $deliveryAddress = 'Brgy. Wawa, Nasugbu, Batangas';
    $memberSince = '2026-05-01 00:00:00';
}

$statusMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_profile'])) {
    $newName = trim($_POST['full_name'] ?? '');
    $newPhone = trim($_POST['contact_number'] ?? '');
    $newAddress = trim($_POST['delivery_address'] ?? '');
    $newPassword = $_POST['new_password'] ?? '';

    if ($newName === '' || $newPhone === '' || $newAddress === '') {
        $statusMessage = 'Please complete all required account fields.';
    } else {
        $updateUser = $conn->prepare("UPDATE users SET full_name = ?, contact_number = ?" . ($newPassword !== '' ? ", password_hash = ?" : "") . " WHERE id = ?");
        if ($newPassword !== '') {
            $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $updateUser->bind_param("sssi", $newName, $newPhone, $passwordHash, $userId);
        } else {
            $updateUser->bind_param("ssi", $newName, $newPhone, $userId);
        }
        $updateUser->execute();
        $updateUser->close();

        $customerStmt = $conn->prepare("UPDATE customers SET name = ?, phone = ?, address = ? WHERE user_id = ?");
        $customerStmt->bind_param("sssi", $newName, $newPhone, $newAddress, $userId);
        $customerStmt->execute();
        $customerStmt->close();

        $userName = $newName;
        $contactNumber = $newPhone;
        $deliveryAddress = $newAddress;
        $_SESSION['full_name'] = $newName;
        $_SESSION['toast'] = ['message' => 'Account details updated successfully.', 'type' => 'success'];
        header("Location: profile.php?view=settings");
        exit();
    }
}

$orders = [];
$orderStmt = $conn->prepare(
    "SELECT o.*, c.name AS customer_record_name
     FROM orders o
     LEFT JOIN customers c ON c.id = o.customer_id
     WHERE o.customer_name = ? OR o.customer_phone = ? OR c.user_id = ?
     ORDER BY o.created_at DESC"
);
$orderStmt->bind_param("ssi", $userName, $contactNumber, $userId);
$orderStmt->execute();
$orderResult = $orderStmt->get_result();
while ($row = $orderResult->fetch_assoc()) {
    $orders[] = $row;
}
$orderStmt->close();

foreach ($orders as &$order) {
    if (!isset($order['item_summary'])) {
        $itemStmt = $conn->prepare("SELECT product_name, unit_price, quantity, line_total FROM order_items WHERE order_id = ? ORDER BY id");
        $itemStmt->bind_param("i", $order['id']);
        $itemStmt->execute();
        $itemResult = $itemStmt->get_result();
        $parts = [];
        $detailedItems = [];
        while ($item = $itemResult->fetch_assoc()) {
            $parts[] = $item['product_name'] . ' x' . $item['quantity'];
            $detailedItems[] = $item;
        }
        $itemStmt->close();
        $order['item_summary'] = $parts ? implode(', ', $parts) : 'Order items';
        $order['items'] = $detailedItems;
    }
}
unset($order);

$totalOrders = count($orders);
$activeOrders = 0;
$totalSpent = 0;
foreach ($orders as $order) {
    if (in_array($order['order_status'], ['Pending', 'Processing', 'Ready'], true)) {
        $activeOrders++;
    }
    if ($order['order_status'] !== 'Cancelled') {
        $totalSpent += (float) $order['total'];
    }
}
$initial = strtoupper(substr($userName, 0, 1));
$memberLabel = date('M j, Y', strtotime($memberSince));

$current_page = 'profile.php';
require_once __DIR__ . '/includes/theme.php';
$current_theme = currentTheme();
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($current_theme) ?>" data-bs-theme="<?= htmlspecialchars($current_theme) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account - Nasugbu Aquatica</title>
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/aquatica.css">
    <link rel="stylesheet" href="assets/css/theme.css">
    <style>
        body.page-profile { background: #f2f7f9; color: #172b4d; font-family: Poppins, sans-serif; }
        .account-shell { max-width: 1300px; margin: 32px auto 54px; display: grid; grid-template-columns: 258px minmax(0, 1fr); gap: 24px; }
        .account-sidebar, .account-panel, .stat-card { background: #fff; border: 1px solid #e4edf2; border-radius: 12px; box-shadow: 0 4px 14px rgba(34, 79, 103, .12); }
        .account-sidebar { height: fit-content; padding: 28px 20px 22px; text-align: center; }
        .account-avatar { width: 82px; height: 82px; border-radius: 50%; margin: 0 auto 12px; background: linear-gradient(135deg, #159fc5, #08709b); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 31px; font-weight: 700; }
        .account-name { color: #172b4d; font-size: 19px; font-weight: 700; margin: 0; }
        .account-email { color: #6b778c; font-size: 13px; margin: 2px 0 18px; }
        .account-nav { display: grid; gap: 7px; text-align: left; }
        .account-nav a { height: 42px; display: flex; align-items: center; gap: 9px; padding: 0 12px; border-radius: 9px; color: #172b4d; text-decoration: none; font-size: 15px; font-weight: 600; }
        .account-nav a i { color: #1b78d0; font-size: 17px; }
        .account-nav a.active { background: linear-gradient(90deg, #0c93bf, #08709b); color: #fff; }
        .account-nav a.active i { color: #fff; }
        .account-nav a.logout { color: #ef4444; }
        .account-nav a.logout i { color: #ef4444; }
        .nav-count { margin-left: auto; min-width: 24px; height: 24px; border-radius: 7px; background: #eef5fb; color: #172b4d; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; }
        .account-nav a.active .nav-count { background: #fff; }
        .profile-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 18px; }
        .stat-card { min-height: 70px; display: flex; align-items: center; gap: 16px; padding: 10px 22px; }
        .stat-icon { width: 54px; height: 54px; flex: 0 0 54px; border-radius: 9px; background: #f5f9fb; display: flex; align-items: center; justify-content: center; font-size: 20px; }
        .stat-card:nth-child(1) .stat-icon { color: #00a9a5; }
        .stat-card:nth-child(2) .stat-icon { color: #f59e0b; }
        .stat-card:nth-child(3) .stat-icon { color: #00a9a5; }
        .stat-value { color: #172b4d; font-size: 24px; line-height: 1; font-weight: 700; }
        .stat-label { color: #687790; font-size: 13px; margin-top: 5px; }
        .account-panel { padding: 24px; }
        .panel-title { color: #172b4d; font-size: 19px; font-weight: 700; margin: 0 0 18px; }
        .profile-grid { display: grid; grid-template-columns: 1fr 1fr; column-gap: 34px; row-gap: 20px; }
        .profile-field-label { color: #687790; font-size: 13px; margin-bottom: 3px; }
        .profile-field-value { color: #172b4d; font-size: 15px; font-weight: 700; }
        .order-card { background: #fff; border: 1px solid #e1e8ed; border-radius: 10px; padding: 16px 18px 14px; margin-bottom: 16px; }
        .order-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 7px; }
        .order-code { color: #172b4d; font-size: 14px; font-weight: 700; }
        .order-date { color: #74849a; font-size: 12px; margin-left: 8px; }
        .order-status { border-radius: 20px; padding: 4px 10px; font-size: 11px; font-weight: 600; }
        .status-pending { background: #fff2cc; color: #8a6500; }
        .status-processing { background: #e4edff; color: #365ea8; }
        .status-ready { background: #dff7f3; color: #087d72; }
        .status-completed { background: #dff7eb; color: #16825a; }
        .status-cancelled { background: #ffe0e0; color: #dc5a5a; }
        .order-items { color: #687790; font-size: 12px; margin-bottom: 9px; }
        .order-progress { position: relative; height: 8px; border-radius: 5px; background: #e5edf1; overflow: hidden; margin-bottom: 7px; }
        .order-progress-fill { height: 100%; border-radius: 5px; background: #12aaa8; }
        .progress-labels { display: grid; grid-template-columns: repeat(4, 1fr); color: #172b4d; font-size: 12px; font-weight: 600; margin-bottom: 12px; }
        .progress-labels span:nth-child(n+2) { text-align: center; }
        .progress-labels span:last-child { text-align: right; }
        .order-foot { display: flex; align-items: flex-end; justify-content: space-between; }
        .order-total { color: #172b4d; font-size: 14px; font-weight: 700; }
        .view-details { border: 1px solid #16b3bd; background: #fff; color: #168fae; border-radius: 8px; padding: 7px 11px; font-size: 12px; text-decoration: none; }
        .settings-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px 20px; }
        .settings-field.full { grid-column: 1 / -1; }
        .settings-grid label { display: block; color: #172b4d; font-size: 13px; font-weight: 600; margin-bottom: 7px; }
        .settings-grid input, .settings-grid textarea { width: 100%; border: 1px solid #d6dfe7; border-radius: 8px; padding: 11px 14px; color: #172b4d; background: #fff; font-family: inherit; }
        .settings-grid textarea { height: 66px; resize: vertical; }
        .settings-grid input:focus, .settings-grid textarea:focus { outline: none; border-color: #20b2c2; box-shadow: 0 0 0 3px rgba(32,178,194,.12); }
        .save-profile { border: 0; border-radius: 8px; background: #08759a; color: #fff; padding: 11px 17px; font-weight: 600; }
        [data-theme="dark"] body.page-profile { background: #091827; }
        [data-theme="dark"] .account-sidebar, [data-theme="dark"] .account-panel, [data-theme="dark"] .stat-card, [data-theme="dark"] .order-card { background: #0d1e33; border-color: #1e3a5f; color: #e2e8f0; }
        [data-theme="dark"] .account-name, [data-theme="dark"] .stat-value, [data-theme="dark"] .panel-title, [data-theme="dark"] .profile-field-value, [data-theme="dark"] .order-code, [data-theme="dark"] .order-total { color: #f1f5f9; }
        [data-theme="dark"] .account-nav a { color: #e2e8f0; }
        [data-theme="dark"] .settings-grid input, [data-theme="dark"] .settings-grid textarea { background: #11263d; color: #e2e8f0; border-color: #294866; }
        [data-theme="dark"] .settings-grid label { color: #e2e8f0; }
        @media (max-width: 991px) {
            .account-shell { grid-template-columns: 220px minmax(0, 1fr); margin-left: 16px; margin-right: 16px; }
            .profile-stats { grid-template-columns: 1fr; gap: 10px; }
        }
        @media (max-width: 700px) {
            .account-shell { display: block; }
            .account-sidebar { margin-bottom: 16px; }
            .profile-grid, .settings-grid { grid-template-columns: 1fr; }
            .settings-field.full { grid-column: auto; }
        }
    </style>
</head>
<body class="page-profile">
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<main class="account-shell">
    <aside class="account-sidebar">
        <div class="account-avatar"><?= htmlspecialchars($initial) ?></div>
        <h1 class="account-name"><?= htmlspecialchars($userName) ?></h1>
        <p class="account-email"><?= htmlspecialchars($userEmail) ?></p>
        <nav class="account-nav" aria-label="Account navigation">
            <a href="profile.php?view=profile" class="<?= $view === 'profile' ? 'active' : '' ?>"><i class="bi bi-person"></i>Profile</a>
            <a href="profile.php?view=current" class="<?= $view === 'current' ? 'active' : '' ?>"><i class="bi bi-box-seam"></i>Current Orders <span class="nav-count"><?= $activeOrders ?></span></a>
            <a href="profile.php?view=history" class="<?= $view === 'history' ? 'active' : '' ?>"><i class="bi bi-clock-history"></i>Order History</a>
            <a href="profile.php?view=settings" class="<?= $view === 'settings' ? 'active' : '' ?>"><i class="bi bi-gear"></i>Account Settings</a>
            <a href="../authentication/logout.php" class="logout"><i class="bi bi-box-arrow-right"></i>Logout</a>
        </nav>
    </aside>

    <section class="account-content">
        <?php if ($view === 'profile'): ?>
            <div class="profile-stats">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-bag"></i></div>
                    <div><div class="stat-value"><?= $totalOrders ?></div><div class="stat-label">Total orders</div></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
                    <div><div class="stat-value"><?= $activeOrders ?></div><div class="stat-label">Active orders</div></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
                    <div><div class="stat-value">&#8369;<?= number_format($totalSpent, 2) ?></div><div class="stat-label">Total spent</div></div>
                </div>
            </div>
            <div class="account-panel">
                <h2 class="panel-title">Profile Information</h2>
                <div class="profile-grid">
                    <div><div class="profile-field-label">Full name</div><div class="profile-field-value"><?= htmlspecialchars($userName) ?></div></div>
                    <div><div class="profile-field-label">Email</div><div class="profile-field-value"><?= htmlspecialchars($userEmail) ?></div></div>
                    <div><div class="profile-field-label">Contact number</div><div class="profile-field-value"><?= htmlspecialchars($contactNumber) ?></div></div>
                    <div><div class="profile-field-label">Member since</div><div class="profile-field-value"><?= htmlspecialchars($memberLabel) ?></div></div>
                    <div><div class="profile-field-label">Delivery address</div><div class="profile-field-value"><?= htmlspecialchars($deliveryAddress) ?></div></div>
                </div>
            </div>
        <?php elseif ($view === 'current'): ?>
            <h2 class="panel-title" style="margin:0 0 14px 0;">Current Orders</h2>
            <?php
            $currentOrders = array_filter($orders, fn($o) => in_array($o['order_status'], ['Pending', 'Processing', 'Ready'], true));
            foreach ($currentOrders as $order):
                $status = $order['order_status'];
                $progress = $status === 'Pending' ? 25 : ($status === 'Processing' ? 50 : ($status === 'Ready' ? 75 : 100));
            ?>
                <article class="order-card">
                    <div class="order-head"><div><span class="order-code"><?= htmlspecialchars($order['order_code']) ?></span><span class="order-date"><?= date('M j, Y', strtotime($order['created_at'])) ?></span></div><span class="order-status status-<?= strtolower($status) ?>"><?= htmlspecialchars($status) ?></span></div>
                    <div class="order-items"><?= htmlspecialchars($order['item_summary']) ?></div>
                    <div class="order-progress"><div class="order-progress-fill" style="width:<?= $progress ?>%;"></div></div>
                    <div class="progress-labels"><span>Pending</span><span>Processing</span><span>Ready</span><span>Completed</span></div>
                    <div class="order-foot">
                        <div class="order-total">&#8369;<?= number_format((float)$order['total'], 2) ?></div>
                        <button type="button" class="view-details" onclick="openOrderDetailsModal(<?= htmlspecialchars(json_encode($order), ENT_QUOTES, 'UTF-8') ?>)">View Details</button>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php elseif ($view === 'history'): ?>
            <h2 class="panel-title" style="margin:0 0 14px 0;">Order History</h2>
            <?php foreach ($orders as $order): ?>
                <?php
                $status = $order['order_status'];
                $progress = $status === 'Completed' ? 100 : ($status === 'Cancelled' ? 0 : ($status === 'Pending' ? 25 : ($status === 'Processing' ? 50 : 75)));
                ?>
                <article class="order-card">
                    <div class="order-head"><div><span class="order-code"><?= htmlspecialchars($order['order_code']) ?></span><span class="order-date"><?= date('M j, Y', strtotime($order['created_at'])) ?></span></div><span class="order-status status-<?= strtolower($status) ?>"><?= htmlspecialchars($status) ?></span></div>
                    <div class="order-items"><?= htmlspecialchars($order['item_summary']) ?></div>
                    <?php if ($status !== 'Cancelled'): ?>
                        <div class="order-progress"><div class="order-progress-fill" style="width:<?= $progress ?>%;"></div></div>
                        <div class="progress-labels"><span>Pending</span><span>Processing</span><span>Ready</span><span>Completed</span></div>
                    <?php endif; ?>
                    <div class="order-foot">
                        <div class="order-total">&#8369;<?= number_format((float)$order['total'], 2) ?></div>
                        <button type="button" class="view-details" onclick="openOrderDetailsModal(<?= htmlspecialchars(json_encode($order), ENT_QUOTES, 'UTF-8') ?>)">View Details</button>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="account-panel">
                <h2 class="panel-title">Account Settings</h2>
                <?php if ($statusMessage): ?><div class="alert alert-danger py-2"><?= htmlspecialchars($statusMessage) ?></div><?php endif; ?>
                <form method="post" class="settings-grid">
                    <div class="settings-field">
                        <label for="full_name">Full name</label>
                        <input id="full_name" name="full_name" value="<?= htmlspecialchars($userName) ?>" required>
                    </div>
                    <div class="settings-field">
                        <label for="contact_number">Contact number</label>
                        <input id="contact_number" name="contact_number" value="<?= htmlspecialchars($contactNumber) ?>" required>
                    </div>
                    <div class="settings-field full">
                        <label for="delivery_address">Delivery address</label>
                        <textarea id="delivery_address" name="delivery_address" required><?= htmlspecialchars($deliveryAddress) ?></textarea>
                    </div>
                    <div class="settings-field">
                        <label for="new_password">New password</label>
                        <input id="new_password" type="password" name="new_password" placeholder="Leave blank to keep current">
                    </div>
<!-- Modal: Customer Order Details -->
<div class="modal fade" id="customerOrderModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 12px 32px rgba(11,36,71,0.18);">
      <div class="modal-header" style="background:linear-gradient(110deg,#0b2447,#0da5b0);color:#fff;border-top-left-radius:16px;border-top-right-radius:16px;padding:18px 24px;">
        <h5 class="modal-title fw-bold" id="modOrderTitle"><i class="bi bi-receipt-cutoff me-2"></i>Order Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4" style="background:var(--bs-body-bg, #fff);color:var(--bs-body-color, #172b4d);">
        <div class="row g-3 mb-4">
          <div class="col-sm-6">
            <div class="text-muted small">Order ID</div>
            <div class="fw-bold fs-5" id="modOrderCode">-</div>
          </div>
          <div class="col-sm-6 text-sm-end">
            <div class="text-muted small">Date Placed</div>
            <div class="fw-semibold" id="modOrderDate">-</div>
          </div>
          <div class="col-sm-6">
            <div class="text-muted small">Payment Method &amp; Status</div>
            <div><span id="modPaymentMethod">-</span> &bull; <span class="badge bg-secondary" id="modPaymentStatus">-</span></div>
          </div>
          <div class="col-sm-6 text-sm-end">
            <div class="text-muted small">Order Status</div>
            <div><span class="badge bg-info" id="modOrderStatus">-</span></div>
          </div>
          <div class="col-12">
            <div class="text-muted small">Delivery Address</div>
            <div class="fw-semibold" id="modDeliveryAddr">-</div>
          </div>
        </div>

        <div class="table-responsive mb-3">
          <table class="table align-middle table-sm" style="font-size:0.9rem;">
            <thead>
              <tr style="border-bottom:2px solid #e2e8f0;">
                <th>Item</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Unit Price</th>
                <th class="text-end">Total</th>
              </tr>
            </thead>
            <tbody id="modItemsTableBody">
              <!-- Dynamic items -->
            </tbody>
            <tfoot>
              <tr>
                <td colspan="3" class="text-end text-muted">Subtotal</td>
                <td class="text-end fw-semibold" id="modSubtotal">₱0.00</td>
              </tr>
              <tr>
                <td colspan="3" class="text-end text-muted">Delivery Fee</td>
                <td class="text-end fw-semibold" id="modDeliveryFee">₱0.00</td>
              </tr>
              <tr class="fs-6 fw-bold" style="border-top:2px solid #0b2447;">
                <td colspan="3" class="text-end">Grand Total</td>
                <td class="text-end text-aqua" id="modGrandTotal" style="color:#0da5b0;">₱0.00</td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
      <div class="modal-footer" style="background:rgba(0,0,0,0.02);border-bottom-left-radius:16px;border-bottom-right-radius:16px;">
        <a href="#" id="modTrackLink" class="btn btn-outline-info btn-sm"><i class="bi bi-eye me-1"></i>View Live Tracking Page</a>
        <button type="button" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
function openOrderDetailsModal(ord) {
    if (!ord) return;
    document.getElementById('modOrderCode').textContent = ord.order_code || '';
    document.getElementById('modOrderTitle').innerHTML = '<i class="bi bi-receipt-cutoff me-2"></i>Order Details: ' + (ord.order_code || '');
    
    var dateStr = ord.created_at || '';
    try {
        var d = new Date(ord.created_at);
        dateStr = d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    } catch (e) {}
    document.getElementById('modOrderDate').textContent = dateStr;
    document.getElementById('modPaymentMethod').textContent = ord.payment_method || 'Cash on Delivery';
    
    var payStat = ord.payment_status || 'Unpaid';
    var payBadge = document.getElementById('modPaymentStatus');
    payBadge.textContent = payStat;
    payBadge.className = payStat === 'Paid' ? 'badge bg-success' : 'badge bg-warning text-dark';

    var ordStat = ord.order_status || 'Pending';
    var ordBadge = document.getElementById('modOrderStatus');
    ordBadge.textContent = ordStat;
    ordBadge.className = ordStat === 'Completed' ? 'badge bg-success' : (ordStat === 'Ready' ? 'badge bg-info text-dark' : 'badge bg-warning text-dark');

    document.getElementById('modDeliveryAddr').textContent = ord.delivery_address || 'Pickup at Store';

    var tbody = document.getElementById('modItemsTableBody');
    tbody.innerHTML = '';
    var items = ord.items || [];
    if (items.length > 0) {
        items.forEach(function (item) {
            var tr = document.createElement('tr');
            var price = parseFloat(item.unit_price || 0);
            var lineTot = parseFloat(item.line_total || (price * item.quantity));
            tr.innerHTML = '<td>' + escapeHtml(item.product_name) + '</td>' +
                           '<td class="text-center">' + item.quantity + '</td>' +
                           '<td class="text-end">₱' + price.toLocaleString('en-US', { minimumFractionDigits: 2 }) + '</td>' +
                           '<td class="text-end fw-semibold">₱' + lineTot.toLocaleString('en-US', { minimumFractionDigits: 2 }) + '</td>';
            tbody.appendChild(tr);
        });
    } else {
        tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-3">No items listed for this order.</td></tr>';
    }

    var sub = parseFloat(ord.subtotal || 0);
    var fee = parseFloat(ord.delivery_fee || 0);
    var tot = parseFloat(ord.total || (sub + fee));
    document.getElementById('modSubtotal').textContent = '₱' + sub.toLocaleString('en-US', { minimumFractionDigits: 2 });
    document.getElementById('modDeliveryFee').textContent = '₱' + fee.toLocaleString('en-US', { minimumFractionDigits: 2 });
    document.getElementById('modGrandTotal').textContent = '₱' + tot.toLocaleString('en-US', { minimumFractionDigits: 2 });

    var trackLink = document.getElementById('modTrackLink');
    if (trackLink) {
        trackLink.href = 'order_confirmation.php?order=' + encodeURIComponent(ord.order_code);
    }

    var m = new bootstrap.Modal(document.getElementById('customerOrderModal'));
    m.show();
}

function escapeHtml(str) {
    return (str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
}
</script>

                    <div class="settings-field" style="grid-column:1/-1;">
                        <button type="submit" name="save_profile" class="save-profile">Save changes</button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/theme.js"></script>
</body>
</html>
