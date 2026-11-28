<?php
/**
 * Nasugbu Aquatica - Order Confirmation Page
 * Shown right after "Place Order". Displays: Order ID, date, customer, delivery address,
 * payment method + payment status, order status, itemized list, subtotal, delivery fee and total.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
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
    return '₱' . number_format((float)$amount, 2);
}
// Badge colour class by status text
function badgeClass(string $status): string {
    switch (strtolower(trim($status))) {
        case 'paid':
        case 'completed':
        case 'delivered':
            return 'badge-green';
        case 'unpaid':
        case 'pending':
        default:
            return 'badge-amber';
    }
}
function pillClass(string $status): string {
    return badgeClass($status);
}

$dateFormatted = date('M j, Y', strtotime($order['created_at']));
$address       = trim((string)($order['delivery_address'] ?? ''));
if ($address === '') {
    $address = 'Pickup at Store';
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= h($current_theme) ?>" data-bs-theme="<?= h($current_theme) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Confirmation – Nasugbu Aquatica</title>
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
  <link rel="stylesheet" href="assets/css/order_confirmation.css?v=<?= filemtime(__DIR__ . '/assets/css/order_confirmation.css') ?>">
</head>
<body>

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
            <span class="badge-pill <?= badgeClass((string)$order['payment_status']) ?>"><?= h($order['payment_status']) ?></span>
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
            <span class="badge-pill <?= badgeClass((string)$order['order_status']) ?>"><?= h($order['order_status']) ?></span>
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
      <a href="shop.php" class="btn-receipt btn-receipt-continue">Continue Shopping</a>
      <a href="orders.php" class="btn-receipt btn-receipt-orders">View My Orders</a>
    </div>
  </main>

</body>
</html>