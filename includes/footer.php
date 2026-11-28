<!-- ===== Footer ===== -->
<footer class="footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <a class="brand-logo-footer text-white mb-3 d-flex align-items-center gap-2 text-decoration-none" href="index.php">
          <img src="assets/images/logo/logo.png" alt="Nasugbu Aquatica Logo" style="width:42px;height:42px;border-radius:50%;object-fit:cover;border:2px solid #38bdf8;box-shadow:0 0 10px rgba(56,189,248,.5);">
          <span style="font-weight:700;font-size:1.1rem;">Nasugbu<small class="d-block" style="font-size:.8rem;letter-spacing:.2em;color:#16c7c1;font-weight:800;text-transform:uppercase;">Aquatica</small></span>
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
          <?php $is_home_footer = (basename($_SERVER['PHP_SELF'] ?? '') === 'index.php'); ?>
          <li class="mb-2"><a href="<?= $is_home_footer ? '#home' : 'index.php#home' ?>" style="color:#b8d3df;text-decoration:none;">Home</a></li>
          <li class="mb-2"><a href="<?= $is_home_footer ? '#products' : 'shop.php' ?>" style="color:#b8d3df;text-decoration:none;">Shop</a></li>
          <li class="mb-2"><a href="<?= $is_home_footer ? '#categories' : 'categories.php' ?>" style="color:#b8d3df;text-decoration:none;">Categories</a></li>
          <li class="mb-2"><a href="<?= $is_home_footer ? '#about' : 'index.php#about' ?>" style="color:#b8d3df;text-decoration:none;">About Us</a></li>
          <li class="mb-2"><a href="<?= $is_home_footer ? '#contact' : 'index.php#contact' ?>" style="color:#b8d3df;text-decoration:none;">Contact</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-3">
        <h6 class="text-white fw-bold mb-3">Shop by Category</h6>
        <ul class="list-unstyled" style="color:#b8d3df;">
          <li class="mb-2"><a href="shop.php?category=Fish" style="color:#b8d3df;text-decoration:none;">🐠 Fish</a></li>
          <li class="mb-2"><a href="shop.php?category=Aquarium+Plants" style="color:#b8d3df;text-decoration:none;">🌿 Aquarium Plants</a></li>
          <li class="mb-2"><a href="shop.php?category=Fish+Food" style="color:#b8d3df;text-decoration:none;">🥣 Fish Food</a></li>
          <li class="mb-2"><a href="shop.php?category=Aquarium+Equipment" style="color:#b8d3df;text-decoration:none;">🧰 Aquarium Equipment</a></li>
          <li class="mb-2"><a href="shop.php?category=Decorations" style="color:#b8d3df;text-decoration:none;">🪸 Decorations</a></li>
          <li class="mb-2"><a href="shop.php?category=Water+Care" style="color:#b8d3df;text-decoration:none;">💧 Water Care</a></li>
        </ul>
      </div>
      <div class="col-lg-3">
        <h6 class="text-white fw-bold mb-3">Contact Us</h6>
        <ul class="list-unstyled" style="color:#b8d3df;font-size:.9rem;">
          <li class="mb-2"><i class="bi bi-geo-alt me-2"></i>J.P. Laurel St., Nasugbu, Batangas</li>
          <li class="mb-2"><i class="bi bi-telephone me-2"></i>0930 438 4124</li>
          <li class="mb-2"><i class="bi bi-envelope me-2"></i>johnmarvinlagos@gmail.com</li>
          <li class="mb-2"><i class="bi bi-clock me-2"></i>Mon–Sat, 8:00 AM – 6:00 PM</li>
        </ul>
      </div>
    </div>
    <hr class="my-4" style="border-color:rgba(255,255,255,.15);">
    <div class="d-flex flex-wrap justify-content-between small" style="color:#b8d3df;">
      <span>© 2026 Nasugbu Aquatica. All rights reserved.</span>
    </div>
  </div>
</footer>
<script src="assets/js/main.js"></script>
<script src="assets/js/cart.js"></script>

