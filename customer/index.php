<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db_con.php';
require_once __DIR__ . '/includes/theme.php';
require_once __DIR__ . '/includes/products_data.php';

$current_page = basename($_SERVER['PHP_SELF']);
$status_msg = $_SESSION['contact_status'] ?? '';
unset($_SESSION['contact_status']);

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['send_contact'])) {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $subject   = trim($_POST['subject'] ?? '');
    $message   = trim($_POST['message'] ?? '');

    if ($full_name && filter_var($email, FILTER_VALIDATE_EMAIL) && $subject && $message) {
        // Dito mo puwedeng i-insert sa database (hal. messages table) o mag-send ng email
        $_SESSION['contact_status'] = "Salamat, " . htmlspecialchars($full_name) . "! Naipadala na ang iyong mensahe.";
    } else {
        $_SESSION['contact_status'] = "Pakisiguradong tama at kumpleto ang lahat ng detalye.";
    }

    header("Location: " . $_SERVER['PHP_SELF'] . "#contact");
    exit;
}

/* Featured product IDs (sourced from shared $allProducts) */
$featuredIds = ['P001', 'P012', 'P005', 'P018'];
$featuredProducts = array_values(array_filter($allProducts, fn($p) => in_array($p['id'], $featuredIds)));
usort($featuredProducts, fn($a,$b) => array_search($a['id'],$featuredIds) <=> array_search($b['id'],$featuredIds));

$activeTheme = currentTheme();
?>

<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($activeTheme) ?>" data-bs-theme="<?= htmlspecialchars($activeTheme) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nasugbu Aquatica – Aquarium &amp; Aquatic Supplies</title>
  <script>
    /* Immediate theme check before DOM render to prevent any flash of unstyled theme */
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
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/libs/bootstrap5/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/libs/bootstrap-icons-1.13.1/bootstrap-icons.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/aquatica.css">
  <link rel="stylesheet" href="assets/css/theme.css">
</head>
<style>
  :root {
    --aq-navy: #0b2447;
    --aq-teal: #16c7c1;
    --aq-blue: #2196f3;
}

.location-logo {
  background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
  box-shadow: 0 4px 12px rgba(30, 58, 138, 0.35);
  border: 1px solid rgba(255,255,255,0.15);
}

.location-logo .bi-geo-alt-fill {
  font-size: 1.35rem;
  color: #fff;
  filter: drop-shadow(0 1px 2px rgba(0,0,0,0.3));
}

.location-logo .fw-bold {
  font-size: 1.05rem;
  line-height: 1.2;
  color: #fff;
}

.location-logo .fw-light.small {
  font-size: 0.85rem;
  line-height: 1.2;
  color: #e2e8f0;
}

/* ===== NASUGBU AQUATICA HEADER & NAVBAR ===== */
.aquatica-header {
    background: linear-gradient(135deg, rgba(6, 28, 48, 0.92), rgba(10, 48, 78, 0.92));
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(56, 189, 248, 0.25);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.35);
    transition: all 0.3s ease;
}

/* Brand Logo & Text */
.brand-logo {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #38bdf8;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}

.navbar-brand:hover .brand-logo {
    transform: rotate(10deg) scale(1.08);
    box-shadow: 0 0 15px rgba(56, 189, 248, 0.7);
}

.logo-fallback {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0284c7, #38bdf8);
    color: #fff;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
}

.brand-text {
    font-weight: 700;
    font-size: 1.35rem;
    letter-spacing: 0.5px;
    color: #ffffff;
}

.text-aqua {
    color: #38bdf8;
}

/* Animated Navbar Links */
.nav-animated {
    position: relative;
    color: #e2e8f0 !important;
    font-weight: 500;
    font-size: 0.95rem;
    padding: 8px 4px !important;
    transition: color 0.3s ease, transform 0.2s ease;
}

.nav-animated::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 2px;
    width: 0%;
    height: 2.5px;
    background: linear-gradient(90deg, #38bdf8, #00f2fe);
    border-radius: 2px;
    transition: width 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
}

.nav-animated:hover,
.nav-animated.active {
    color: #38bdf8 !important;
    transform: translateY(-1px);
}

.nav-animated:hover::after,
.nav-animated.active::after {
    width: 100%;
}

/* Right Action Icons (Search & Cart) */
.icon-btn {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(56, 189, 248, 0.25);
    color: #ffffff;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    font-size: 1.1rem;
    transition: all 0.3s ease;
}

.icon-btn:hover {
    background: #38bdf8;
    color: #061c30;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(56, 189, 248, 0.45);
}

/* Cart Counter Badge */
.cart-badge {
    position: absolute;
    top: -4px;
    right: -4px;
    background: #ef4444;
    color: #fff;
    font-size: 0.7rem;
    font-weight: 700;
    padding: 2px 6px;
    border-radius: 50px;
    border: 2px solid #08233b;
}

/* Login / Register Pill Button */
.btn-auth-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #0284c7, #38bdf8);
    color: #ffffff;
    font-weight: 600;
    font-size: 0.9rem;
    padding: 8px 18px;
    border-radius: 50px;
    text-decoration: none;
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
}

