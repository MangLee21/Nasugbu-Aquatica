<?php $baseUrl = $baseUrl ?? '../'; ?>
</main>

<!-- Notification Popup Modal -->
<div class="modal-overlay" id="notificationModal">
    <div class="modal-card">
        <div class="modal-header">
            <h3><i class="bi bi-bell me-2"></i> Notifications</h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('notificationModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="d-flex flex-column gap-3">
                <div class="notification-item-warning" style="display:flex;align-items:flex-start;gap:12px;padding:12px;border-radius:12px;">
                    <i class="bi bi-exclamation-triangle-fill" style="font-size:1.3rem;margin-top:2px;"></i>
                    <div style="flex:1;">
                        <h4 style="font-size:0.95rem;font-weight:700;margin-bottom:2px;">Low Stock Warning</h4>
                        <p style="font-size:0.85rem;margin:0;">Freshwater pH Test Kit has only 3 units left in inventory.</p>
                        <small style="font-size:0.75rem;">10 minutes ago</small>
                    </div>
                </div>

                <div class="notification-item-info" style="display:flex;align-items:flex-start;gap:12px;padding:12px;border-radius:12px;">
                    <i class="bi bi-activity" style="font-size:1.3rem;margin-top:2px;"></i>
                    <div style="flex:1;">
                        <h4 style="font-size:0.95rem;font-weight:700;margin-bottom:2px;">Aquarium Sensor Notice</h4>
                        <p style="font-size:0.85rem;margin:0;">Water temperature reached 31.2°C – check tank cooling.</p>
                        <small style="font-size:0.75rem;">25 minutes ago</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-adm btn-adm-secondary" onclick="closeModal('notificationModal')">Close</button>
            <a href="<?= $baseUrl ?>admin/monitoring/aquarium_monitoring.php" class="btn-adm btn-adm-primary">View Monitoring</a>
        </div>
    </div>
</div>

<!-- Profile Popup Modal -->
<div class="modal-overlay" id="profileModal">
    <div class="modal-card">
        <div class="modal-header">
            <h3><i class="bi bi-person-circle me-2"></i> Store Owner Profile</h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('profileModal')">&times;</button>
        </div>
        <div class="modal-body text-center" style="text-align:center;">
            <div style="width:70px;height:70px;border-radius:50%;background:linear-gradient(135deg,#0284c7,#38bdf8);color:#fff;font-size:2rem;font-weight:700;display:inline-flex;align-items:center;justify-content:center;margin-bottom:12px;box-shadow:0 8px 20px rgba(2,132,199,0.3);">
                S
            </div>
            <h3 class="admin-section-title" style="font-size:1.2rem;font-weight:700;margin-bottom:4px;">Store Owner</h3>
            <p style="color:var(--adm-text-muted);font-size:0.9rem;margin-bottom:16px;">admin@aquatica.ph · Administrator</p>

            <div class="modal-summary-box" style="text-align:left;">
                <div><strong>Store:</strong> Nasugbu Aquatica</div>
                <div><strong>Location:</strong> Nasugbu, Batangas, Philippines</div>
                <div><strong>System Role:</strong> Super Admin / Owner</div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-adm btn-adm-secondary" onclick="closeModal('profileModal')">Close</button>
            <a href="<?= $baseUrl ?>admin/settings/settings.php" class="btn-adm btn-adm-primary">Account Settings</a>
        </div>
    </div>
</div>

<!-- Global Modal & Toast Handler Script -->
<script>
function openModal(id) {
    const el = document.getElementById(id);
    if (el) {
        el.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeModal(id) {
    const el = document.getElementById(id);
    if (el) {
        el.classList.remove('active');
        document.body.style.overflow = '';
    }
}

// Close when clicking modal backdrop
document.addEventListener('click', function(e) {
    if (e.target && e.target.classList.contains('modal-overlay')) {
        e.target.classList.remove('active');
        document.body.style.overflow = '';
    }
});

// ESC key closes active modal
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-overlay.active').forEach(function(modal) {
            modal.classList.remove('active');
        });
        document.body.style.overflow = '';
    }
});
</script>

<!-- Sidebar drawer (phone view) -->
<script>
(function () {
    var sidebar = document.getElementById('adminSidebar');
    var overlay = document.getElementById('sidebarOverlay');
    var toggle  = document.getElementById('sidebarToggle');
    if (!sidebar || !overlay || !toggle) return;

    // Same breakpoint as the CSS in admin.css
    var phone = window.matchMedia('(max-width: 768px)');

    function setOpen(open) {
        sidebar.classList.toggle('show', open);
        overlay.classList.toggle('show', open);
        document.body.classList.toggle('sidebar-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    }

    toggle.addEventListener('click', function () {
        setOpen(!sidebar.classList.contains('show'));
    });
    overlay.addEventListener('click', function () { setOpen(false); });
    sidebar.addEventListener('click', function (e) {
        if (e.target.closest('a')) setOpen(false);   // tapping a menu link closes the drawer
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && sidebar.classList.contains('show')) setOpen(false);
    });

    // Switching between phone view <-> PC view (e.g. Chrome DevTools "Toggle device toolbar"):
    // always come back clean – drawer closed, page scroll unlocked, no sliding animation on resize.
    function onViewChange() {
        document.body.classList.add('no-sidebar-anim');
        setOpen(false);
        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                document.body.classList.remove('no-sidebar-anim');
            });
        });
    }
    if (phone.addEventListener) phone.addEventListener('change', onViewChange);
    else phone.addListener(onViewChange);            // older Safari

    // Page restored from the browser's back/forward cache with the drawer still open
    window.addEventListener('pageshow', function (e) { if (e.persisted) setOpen(false); });
})();
</script>

<script src="<?= $baseUrl ?>assets/js/theme.js"></script>
</body>
</html>
