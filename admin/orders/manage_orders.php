<?php
$currentPage = 'orders';
$pageTitle = 'Manage Orders';
$baseUrl = '../../';

require_once __DIR__ . '/../../config/db_con.php';

$orders = [];
if ($conn) {
    $res = $conn->query("SELECT * FROM orders ORDER BY id DESC");
    if ($res) {
        while ($row = $res->fetch_assoc()) $orders[] = $row;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;margin-bottom:20px;">
    <div>
        <h2 class="admin-section-title" style="font-size:1.25rem;font-weight:700;margin:0;">Customer Orders (<?= count($orders) ?>)</h2>
        <p style="color:var(--adm-text-muted);font-size:0.85rem;margin:3px 0 0;">Review, verify payments, prepare shipments, and manage fulfillment.</p>
    </div>
    <div class="order-tabs">
        <button type="button" class="btn-adm btn-adm-secondary order-tab-btn active" onclick="filterOrderTable('all', this)">All</button>
        <button type="button" class="btn-adm btn-adm-secondary order-tab-btn" onclick="filterOrderTable('Pending', this)">Pending</button>
        <button type="button" class="btn-adm btn-adm-secondary order-tab-btn" onclick="filterOrderTable('Ready', this)">Ready</button>
        <button type="button" class="btn-adm btn-adm-secondary order-tab-btn" onclick="filterOrderTable('Completed', this)">Completed</button>
    </div>
</div>

<?php if (isset($_SESSION['adm_success'])): ?>
    <div class="adm-alert-success">
        <i class="bi bi-check-circle-fill"></i><span><?= htmlspecialchars($_SESSION['adm_success']); unset($_SESSION['adm_success']); ?></span>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['adm_error'])): ?>
    <div class="adm-alert-error">
        <i class="bi bi-exclamation-triangle-fill"></i><span><?= htmlspecialchars($_SESSION['adm_error']); unset($_SESSION['adm_error']); ?></span>
    </div>
<?php endif; ?>

<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table" id="ordersTable">
            <thead>
                <tr>
                    <th>ORDER ID</th>
                    <th>CUSTOMER</th>
                    <th>CONTACT</th>
                    <th>TYPE</th>
                    <th>TOTAL</th>
                    <th>PAYMENT</th>
                    <th>STATUS</th>
                    <th>DATE</th>
                    <th style="text-align:right;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="9" style="text-align:center;padding:30px;color:#94a3b8;">No customer orders found.</td></tr>
                <?php else: foreach ($orders as $ord):
                    $payClass = ($ord['payment_status'] === 'Paid') ? 'badge-paid' : 'badge-unpaid';
                    $statClass = 'badge-pending';
                    if ($ord['order_status'] === 'Ready') $statClass = 'badge-ready';
                    elseif ($ord['order_status'] === 'Completed') $statClass = 'badge-completed';
                    elseif ($ord['order_status'] === 'Cancelled') $statClass = 'badge-cancelled';
                    $dateFormatted = date('M d, Y', strtotime($ord['created_at']));
                ?>
                    <tr class="order-row" data-status="<?= htmlspecialchars($ord['order_status']) ?>">
                        <td class="table-code"><?= htmlspecialchars($ord['order_code']) ?></td>
                        <td class="table-customer">
                            <a href="javascript:void(0)" class="order-cust-link" onclick="openOrderModal(<?= htmlspecialchars(json_encode($ord)) ?>)">
                                <?= htmlspecialchars($ord['customer_name']) ?>
                            </a>
                        </td>
                        <td class="table-date"><?= htmlspecialchars($ord['customer_phone']) ?></td>
                        <td>
                            <span class="badge-status <?= $ord['fulfillment_type'] === 'Delivery' ? 'badge-completed' : 'badge-ready' ?>">
                                <?= htmlspecialchars($ord['fulfillment_type']) ?>
                            </span>
                        </td>
                        <td class="table-total">&#8369;<?= number_format($ord['total'], 2) ?></td>
                        <td><span class="badge-status <?= $payClass ?>"><?= htmlspecialchars($ord['payment_status']) ?></span></td>
                        <td><span class="badge-status <?= $statClass ?>"><?= htmlspecialchars($ord['order_status']) ?></span></td>
                        <td class="table-date"><?= $dateFormatted ?></td>
                        <td style="text-align:right;">
                            <button type="button" class="btn-adm btn-adm-secondary" style="padding:6px 12px;font-size:0.8rem;" onclick="openOrderModal(<?= htmlspecialchars(json_encode($ord)) ?>)">
                                <i class="bi bi-eye"></i> Manage
                            </button>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Update Order Status & View Details -->
<div class="modal-overlay" id="orderModal">
    <div class="modal-card">
        <div class="modal-header">
            <h3><i class="bi bi-receipt-cutoff me-2"></i> Order Details: <span id="modalOrderCode"></span></h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('orderModal')">&times;</button>
        </div>
        <form action="process/update_order.php" method="POST">
            <input type="hidden" name="id" id="modalOrderId">
            <div class="modal-body">
                <div class="modal-summary-box">
                    <div><strong>Customer:</strong> <span id="modalCustName"></span></div>
                    <div><strong>Phone:</strong> <span id="modalCustPhone"></span></div>
                    <div><strong>Address:</strong> <span id="modalCustAddr"></span></div>
                    <div><strong>Total Amount:</strong> <b id="modalTotal"></b></div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div class="form-group-adm">
                        <label>Payment Status</label>
                        <select name="payment_status" id="modalPayStatus" class="form-control-adm">
                            <option value="Unpaid">Unpaid</option>
                            <option value="Paid">Paid</option>
                        </select>
                    </div>
                    <div class="form-group-adm">
                        <label>Order Status</label>
                        <select name="order_status" id="modalOrderStatus" class="form-control-adm">
                            <option value="Pending">Pending</option>
                            <option value="Processing">Processing</option>
                            <option value="Ready">Ready</option>
                            <option value="Completed">Completed</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-adm btn-adm-secondary" onclick="closeModal('orderModal')">Close</button>
                <button type="submit" class="btn-adm btn-adm-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function openOrderModal(ord) {
    document.getElementById('modalOrderId').value = ord.id;
    document.getElementById('modalOrderCode').textContent = ord.order_code;
    document.getElementById('modalCustName').textContent = ord.customer_name;
    document.getElementById('modalCustPhone').textContent = ord.customer_phone;
    document.getElementById('modalCustAddr').textContent = ord.delivery_address || 'Pickup at Store';
    document.getElementById('modalTotal').textContent = '₱' + parseFloat(ord.total).toFixed(2);
    document.getElementById('modalPayStatus').value = ord.payment_status;
    document.getElementById('modalOrderStatus').value = ord.order_status;
    openModal('orderModal');
}

function filterOrderTable(status, btn) {
    document.querySelectorAll('.order-tab-btn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');

    document.querySelectorAll('#ordersTable tbody .order-row').forEach(row => {
        if (status === 'all' || row.getAttribute('data-status') === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