.btn-auth-pill:hover {
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(56, 189, 248, 0.5);
    filter: brightness(1.08);
}

/* Search Modal Styling */
.aquatica-modal {
    background: #08233b;
    border: 1px solid rgba(56, 189, 248, 0.3);
    border-radius: 14px;
}

.search-input {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(56, 189, 248, 0.3);
    color: #fff;
}

.search-input:focus {
    background: rgba(255, 255, 255, 0.12);
    color: #fff;
    border-color: #38bdf8;
    box-shadow: none;
}

.btn-aqua {
    background: #38bdf8;
    color: #061c30;
    font-weight: 600;
}

  .brand-logo-footer {
    display: inline-flex;
    align-items: center;
    gap: .6rem;
    font-weight: 700;
    color: var(--aq-navy);
    font-size: 1.15rem;
    line-height: 1.1;
    text-decoration: none; 
}

.brand-logo-footer:hover {
    color: var(--aq-navy); 
}

.brand-logo-footer small {
    display: block;
    font-size: .85rem;
    letter-spacing: .22em;
    color: var(--aq-teal);
    font-weight: 800;
    text-transform: uppercase;
}

.brand-mark {
    width: 42px;
    height: 42px;
    border-radius: 13px;
    display: grid;
    place-items: center;
    color: #fff;
    font-size: 1.35rem;
    background: linear-gradient(
        135deg,
        var(--aq-teal),
        var(--aq-blue)
    );
    box-shadow: 0 6px 14px rgba(14, 154, 167, .35);
    flex-shrink: 0; 
}

