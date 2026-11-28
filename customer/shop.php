<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db_con.php';
require_once __DIR__ . '/includes/products_data.php';
require_once __DIR__ . '/includes/theme.php';

$current_page = basename(__FILE__);
$current_theme = currentTheme();

$search    = trim($_GET['search']    ?? '');
$category  = trim($_GET['category']  ?? '');
$price_min = trim($_GET['price_min'] ?? '');
$price_max = trim($_GET['price_max'] ?? '');
$avail     = trim($_GET['avail']     ?? 'all');
$sort      = trim($_GET['sort']      ?? 'latest');

$filtered = $allProducts;
if ($search !== '') {
    $filtered = array_filter($filtered, fn($p) =>
        stripos($p['name'], $search) !== false || stripos($p['category'], $search) !== false);
}
if ($category !== '') {
    $filtered = array_filter($filtered, fn($p) => $p['category'] === $category);
}
if ($price_min !== '') {
    $filtered = array_filter($filtered, fn($p) => $p['price'] >= (float)$price_min);
}
if ($price_max !== '') {
    $filtered = array_filter($filtered, fn($p) => $p['price'] <= (float)$price_max);
}
if ($avail === 'instock') {
    $filtered = array_filter($filtered, fn($p) => $p['stock'] > 0);
} elseif ($avail === 'outstock') {
    $filtered = array_filter($filtered, fn($p) => $p['stock'] <= 0);
}
$filtered = array_values($filtered);
usort($filtered, function($a,$b) use ($sort) {
    return match($sort) {
        'price_asc'  => $a['price'] <=> $b['price'],
        'price_desc' => $b['price'] <=> $a['price'],
        'name_asc'   => strcmp($a['name'],$b['name']),
        default      => 0,
    };
});
$total = count($filtered);

