<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db_con.php';
require_once __DIR__ . '/includes/theme.php';
$current_page = basename(__FILE__);
$current_theme = currentTheme();
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($current_theme) ?>" data-bs-theme="<?= htmlspecialchars($current_theme) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us – Nasugbu Aquatica</title>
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
    .about-hero {
      background: linear-gradient(110deg,#0b2447,#087f91);
      color:#fff;
      padding:32px 0 28px;
    }
    .about-hero .breadcrumb-item a { color:rgba(255,255,255,.75); text-decoration:none; }
    .about-hero .breadcrumb-item.active { color:#fff; }
  </style>
</head>
<body>

<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<!-- Page Header -->
<div class="about-hero">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-1">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">About Us</li>
      </ol>
    </nav>
    <h1 style="font-size:2rem;font-weight:800;margin-bottom:0;">About Us</h1>
  </div>
</div>

<!-- ABOUT SECTION -->
<section class="py-5">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img class="img-fluid rounded-4 shadow-lg"
                    src="https://images.unsplash.com/photo-1546026423-cc4642628d2b?w=900"
                    alt="Aquatic life">
            </div>
            <div class="col-lg-6">
                <span class="text-info fw-bold small text-uppercase">ABOUT OUR STORE</span>
                <h2 class="section-title mt-2 mb-3 fw-bold" style="color: #0b2447;">
                    Welcome to Nasugbu Aquatica
                </h2>
                <p class="text-body-secondary lead fs-6 mb-4">
                    Your premier destination for ornamental fish, premium aquarium products, and aquatic supplies in Nasugbu, Batangas. We aim to make it easier for hobbyists and aquarium enthusiasts to discover the highest quality aquatic life and equipment they need.
                </p>
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-3 p-3 bg-white rounded-3 shadow-sm">
                            <div class="fs-3 text-aqua"><i class="bi bi-water"></i></div>
                            <div>
                                <h6 class="fw-bold mb-0 text-navy">Healthy Fish</h6>
                                <small class="text-muted">Carefully bred & selected</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-3 p-3 bg-white rounded-3 shadow-sm">
                            <div class="fs-3 text-aqua"><i class="bi bi-gear-wide-connected"></i></div>
                            <div>
                                <h6 class="fw-bold mb-0 text-navy">Quality Equipment</h6>
                                <small class="text-muted">Top brand filters & lights</small>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="contact.php" class="btn btn-aqua px-4 py-2 fw-semibold shadow-sm" style="background:#009eae; color:#fff; border-radius:8px;">
                    <i class="bi bi-envelope me-2"></i>Contact Us
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
