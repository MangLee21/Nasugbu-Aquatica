<?php
/**
 * Shared Navbar Include
 * Requires: $current_page (basename of current file), session already started
 */
require_once __DIR__ . '/theme.php';
$current_page = $current_page ?? basename($_SERVER['PHP_SELF'] ?? '');
$is_home = ($current_page === 'index.php');
$toast = $_SESSION['toast'] ?? null;
unset($_SESSION['toast']);
$current_theme = currentTheme();
?>
<link rel="stylesheet" href="assets/css/theme.css">
<script>
(function() {
    try {
        var t = localStorage.getItem('nasugbu_theme') || (document.cookie.match(/(?:^|;\s*)nasugbu_theme=([^;]+)/) || [])[1] || '<?= $current_theme ?>';
        if (t === 'dark' || t === 'light') {
            document.documentElement.setAttribute('data-theme', t);
            document.documentElement.setAttribute('data-bs-theme', t);
        }
    } catch(e) {}
})();
</script>

<!-- ===== HEADER / NAVBAR ===== -->
<header class="aquatica-header sticky-top">
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <!-- Brand -->
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= $is_home ? '#home' : 'index.php' ?>">
                <div class="logo-wrapper">
                    <img src="assets/images/logo/logo.png" alt="Nasugbu Aquatica Logo" class="brand-logo"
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
                    <?php if ($is_home): ?>
                        <li class="nav-item">
                            <a class="nav-link nav-animated active" href="#home">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-animated" href="#products">Shop</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-animated" href="#categories">Categories</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-animated" href="#about">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-animated" href="#contact">Contact</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link nav-animated" href="index.php#home">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-animated <?= ($current_page=='shop.php')?'active':'' ?>" href="shop.php">Shop</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link nav-animated dropdown-toggle <?= ($current_page=='categories.php')?'active':'' ?>"
                               href="categories.php" role="button" data-bs-toggle="dropdown" aria-expanded="false">Categories</a>
                            <ul class="dropdown-menu dropdown-menu-aqua">
                                <li><a class="dropdown-item" href="shop.php?category=Fish"><i class="bi bi-water me-2 text-aqua"></i>Fish</a></li>
                                <li><a class="dropdown-item" href="shop.php?category=Aquarium+Plants"><i class="bi bi-flower1 me-2 text-aqua"></i>Aquarium Plants</a></li>
                                <li><a class="dropdown-item" href="shop.php?category=Fish+Food"><i class="bi bi-basket2 me-2 text-aqua"></i>Fish Food</a></li>
                                <li><a class="dropdown-item" href="shop.php?category=Aquarium+Equipment"><i class="bi bi-gear-wide-connected me-2 text-aqua"></i>Aquarium Equipment</a></li>
                                <li><a class="dropdown-item" href="shop.php?category=Decorations"><i class="bi bi-gem me-2 text-aqua"></i>Decorations</a></li>
                                <li><a class="dropdown-item" href="shop.php?category=Water+Care"><i class="bi bi-droplet-half me-2 text-aqua"></i>Water Care</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item fw-semibold" href="categories.php"><i class="bi bi-grid me-2 text-aqua"></i>All Categories</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-animated <?= ($current_page=='about.php')?'active':'' ?>" href="index.php#about">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-animated <?= ($current_page=='contact.php')?'active':'' ?>" href="index.php#contact">Contact</a>
                        </li>
                    <?php endif; ?>
                </ul>
                <div class="d-flex align-items-center gap-3 nav-icons">
                    <!-- Dynamic Theme Toggle (Sun / Moon Switcher) -->
                    <button type="button" class="icon-btn theme-toggle-btn <?= $current_theme === 'dark' ? 'is-dark' : 'is-light' ?>" id="themeToggleBtn" onclick="toggleTheme()"
                            aria-label="<?= $current_theme === 'dark' ? 'Dark Mode active — Click to switch to Light Mode' : 'Light Mode active — Click to switch to Dark Mode' ?>"
                            title="<?= $current_theme === 'dark' ? 'Dark Mode active — Click to switch to Light Mode' : 'Light Mode active — Click to switch to Dark Mode' ?>">
                        <i class="theme-toggle-icon bi <?= $current_theme === 'dark' ? 'bi-moon-stars-fill theme-icon-dark' : 'bi-sun-fill theme-icon-light' ?>"></i>
                    </button>
                    <button type="button" class="icon-btn" data-bs-toggle="modal" data-bs-target="#searchModal" title="Search">
                        <i class="bi bi-search"></i>
                    </button>
                    <a href="cart.php" class="icon-btn position-relative" title="Shopping Cart">
                        <i class="bi bi-cart3"></i>
                        <span class="cart-badge" id="cart-count"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span>
                    </a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="profile.php" class="btn-auth-pill"><i class="bi bi-person-circle"></i><span>Account</span></a>
                    <?php else: ?>
                        <a href="../authentication/login.php" class="btn-auth-pill"><i class="bi bi-person"></i><span>Login / Register</span></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>

