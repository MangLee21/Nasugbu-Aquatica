<?php
/**
 * Nasugbu Aquatica - Order Confirmation / Thank You Page
 * Shown right after "Place Order". Includes full navbar + footer + real-time
 * order status polling tracker. Displays: Order ID, date, customer, delivery address,
 * payment method + payment status, order status, itemized list, subtotal, delivery fee and total.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = 'order_confirmation.php';
require_once __DIR__ . '/../config/db_con.php';
require_once __DIR__ . '/includes/theme.php';

$current_theme = currentTheme();

$orderCode = trim($_GET['order'] ?? '');
$order = null;
$items = [];

if ($orderCode !== '' && $conn) {
    $stmt = $conn->prepare("SELECT * FROM orders WHERE order_code = ? LIMIT 1");
    $stmt->bind_param("s", $orderCode);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($order) {
        $orderId  = (int)$order['id'];
        $itemStmt = $conn->prepare("SELECT product_name, unit_price, quantity, line_total FROM order_items WHERE order_id = ? ORDER BY id ASC");
        $itemStmt->bind_param("i", $orderId);
        $itemStmt->execute();
        $itemRes = $itemStmt->get_result();
        while ($row = $itemRes->fetch_assoc()) {
            $items[] = $row;
        }
        $itemStmt->close();
    }
}

if (!$order) {
    $_SESSION['toast'] = ['type' => 'error', 'message' => 'Order not found.'];
    header('Location: index.php');
    exit;
}

// ---- Helpers ----
function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function peso($amount): string {
    return '&#8369;' . number_format((float)$amount, 2);
}
// Badge colour class by status text
function badgeClass(string $status): string {
    $s = strtolower(trim($status));
    if (in_array($s, ['paid', 'completed', 'delivered'])) return 'badge-green';
    if (in_array($s, ['ready', 'processing']))             return 'badge-blue';
    if ($s === 'cancelled')                                return 'badge-red';
    return 'badge-amber'; // pending, unpaid, default
}
function pillClass(string $status): string { return badgeClass($status); }

$dateFormatted = date('M j, Y', strtotime($order['created_at']));
$address       = trim((string)($order['delivery_address'] ?? ''));
if ($address === '') { $address = 'Pickup at Store'; }

// Progress step used for the tracker bar
$statusSteps = ['Pending' => 1, 'Processing' => 2, 'Ready' => 3, 'Completed' => 4];
$currentStep = $statusSteps[$order['order_status']] ?? 1;
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= h($current_theme) ?>" data-bs-theme="<?= h($current_theme) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Confirmation &ndash; Nasugbu Aquatica</title>
  <!-- Anti-flash: apply the saved theme before first paint -->
  <script>
    (function () {
      try {
        var t = localStorage.getItem('nasugbu_theme') || (document.cookie.match(/(?:^|;\s*)nasugbu_theme=([^;]+)/) || [])[1] || '<?= h($current_theme) ?>';
        if (t === 'dark' || t === 'light') {
          document.documentElement.setAttribute('data-theme', t);
          document.documentElement.setAttribute('data-bs-theme', t);
        }
      } catch (e) {}
    })();
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/aquatica.css">
  <link rel="stylesheet" href="assets/css/theme.css">
  <link rel="stylesheet" href="assets/css/order_confirmation.css?v=<?= filemtime(__DIR__ . '/assets/css/order_confirmation.css') ?>">
  <style>
    /* Override confirmation CSS body centering when using full navbar+footer */
    body { display:block !important; align-items:unset !important; justify-content:unset !important; padding:0 !important; }
    .confirmation-page-wrap { min-height:calc(100vh - 180px); display:flex; align-items:center; justify-content:center; padding:48px 16px 56px; }
    /* Order tracker */
    .order-tracker { margin:0 auto 28px; max-width:520px; }
    .tracker-steps { display:flex; justify-content:space-between; position:relative; margin-bottom:8px; }
    .tracker-steps::before { content:''; position:absolute; top:14px; left:14px; right:14px; height:4px; background:#d1e8e8; border-radius:4px; z-index:0; }
    .tracker-fill { position:absolute; top:14px; left:14px; height:4px; background:linear-gradient(90deg,#16a896,#0da5b0); border-radius:4px; z-index:1; transition:width .6s ease; }
    .tracker-step { display:flex; flex-direction:column; align-items:center; position:relative; z-index:2; flex:1; }
    .step-dot { width:28px; height:28px; border-radius:50%; background:#e2ecf0; border:3px solid #d1e8e8; display:flex; align-items:center; justify-content:center; margin-bottom:5px; font-size:.65rem; font-weight:700; color:#94a3b8; transition:all .3s ease; }
    .step-dot.active { background:#16a896; border-color:#16a896; color:#fff; }
    .step-dot.done   { background:#0da5b0; border-color:#0da5b0; color:#fff; }
    .step-label { font-size:.68rem; font-weight:600; color:#94a3b8; text-align:center; line-height:1.2; }
    .step-label.active { color:#16a896; } .step-label.done { color:#0da5b0; }
    /* Live badge */
    .live-badge { display:inline-flex; align-items:center; gap:5px; font-size:.72rem; font-weight:600; color:#16a896; margin-top:10px; }
    .live-dot { width:7px; height:7px; border-radius:50%; background:#16a896; animation:livePulse 1.4s infinite; }
    @keyframes livePulse { 0%,100%{opacity:1;transform:scale(1);} 50%{opacity:.4;transform:scale(1.3);} }
    /* Extra badge colours */
    .badge-blue { background-color:#dbeafe; color:#1e40af; }
    .badge-red  { background-color:#fee2e2; color:#991b1b; }
    /* Dark overrides */
    [data-theme="dark"] body { background-color:#071626 !important; }
    [data-theme="dark"] .tracker-steps::before { background:#1e3a5f; }
    [data-theme="dark"] .step-dot { background:#1e3a5f; border-color:#294866; color:#64748b; }
    [data-theme="dark"] .step-label { color:#64748b; }
    [data-theme="dark"] .badge-blue { background-color:#1e3a5f !important; color:#93c5fd !important; }
    [data-theme="dark"] .badge-red  { background-color:#4c1111 !important; color:#fca5a5 !important; }
  </style>
</head>
<body>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<div class="confirmation-page-wrap">
  <main class="receipt-card" aria-labelledby="receiptTitle">
    <div class="check-outer" aria-hidden="true">
      <div class="check-inner">
        <svg viewBox="0 0 24 24">
          <polyline points="20 6 9 17 4 12"></polyline>
        </svg>
      </div>
    </div>

    <h1 class="receipt-title" id="receiptTitle">Thank you for your order!</h1>
    <p class="receipt-subtitle">
      Your order <strong><?= h($order['order_code']) ?></strong> has been placed. We'll contact you at <?= h($order['customer_phone']) ?> to confirm delivery.
    </p>

    <!-- ---- Order Status Tracker ---- -->
    <?php if ($order['order_status'] !== 'Cancelled'): ?>
    <div class="order-tracker" id="orderTracker">
      <div class="tracker-steps" id="trackerSteps">
        <div class="tracker-fill" id="trackerFill" style="width: calc(<?= ($currentStep - 1) ?> / 3 * (100% - 28px));"></div>
        <?php
        $allSteps = ['Pending', 'Processing', 'Ready', 'Completed'];
        foreach ($allSteps as $idx => $stepName):
            $stepNum = $idx + 1;
            $dotClass = '';
            if ($stepNum < $currentStep)       $dotClass = 'done';
            elseif ($stepNum === $currentStep) $dotClass = 'active';
            $lblClass = $dotClass;
        ?>
        <div class="tracker-step">
          <div class="step-dot <?= $dotClass ?>" id="stepDot<?= $stepNum ?>">
            <?php if ($stepNum < $currentStep): ?>
              <i class="bi bi-check-lg" style="font-size:.75rem;"></i>
            <?php else: ?>
              <?= $stepNum ?>
            <?php endif; ?>
          </div>
          <span class="step-label <?= $lblClass ?>" id="stepLabel<?= $stepNum ?>"><?= h($stepName) ?></span>
        </div>
        <?php endforeach; ?>
      </div>
      <div style="text-align:center;">
        <span class="live-badge" id="liveBadge">
          <span class="live-dot" id="liveDot"></span>
          <span id="liveText">Live updates enabled</span>
        </span>
      </div>
    </div>
    <?php endif; ?>

    <section class="meta-grid" aria-label="Order details">
      <!-- Left Column -->
      <div class="meta-col">
        <div class="meta-group">
          <div class="meta-label">Order ID</div>
          <div class="meta-value"><?= h($order['order_code']) ?></div>
        </div>

        <div class="meta-group">
          <div class="meta-label">Customer</div>
          <div class="meta-value"><?= h($order['customer_name']) ?></div>
          <div class="meta-sub"><?= h($order['customer_phone']) ?></div>
        </div>

        <div class="meta-group">
          <div class="meta-label">Payment</div>
          <div class="meta-payment-row">
            <span class="meta-value"><?= h($order['payment_method']) ?></span>
            <span class="badge-pill <?= badgeClass((string)$order['payment_status']) ?>" id="metaPayStatus"><?= h($order['payment_status']) ?></span>
          </div>
        </div>
      </div>

      <!-- Right Column -->
      <div class="meta-col">
        <div class="meta-group">
          <div class="meta-label">Date</div>
          <div class="meta-value"><?= h($dateFormatted) ?></div>
        </div>

        <div class="meta-group">
          <div class="meta-label">Delivery address</div>
          <div class="meta-value"><?= h($address) ?></div>
        </div>

        <div class="meta-group">
          <div class="meta-label">Status</div>
          <div>
            <span class="badge-pill <?= badgeClass((string)$order['order_status']) ?>" id="metaOrderStatus"><?= h($order['order_status']) ?></span>
          </div>
        </div>
      </div>
    </section>

    <div style="overflow-x: auto;">
      <table class="receipt-table">
        <thead>
          <tr>
            <th class="col-item">Item</th>
            <th class="col-qty">Qty</th>
            <th class="col-price">Price</th>
            <th class="col-total">Total</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($items)): ?>
            <?php foreach ($items as $item): ?>
              <tr>
                <td class="col-item"><?= h($item['product_name']) ?></td>
                <td class="col-qty"><?= (int)$item['quantity'] ?></td>
                <td class="col-price"><?= peso($item['unit_price']) ?></td>
                <td class="col-total"><?= peso($item['line_total']) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="4" style="text-align:center;color:#6b7280;padding:16px 0;">No item details available.</td>
            </tr>
          <?php endif; ?>
        </tbody>
        <tfoot>
          <tr class="row-subtotal">
            <td colspan="3" class="tfoot-label">Subtotal</td>
            <td class="tfoot-val"><?= peso($order['subtotal']) ?></td>
          </tr>
          <tr class="row-delivery">
            <td colspan="3" class="tfoot-label">Delivery</td>
            <td class="tfoot-val"><?= peso($order['delivery_fee']) ?></td>
          </tr>
          <tr class="row-total">
            <td colspan="3" class="tfoot-label">Total</td>
            <td class="tfoot-val"><?= peso($order['total']) ?></td>
          </tr>
        </tfoot>
      </table>
    </div>

    <div class="receipt-actions">
      <a href="shop.php" class="btn-receipt btn-receipt-continue">
        <i class="bi bi-bag me-2"></i>Continue Shopping
      </a>
      <a href="profile.php?view=current" class="btn-receipt btn-receipt-orders">
        <i class="bi bi-box-seam me-2"></i>View My Orders
      </a>
    </div>

  </main>
</div><!-- /.confirmation-page-wrap -->

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
/**
 * Real-time order status polling for the Thank You / Order Confirmation page.
 */
(function () {
  'use strict';

  var orderId    = <?= (int)$order['id'] ?>;
  var INTERVAL   = 10000;
  var pollTimer  = null;
  var lastStatus = <?= json_encode($order['order_status']) ?>;
  var lastPay    = <?= json_encode($order['payment_status']) ?>;
  var steps      = { Pending: 1, Processing: 2, Ready: 3, Completed: 4 };

  function badgeCls(s) {
    s = (s || '').toLowerCase().trim();
    if (['paid', 'completed', 'delivered'].indexOf(s) !== -1) return 'badge-green';
    if (['ready', 'processing'].indexOf(s) !== -1)            return 'badge-blue';
    if (s === 'cancelled')                                   return 'badge-red';
    return 'badge-amber';
  }

  function updateTracker(status) {
    var step = steps[status] || 1;
    var fill = document.getElementById('trackerFill');
    if (fill) {
      fill.style.width = step <= 1 ? '0' : 'calc(' + ((step - 1) / 3) + ' * (100% - 28px))';
    }
    for (var i = 1; i <= 4; i++) {
      var dot = document.getElementById('stepDot' + i);
      var lbl = document.getElementById('stepLabel' + i);
      if (!dot || !lbl) continue;
      dot.className = 'step-dot';
      lbl.className = 'step-label';
      if (i < step) {
        dot.className += ' done';
        lbl.className += ' done';
        dot.innerHTML = '<i class="bi bi-check-lg" style="font-size:.75rem;"></i>';
      } else if (i === step) {
        dot.className += ' active';
        lbl.className += ' active';
        dot.innerHTML = String(i);
      } else {
        dot.innerHTML = String(i);
      }
    }
  }

  function setBadge(id, text) {
    var el = document.getElementById(id);
    if (!el) return;
    el.className = 'badge-pill ' + badgeCls(text);
    el.textContent = text;
  }

  function poll() {
    fetch('process/get_order_status.php?id=' + orderId + '&_=' + Date.now(), {
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function (r) { return r.json(); })
    .then(function (d) {
      if (!d || !d.success) return;
      var ns = d.order_status || lastStatus;
      var np = d.payment_status || lastPay;
      if (ns !== lastStatus) {
        lastStatus = ns;
        updateTracker(ns);
        setBadge('metaOrderStatus', ns);
        if (ns === 'Cancelled') {
          var tracker = document.getElementById('orderTracker');
          if (tracker) tracker.hidden = true;
        }
        if (typeof window.showAquaticaToast === 'function') {
          window.showAquaticaToast('Order status updated to: ' + ns, 'success');
        }
        if (ns === 'Completed' || ns === 'Cancelled') {
          stop();
          var lt = document.getElementById('liveText'); if (lt) lt.textContent = 'Order finalised';
          var ld = document.getElementById('liveDot');  if (ld) ld.style.background = '#94a3b8';
        }
      }
      if (np !== lastPay) {
        lastPay = np;
        setBadge('metaPayStatus', np);
      }
    }).catch(function () {});
  }

  function start() {
    if (lastStatus === 'Completed' || lastStatus === 'Cancelled') return;
    pollTimer = setInterval(poll, INTERVAL);
  }
  function stop() {
    if (pollTimer) { clearInterval(pollTimer); pollTimer = null; }
  }

  document.addEventListener('DOMContentLoaded', function () {
    updateTracker(lastStatus);
    start();
    document.addEventListener('visibilitychange', function () {
      if (document.hidden) stop(); else start();
    });
  });
})();
</script>
</body>
</html>
