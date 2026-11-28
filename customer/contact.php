<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db_con.php';
require_once __DIR__ . '/includes/theme.php';

$current_page = basename(__FILE__);
$status_msg = $_SESSION['contact_status'] ?? '';
$status_type = $_SESSION['contact_type'] ?? 'success';
unset($_SESSION['contact_status'], $_SESSION['contact_type']);

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['send_contact'])) {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $subject   = trim($_POST['subject'] ?? '');
    $message   = trim($_POST['message'] ?? '');

    if ($full_name && filter_var($email, FILTER_VALIDATE_EMAIL) && $subject && $message) {
        $_SESSION['contact_status'] = "Thank you, " . htmlspecialchars($full_name) . "! Your message has been sent successfully.";
        $_SESSION['contact_type']   = "success";
    } else {
        $_SESSION['contact_status'] = "Please fill in all fields with valid information.";
        $_SESSION['contact_type']   = "danger";
    }

    header("Location: contact.php");
    exit;
}
$current_theme = currentTheme();
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($current_theme) ?>" data-bs-theme="<?= htmlspecialchars($current_theme) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us – Nasugbu Aquatica</title>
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
    .contact-hero {
      background: linear-gradient(110deg,#0b2447,#087f91);
      color:#fff;
      padding:32px 0 28px;
    }
    .contact-hero .breadcrumb-item a { color:rgba(255,255,255,.75); text-decoration:none; }
    .contact-hero .breadcrumb-item.active { color:#fff; }
    .contact-card {
      background: #ffffff;
      border-radius: 18px;
      box-shadow: 0 6px 24px rgba(11,36,71,.08);
      padding: 36px 32px;
      transition: background-color 0.25s, border-color 0.25s;
    }
    .contact-info-icon {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      background: rgba(14, 165, 233, 0.12);
      color: #0284c7;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.35rem;
      flex-shrink: 0;
    }
  </style>
</head>
<body>

<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<!-- Page Header -->
<div class="contact-hero">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-1">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Contact Us</li>
      </ol>
    </nav>
    <h1 style="font-size:2rem;font-weight:800;margin-bottom:0;">Contact Us</h1>
  </div>
</div>

<div class="container py-5">
  <?php if ($status_msg): ?>
    <div class="alert alert-<?= $status_type === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show rounded-3 mb-4 shadow-sm" role="alert">
      <i class="bi <?= $status_type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' ?> me-2"></i>
      <?= htmlspecialchars($status_msg) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <div class="row g-4">
    <!-- Contact Info Column -->
    <div class="col-lg-5">
      <div class="contact-card h-100">
        <span class="text-uppercase fw-bold small text-info">Get in Touch</span>
        <h3 class="fw-bold mt-2 mb-4" style="color:#0b2447;">We'd Love to Hear From You</h3>
        <p class="text-muted mb-4">Have questions about our fish breeds, aquarium equipment, or custom tank setup? Visit our physical store or send us a message anytime!</p>

        <div class="d-flex flex-column gap-4">
          <div class="d-flex align-items-start gap-3">
            <div class="contact-info-icon"><i class="bi bi-geo-alt-fill"></i></div>
            <div>
              <h6 class="fw-bold mb-1" style="color:#0b2447;">Store Location</h6>
              <span class="text-muted small">Brgy. Wawa, Nasugbu, Batangas, Philippines</span>
            </div>
          </div>

          <div class="d-flex align-items-start gap-3">
            <div class="contact-info-icon"><i class="bi bi-telephone-fill"></i></div>
            <div>
              <h6 class="fw-bold mb-1" style="color:#0b2447;">Phone Support</h6>
              <span class="text-muted small">+63 912 345 6789</span>
            </div>
          </div>

          <div class="d-flex align-items-start gap-3">
            <div class="contact-info-icon"><i class="bi bi-envelope-fill"></i></div>
            <div>
              <h6 class="fw-bold mb-1" style="color:#0b2447;">Email Address</h6>
              <span class="text-muted small">support@nasugbuaquatica.ph</span>
            </div>
          </div>

          <div class="d-flex align-items-start gap-3">
            <div class="contact-info-icon"><i class="bi bi-clock-fill"></i></div>
            <div>
              <h6 class="fw-bold mb-1" style="color:#0b2447;">Store Hours</h6>
              <span class="text-muted small">Monday – Saturday: 8:00 AM – 6:00 PM</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Contact Form Column -->
    <div class="col-lg-7">
      <div class="contact-card">
        <h3 class="fw-bold mb-2" style="color:#0b2447;">Send Us a Message</h3>
        <p class="text-muted mb-4 small">Fill out the form below and our team will get back to you as soon as possible.</p>

        <form action="contact.php" method="POST">
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label for="full_name" class="form-label fw-semibold small">Full Name</label>
              <input type="text" class="form-control" id="full_name" name="full_name" placeholder="Juan Dela Cruz" required>
            </div>
            <div class="col-md-6">
              <label for="email" class="form-label fw-semibold small">Email Address</label>
              <input type="email" class="form-control" id="email" name="email" placeholder="juan@example.com" required>
            </div>
          </div>

          <div class="mb-3">
            <label for="subject" class="form-label fw-semibold small">Subject</label>
            <input type="text" class="form-control" id="subject" name="subject" placeholder="Inquiry about aquarium setup" required>
          </div>

          <div class="mb-4">
            <label for="message" class="form-label fw-semibold small">Message</label>
            <textarea class="form-control" id="message" name="message" rows="5" placeholder="Write your message here..." required></textarea>
          </div>

          <button type="submit" name="send_contact" class="btn btn-primary px-4 py-2 fw-semibold" style="background: linear-gradient(110deg,#0da5b0,#15588f); border:none; border-radius:10px;">
            <i class="bi bi-send-fill me-2"></i>Send Message
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
