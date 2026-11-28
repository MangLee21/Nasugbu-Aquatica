<?php
// Siguraduhing may session_start() sa pinakataas ng main page kung gagamit ng dynamic cart count o user login status
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>

<header class="na-header">
  <div class="na-header-container">
    
    <!-- Left: Real Image Logo + Brand Name -->
    <a href="/NasugbuAquatica/index.php" class="na-brand">
      <img 
        src="/NasugbuAquatica/assets/images/logo/logo.png" 
        alt="Nasugbu Aquatica Logo" 
        class="na-logo-img"
      >
      <span class="na-brand-text">Nasugbu Aquatica</span>
    </a>

    <!-- Center: Navigation Links -->
    <nav class="na-nav">
      <a href="/NasugbuAquatica/index.php" class="na-nav-link">Home</a>
      <a href="/NasugbuAquatica/products.php" class="na-nav-link">Products</a>
      <a href="/NasugbuAquatica/monitoring.php" class="na-nav-link">Aquarium Monitoring</a>
      <a href="/NasugbuAquatica/orders.php" class="na-nav-link">Orders</a>
    </nav>

    <!-- Right: Cart & Auth Buttons -->
    <div class="na-actions">
      <a href="/NasugbuAquatica/cart.php" class="na-cart-btn">
        <i class="bi bi-cart3"></i>
        <span>Cart</span>
        <span class="na-cart-badge"><?php echo $cart_count; ?></span>
      </a>

      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="/NasugbuAquatica/profile.php" class="na-btn-outline">Account</a>
        <a href="/NasugbuAquatica/logout.php" class="na-btn-solid">Logout</a>
      <?php else: ?>
        <a href="/NasugbuAquatica/login.php" class="na-btn-outline">Login</a>
        <a href="/NasugbuAquatica/register.php" class="na-btn-solid">Register</a>
      <?php endif; ?>
    </div>

  </div>
</header>