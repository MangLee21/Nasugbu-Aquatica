<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db_con.php';
require_once __DIR__ . '/includes/products_data.php';
require_once __DIR__ . '/includes/theme.php';

$current_page = basename(__FILE__);
$current_theme = currentTheme();
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($current_theme) ?>" data-bs-theme="<?= htmlspecialchars($current_theme) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Categories – Nasugbu Aquatica</title>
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
/* ── Page header ───────────────────────────────────────── */
.cat-hero {
    background: linear-gradient(110deg,#0b2447,#087f91);
    color:#fff;padding:32px 0 28px;
}
.cat-hero .breadcrumb-item a{color:rgba(255,255,255,.75);text-decoration:none;}
.cat-hero .breadcrumb-item.active{color:#fff;}

/* ── Category grid ─────────────────────────────────────── */
.cat-section-heading { text-align:center;margin-bottom:40px; }
.cat-section-heading .cat-sub {
    display:block;color:#009eae;font-size:.75rem;font-weight:800;
    letter-spacing:3px;text-transform:uppercase;margin-bottom:8px;
}
.cat-section-heading h2 {
    color:#0b2447;font-size:2rem;font-weight:750;margin:0;
}

/* Card */
.cat-card-link { display:block;text-decoration:none;color:inherit;height:100%; }
.cat-card {
    border-radius:18px;overflow:hidden;background:#fff;
    box-shadow:0 6px 22px rgba(11,36,71,.10);
    transition:transform .3s,box-shadow .3s;height:100%;
}
.cat-card:hover { transform:translateY(-6px);box-shadow:0 14px 32px rgba(11,36,71,.18); }

/* Photo */
.cat-photo {
    width:100%;height:240px;overflow:hidden;background:#d5f1f5;
}
.cat-photo img {
    width:100%;height:100%;object-fit:cover;display:block;
    transition:transform .45s ease;
}
.cat-card:hover .cat-photo img { transform:scale(1.06); }

/* Info bar */
.cat-info {
    display:flex;align-items:center;gap:13px;
    padding:15px 18px;min-height:72px;background:#fff;
}
.cat-icon-box {
    width:42px;height:42px;min-width:42px;border-radius:12px;
    background:#e0f7fa;color:#00a6b7;
    display:flex;align-items:center;justify-content:center;font-size:20px;
}
.cat-info h6 { color:#0b2447;font-size:15px;font-weight:700;margin:0 0 3px; }
.cat-info small { color:#718399;font-size:13px; }

/* View all strip */
.view-all-strip {
    text-align:center;margin-top:48px;
}
.view-all-strip a {
    display:inline-block;padding:12px 32px;
    border:2px solid #009eae;border-radius:50px;
    color:#009eae;font-weight:600;font-size:1rem;text-decoration:none;
    transition:all .25s;
}
.view-all-strip a:hover { background:#009eae;color:#fff; }

@media(max-width:576px){
    .cat-photo{height:180px;}
    .cat-info{padding:11px 12px;gap:9px;}
    .cat-icon-box{width:34px;height:34px;min-width:34px;font-size:16px;}
    .cat-info h6{font-size:13px;}
}
</style>
</head>
<body>

<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<!-- Page Header -->
<div class="cat-hero">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-1">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Categories</li>
      </ol>
    </nav>
    <h1 style="font-size:2rem;font-weight:800;margin-bottom:0;">Categories</h1>
  </div>
</div>

<!-- Category Grid Section -->
<section class="py-5">
  <div class="container">
    <div class="cat-section-heading">
      <span class="cat-sub">BROWSE</span>
      <h2>Shop by Category</h2>
    </div>

    <div class="row g-4">
      <?php foreach ($categories as $cat): ?>
      <div class="col-6 col-md-4">
        <a href="shop.php?category=<?= urlencode($cat['slug']) ?>" class="cat-card-link">
          <div class="cat-card">
            <!-- Real Photo -->
            <div class="cat-photo">
              <img src="<?= htmlspecialchars($cat['image']) ?>"
                   alt="<?= htmlspecialchars($cat['name']) ?>"
                   loading="lazy">
            </div>
            <!-- Info Bar -->
            <div class="cat-info">
              <div class="cat-icon-box">
                <i class="bi <?= htmlspecialchars($cat['icon']) ?>"></i>
              </div>
              <div>
                <h6><?= htmlspecialchars($cat['name']) ?></h6>
                <small><?= htmlspecialchars($cat['count']) ?></small>
              </div>
            </div>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="view-all-strip">
      <a href="shop.php"><i class="bi bi-grid me-2"></i>View All Products</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