function stockBadge(int $stock): string {
    if ($stock <= 0) return '<span class="shop-badge badge-out">Out of Stock</span>';
    if ($stock <= 5) return '<span class="shop-badge badge-low">Low Stock ('.$stock.')</span>';
    return '<span class="shop-badge badge-in">In Stock</span>';
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($current_theme) ?>" data-bs-theme="<?= htmlspecialchars($current_theme) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shop – Nasugbu Aquatica</title>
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
.shop-breadcrumb{background:linear-gradient(110deg,#0b2447,#087f91);color:#fff;padding:32px 0 28px;}
.shop-breadcrumb .breadcrumb-item a{color:rgba(255,255,255,.75);text-decoration:none;}
.shop-breadcrumb .breadcrumb-item.active{color:#fff;}
.shop-sidebar{position:relative;align-self:stretch;}
.filter-card{background:#fff;border-radius:14px;box-shadow:0 4px 18px rgba(11,36,71,.09);padding:24px 20px;}
@media (min-width: 992px) {
  .shop-sidebar {
    align-self: stretch;
  }
  .filter-card {
    position: -webkit-sticky;
    position: sticky;
    top: 90px;
    z-index: 10;
    max-height: calc(100vh - 110px);
    overflow-y: auto;
    overscroll-behavior: contain;
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 transparent;
  }
  .filter-card::-webkit-scrollbar {
    width: 6px;
  }
  .filter-card::-webkit-scrollbar-track {
    background: transparent;
    margin: 12px 0;
  }
  .filter-card::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
  }
  .filter-card::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
  }
}
.filter-card h5{font-weight:700;color:#0b2447;font-size:1.05rem;}
.filter-label{font-size:.8rem;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px;display:block;}
.btn-reset{font-size:.82rem;color:#009eae;text-decoration:none;font-weight:600;}
.shop-card{border-radius:14px;overflow:hidden;background:#fff;box-shadow:0 4px 18px rgba(11,36,71,.09);transition:transform .25s,box-shadow .25s;height:100%;display:flex;flex-direction:column;}
.shop-card:hover{transform:translateY(-5px);box-shadow:0 10px 28px rgba(11,36,71,.16);}
.shop-img-wrap{position:relative;width:100%;height:220px;overflow:hidden;background:#e8f6f8;}
.shop-img-wrap img{width:100%;height:100%;display:block;transition:transform .4s;}
.shop-img-wrap img.cover{object-fit:cover;}
.shop-img-wrap img.contain{object-fit:contain;padding:12px;background:#fff;}
.shop-card:hover .shop-img-wrap img{transform:scale(1.05);}
.shop-badge{position:absolute;top:12px;left:12px;font-size:.78rem;font-weight:700;padding:4px 12px;border-radius:30px;z-index:2;}
.badge-in{background:#d9f8eb;color:#087b5b;}
.badge-low{background:#fef3c7;color:#b45309;}
.badge-out{background:#ffe2e2;color:#c0392b;}
.shop-body{padding:16px;display:flex;flex-direction:column;flex:1;}
.shop-cat{font-size:.72rem;font-weight:800;color:#009eae;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:5px;}
.shop-name{font-size:1rem;font-weight:700;color:#102b4c;margin-bottom:10px;min-height:44px;line-height:1.35;}
.shop-price{font-size:1.25rem;font-weight:800;color:#13568a;margin-bottom:14px;}
.shop-actions{margin-top:auto;}
.btn-cart{display:block;width:100%;padding:9px;border:none;border-radius:10px;background:linear-gradient(110deg,#0da5b0,#15588f);color:#fff;font-size:.92rem;font-weight:700;cursor:pointer;transition:filter .2s;margin-bottom:8px;}
.btn-cart:hover{filter:brightness(1.12);}
.btn-cart:disabled{background:#9baeb8;cursor:not-allowed;}
.btn-detail{display:block;width:100%;text-align:center;text-decoration:none;border:1px solid #00a6b7;border-radius:10px;padding:8px;color:#009eae;font-size:.9rem;font-weight:600;transition:all .2s;}
.btn-detail:hover{background:#00a6b7;color:#fff;}
.count-pill{background:#e0f7fa;color:#007b8a;font-size:.83rem;font-weight:700;padding:3px 14px;border-radius:30px;}

/* Dark Mode Overrides for Shop Cards */
[data-theme="dark"] .shop-card {
  background: #0d1e33 !important;
  border: 1px solid rgba(56, 189, 248, 0.18) !important;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35) !important;
}
[data-theme="dark"] .shop-body {
  background: transparent !important;
}
[data-theme="dark"] .shop-name {
  color: #ffffff !important;
}
[data-theme="dark"] .shop-cat {
  color: #22d3ee !important;
}
[data-theme="dark"] .shop-price {
  color: #38bdf8 !important;
}
[data-theme="dark"] .filter-card {
  background: #0d1e33 !important;
  border: 1px solid rgba(56, 189, 248, 0.18) !important;
  color: #e2e8f0 !important;
}
[data-theme="dark"] .filter-card h5 {
  color: #ffffff !important;
}
[data-theme="dark"] .filter-label {
  color: #94a3b8 !important;
}
[data-theme="dark"] .btn-detail {
  border-color: #38bdf8 !important;
  color: #38bdf8 !important;
}
[data-theme="dark"] .btn-detail:hover {
  background: #38bdf8 !important;
  color: #0b192c !important;
}
</style>
</head>
<body>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<!-- Breadcrumb -->
<div class="shop-breadcrumb">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-1">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Shop</li>
      </ol>
    </nav>
    <h1 style="font-size:2rem;font-weight:800;margin-bottom:0;">Shop</h1>
  </div>
</div>
<div class="container py-4">
  <div class="row g-4">
    <!-- SIDEBAR -->
    <div class="col-lg-3 shop-sidebar">
      <div class="filter-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h5 class="mb-0">Filters</h5>
          <a href="shop.php" class="btn-reset">Reset</a>
        </div>
        <form method="GET" action="shop.php">
          <label class="filter-label">Search</label>
          <div class="input-group input-group-sm mb-4">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search products" value="<?= htmlspecialchars($search) ?>">
          </div>
          <label class="filter-label">Category</label>
          <select name="category" class="form-select form-select-sm mb-4" onchange="this.form.submit()">
            <option value="" <?= $category===''?'selected':'' ?>>All categories</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= htmlspecialchars($cat['slug']) ?>" <?= $category===$cat['slug']?'selected':'' ?>>
                <?= htmlspecialchars($cat['name']) ?></option>
            <?php endforeach; ?>
          </select>
          <label class="filter-label">Price Range (₱)</label>
          <div class="d-flex gap-2 mb-4">
            <input type="number" name="price_min" class="form-control form-control-sm" placeholder="Min" min="0" value="<?= htmlspecialchars($price_min) ?>">
            <input type="number" name="price_max" class="form-control form-control-sm" placeholder="Max" min="0" value="<?= htmlspecialchars($price_max) ?>">
          </div>
          <label class="filter-label">Availability</label>
          <div class="d-flex flex-column gap-1 mb-4">
            <div class="form-check"><input class="form-check-input" type="radio" name="avail" value="all" id="avAll" <?= $avail==='all'?'checked':'' ?> onchange="this.form.submit()"><label class="form-check-label" for="avAll">All</label></div>
            <div class="form-check"><input class="form-check-input" type="radio" name="avail" value="instock" id="avIn" <?= $avail==='instock'?'checked':'' ?> onchange="this.form.submit()"><label class="form-check-label" for="avIn">In stock</label></div>
            <div class="form-check"><input class="form-check-input" type="radio" name="avail" value="outstock" id="avOut" <?= $avail==='outstock'?'checked':'' ?> onchange="this.form.submit()"><label class="form-check-label" for="avOut">Out of stock</label></div>
          </div>
          <label class="filter-label">Sort by</label>
          <select name="sort" class="form-select form-select-sm mb-3" onchange="this.form.submit()">
            <option value="latest" <?= $sort==='latest'?'selected':'' ?>>Latest</option>
            <option value="price_asc" <?= $sort==='price_asc'?'selected':'' ?>>Price: Low → High</option>
            <option value="price_desc" <?= $sort==='price_desc'?'selected':'' ?>>Price: High → Low</option>
            <option value="name_asc" <?= $sort==='name_asc'?'selected':'' ?>>Name A–Z</option>
          </select>
          <button type="submit" class="btn btn-sm w-100 text-white fw-semibold" style="background:#009eae;border-radius:8px;">
            <i class="bi bi-funnel me-1"></i>Apply Filters
          </button>
        </form>
      </div>
    </div>

    <!-- PRODUCT GRID -->
    <div class="col-lg-9">
      <div class="d-flex align-items-center mb-3 gap-2 flex-wrap">
        <span class="count-pill"><?= $total ?> product<?= $total!==1?'s':'' ?> found</span>
        <?php if ($category): ?>
          <span style="background:#e0f7fa;color:#007b8a;font-size:.8rem;padding:3px 12px;border-radius:20px;font-weight:700;">
            <?= htmlspecialchars($category) ?>
            <a href="shop.php" class="text-danger ms-1 text-decoration-none">×</a>
          </span>
        <?php endif; ?>
      </div>
      <?php if ($total === 0): ?>
        <div class="text-center py-5 text-muted">
          <i class="bi bi-search" style="font-size:3rem;opacity:.3;"></i>
          <p class="mt-3 fw-semibold">No products found. Try adjusting your filters.</p>
          <a href="shop.php" class="btn btn-outline-secondary btn-sm">Clear All Filters</a>
        </div>
      <?php else: ?>
        <div class="row g-4">
          <?php foreach ($filtered as $p): ?>
          <div class="col-12 col-sm-6 col-xl-4">
            <div class="shop-card">
              <div class="shop-img-wrap">
                <?= stockBadge((int)$p['stock']) ?>
                <img src="<?= htmlspecialchars(resolveProductImageUrl($p['image'] ?? '', $p['name'] ?? '', $p['id'] ?? '')) ?>"
                     alt="<?= htmlspecialchars($p['name']) ?>"
                     class="<?= htmlspecialchars($p['fit'] ?? 'cover') ?>" loading="lazy"
                     onerror="this.onerror=null; this.src='assets/images/logo/logo.png';">
              </div>
              <div class="shop-body">
                <div class="shop-cat"><?= htmlspecialchars($p['category']) ?></div>
                <div class="shop-name"><?= htmlspecialchars($p['name']) ?></div>
                <div class="shop-price">₱<?= number_format($p['price'],2) ?></div>
                <div class="shop-actions">
                  <form action="process/add_to_cart.php" method="POST">
                    <input type="hidden" name="product_id" value="<?= htmlspecialchars($p['id']) ?>">
                    <button type="submit" class="btn-cart" <?= $p['stock']<=0?'disabled':'' ?>>
                      <i class="bi bi-cart-plus me-1"></i>Add to Cart
                    </button>
                  </form>
                  <a href="product_details.php?id=<?= urlencode($p['id']) ?>" class="btn-detail">View Details</a>
                </div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
