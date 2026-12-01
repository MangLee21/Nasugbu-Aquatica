<?php
/**
 * Nasugbu Aquatica - Checkout Page
 * Customer fills out Delivery Information, selects Cash on Delivery payment, and places the order.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db_con.php';
require_once __DIR__ . '/includes/products_data.php';
require_once __DIR__ . '/includes/order_pricing.php';
require_once __DIR__ . '/includes/theme.php';

$current_page = 'checkout.php';
$current_theme = currentTheme();

// Refresh the signed-in customer's checkout cart from the database so the
// displayed receipt preview uses current product prices, names, and quantities.
if (!empty($_SESSION['user_id']) && $conn) {
    $userId = (int)$_SESSION['user_id'];
    $cartStmt = $conn->prepare("SELECT c.product_id, c.quantity, p.name, p.price, p.stock, p.image, p.status, cat.name AS category_name FROM cart_items c JOIN products p ON p.id = c.product_id LEFT JOIN categories cat ON cat.id = p.category_id WHERE c.user_id = ? ORDER BY c.id ASC");
    $cartStmt->bind_param('i', $userId);
    $cartStmt->execute();
    $cartResult = $cartStmt->get_result();
    $_SESSION['cart'] = [];
    while ($row = $cartResult->fetch_assoc()) {
        $productKey = 'P' . str_pad((string)$row['product_id'], 3, '0', STR_PAD_LEFT);
        $_SESSION['cart'][$productKey] = [
            'id' => $productKey,
            'product_id' => (int)$row['product_id'],
            'name' => $row['name'],
            'category' => $row['category_name'] ?? 'General',
            'price' => (float)$row['price'],
            'image' => $row['image'] ?? '',
            'qty' => (int)$row['quantity'],
            'status' => $row['status'],
            'stock' => (int)$row['stock'],
        ];
    }
    $cartStmt->close();
}

// Require a non-empty cart
$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    $_SESSION['toast'] = ['type' => 'warning', 'message' => 'Your cart is empty. Add items before checking out.'];
    header('Location: cart.php');
    exit;
}

$subtotal = 0;
foreach ($cart as $item) {
    $subtotal += (float)$item['price'] * (int)$item['qty'];
}
$deliveryFee = aquaticaDeliveryFee((float)$subtotal);
$grandTotal = $subtotal + $deliveryFee;

$cartValidationError = null;
foreach ($cart as $item) {
    if (($item['status'] ?? 'Active') !== 'Active') {
        $cartValidationError = ($item['name'] ?? 'A product') . ' is no longer available. Please remove it from your cart.';
        break;
    }
    if (isset($item['stock']) && (int)$item['stock'] < (int)$item['qty']) {
        $cartValidationError = 'There is not enough stock for ' . ($item['name'] ?? 'a product') . '. Please update your cart.';
        break;
    }
}

// Pre-fill from logged-in user profile if available
$prefillName    = $_SESSION['full_name'] ?? '';
$prefillContact = $_SESSION['contact_number'] ?? '';
$prefillEmail   = $_SESSION['email'] ?? '';

// Capture any validation/toast messages passed back from place_order.php
$errorMessage = $_SESSION['checkout_error'] ?? $cartValidationError;
unset($_SESSION['checkout_error']);

?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($current_theme) ?>" data-bs-theme="<?= htmlspecialchars($current_theme) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout – Nasugbu Aquatica</title>
  <!-- Anti-flash inline script -->
  <script>
    (function () {
      try {
        var t = localStorage.getItem('nasugbu_theme') || (document.cookie.match(/(?:^|;\s*)nasugbu_theme=([^;]+)/) || [])[1] || '<?= $current_theme ?>';
        if (t === 'dark' || t === 'light') {
          document.documentElement.setAttribute('data-theme', t);
          document.documentElement.setAttribute('data-bs-theme', t);
        }
      } catch (e) {}
    })();
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/aquatica.css">
  <link rel="stylesheet" href="assets/css/theme.css">
<style>
.checkout-hero{background:linear-gradient(110deg,#0b2447,#087f91);color:#fff;padding:32px 0 28px;}
.checkout-hero .breadcrumb-item a{color:rgba(255,255,255,.75);text-decoration:none;}
.checkout-hero .breadcrumb-item.active{color:#fff;}
.form-card{background:#fff;border-radius:16px;box-shadow:0 6px 20px rgba(11,36,71,.08);overflow:hidden;}
.order-card{background:#fff;border-radius:16px;box-shadow:0 6px 20px rgba(11,36,71,.08);padding:24px;}
.payment-option{border:2px solid #e2e8f0;border-radius:12px;padding:14px 16px;cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:12px;}
.payment-option input{accent-color:#0da5b0;}
.payment-option:hover{border-color:#0da5b0;background:#f0fdfd;}
.payment-option.selected{border-color:#0da5b0;background:#e0f7fa;}
.payment-option .radio{width:20px;height:20px;}
.payment-icon{width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;background:#e8f6f8;color:#0b2447;font-size:1.15rem;}
.payment-desc{color:#64748b;font-size:.85rem;}
.btn-place-order{display:block;width:100%;padding:14px;border:none;border-radius:12px;background:linear-gradient(110deg,#0da5b0,#15588f);color:#fff;font-weight:700;font-size:1rem;cursor:pointer;transition:filter .2s;}
.btn-place-order:hover{filter:brightness(1.12);color:#fff;}
.btn-place-order:disabled{opacity:.65;cursor:not-allowed;}
.alert-checkout{background:#fff3cd;border:1px solid #ffecb5;color:#856404;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:.92rem;}
[data-theme="dark"] .form-card,
[data-theme="dark"] .order-card {
    background: #0d1e33 !important;
    color: #e2e8f0;
}

[data-theme="dark"] .form-card h4,
[data-theme="dark"] .form-card h5,
[data-theme="dark"] .order-card h4,
[data-theme="dark"] .order-card h5,
[data-theme="dark"] .order-card .fw-semibold,
[data-theme="dark"] .order-card .fw-bold {
    color: #ffffff !important;
}

[data-theme="dark"] .form-control,
[data-theme="dark"] textarea.form-control {
    background-color: #081628 !important;
    border-color: rgba(56, 189, 248, 0.28) !important;
    color: #ffffff !important;
}

[data-theme="dark"] .form-control::placeholder,
[data-theme="dark"] textarea.form-control::placeholder {
    color: #94a3b8 !important;
    opacity: 1;
}

[data-theme="dark"] .payment-option {
    background: rgba(255,255,255,.04);
    border-color: #334155;
}

[data-theme="dark"] .payment-option.selected {
    background: #0f4c5c;
    border-color: #2dd4bf;
}

[data-theme="dark"] .payment-desc {
    color: #94a3b8;
}

</style>
</head>
<body>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<div class="checkout-hero">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-1">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="cart.php">Cart</a></li>
        <li class="breadcrumb-item active">Checkout</li>
      </ol>
    </nav>
    <h1 style="font-size:2rem;font-weight:800;margin:0;">Checkout</h1>
  </div>
</div>

<div class="container py-5">
  <?php if ($errorMessage): ?>
    <div class="alert-checkout"><?= htmlspecialchars($errorMessage) ?></div>
  <?php endif; ?>

  <div class="row g-4">
    <!-- LEFT: Delivery Information -->
    <div class="col-lg-8">
      <div class="form-card p-4 p-md-5">
        <h4 class="fw-bold mb-4" style="color:#0b2447;"><i class="bi bi-house-door-fill me-2 text-aqua"></i>Delivery Information</h4>

        <?php if (isset($_SESSION['user_id'])): ?>
          <div class="alert alert-info" style="font-size:.88rem;border-radius:8px;">
            <i class="bi bi-info-circle me-1"></i> Logged in as <strong><?= htmlspecialchars($_SESSION['full_name'] ?? 'Customer') ?></strong>. Fill in or confirm your delivery details below.
          </div>
        <?php else: ?>
          <div class="alert alert-warning" style="font-size:.88rem;border-radius:8px;">
            <i class="bi bi-person-plus me-1"></i> Not logged in? You can still check out as a guest. Your details will be saved with this order.
          </div>
        <?php endif; ?>

        <form action="process/place_order.php" method="POST" novalidate id="checkoutForm">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Full name <span class="text-danger">*</span></label>
              <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($prefillName) ?>" placeholder="Maria Santos" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Contact number <span class="text-danger">*</span></label>
              <input type="tel" name="contact_number" class="form-control" value="<?= htmlspecialchars($prefillContact) ?>" placeholder="0917 123 4567" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Email</label>
              <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($prefillEmail) ?>" placeholder="customer@aquatica.ph">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Delivery address <span class="text-danger">*</span></label>
            <textarea name="delivery_address" class="form-control" rows="3" placeholder="Enter your barangay address" required><?= htmlspecialchars($_SESSION['address'] ?? '') ?></textarea>
            <div class="form-text">Landmark or specific delivery instructions help our rider find you faster.</div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Notes (optional)</label>
            <textarea name="order_note" class="form-control" rows="2" placeholder="Landmarks or delivery instructions"></textarea>
          </div>

          <hr class="my-4">

          <h5 class="fw-bold mb-3" style="color:#0b2447;"><i class="bi bi-wallet2 me-2 text-aqua"></i>Payment Method</h5>
          <div class="row g-3">
            <div class="col-12">
              <label class="payment-option selected" for="paymentCod">
                <input type="radio" name="payment_method" value="Cash on Delivery" id="paymentCod" class="radio" checked required>
                <div class="payment-icon"><i class="bi bi-cash-coin"></i></div>
                <div>
                  <div class="fw-semibold">Cash on Delivery</div>
                  <div class="payment-desc">Pay when your order arrives</div>
                </div>
              </label>
            </div>
          </div>
          <input type="hidden" name="place_order_btn" value="1">
        </form>
      </div>
    </div>

    <!-- RIGHT: Order Summary -->
    <div class="col-lg-4">
      <div class="order-card">
        <h4 class="fw-bold mb-3">Order Summary</h4>
        <?php foreach ($cart as $item): ?>
          <div class="d-flex align-items-center gap-3 mb-3">
            <img src="<?= htmlspecialchars(resolveProductImageUrl($item['image'] ?? '', $item['name'] ?? '', $item['id'] ?? '')) ?>" 
                 alt="<?= htmlspecialchars($item['name']) ?>" 
                 style="width:56px;height:56px;object-fit:cover;border-radius:8px;background:#e8f6f8;"
                 onerror="this.onerror=null; this.src='assets/images/logo/logo.png';">
            <div class="flex-grow-1">
              <div class="fw-semibold" style="color:#0b2447;"><?= htmlspecialchars($item['name']) ?></div>
              <div class="text-muted small">Qty <?= (int)$item['qty'] ?></div>
            </div>
            <div class="fw-bold" style="color:#13568a;">₱<?= number_format((float)$item['price'] * (int)$item['qty'], 2) ?></div>
          </div>
        <?php endforeach; ?>
        <hr>
        <div class="d-flex justify-content-between mb-2">
          <span class="text-muted">Subtotal</span>
          <span class="fw-semibold">₱<?= number_format($subtotal, 2) ?></span>
        </div>
        <div class="d-flex justify-content-between mb-3">
          <span class="text-muted">Delivery fee</span>
          <span class="fw-semibold">₱<?= number_format($deliveryFee, 2) ?></span>
        </div>
        <hr>
        <div class="d-flex justify-content-between mb-3">
          <span class="fw-bold fs-5">Total</span>
          <span class="fw-bold fs-5" style="color:#13568a;">₱<?= number_format($grandTotal, 2) ?></span>
        </div>
        <button type="submit" form="checkoutForm" class="btn-place-order" id="placeOrderButton" <?= $cartValidationError ? 'disabled' : '' ?>>
          <i class="bi bi-bag-check me-2"></i>Place Order
        </button>
        <div class="form-text mt-2 text-center">
          <i class="bi bi-lock me-1"></i>Demo store: no real payment is processed.
        </div>
        <a href="cart.php" class="d-block text-center mt-3" style="color:#009eae;font-weight:600;">Edit Cart</a>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('checkoutForm')?.addEventListener('submit', function () {
  var button = document.getElementById('placeOrderButton');
  if (button) {
    button.disabled = true;
    button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Placing Order...';
  }
});
document.querySelectorAll('input[name="payment_method"]').forEach(function (radio) {
  radio.addEventListener('change', function () {
    document.querySelectorAll('.payment-option').forEach(function (option) {
      option.classList.remove('selected');
    });
    radio.closest('.payment-option')?.classList.add('selected');
  });
});
</script>
</body>
</html>
