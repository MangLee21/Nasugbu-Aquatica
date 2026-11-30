<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../customer/includes/theme.php';
$current_theme = currentTheme();

if (isset($_SESSION['user_id'])) {
    header("Location: ../customer/index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($current_theme) ?>" data-bs-theme="<?= htmlspecialchars($current_theme) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Nasugbu Aquatica</title>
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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../customer/assets/libs/bootstrap-icons-1.13.1/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../customer/assets/css/theme.css">
    <link rel="stylesheet" href="../assets/css/auth.css">
    <style>
        html, body { height: auto; }
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            align-items: stretch;
            justify-content: flex-start;
            padding: 0;
        }
        .auth-page-main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 20px;
        }
        .aquatica-header {
            background: linear-gradient(135deg, rgba(6,28,48,0.92), rgba(10,48,78,0.92));
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(56,189,248,0.25);
            box-shadow: 0 8px 25px rgba(0,0,0,0.35);
        }
        .brand-logo { width: 42px; height: 42px; border-radius: 50%; object-fit: cover; border: 2px solid #38bdf8; }
        .navbar-brand:hover .brand-logo { transform: rotate(10deg) scale(1.08); box-shadow: 0 0 15px rgba(56,189,248,0.7); }
        .logo-fallback { width: 42px; height: 42px; border-radius: 50%; background: linear-gradient(135deg,#0284c7,#38bdf8); color: #fff; align-items: center; justify-content: center; font-size: 1.3rem; }
        .brand-text { font-weight: 700; font-size: 1.35rem; color: #ffffff; }
        .text-aqua { color: #38bdf8; }
        .nav-animated { position: relative; color: #e2e8f0 !important; font-weight: 500; font-size: 0.95rem; padding: 8px 4px !important; transition: color 0.3s ease; }
        .nav-animated::after { content: ""; position: absolute; left: 0; bottom: 2px; width: 0%; height: 2.5px; background: linear-gradient(90deg,#38bdf8,#00f2fe); border-radius: 2px; transition: width 0.35s ease; }
        .nav-animated:hover, .nav-animated.active { color: #38bdf8 !important; }
        .nav-animated:hover::after, .nav-animated.active::after { width: 100%; }
        .icon-btn { background: rgba(255,255,255,0.08); border: 1px solid rgba(56,189,248,0.25); color: #ffffff; width: 40px; height: 40px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; font-size: 1.1rem; transition: all 0.3s ease; }
        .icon-btn:hover { background: #38bdf8; color: #061c30; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(56,189,248,0.45); }
        .cart-badge { position: absolute; top: -4px; right: -4px; background: #ef4444; color: #fff; font-size: 0.7rem; font-weight: 700; padding: 2px 6px; border-radius: 50px; border: 2px solid #08233b; }
        .btn-auth-pill { display: inline-flex; align-items: center; gap: 8px; background: linear-gradient(135deg,#0284c7,#38bdf8); color: #ffffff; font-weight: 600; font-size: 0.9rem; padding: 8px 18px; border-radius: 50px; text-decoration: none; border: 1px solid rgba(255,255,255,0.2); transition: all 0.3s ease; }
        .btn-auth-pill:hover { color: #ffffff; transform: translateY(-2px); box-shadow: 0 6px 18px rgba(56,189,248,0.5); filter: brightness(1.08); }
        .aquatica-modal { background: #08233b; border: 1px solid rgba(56,189,248,0.3); border-radius: 14px; }
        .search-input { background: rgba(255,255,255,0.08); border: 1px solid rgba(56,189,248,0.3); color: #fff; }
        .search-input:focus { background: rgba(255,255,255,0.12); color: #fff; border-color: #38bdf8; box-shadow: none; }
        .btn-aqua { background: #38bdf8; color: #061c30; font-weight: 600; }
        footer.footer { background: #0b2447; color: white; }
        footer.footer a { color: #b8d3df; text-decoration: none; }
        footer.footer a:hover { color: #16c7c1; }
    </style>
</head>
<body>

<!-- ===== HEADER / NAVBAR ===== -->
<header class="aquatica-header sticky-top">
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="../customer/index.php">
                <div class="logo-wrapper">
                    <img src="../customer/assets/images/logo/logo.png" alt="Nasugbu Aquatica Logo" class="brand-logo"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
                    <span class="logo-fallback" style="display:none;"><i class="bi bi-water"></i></span>
                </div>
                <span class="brand-text">Nasugbu <span class="text-aqua">Aquatica</span></span>
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button"
                    data-bs-toggle="collapse" data-bs-target="#aquaticaNavbar"
                    aria-controls="aquaticaNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="aquaticaNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2">
                    <li class="nav-item"><a class="nav-link nav-animated" href="../customer/index.php#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link nav-animated" href="../customer/shop.php">Shop</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link nav-animated dropdown-toggle" href="../customer/categories.php"
                           role="button" data-bs-toggle="dropdown" aria-expanded="false">Categories</a>
                        <ul class="dropdown-menu dropdown-menu-aqua">
                            <li><a class="dropdown-item" href="../customer/shop.php?category=Fish"><i class="bi bi-water me-2 text-aqua"></i>Fish</a></li>
                            <li><a class="dropdown-item" href="../customer/shop.php?category=Aquarium+Plants"><i class="bi bi-flower1 me-2 text-aqua"></i>Aquarium Plants</a></li>
                            <li><a class="dropdown-item" href="../customer/shop.php?category=Fish+Food"><i class="bi bi-basket2 me-2 text-aqua"></i>Fish Food</a></li>
                            <li><a class="dropdown-item" href="../customer/shop.php?category=Aquarium+Equipment"><i class="bi bi-gear-wide-connected me-2 text-aqua"></i>Aquarium Equipment</a></li>
                            <li><a class="dropdown-item" href="../customer/shop.php?category=Decorations"><i class="bi bi-gem me-2 text-aqua"></i>Decorations</a></li>
                            <li><a class="dropdown-item" href="../customer/shop.php?category=Water+Care"><i class="bi bi-droplet-half me-2 text-aqua"></i>Water Care</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item fw-semibold" href="../customer/categories.php"><i class="bi bi-grid me-2 text-aqua"></i>All Categories</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link nav-animated" href="../customer/index.php#about">About Us</a></li>
                    <li class="nav-item"><a class="nav-link nav-animated" href="../customer/index.php#contact">Contact</a></li>
                </ul>
                <div class="d-flex align-items-center gap-3 nav-icons">
                    <button type="button" class="icon-btn theme-toggle-btn <?= $current_theme === 'dark' ? 'is-dark' : 'is-light' ?>" id="themeToggleBtn" onclick="toggleTheme()"
                            aria-label="<?= $current_theme === 'dark' ? 'Dark Mode active — Click to switch to Light Mode' : 'Light Mode active — Click to switch to Dark Mode' ?>"
                            title="<?= $current_theme === 'dark' ? 'Dark Mode active — Click to switch to Light Mode' : 'Light Mode active — Click to switch to Dark Mode' ?>">
                        <i class="theme-toggle-icon bi <?= $current_theme === 'dark' ? 'bi-moon-stars-fill theme-icon-dark' : 'bi-sun-fill theme-icon-light' ?>"></i>
                    </button>
                    <button type="button" class="icon-btn" data-bs-toggle="modal" data-bs-target="#searchModal" title="Search">
                        <i class="bi bi-search"></i>
                    </button>
                    <a href="../customer/cart.php" class="icon-btn position-relative" title="Shopping Cart">
                        <i class="bi bi-cart3"></i>
                        <span class="cart-badge" id="cart-count"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span>
                    </a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="../customer/profile.php" class="btn-auth-pill"><i class="bi bi-person-circle"></i><span>Account</span></a>
                    <?php else: ?>
                        <a href="login.php" class="btn-auth-pill"><i class="bi bi-person"></i><span>Login / Register</span></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>

<!-- Search Modal -->
<div class="modal fade" id="searchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content aquatica-modal">
            <div class="modal-body p-4">
                <form action="../customer/shop.php" method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control search-input"
                           placeholder="Search fish, corals, aquarium supplies..." required>
                    <button type="submit" class="btn btn-aqua px-4"><i class="bi bi-search"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ===== MAIN REGISTER CONTENT ===== -->
<main class="auth-page-main">
    <div class="auth-box">
        <div class="auth-brand">
            <div class="auth-logo-box">
                <img src="../customer/assets/images/logo/logo.png" alt="Nasugbu Aquatica Logo" class="auth-logo-img">
            </div>
            <h2>Welcome to Nasugbu Aquatica</h2>
            <p>Log in or create an account</p>
        </div>
        <div class="auth-tabs">
            <a href="login.php" class="auth-tab">Login</a>
            <a href="register.php" class="auth-tab active">Register</a>
        </div>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        <form action="process/register_process.php" method="POST">
            <div class="form-group">
                <label for="full_name">Full name</label>
                <input type="text" id="full_name" name="full_name" placeholder="Enter Full Name" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="name@example.com" required>
            </div>
            <div class="form-group">
                <label for="contact_number">Contact number</label>
                <input type="tel" id="contact_number" name="contact_number" placeholder="09XXXXXXXXX" required>
            </div>
            <div class="form-group">
                <label for="address">Address (Optional)</label>
                <input type="text" id="address" name="address" placeholder="e.g. Barangay 4, Nasugbu, Batangas">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Create a password" minlength="6" required>
            </div>
            <button type="submit" name="register_btn" class="btn-submit">Create Account</button>
        </form>
    </div>
</main>

<!-- ===== FOOTER ===== -->
<footer class="footer py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <a class="d-flex align-items-center gap-2 text-white text-decoration-none mb-3" href="../customer/index.php">
                    <img src="../customer/assets/images/logo/logo.png" alt="Nasugbu Aquatica Logo"
                         style="width:42px;height:42px;border-radius:50%;object-fit:cover;border:2px solid #38bdf8;box-shadow:0 0 10px rgba(56,189,248,.5);">
                    <span style="font-weight:700;font-size:1.1rem;">Nasugbu
                        <small class="d-block" style="font-size:.8rem;letter-spacing:.2em;color:#16c7c1;font-weight:800;text-transform:uppercase;">Aquatica</small>
                    </span>
                </a>
                <p class="mt-2 pe-lg-5" style="color:#b8d3df;font-size:.9rem;">Your local aquarium and aquatic supplies store in Nasugbu, Batangas. Healthy fish, quality equipment and friendly advice for every hobbyist.</p>
                <div class="social d-flex gap-3 mt-3">
                    <a href="#" aria-label="Facebook" style="color:#b8d3df;font-size:1.2rem;"><i class="bi bi-facebook"></i></a>
                    <a href="#" aria-label="Instagram" style="color:#b8d3df;font-size:1.2rem;"><i class="bi bi-instagram"></i></a>
                    <a href="#" aria-label="TikTok" style="color:#b8d3df;font-size:1.2rem;"><i class="bi bi-tiktok"></i></a>
                    <a href="#" aria-label="YouTube" style="color:#b8d3df;font-size:1.2rem;"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h6 class="text-white fw-bold mb-3">Quick Links</h6>
                <ul class="list-unstyled" style="color:#b8d3df;">
                    <li class="mb-2"><a href="../customer/index.php#home" style="color:#b8d3df;text-decoration:none;">Home</a></li>
                    <li class="mb-2"><a href="../customer/shop.php" style="color:#b8d3df;text-decoration:none;">Shop</a></li>
                    <li class="mb-2"><a href="../customer/categories.php" style="color:#b8d3df;text-decoration:none;">Categories</a></li>
                    <li class="mb-2"><a href="../customer/index.php#about" style="color:#b8d3df;text-decoration:none;">About Us</a></li>
                    <li class="mb-2"><a href="../customer/index.php#contact" style="color:#b8d3df;text-decoration:none;">Contact</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h6 class="text-white fw-bold mb-3">Shop by Category</h6>
                <ul class="list-unstyled" style="color:#b8d3df;">
                    <li class="mb-2"><a href="../customer/shop.php?category=Fish" style="color:#b8d3df;text-decoration:none;">🐠 Fish</a></li>
                    <li class="mb-2"><a href="../customer/shop.php?category=Aquarium+Plants" style="color:#b8d3df;text-decoration:none;">🌿 Aquarium Plants</a></li>
                    <li class="mb-2"><a href="../customer/shop.php?category=Fish+Food" style="color:#b8d3df;text-decoration:none;">🥣 Fish Food</a></li>
                    <li class="mb-2"><a href="../customer/shop.php?category=Aquarium+Equipment" style="color:#b8d3df;text-decoration:none;">🧰 Aquarium Equipment</a></li>
                    <li class="mb-2"><a href="../customer/shop.php?category=Decorations" style="color:#b8d3df;text-decoration:none;">🪸 Decorations</a></li>
                    <li class="mb-2"><a href="../customer/shop.php?category=Water+Care" style="color:#b8d3df;text-decoration:none;">💧 Water Care</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="text-white fw-bold mb-3">Contact Us</h6>
                <ul class="list-unstyled" style="color:#b8d3df;font-size:.9rem;">
                    <li class="mb-2"><i class="bi bi-geo-alt me-2"></i>J.P. Laurel St., Nasugbu, Batangas</li>
                    <li class="mb-2"><i class="bi bi-telephone me-2"></i>0930 438 4124</li>
                    <li class="mb-2"><i class="bi bi-envelope me-2"></i>johnmarvinlagos@gmail.com</li>
                    <li class="mb-2"><i class="bi bi-clock me-2"></i>Mon-Sat, 8:00 AM - 6:00 PM</li>
                </ul>
            </div>
        </div>
        <hr class="my-4" style="border-color:rgba(255,255,255,.15);">
        <div class="d-flex flex-wrap justify-content-between small" style="color:#b8d3df;">
            <span>&copy; 2026 Nasugbu Aquatica. All rights reserved.</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../customer/assets/js/theme.js"></script>
</body>
</html>
