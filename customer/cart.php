<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db_con.php';
require_once __DIR__ . '/includes/products_data.php';
require_once __DIR__ . '/includes/order_pricing.php';
require_once __DIR__ . '/includes/theme.php';

$current_page = 'cart.php';
$current_theme = currentTheme();

if (isset($_GET['remove'])) {
    $remove_id = trim($_GET['remove']);
    $userId    = (int)($_SESSION['user_id'] ?? 0);
    $targetId  = is_numeric($remove_id) ? (int)$remove_id : (preg_match('/(\d+)/', $remove_id, $m) ? (int)$m[1] : null);

    if (isset($_SESSION['cart'][$remove_id])) {
        unset($_SESSION['cart'][$remove_id]);
    }
    if ($userId > 0 && $targetId !== null && $conn) {
        $del = $conn->prepare("DELETE FROM cart_items WHERE user_id = ? AND product_id = ?");
        $del->bind_param("ii", $userId, $targetId);
        $del->execute();
        $del->close();
    }
    $_SESSION['toast'] = [
        'type'    => 'success',
        'message' => 'Item removed'
    ];
    header('Location: cart.php');
    exit;
}

// If logged in, synchronize cart from database cart_items table
if (!empty($_SESSION['user_id']) && $conn) {
    $userId = (int)$_SESSION['user_id'];
    $cStmt = $conn->prepare("
        SELECT c.product_id, c.quantity, p.name, p.price, p.image, cat.name AS category_name 
        FROM cart_items c 
        JOIN products p ON p.id = c.product_id 
        LEFT JOIN categories cat ON cat.id = p.category_id 
        WHERE c.user_id = ?
    ");
    $cStmt->bind_param("i", $userId);
    $cStmt->execute();
    $cRes = $cStmt->get_result();

    $_SESSION['cart'] = [];
    while ($row = $cRes->fetch_assoc()) {
        $pKey = 'P' . str_pad((string)$row['product_id'], 3, '0', STR_PAD_LEFT);
        $img = resolveProductImageUrl($row['image'], $row['name'], $pKey);
        $_SESSION['cart'][$pKey] = [
            'id'         => $pKey,
            'product_id' => (int)$row['product_id'],
            'name'       => $row['name'],
            'category'   => $row['category_name'] ?? 'General',
            'price'      => (float)$row['price'],
            'image'      => $img,
            'qty'        => (int)$row['quantity']
        ];
    }
    $cStmt->close();
}

$cart = $_SESSION['cart'] ?? [];
$subtotal = 0;
foreach ($cart as $item) {
    $subtotal += $item['price'] * $item['qty'];
}
$deliveryFee = aquaticaDeliveryFee((float)$subtotal);
$cartTotal = $subtotal + $deliveryFee;
$amountToFreeDelivery = max(0, AQUATICA_FREE_DELIVERY_THRESHOLD - $subtotal);
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($current_theme) ?>" data-bs-theme="<?= htmlspecialchars($current_theme) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cart – Nasugbu Aquatica</title>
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
.cart-hero{background:linear-gradient(110deg,#0b2447,#087f91);color:#fff;padding:32px 0 28px;}
.cart-hero .breadcrumb-item a{color:rgba(255,255,255,.75);text-decoration:none;}
.cart-hero .breadcrumb-item.active{color:#fff;}
.cart-table-card{background:#fff;border-radius:16px;box-shadow:0 6px 20px rgba(11,36,71,.08);overflow:hidden;}
.cart-summary-card{background:#fff;border-radius:16px;box-shadow:0 6px 20px rgba(11,36,71,.08);padding:24px;}
.cart-item-img{width:64px;height:64px;object-fit:cover;border-radius:10px;background:#e8f6f8;}
.btn-checkout{display:block;width:100%;padding:12px;border:none;border-radius:12px;background:linear-gradient(110deg,#0da5b0,#15588f);color:#fff;font-weight:700;font-size:1rem;cursor:pointer;text-align:center;text-decoration:none;transition:filter .2s;}
.btn-checkout:hover{filter:brightness(1.12);color:#fff;}

/* Light Mode (default) text colors */
.cart-empty-title,
.cart-product-name,
.cart-summary-card h5,
.cart-summary-total-label {
  color: #0b2447;
}
.cart-item-total,
.cart-summary-total-value {
  color: #13568a;
}

/* Dark Mode text colors: white/light text on dark background */
[data-theme="dark"] .cart-empty-title,
[data-theme="dark"] .cart-product-name,
[data-theme="dark"] .cart-summary-card h5,
[data-theme="dark"] .cart-summary-total-label {
  color: #ffffff !important;
}
[data-theme="dark"] .cart-item-total,
[data-theme="dark"] .cart-summary-total-value {
  color: #38bdf8 !important;
}
[data-theme="dark"] .cart-table-card .table {
  color: #f1f5f9 !important;
}
[data-theme="dark"] .cart-table-card td {
  color: #f1f5f9 !important;
}
</style>
</head>
<body>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<div class="cart-hero">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-1">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Cart</li>
      </ol>
    </nav>
    <h1 style="font-size:2rem;font-weight:800;margin:0;">Shopping Cart</h1>
  </div>
</div>

<div class="container py-5">
  <?php if (empty($cart)): ?>
    <div class="text-center py-5">
      <i class="bi bi-cart-x text-muted" style="font-size:4rem;opacity:.4;"></i>
      <h4 class="mt-3 fw-bold cart-empty-title">Your Cart is Empty</h4>
      <p class="text-muted">Looks like you haven't added anything to your cart yet.</p>
      <a href="shop.php" class="btn btn-aqua mt-2 px-4 py-2" style="border-radius:10px;font-weight:600;">
        <i class="bi bi-shop me-2"></i>Go to Shop
      </a>
    </div>
  <?php else: ?>
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="cart-table-card p-3 p-md-4">
          <div class="table-responsive">
            <table class="table align-middle mb-0">
              <thead>
                <tr style="color:#64748b;font-size:.85rem;text-transform:uppercase;">
                  <th>Product</th><th>Price</th><th>Qty</th><th>Total</th><th></th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($cart as $item): ?>
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-3">
                        <img src="<?= htmlspecialchars(resolveProductImageUrl($item['image'] ?? '', $item['name'] ?? '', $item['id'] ?? '')) ?>" 
                             alt="<?= htmlspecialchars($item['name']) ?>" 
                             class="cart-item-img"
                             onerror="this.onerror=null; this.src='assets/images/logo/logo.png';">
                        <div>
                          <div class="fw-bold cart-product-name"><?= htmlspecialchars($item['name']) ?></div>
                          <small class="text-muted"><?= htmlspecialchars($item['category']) ?></small>
                        </div>
                      </div>
                    </td>
                    <td class="fw-semibold">₱<?= number_format($item['price'], 2) ?></td>
                    <td class="fw-semibold"><?= (int)$item['qty'] ?></td>
                    <td class="fw-bold cart-item-total">₱<?= number_format($item['price'] * $item['qty'], 2) ?></td>
                    <td>
                      <a href="cart.php?remove=<?= urlencode($item['id']) ?>" class="btn btn-sm btn-outline-danger border-0">
                        <i class="bi bi-trash"></i>
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="cart-summary-card">
          <h5 class="fw-bold mb-3">Order Summary</h5>
          <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Subtotal</span>
            <span class="fw-semibold">₱<?= number_format($subtotal, 2) ?></span>
          </div>
          <div class="d-flex justify-content-between mb-3">
            <span class="text-muted">Delivery fee</span>
            <span class="fw-semibold"><?= $deliveryFee > 0 ? '₱' . number_format($deliveryFee, 2) : '<span class="text-success">Free</span>' ?></span>
          </div>
          <hr>
          <div class="d-flex justify-content-between mb-4">
            <span class="fw-bold fs-5 cart-summary-total-label">Total</span>
            <span class="fw-bold fs-5 cart-summary-total-value">₱<?= number_format($cartTotal, 2) ?></span>
          </div>
          <?php if ($amountToFreeDelivery > 0): ?>
            <p class="small text-muted mb-3">Add ₱<?= number_format($amountToFreeDelivery, 2) ?> more for free delivery.</p>
          <?php else: ?>
            <p class="small text-success fw-semibold mb-3">Your order qualifies for free delivery.</p>
          <?php endif; ?>
          <a href="checkout.php" class="btn-checkout">Proceed to Checkout</a>
          <a href="shop.php" class="btn btn-outline-secondary w-100 mt-2" style="border-radius:12px;font-weight:600;">Continue Shopping</a>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

