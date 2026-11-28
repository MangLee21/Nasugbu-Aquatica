<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db_con.php';
require_once __DIR__ . '/includes/products_data.php';
require_once __DIR__ . '/includes/theme.php';

$current_page = 'shop.php';
$id = trim($_GET['id'] ?? '');

$product = null;
foreach ($allProducts as $p) {
    if ($p['id'] === $id) {
        $product = $p;
        break;
    }
}

if (!$product) {
    header('Location: shop.php');
    exit;
}
$current_theme = currentTheme();
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($current_theme) ?>" data-bs-theme="<?= htmlspecialchars($current_theme) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($product['name']) ?> – Nasugbu Aquatica</title>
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
.detail-breadcrumb{background:linear-gradient(110deg,#0b2447,#087f91);color:#fff;padding:28px 0 24px;}
.detail-breadcrumb .breadcrumb-item a{color:rgba(255,255,255,.75);text-decoration:none;}
.detail-breadcrumb .breadcrumb-item.active{color:#fff;}
.detail-img-box{border-radius:18px;overflow:hidden;background:#e8f6f8;box-shadow:0 8px 24px rgba(11,36,71,.10);height:380px;display:flex;align-items:center;justify-content:center;}
.detail-img-box img{width:100%;height:100%;object-fit:<?= $product['fit'] ?? 'cover' ?>;}
.detail-badge{display:inline-block;padding:5px 14px;border-radius:30px;font-size:.82rem;font-weight:700;margin-bottom:12px;}
.badge-in{background:#d9f8eb;color:#087b5b;}
.badge-low{background:#fef3c7;color:#b45309;}
.badge-out{background:#ffe2e2;color:#c0392b;}
.detail-price{font-size:2rem;font-weight:800;color:#13568a;margin:12px 0 20px;}
.btn-detail-cart{padding:12px 28px;border:none;border-radius:12px;background:linear-gradient(110deg,#0da5b0,#15588f);color:#fff;font-weight:700;font-size:1rem;cursor:pointer;transition:filter .2s;}
.btn-detail-cart:hover{filter:brightness(1.12);}
.btn-detail-cart:disabled{background:#9baeb8;cursor:not-allowed;}
</style>
</head>
<body>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<div class="detail-breadcrumb">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-1">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="shop.php">Shop</a></li>
        <li class="breadcrumb-item active"><?= htmlspecialchars($product['name']) ?></li>
      </ol>
    </nav>
    <h2 style="font-size:1.8rem;font-weight:800;margin:0;"><?= htmlspecialchars($product['name']) ?></h2>
  </div>
</div>

<div class="container py-5">
  <div class="row g-5 align-items-center">
    <div class="col-md-6">
      <div class="detail-img-box">
        <img src="<?= htmlspecialchars(resolveProductImageUrl($product['image'] ?? '', $product['name'] ?? '', $product['id'] ?? '')) ?>" 
             alt="<?= htmlspecialchars($product['name']) ?>"
             onerror="this.onerror=null; this.src='assets/images/logo/logo.png';">
      </div>
    </div>
    <div class="col-md-6">
      <span style="color:#009eae;font-weight:800;letter-spacing:2px;font-size:.8rem;text-transform:uppercase;">
        <?= htmlspecialchars($product['category']) ?>
      </span>
      <h1 class="fw-bold my-2" style="color:#0b2447;font-size:2.2rem;"><?= htmlspecialchars($product['name']) ?></h1>
      
      <?php if ($product['stock'] <= 0): ?>
        <span class="detail-badge badge-out">Out of Stock</span>
      <?php elseif ($product['stock'] <= 5): ?>
        <span class="detail-badge badge-low">Low Stock (<?= (int)$product['stock'] ?> items remaining)</span>
      <?php else: ?>
        <span class="detail-badge badge-in">In Stock (<?= (int)$product['stock'] ?> available)</span>
      <?php endif; ?>

      <div class="detail-price">₱<?= number_format($product['price'], 2) ?></div>

      <form action="process/add_to_cart.php" method="POST" class="d-flex gap-3 align-items-center mb-4">
        <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id']) ?>">
        <div style="width:90px;">
          <input type="number" name="quantity" class="form-control" value="1" min="1" max="<?= max(1, (int)$product['stock']) ?>" <?= $product['stock']<=0?'disabled':'' ?>>
        </div>
        <button type="submit" class="btn-detail-cart" <?= $product['stock']<=0?'disabled':'' ?>>
          <i class="bi bi-cart-plus me-2"></i>Add to Cart
        </button>
      </form>

      <a href="shop.php" class="text-decoration-none" style="color:#009eae;font-weight:600;">
        <i class="bi bi-arrow-left me-1"></i>Back to Shop
      </a>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

