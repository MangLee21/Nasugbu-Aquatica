<?php
$currentPage = 'customers';
$pageTitle = 'Manage Customers';
$baseUrl = '../../';

require_once __DIR__ . '/../../config/db_con.php';

$customers = [];
if ($conn) {
    $res = $conn->query("SELECT c.*, u.email, COUNT(o.id) AS total_orders, IFNULL(SUM(o.total), 0) AS total_spent FROM customers c LEFT JOIN users u ON c.user_id = u.id LEFT JOIN orders o ON c.id = o.customer_id GROUP BY c.id ORDER BY c.id ASC");
    if ($res) {
        while ($row = $res->fetch_assoc()) $customers[] = $row;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;margin-bottom:20px;">
    <div>
        <h2 class="admin-section-title" style="font-size:1.25rem;font-weight:700;margin:0;">Registered Customers (<?= count($customers) ?>)</h2>
        <p style="color:var(--adm-text-muted);font-size:0.85rem;margin:3px 0 0;">View customer accounts, delivery addresses, and purchase history.</p>
    </div>
    <div>
        <input type="text" id="custSearch" class="form-control-adm" placeholder="Search customers..." style="width:240px;" onkeyup="filterCustomers()">
    </div>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table" id="customersTable">
            <thead>
                <tr>
                    <th style="width:50px;">ID</th>
                    <th>CUSTOMER NAME</th>
                    <th>EMAIL</th>
                    <th>PHONE</th>
                    <th>DELIVERY ADDRESS</th>
                    <th>ORDERS</th>
                    <th>TOTAL SPENT</th>
                    <th style="text-align:right;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($customers)): ?>
                    <tr><td colspan="8" style="text-align:center;padding:30px;color:#94a3b8;">No customer profiles found.</td></tr>
                <?php else: foreach ($customers as $c): ?>
                    <tr class="cust-row">
                        <td class="table-code">#<?= $c['id'] ?></td>
                        <td class="table-customer cust-name" style="font-weight:600;">
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div class="user-avatar-circle" style="width:30px;height:30px;font-size:0.85rem;">
                                    <?= strtoupper(substr($c['name'], 0, 1)) ?>
                                </div>
                                <a href="javascript:void(0)" class="cust-name-link" onclick="viewCustomer(<?= htmlspecialchars(json_encode($c)) ?>)">
                                    <?= htmlspecialchars($c['name']) ?>
                                </a>
                            </div>
                        </td>
                        <td style="color:#64748b;font-size:0.86rem;"><?= htmlspecialchars($c['email'] ?? 'customer@aquatica.ph') ?></td>
                        <td class="table-date"><?= htmlspecialchars($c['phone']) ?></td>
                        <td style="color:#64748b;font-size:0.86rem;max-width:240px;"><?= htmlspecialchars($c['address']) ?></td>
                        <td><span class="badge-status badge-ready"><?= (int)$c['total_orders'] ?> orders</span></td>
                        <td class="table-total">&#8369;<?= number_format((float)$c['total_spent'], 2) ?></td>
                        <td style="text-align:right;">
                            <button type="button" class="btn-action-icon" title="View Profile" onclick="viewCustomer(<?= htmlspecialchars(json_encode($c)) ?>)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: View Customer Profile -->
<div class="modal-overlay" id="customerModal">
    <div class="modal-card">
        <div class="modal-header">
            <h3><i class="bi bi-person-badge me-2"></i> Customer Profile</h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('customerModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div style="text-align:center;margin-bottom:18px;">
                <div class="user-avatar-circle" style="width:64px;height:64px;font-size:1.8rem;margin:0 auto 10px;">
                    <span id="modalCustInitial">C</span>
                </div>
                <h3 class="admin-section-title" style="font-size:1.2rem;font-weight:700;margin:0 0 3px;" id="modalCustFullName"></h3>
                <p style="color:var(--adm-text-muted);font-size:0.86rem;margin:0;" id="modalCustEmail"></p>
            </div>

            <div class="modal-summary-box">
                <div><strong>Phone Number:</strong> <span id="modalCustPhone"></span></div>
                <div><strong>Delivery Address:</strong> <span id="modalCustAddress"></span></div>
                <div><strong>Total Orders Placed:</strong> <span id="modalCustOrders" class="badge-status badge-ready"></span></div>
                <div><strong>Lifetime Purchases:</strong> <b id="modalCustSpent"></b></div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-adm btn-adm-secondary" onclick="closeModal('customerModal')">Close</button>
        </div>
    </div>
</div>

<script>
function viewCustomer(c) {
    document.getElementById('modalCustInitial').textContent = c.name ? c.name.charAt(0).toUpperCase() : 'C';
    document.getElementById('modalCustFullName').textContent = c.name;
    document.getElementById('modalCustEmail').textContent = c.email || 'customer@aquatica.ph';
    document.getElementById('modalCustPhone').textContent = c.phone;
    document.getElementById('modalCustAddress').textContent = c.address;
    document.getElementById('modalCustOrders').textContent = (c.total_orders || 0) + ' orders';
    document.getElementById('modalCustSpent').textContent = '₱' + parseFloat(c.total_spent || 0).toFixed(2);
    openModal('customerModal');
}

function filterCustomers() {
    const q = document.getElementById('custSearch').value.toLowerCase();
    document.querySelectorAll('#customersTable tbody .cust-row').forEach(row => {
        const text = row.querySelector('.cust-name').textContent.toLowerCase();
        row.style.display = text.includes(q) ? '' : 'none';
    });
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