<!-- Aquatica Floating Toast Notification Style & Container -->
<style id="aquatica-toast-style">
.aquatica-toast-container {
    position: fixed;
    top: 24px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 9999999;
    display: flex;
    flex-direction: column;
    align-items: center;
    pointer-events: none;
    width: 92%;
    max-width: 620px;
}
.aquatica-toast {
    pointer-events: auto;
    width: 100%;
    background: #15803d !important; /* Rich green rectangle box */
    color: #ffffff !important;
    font-family: 'Poppins', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    font-size: 1rem;
    font-weight: 500;
    line-height: 1.4;
    padding: 14px 22px;
    border-radius: 6px !important; /* Crisp rectangle box */
    box-shadow: 0 10px 25px -4px rgba(0, 0, 0, 0.35), 0 4px 8px -2px rgba(0, 0, 0, 0.15);
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    box-sizing: border-box;
    animation: aquaticaToastIn 0.32s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    transition: opacity 0.25s ease, transform 0.25s ease;
}
.aquatica-toast.aquatica-toast-error {
    background: #dc2626 !important;
}
.aquatica-toast-msg {
    color: #ffffff !important;
    font-size: 1.02rem;
    font-weight: 500;
    letter-spacing: 0.15px;
    margin: 0;
    padding: 0;
}
.aquatica-toast-close {
    background: transparent !important;
    border: none !important;
    outline: none !important;
    color: rgba(255, 255, 255, 0.8) !important;
    padding: 4px !important;
    margin: 0 !important;
    cursor: pointer;
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    transition: color 0.2s ease, transform 0.2s ease;
    line-height: 1;
}
.aquatica-toast-close:hover {
    color: #ffffff !important;
    transform: scale(1.15);
}
.aquatica-toast-close svg {
    display: block;
    width: 16px;
    height: 16px;
}
.aquatica-toast.aquatica-toast-hide {
    animation: aquaticaToastOut 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
@keyframes aquaticaToastIn {
    from {
        opacity: 0;
        transform: translateY(-24px) scale(0.98);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}
@keyframes aquaticaToastOut {
    from {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
    to {
        opacity: 0;
        transform: translateY(-20px) scale(0.98);
    }
}
@keyframes badgeBounce {
    0% { transform: scale(1); }
    40% { transform: scale(1.35); }
    100% { transform: scale(1); }
}
.cart-badge.badge-bounce {
    animation: badgeBounce 0.35s ease;
}
</style>

<div id="aquatica-toast-container" class="aquatica-toast-container" aria-live="polite" aria-atomic="true">
    <?php if ($toast && !empty($toast['message'])): ?>
        <div class="aquatica-toast aquatica-toast-<?= htmlspecialchars($toast['type'] ?? 'success') ?>" id="aquaticaToast" role="alert">
            <span class="aquatica-toast-msg"><?= htmlspecialchars($toast['message']) ?></span>
            <button type="button" class="aquatica-toast-close" onclick="closeAquaticaToast(this)" aria-label="Close">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="3" x2="13" y2="13"></line>
                    <line x1="13" y1="3" x2="3" y2="13"></line>
                </svg>
            </button>
        </div>
    <?php endif; ?>
</div>

<!-- Search Modal -->
<div class="modal fade" id="searchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content aquatica-modal">
            <div class="modal-body p-4">
                <form action="shop.php" method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control search-input"
                           placeholder="Search fish, corals, aquarium supplies..." required>
                    <button type="submit" class="btn btn-aqua px-4"><i class="bi bi-search"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Smooth scrolling for hash links on the same page
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            var targetId = this.getAttribute('href');
            if (!targetId || targetId === '#') return;
            var targetEl = document.querySelector(targetId);
            if (targetEl) {
                e.preventDefault();
                var headerOffset = 75;
                var elPosition = targetEl.getBoundingClientRect().top;
                var offsetPos = elPosition + window.pageYOffset - headerOffset;
                window.scrollTo({
                    top: offsetPos,
                    behavior: 'smooth'
                });
                if (history.pushState) {
                    history.pushState(null, null, targetId);
                }
                document.querySelectorAll('.navbar-nav .nav-link').forEach(function(l) {
                    l.classList.remove('active');
                });
                this.classList.add('active');
                var navCollapse = document.getElementById('aquaticaNavbar');
                if (navCollapse && navCollapse.classList.contains('show') && typeof bootstrap !== 'undefined') {
                    var bsCollapse = bootstrap.Collapse.getInstance(navCollapse);
                    if (bsCollapse) bsCollapse.hide();
                }
            }
        });
    });

    <?php if ($is_home): ?>
    // ScrollSpy to highlight nav link on scroll
    var navLinks = document.querySelectorAll('.navbar-nav a[href^="#"]');
    var sections = [];
    navLinks.forEach(function (link) {
        var id = link.getAttribute('href');
        var el = document.querySelector(id);
        if (el) sections.push({ el: el, link: link });
    });

    window.addEventListener('scroll', function () {
        var scrollPos = window.pageYOffset + 120;
        var currentSection = null;
        sections.forEach(function (sec) {
            if (sec.el.offsetTop <= scrollPos) {
                currentSection = sec;
            }
        });
        if (currentSection) {
            navLinks.forEach(function (link) { link.classList.remove('active'); });
            currentSection.link.classList.add('active');
        }
    }, { passive: true });
    <?php endif; ?>

    // Auto-dismiss PHP-rendered toast
    var phpToast = document.getElementById('aquaticaToast');
    if (phpToast) {
        setTimeout(function () {
            var btn = phpToast.querySelector('.aquatica-toast-close');
            if (btn) closeAquaticaToast(btn);
        }, 4000);
    }

    // Intercept Add to Cart forms for seamless AJAX updates
    document.querySelectorAll('form[action*="add_to_cart.php"]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var formData = new FormData(form);
            var actionUrl = form.getAttribute('action');

            fetch(actionUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(function (res) {
                if (!res.ok) throw new Error('Network response error');
                return res.json();
            })
            .then(function (data) {
                if (data && data.redirect) {
                    showAquaticaToast(data.message || 'Please log in first', 'error');
                    setTimeout(function () {
                        window.location.href = data.redirect;
                    }, 1200);
                    return;
                }
                if (data && data.success) {
                    showAquaticaToast(data.message, 'success');
                    var badge = document.getElementById('cart-count');
                    if (badge && typeof data.cart_count !== 'undefined') {
                        badge.textContent = data.cart_count;
                        badge.classList.remove('badge-bounce');
                        void badge.offsetWidth;
                        badge.classList.add('badge-bounce');
                    }
                } else if (data && data.message) {
                    showAquaticaToast(data.message, 'error');
                }
            })
            .catch(function () {
                form.submit();
            });
        });
    });
});

