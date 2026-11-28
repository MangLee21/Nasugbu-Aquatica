<?php
$currentPage = 'settings';
$pageTitle = 'Settings';
$baseUrl = '../../';

require_once __DIR__ . '/../../config/db_con.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_store'])) {
        $_SESSION['adm_success'] = "Store information and delivery settings saved successfully!";
        header("Location: settings.php");
        exit;
    }
    if (isset($_POST['change_password'])) {
        $oldPass = $_POST['old_password'] ?? '';
        $newPass = $_POST['new_password'] ?? '';
        if (strlen($newPass) < 6) {
            $_SESSION['adm_error'] = "New password must be at least 6 characters long.";
        } else {
            $hashed = password_hash($newPass, PASSWORD_DEFAULT);
            $conn->query("UPDATE users SET password_hash = '$hashed' WHERE role = 'admin' LIMIT 1");
            $_SESSION['adm_success'] = "Administrator password updated successfully!";
        }
        header("Location: settings.php");
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div style="margin-bottom:20px;">
    <h2 class="admin-section-title" style="font-size:1.25rem;font-weight:700;margin:0;">Store & System Settings</h2>
    <p style="color:var(--adm-text-muted);font-size:0.85rem;margin:3px 0 0;">Manage store profile, branding, shipping options, and owner credentials.</p>
</div>

<?php if (isset($_SESSION['adm_success'])): ?>
    <div class="adm-alert-success">
        <i class="bi bi-check-circle-fill me-2"></i> <?= htmlspecialchars($_SESSION['adm_success']); unset($_SESSION['adm_success']); ?>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['adm_error'])): ?>
    <div class="adm-alert-error">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($_SESSION['adm_error']); unset($_SESSION['adm_error']); ?>
    </div>
<?php endif; ?>

<div class="dashboard-grid">
    <!-- Store Information Form -->
    <div class="admin-card">
        <div class="card-header-flex">
            <h2 class="card-title-main">General Store Profile</h2>
        </div>
        <form action="settings.php" method="POST">
            <input type="hidden" name="update_store" value="1">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                <div class="form-group-adm">
                    <label>Store Name</label>
                    <input type="text" name="store_name" class="form-control-adm" value="Nasugbu Aquatica" required>
                </div>
                <div class="form-group-adm">
                    <label>Contact Number</label>
                    <input type="text" name="store_phone" class="form-control-adm" value="0912 345 6789" required>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                <div class="form-group-adm">
                    <label>Customer Support Email</label>
                    <input type="email" name="store_email" class="form-control-adm" value="admin@aquatica.ph" required>
                </div>
                <div class="form-group-adm">
                    <label>Store Location</label>
                    <input type="text" name="store_address" class="form-control-adm" value="Nasugbu, Batangas, Philippines" required>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                <div class="form-group-adm">
                    <label>Default Local Delivery Fee (&#8369;)</label>
                    <input type="number" step="0.01" name="delivery_fee" class="form-control-adm" value="50.00" required>
                </div>
                <div class="form-group-adm">
                    <label>Free Delivery Minimum Spend (&#8369;)</label>
                    <input type="number" step="0.01" name="free_delivery_min" class="form-control-adm" value="1500.00" required>
                </div>
            </div>

            <div class="form-group-adm">
                <label>Store Operating Hours</label>
                <input type="text" name="store_hours" class="form-control-adm" value="Monday – Saturday: 8:00 AM – 6:00 PM">
            </div>

            <div style="margin-top:10px;text-align:right;">
                <button type="submit" class="btn-adm btn-adm-primary">
                    <i class="bi bi-check2"></i> Save Store Profile
                </button>
            </div>
        </form>
    </div>

    <!-- Branding & Security Box -->
    <div style="display:flex;flex-direction:column;gap:20px;">
        <!-- Official Logo Card -->
        <div class="admin-card text-center" style="text-align:center;">
            <div class="card-header-flex">
                <h2 class="card-title-main">Official Store Logo</h2>
            </div>
            <div style="padding:10px 0 16px;">
                <img src="<?= $baseUrl ?>assets/images/logo/logo.png" alt="Nasugbu Aquatica Logo" style="width:110px;height:110px;border-radius:50%;object-fit:cover;border:3px solid var(--adm-cyan);box-shadow:0 8px 24px rgba(56,189,248,0.35);">
                <h4 class="admin-section-title" style="font-size:1.05rem;font-weight:700;margin:12px 0 2px;">Nasugbu Aquatica</h4>
                <p style="font-size:0.8rem;color:var(--adm-text-muted);margin:0;">Active transparent circular emblem</p>
            </div>
        </div>

        <!-- Security / Password Card -->
        <div class="admin-card">
            <div class="card-header-flex">
                <h2 class="card-title-main">Security & Password</h2>
            </div>
            <p style="font-size:0.86rem;color:var(--adm-text-muted);margin-bottom:14px;">Keep your Store Owner dashboard login credentials secure.</p>
            <button type="button" class="btn-adm btn-adm-secondary" style="width:100%;justify-content:center;" onclick="openModal('passwordModal')">
                <i class="bi bi-shield-lock"></i> Change Password
            </button>
        </div>
    </div>
</div>

<!-- Modal: Change Password -->
<div class="modal-overlay" id="passwordModal">
    <div class="modal-card">
        <div class="modal-header">
            <h3><i class="bi bi-key me-2"></i> Change Admin Password</h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('passwordModal')">&times;</button>
        </div>
        <form action="settings.php" method="POST">
            <input type="hidden" name="change_password" value="1">
            <div class="modal-body">
                <div class="form-group-adm">
                    <label>Current Password</label>
                    <input type="password" name="old_password" class="form-control-adm" placeholder="Enter current password" required>
                </div>
                <div class="form-group-adm">
                    <label>New Password (min. 6 characters)</label>
                    <input type="password" name="new_password" class="form-control-adm" placeholder="Enter new strong password" minlength="6" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-adm btn-adm-secondary" onclick="closeModal('passwordModal')">Cancel</button>
                <button type="submit" class="btn-adm btn-adm-primary">Update Password</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