.hero {
    background: linear-gradient(110deg, #0b2447, #087f91);
    color: white;
    overflow: hidden;
        }

.hero h1 {
    font-size: clamp(2.2rem, 5vw, 3.8rem);
    font-weight: 800;
}
        .hero {
    background:
        linear-gradient(rgba(11, 36, 71, 0.65), rgba(8, 127, 145, 0.65)),
        url('https://images.unsplash.com/photo-1535591273668-578e31182c4f?w=1600') center/cover no-repeat;
    color: white;
}
        .hero-image {
            width: 150%;
            height: 360px;
            object-fit: cover;
            border-radius: 25px;
        }

.category-section {
    background: #f1fbfc;
    padding: 55px 0 !important;
}

.category-subtitle {
    display: block;
    color: #009eae;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 3px;
    margin-bottom: 8px;
}

.category-heading {
    color: #0b2447;
    font-size: 32px;
    font-weight: 750;
    margin-bottom: 38px;
}

/* CATEGORY LINK */

.category-link {
    display: block;
    text-decoration: none;
    color: inherit;
    height: 100%;
}

/* CATEGORY CARD */

.category-card {
    height: 100%;
    background: #ffffff;
    border: none;
    border-radius: 17px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(11, 36, 71, 0.08);
    transition: all 0.3s ease;
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(11, 36, 71, 0.14);
}

/* CATEGORY IMAGE */

.category-image {
    width: 100%;
    height: 290px;
    overflow: hidden;
    background: #d5f1f5;
}

.category-image img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.category-card:hover .category-image img {
    transform: scale(1.05);
}

/* CATEGORY INFORMATION */

.category-info {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 17px;
    min-height: 70px;
    background: #ffffff;
}

/* CATEGORY ICON BOX */

.category-icon-box {
    width: 40px;
    height: 40px;
    min-width: 40px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #e0f7fa;
    color: #00a6b7;
    border-radius: 12px;
    font-size: 19px;
}

/* CATEGORY TEXT */

.category-text h6 {
    color: #0b2447;
    font-size: 15px;
    font-weight: 700;
    margin: 0 0 3px;
}

.category-text small {
    color: #718399;
    font-size: 13px;
}

/* RESPONSIVE DESIGN */

@media (max-width: 576px) {

    .category-heading {
        font-size: 25px;
    }

    .category-image {
        height: 160px;
    }

    .category-info {
        padding: 11px 9px;
        gap: 8px;
    }

    .category-icon-box {
        width: 32px;
        height: 32px;
        min-width: 32px;
        font-size: 15px;
    }

    .category-text h6 {
        font-size: 12px;
    }

    .category-text small {
        font-size: 11px;
    }

}



/* =====================================
   FEATURED PRODUCTS SECTION
===================================== */

.featured-section {
    background: #f3fafb;
    padding: 60px 0 50px;
}

.featured-heading {
    margin-bottom: 52px;
}

.featured-subtitle {
    display: block;
    color: #009eae;
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 3px;
    margin-bottom: 10px;
}

.featured-heading h2 {
    color: #102b4c;
    font-size: 42px;
    font-weight: 750;
}

/* PRODUCT CARD */

.featured-card {
    height: 100%;
    display: flex;
    flex-direction: column;
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(20,55,80,.08);
    transition: .3s ease;
}

.featured-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(20,55,80,.14);
}

/* REAL PRODUCT PHOTO */

.featured-image {
    position: relative;
    height: 285px;
    width: 100%;
    overflow: hidden;
    background: #c6eaf4;
}

.featured-image img.product-photo {
    width: 100%;
    height: 100%;
    display: block;
}

.featured-image img.cover {
    object-fit: cover;
}

.featured-image img.contain {
    object-fit: contain;
    padding: 10px;
    background: #fff;
}

/* STOCK BADGE */

.stock-badge {
    position: absolute;
    z-index: 2;
    top: 17px;
    left: 16px;
    padding: 5px 13px;
    border-radius: 30px;
    background: #d9f8eb;
    color: #087b5b;
    font-size: 14px;
    font-weight: 600;
}

.stock-badge.out-stock {
    background: #ffe2e2;
    color: #c0392b;
}

.stock-badge.low-stock {
    background: #fef3c7;
    color: #b45309;
}

/* PRODUCT INFORMATION BOX */

.featured-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    padding: 20px;
    background: #fff;
}

.product-category {
    color: #009eae;
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    margin-bottom: 8px;
}

.featured-info h5 {
    color: #102b4c;
    font-size: 19px;
    font-weight: 700;
    margin-bottom: 14px;
    min-height: 28px;
}

.product-price {
    color: #13568a;
    font-size: 23px;
    font-weight: 800;
    margin-bottom: 22px;
}

/* ADD TO CART */

.featured-info form {
    margin-top: auto;
}