function showAquaticaToast(message, type) {
    type = type || 'success';
    var container = document.getElementById('aquatica-toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'aquatica-toast-container';
        container.className = 'aquatica-toast-container';
        container.setAttribute('aria-live', 'polite');
        container.setAttribute('aria-atomic', 'true');
        document.body.appendChild(container);
    }

    var existing = container.querySelector('.aquatica-toast');
    if (existing) existing.remove();

    var toast = document.createElement('div');
    toast.className = 'aquatica-toast aquatica-toast-' + type;
    toast.setAttribute('role', 'alert');

    var msgSpan = document.createElement('span');
    msgSpan.className = 'aquatica-toast-msg';
    msgSpan.textContent = message;

    var closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'aquatica-toast-close';
    closeBtn.setAttribute('aria-label', 'Close');
    closeBtn.innerHTML = '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="3" x2="13" y2="13"></line><line x1="13" y1="3" x2="3" y2="13"></line></svg>';
    closeBtn.onclick = function () { closeAquaticaToast(this); };

    toast.appendChild(msgSpan);
    toast.appendChild(closeBtn);
    container.appendChild(toast);

    setTimeout(function () {
        if (toast && toast.parentElement) {
            closeAquaticaToast(closeBtn);
        }
    }, 4000);
}

function closeAquaticaToast(btn) {
    var toast = btn.closest('.aquatica-toast');
    if (!toast) return;
    toast.classList.add('aquatica-toast-hide');
    setTimeout(function () {
        if (toast && toast.parentElement) toast.remove();
    }, 280);
}
</script>
<script src="assets/js/theme.js"></script>