.btn-add-cart {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 12px;
    background: linear-gradient(110deg, #0da5b0, #15588f);
    color: #fff;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 5px 14px rgba(0,150,170,.18);
}

.btn-add-cart:hover {
    background: linear-gradient(110deg, #078c9a, #104879);
}

.btn-add-cart:disabled {
    background: #9baeb8;
    cursor: not-allowed;
}

/* VIEW DETAILS */

.btn-view-details {
    display: block;
    width: 100%;
    text-align: center;
    text-decoration: none;
    border: 1px solid #00a6b7;
    border-radius: 12px;
    padding: 9px;
    margin-top: 10px;
    color: #009eae;
    font-size: 16px;
    font-weight: 600;
}

.btn-view-details:hover {
    background: #00a6b7;
    color: #fff;
}

/* VIEW ALL */

.btn-view-all {
    display: inline-block;
    padding: 13px 24px;
    border: 1px solid #00a6b7;
    border-radius: 16px;
    color: #009eae;
    text-decoration: none;
    font-size: 19px;
    font-weight: 600;
}

.btn-view-all:hover {
    background: #00a6b7;
    color: white;
}

/* RESPONSIVE */

@media (max-width: 768px) {
    .featured-heading h2 {
        font-size: 30px;
    }

    .featured-image {
        height: 200px;
    }

    .featured-info {
        padding: 14px;
    }

    .featured-info h5 {
        font-size: 15px;
    }

    .product-price {
        font-size: 19px;
    }
}

@media (max-width: 576px) {
    .featured-image {
        height: 200px;
    }

    .featured-info {
        padding: 11px;
    }

    .featured-info h5 {
        font-size: 13px;
        min-height: 38px;
    }

    .product-category {
        font-size: 10px;
    }

    .product-price {
        font-size: 17px;
    }
}

        footer {
            background: #0b2447;
            color: white;
        }

        footer a {
            color: #b8d3df;
            text-decoration: none;
        }

        footer a:hover {
            color: var(--aq-teal);
        }


</style>
<body>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

      <section class="hero" id="home">
          <div class="container py-5">
              <div class="row">
            <div class="col-lg-7">
              <span class="location-logo d-inline-flex align-items-center gap-3 px-3 py-2 rounded-pill text-white">
                <i class="bi bi-geo-alt-fill"></i>
                    <span class="d-flex flex-column">
                <span class="fw-bold">Nasugbu, Batangas</span>
                 <span class="fw-light small opacity-90">Your local aquarium store</span>
                </span>
            </span>
              <h1 class="mb-4">Everything Your Aquarium Needs</h1>
              <p class="lead mb-4">Nasugbu Aquatica brings you healthy fish, lush aquarium plants, quality food, reliable equipment and water care essentials, all in one friendly local shop.</p>
              <div class="d-flex flex-wrap gap-3 mb-5">
                <a class="btn btn-aqua btn-lg px-4" href="shop.php">Shop Now <i class="bi bi-arrow-right ms-2"></i></a>
                <a class="btn btn-lg btn-outline-light px-4" href="categories.php">Explore Products</a>
              </div>
            </div>
          </div>
        </div>
</section>
<section class="category-section py-5" id="categories">

    <div class="container">

        <!-- Section Heading -->
        <div class="text-center mb-4">
            <span class="category-subtitle">BROWSE</span>

            <h2 class="category-heading">
                Shop by Category
            </h2>
        </div>

        <!-- Category Cards -->
        <div class="row g-4">

            <?php foreach ($categories as $category): ?>

                <div class="col-6 col-md-4">

                    <a href="shop.php?category=<?= urlencode($category['slug'] ?? $category['name']) ?>"
                       class="category-link">

                        <div class="category-card">

                            <!-- Real Category Picture -->
                            <div class="category-image">

                                <img
                                    src="<?= htmlspecialchars($category['image']) ?>"
                                    alt="<?= htmlspecialchars($category['name']) ?>"
                                    loading="lazy"
                                >

                            </div>

                            <!-- Category Details -->
                            <div class="category-info">

                                <div class="category-icon-box">
                                    <i class="bi <?= htmlspecialchars($category['icon']) ?>"></i>
                                </div>

                                <div class="category-text">

                                    <h6>
                                        <?= htmlspecialchars($category['name']) ?>
                                    </h6>

                                    <small>
                                        <?= htmlspecialchars($category['count']) ?>
                                    </small>

                                </div>

                            </div>

                        </div>

                    </a>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>
<section class="featured-section py-5" id="products">

    <div class="container">

        <!-- Heading -->
        <div class="text-center featured-heading">
            <span class="featured-subtitle">BEST PICKS</span>
            <h2>Featured Products</h2>
        </div>

        <!-- Product Grid -->
        <div class="row g-4">

            <?php foreach ($featuredProducts as $product): ?>

                <div class="col-12 col-sm-6 col-lg-3">

                    <div class="featured-card">

                        <!-- Product Image Box -->
                        <div class="featured-image">

                            <?php if ($product['stock'] <= 0): ?>
                                <span class="stock-badge out-stock">
                                    Out of Stock
                                </span>
                            <?php elseif ($product['stock'] <= 5): ?>
                                <span class="stock-badge low-stock">
                                    Low Stock (<?= (int)$product['stock'] ?>)
                                </span>
                            <?php else: ?>
                                <span class="stock-badge">
                                    In Stock
                                </span>
                            <?php endif; ?>

                            <img
                                src="<?= htmlspecialchars(resolveProductImageUrl($product['image'] ?? '', $product['name'] ?? '', $product['id'] ?? '')) ?>"
                                alt="<?= htmlspecialchars($product['name']) ?>"
                                class="product-photo <?= htmlspecialchars($product['fit'] ?? 'cover') ?>"
                                loading="lazy"
                                onerror="this.onerror=null; this.src='assets/images/logo/logo.png';"
                            >

                        </div>

                        <!-- Product Details Box -->
                        <div class="featured-info">

                            <span class="product-category">
                                <?= htmlspecialchars($product['category']) ?>
                            </span>

                            <h5>
                                <?= htmlspecialchars($product['name']) ?>
                            </h5>

                            <div class="product-price">
                                ₱<?= number_format($product['price'], 2) ?>
                            </div>

                            <!-- Add to Cart -->
                            <form action="process/add_to_cart.php" method="POST">

                                <input
                                    type="hidden"
                                    name="product_id"
                                    value="<?= htmlspecialchars($product['id']) ?>"
                                >

                                <button
                                    type="submit"
                                    class="btn-add-cart"
                                    <?= $product['stock'] <= 0 ? 'disabled' : '' ?>
                                >
                                    <i class="bi bi-cart-plus"></i>
                                    Add to Cart
                                </button>

                            </form>

                            <!-- View Details -->
                            <a
                                href="product_details.php?id=<?= urlencode($product['id']) ?>"
                                class="btn-view-details"
                            >
                                View Details
                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <!-- View All Products -->
        <div class="text-center mt-4">

            <a href="shop.php" class="btn-view-all">
                View all products
            </a>

        </div>

    </div>

</section>

<!-- ABOUT -->
<section class="py-5 bg-body-tertiary" id="about">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <img class="img-fluid rounded-4 shadow"
                    src="https://images.unsplash.com/photo-1546026423-cc4642628d2b?w=900"
                    alt="Aquatic life">
            </div>

            <div class="col-lg-6">
                <span class="text-info fw-semibold small">ABOUT OUR STORE</span>
                <h2 class="section-title mt-2 mb-3">
                    Welcome to Nasugbu Aquatica
                </h2>
                <p class="text-body-secondary">
                    Your destination for ornamental fish, aquarium products,
                    and aquatic supplies. We aim to make it easier for aquarium
                    enthusiasts to discover the products they need.
                </p>
                <a href="#contact" class="btn btn-aqua px-4 mt-2">
                    Contact Us
                </a>
            </div>

        </div>
    </div>
</section>

<!-- Contact Us Section -->
<section id="contact" class="py-5" style="background-color: #f4f7f9;">
    <div class="container py-4">
        
        <!-- Section Header -->
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-2" style="color: #0d2137; font-size: 2rem;">Contact Us</h2>
            <p class="text-muted mx-auto" style="max-width: 550px; font-size: 0.95rem;">
                Have questions about our products, orders, or aquarium care? Reach out to us!
            </p>
        </div>

        <?php if (!empty($status_msg)): ?>
            <div class="alert alert-info alert-dismissible fade show mx-auto mb-4" style="max-width: 960px;" role="alert">
                <?= htmlspecialchars($status_msg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Main Contact Card -->
        <div class="row g-0 shadow-sm rounded-3 overflow-hidden mx-auto" style="max-width: 960px;">
            
            <!-- Left Column: Get In Touch (Dark Navy Panel) -->
            <div class="col-lg-5 text-white p-4 p-md-5 d-flex flex-column justify-content-between" style="background-color: #0b2239;">
                <div>
                    <h4 class="fw-bold mb-4">Get In Touch</h4>

                    <!-- Address -->
                    <div class="d-flex align-items-start mb-4">
                        <div class="me-3 mt-1" style="color: #17a2b8;">
                            <i class="bi bi-geo-alt-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="font-size: 0.9rem;">Address</h6>
                            <p class="mb-0 text-white-50" style="font-size: 0.85rem; line-height: 1.5;">
                                J.P. Laurel St., Brgy. 1, Nasugbu,<br>
                                Batangas
                            </p>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="d-flex align-items-start mb-4">
                        <div class="me-3 mt-1" style="color: #17a2b8;">
                            <i class="bi bi-telephone-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="font-size: 0.9rem;">Phone</h6>
                            <p class="mb-0 text-white-50" style="font-size: 0.85rem; line-height: 1.5;">
                                0930 438 4124<br>
                            </p>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="d-flex align-items-start mb-4">
                        <div class="me-3 mt-1" style="color: #17a2b8;">
                            <i class="bi bi-envelope-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="font-size: 0.9rem;">Email</h6>
                            <p class="mb-0 text-white-50" style="font-size: 0.85rem; line-height: 1.5;">
                                johnmarvinlagos@gmail.com<br>
                            </p>
                        </div>
                    </div>

                    <!-- Store Hours -->
                    <div class="d-flex align-items-start">
                        <div class="me-3 mt-1" style="color: #17a2b8;">
                            <i class="bi bi-clock-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="font-size: 0.9rem;">Store Hours</h6>
                            <p class="mb-0 text-white-50" style="font-size: 0.85rem; line-height: 1.5;">
                                Monday - Saturday: 8:00 AM - 6:00 PM<br>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Send Us a Message (White Form Panel) -->
            <div class="col-lg-7 bg-white p-4 p-md-5">
                <h4 class="fw-bold mb-4" style="color: #0d2137;">Send Us a Message</h4>

                <form action="" method="POST" id="contactForm">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="full_name" class="form-label fw-semibold" style="font-size: 0.85rem; color: #334155;">Full Name</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" placeholder="Your name" required style="font-size: 0.9rem; padding: 0.6rem 0.85rem; border-color: #dce3ea;">
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold" style="font-size: 0.85rem; color: #334155;">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="your@email.com" required style="font-size: 0.9rem; padding: 0.6rem 0.85rem; border-color: #dce3ea;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="subject" class="form-label fw-semibold" style="font-size: 0.85rem; color: #334155;">Subject</label>
                        <input type="text" class="form-control" id="subject" name="subject" placeholder="How can we help?" required style="font-size: 0.9rem; padding: 0.6rem 0.85rem; border-color: #dce3ea;">
                    </div>

                    <div class="mb-4">
                        <label for="message" class="form-label fw-semibold" style="font-size: 0.85rem; color: #334155;">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="4" placeholder="Write your message here..." required style="font-size: 0.9rem; padding: 0.6rem 0.85rem; border-color: #dce3ea;"></textarea>
                    </div>

                    <button type="submit" name="send_contact" class="btn text-white fw-semibold px-4 py-2" style="background-color: #0077b6; border-radius: 6px; font-size: 0.9rem;">
                        <i class="bi bi-send-fill me-2"></i>Send Message
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>

<!-- Floating Theme Switcher Widget (Homepage) -->
<div class="aquatica-theme-switcher <?= $activeTheme === 'dark' ? 'is-dark' : 'is-light' ?>" id="aquaticaThemeSwitcher">
    <button type="button" class="theme-floating-btn <?= $activeTheme === 'dark' ? 'is-dark' : 'is-light' ?>" onclick="toggleTheme()"
            aria-label="<?= $activeTheme === 'dark' ? 'Dark Mode active — Click to switch to Light Mode' : 'Light Mode active — Click to switch to Dark Mode' ?>"
            title="<?= $activeTheme === 'dark' ? 'Dark Mode active — Click to switch to Light Mode' : 'Light Mode active — Click to switch to Dark Mode' ?>">
        <span class="theme-icon-circle">
            <i class="theme-toggle-icon bi <?= $activeTheme === 'dark' ? 'bi-moon-stars-fill theme-icon-dark' : 'bi-sun-fill theme-icon-light' ?>"></i>
        </span>
        <span class="theme-label-text d-none d-sm-inline ms-1"><?= $activeTheme === 'dark' ? 'Dark Mode' : 'Light Mode' ?></span>
    </button>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/theme.js"></script>
</body>
</html>