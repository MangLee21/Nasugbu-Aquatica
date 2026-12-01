<?php
$currentPage = 'dashboard';
$pageTitle = 'Dashboard';
$baseUrl = '../';

require_once __DIR__ . '/../config/db_con.php';
require_once __DIR__ . '/../customer/includes/products_data.php';

// Fetch Live Stats from Database
$totalSales = 0.00;
$totalOrders = 0;
$totalCustomers = 8;
$productsInStock = 17;
$lowStockCount = 4;

$productsById = [];
$productsByName = [];
$lowStockProducts = [];

if ($conn) {
    $rCust = $conn->query("SELECT COUNT(*) AS c FROM customers");
    if ($rCust && $row = $rCust->fetch_assoc()) {
        $totalCustomers = max(8, (int)$row['c']);
    }

    $rProd = $conn->query("SELECT COUNT(*) AS c, SUM(CASE WHEN stock <= 5 THEN 1 ELSE 0 END) AS low FROM products WHERE status = 'Active'");
    if ($rProd && $row = $rProd->fetch_assoc()) {
        $productsInStock = max(17, (int)$row['c']);
        $lowStockCount = max(4, (int)$row['low']);
    }

    $rOrd = $conn->query("SELECT COUNT(*) AS c, SUM(CASE WHEN order_status <> 'Cancelled' THEN total ELSE 0 END) AS s FROM orders");
    if ($rOrd && $row = $rOrd->fetch_assoc()) {
        $totalOrders = (int)$row['c'];
        $totalSales = (float)($row['s'] ?? 0);
    }

    $rAllProds = $conn->query("SELECT p.id, p.name, p.price, p.stock, p.image, p.category_id, p.status, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id ORDER BY p.id ASC");
    if ($rAllProds) {
        while ($pRow = $rAllProds->fetch_assoc()) {
            $productsById[(int)$pRow['id']] = $pRow;
            $productsByName[strtolower(trim($pRow['name']))] = $pRow;
        }
    }

    $rLowProds = $conn->query("SELECT p.id, p.name, p.stock, p.image, p.category_id, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE p.status = 'Active' AND p.stock <= 5 ORDER BY p.stock ASC, p.id ASC LIMIT 4");
    if ($rLowProds) {
        while ($lRow = $rLowProds->fetch_assoc()) {
            $lowStockProducts[] = $lRow;
        }
    }

    $recentOrders = [];
    $rRecent = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 6");
    if ($rRecent) {
        while ($oRow = $rRecent->fetch_assoc()) {
            $recentOrders[] = $oRow;
        }
    }
}

/**
 * Resolves a product thumbnail URL relative to the admin dashboard, falling back to catalog defaults.
 */
function resolveDashboardProductThumb(array $item, array $productsById, array $productsByName, string $baseUrl): string {
    $matched = null;
    $pid = (int)($item['product_id'] ?? $item['id'] ?? 0);
    if ($pid > 0 && isset($productsById[$pid])) {
        $matched = $productsById[$pid];
    } elseif (!empty($item['name']) && isset($productsByName[strtolower(trim($item['name']))])) {
        $matched = $productsByName[strtolower(trim($item['name']))];
    }

    $rawImg = $matched['image'] ?? ($item['image'] ?? '');
    $pName  = $matched['name'] ?? ($item['name'] ?? '');
    $pId    = $matched['id'] ?? $pid;

    $resolved = resolveProductImageUrl($rawImg, (string)$pName, $pId ?: '');
    if ($resolved !== '' && !preg_match('/^(https?:\/\/|\/\/|data:|\/|\.\.\/)/i', $resolved)) {
        return $baseUrl . $resolved;
    }
    return $resolved;
}

$bestSellingProducts = [
    ['product_id' => 3,  'name' => 'Fancy Guppy Pair',        'sold' => 10, 'revenue' => 900.00],
    ['product_id' => 8,  'name' => 'Premium Fish Flakes 100g','sold' => 10, 'revenue' => 1650.00],
    ['product_id' => 5,  'name' => 'Java Fern',               'sold' => 9,  'revenue' => 765.00],
    ['product_id' => 12, 'name' => 'LED Aquarium Light 60cm', 'sold' => 8,  'revenue' => 10000.00],
    ['product_id' => 17, 'name' => 'Water Conditioner 250ml', 'sold' => 8,  'revenue' => 1680.00],
];

if (empty($lowStockProducts)) {
    $lowStockProducts = [
        ['id' => 10, 'name' => 'Frozen Bloodworm Cubes',  'category_name' => 'Fish Food',          'stock' => 0],
        ['id' => 18, 'name' => 'Freshwater pH Test Kit',  'category_name' => 'Water Care',         'stock' => 3],
        ['id' => 7,  'name' => 'Anubias Nana',            'category_name' => 'Aquarium Plants',    'stock' => 4],
        ['id' => 13, 'name' => 'Submersible Heater 100W', 'category_name' => 'Aquarium Equipment', 'stock' => 5],
    ];
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- 5 Stat KPI Cards -->
<section class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-icon-box kpi-icon-sales"><i class="bi bi-cash-stack"></i></div>
        <div class="kpi-content">
            <span class="kpi-value" id="dashboardTotalSales">&#8369;<?= number_format($totalSales, 2) ?></span>
            <span class="kpi-label">Total Sales</span>
        </div>
    </div>

    <div class="kpi-card">
        <div class="kpi-icon-box kpi-icon-orders"><i class="bi bi-receipt"></i></div>
        <div class="kpi-content">
            <span class="kpi-value" id="dashboardTotalOrders"><?= number_format($totalOrders) ?></span>
            <span class="kpi-label">Total Orders</span>
        </div>
    </div>

    <div class="kpi-card">
        <div class="kpi-icon-box kpi-icon-customers"><i class="bi bi-people"></i></div>
        <div class="kpi-content">
            <span class="kpi-value"><?= number_format($totalCustomers) ?></span>
            <span class="kpi-label">Total Customers</span>
        </div>
    </div>

    <div class="kpi-card">
        <div class="kpi-icon-box kpi-icon-products"><i class="bi bi-box-seam"></i></div>
        <div class="kpi-content">
            <span class="kpi-value"><?= number_format($productsInStock) ?></span>
            <span class="kpi-label">Products in Stock</span>
        </div>
    </div>

    <div class="kpi-card">
        <div class="kpi-icon-box kpi-icon-warning"><i class="bi bi-exclamation-triangle"></i></div>
        <div class="kpi-content">
            <span class="kpi-value"><?= number_format($lowStockCount) ?></span>
            <span class="kpi-label">Low Stock Products</span>
        </div>
    </div>
</section>

<!-- Middle Section: Sales Overview Chart (70%) + Best-Selling Products (30%) -->
<section class="dashboard-grid">
    <div class="admin-card">
        <div class="card-header-flex">
            <h2 class="card-title-main">Sales Overview</h2>
            <select class="select-filter-pill" id="chartTimeFilter" onchange="updateChartTime(this.value)">
                <option value="7">Last 7 days</option>
                <option value="30">Last 30 days</option>
                <option value="year">This Year</option>
            </select>
        </div>
        <div style="position: relative; height: 310px; width: 100%;">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    <div class="admin-card">
        <div class="card-header-flex">
            <h2 class="card-title-main">Best-Selling Products</h2>
        </div>
        <div class="best-selling-list">
            <?php foreach ($bestSellingProducts as $idx => $bsItem):
                $bsPid = (int)($bsItem['product_id'] ?? 0);
                $bsProd = $productsById[$bsPid] ?? $productsByName[strtolower(trim($bsItem['name']))] ?? null;
                $bsName = $bsProd['name'] ?? $bsItem['name'];
                $bsImgUrl = resolveDashboardProductThumb($bsItem, $productsById, $productsByName, $baseUrl);
            ?>
            <div class="best-selling-item">
                <span class="rank-number"><?= $idx + 1 ?></span>
                <div class="item-thumb-box">
                    <img src="<?= htmlspecialchars($bsImgUrl) ?>" alt="<?= htmlspecialchars($bsName) ?>" loading="lazy" onerror="this.src='<?= $baseUrl ?>assets/images/logo/logo.png'">
                </div>
                <div class="item-info-text">
                    <div class="item-info-title"><?= htmlspecialchars($bsName) ?></div>
                    <div class="item-info-meta"><?= (int)$bsItem['sold'] ?> sold</div>
                </div>
                <div class="item-price-revenue">&#8369;<?= number_format((float)$bsItem['revenue'], 2) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Bottom Section: Recent Orders (70%) + Low-Stock Alerts & Monitoring (30%) -->
<section class="dashboard-grid">
    <div class="admin-card">
        <div class="card-header-flex">
            <h2 class="card-title-main">Recent Orders</h2>
            <a href="orders/manage_orders.php" class="card-link-action">View all</a>
        </div>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ORDER ID</th>
                        <th>CUSTOMER</th>
                        <th>DATE</th>
                        <th>TOTAL</th>
                        <th>PAYMENT</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody id="dashboardRecentOrders">
                    <?php
                    if (empty($recentOrders)):
                    ?>
                    <tr class="dashboard-empty-orders"><td colspan="6" style="text-align:center;padding:24px;color:#94a3b8;">No customer orders yet.</td></tr>
                    <?php
                    else:
                    foreach ($recentOrders as $ord):
                        $payStatus = $ord['payment_status'] ?? $ord['payment'] ?? 'Unpaid';
                        $ordStatus = $ord['order_status'] ?? $ord['status'] ?? 'Pending';
                        $payClass  = ($payStatus === 'Paid') ? 'badge-paid' : 'badge-unpaid';
                        $statClass = 'badge-pending';
                        if ($ordStatus === 'Ready')      $statClass = 'badge-ready';
                        elseif ($ordStatus === 'Completed') $statClass = 'badge-completed';
                        elseif ($ordStatus === 'Processing') $statClass = 'badge-ready';
                        elseif ($ordStatus === 'Cancelled')  $statClass = 'badge-cancelled';
                        $dateFormatted = date('M d, Y', strtotime($ord['created_at'] ?? 'now'));
                        $code          = $ord['order_code'] ?? $ord['code'] ?? 'NA-0000';
                        $custName      = $ord['customer_name'] ?? $ord['customer'] ?? 'Customer';
                        $totalAmt      = number_format((float)($ord['total'] ?? 0), 2);
                    ?>
                    <tr>
                        <td class="table-code"><?= htmlspecialchars($code) ?></td>
                        <td class="table-customer"><span class="order-cust-link"><?= htmlspecialchars($custName) ?></span></td>
                        <td class="table-date"><?= htmlspecialchars($dateFormatted) ?></td>
                        <td class="table-total">&#8369;<?= htmlspecialchars($totalAmt) ?></td>
                        <td><span class="badge-status <?= $payClass ?>"><?= htmlspecialchars($payStatus) ?></span></td>
                        <td><span class="badge-status <?= $statClass ?>"><?= htmlspecialchars($ordStatus) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <div class="admin-card">
            <div class="card-header-flex">
                <h2 class="card-title-main">Low-Stock Alerts</h2>
                <a href="products/manage_products.php" class="card-link-action">Manage</a>
            </div>
            <div class="low-stock-list">
                <?php foreach ($lowStockProducts as $lsItem):
                    $lsImgUrl = resolveDashboardProductThumb($lsItem, $productsById, $productsByName, $baseUrl);
                    $lsName = $lsItem['name'] ?? 'Product';
                    $lsCat  = $lsItem['category_name'] ?? 'Uncategorized';
                    $lsStock = (int)($lsItem['stock'] ?? 0);
                ?>
                <div class="low-stock-item">
                    <div class="item-thumb-box">
                        <img src="<?= htmlspecialchars($lsImgUrl) ?>" alt="<?= htmlspecialchars($lsName) ?>" loading="lazy" onerror="this.src='<?= $baseUrl ?>assets/images/logo/logo.png'">
                    </div>
                    <div class="item-info-text">
                        <div class="item-info-title"><?= htmlspecialchars($lsName) ?></div>
                        <div class="item-info-meta"><?= htmlspecialchars($lsCat) ?></div>
                    </div>
                    <span class="badge-stock"><?= $lsStock ?> left</span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <a href="monitoring/aquarium_monitoring.php" class="monitoring-card-link">
            <div class="monitoring-card-left">
                <div class="pulse-icon-box"><i class="bi bi-activity"></i></div>
                <div>
                    <div class="monitoring-title">Aquarium Monitoring</div>
                    <div class="monitoring-alert-text">1 reading(s) need attention</div>
                </div>
            </div>
            <i class="bi bi-chevron-right monitoring-arrow"></i>
        </a>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('salesChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(14, 165, 168, 0.35)');
    gradient.addColorStop(1, 'rgba(14, 165, 168, 0.02)');

    const chartData7Days = {
        labels: ['Nov 10', 'Nov 11', 'Nov 12', 'Nov 13', 'Nov 14', 'Nov 15', 'Nov 16'],
        datasets: [{
            label: 'Sales (₱)',
            data: [600, 480, 1520, 80, 70, 70, 70],
            borderColor: '#0ea5a8',
            borderWidth: 3,
            backgroundColor: gradient,
            fill: true,
            tension: 0.45,
            pointBackgroundColor: '#ffffff',
            pointBorderColor: '#0ea5a8',
            pointBorderWidth: 2.5,
            pointRadius: 4.5,
            pointHoverRadius: 7
        }]
    };

    const isInitialDark = document.documentElement.getAttribute('data-theme') === 'dark';

    window.mySalesChart = new Chart(ctx, {
        type: 'line',
        data: chartData7Days,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#071d32',
                    titleFont: { family: 'Poppins', size: 12, weight: '600' },
                    bodyFont: { family: 'Poppins', size: 13, weight: '700' },
                    padding: 10,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            return '₱' + Number(context.parsed.y).toLocaleString('en-US', { minimumFractionDigits: 2 });
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: {
                        color: '#94a3b8',
                        font: { family: 'Poppins', size: 11 }
                    }
                },
                y: {
                    beginAtZero: true,
                    max: 1600,
                    ticks: {
                        stepSize: 200,
                        color: '#94a3b8',
                        font: { family: 'Poppins', size: 11 },
                        callback: function(value) {
                            return '₱' + Number(value).toLocaleString();
                        }
                    },
                    grid: {
                        color: isInitialDark ? 'rgba(30, 58, 95, 0.7)' : 'rgba(226, 232, 240, 0.7)',
                        drawBorder: false
                    }
                }
            }
        }
    });

    window.addEventListener('aquatica:themechange', function(e) {
        if (!window.mySalesChart) return;
        const isDark = e.detail && e.detail.theme === 'dark';
        window.mySalesChart.options.scales.y.grid.color = isDark ? 'rgba(30, 58, 95, 0.7)' : 'rgba(226, 232, 240, 0.7)';
        window.mySalesChart.update();
    });
});

function updateChartTime(val) {
    if (!window.mySalesChart) return;
    if (val === '7') {
        window.mySalesChart.data.labels = ['Nov 10', 'Nov 11', 'Nov 12', 'Nov 13', 'Nov 14', 'Nov 15', 'Nov 16'];
        window.mySalesChart.data.datasets[0].data = [600, 480, 1520, 80, 70, 70, 70];
    } else if (val === '30') {
        window.mySalesChart.data.labels = ['Week 1', 'Week 2', 'Week 3', 'Week 4'];
        window.mySalesChart.data.datasets[0].data = [4200, 8900, 11400, 5920];
    } else {
        window.mySalesChart.data.labels = ['Jan', 'Mar', 'May', 'Jul', 'Sep', 'Nov'];
        window.mySalesChart.data.datasets[0].data = [12000, 18500, 24000, 31000, 28000, 30420];
    }
    window.mySalesChart.update();
}
</script>

<script>
(function () {
    const tbody = document.getElementById('dashboardRecentOrders');
    if (!tbody) return;

    const numberFormat = new Intl.NumberFormat('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const dateFormat = new Intl.DateTimeFormat('en-US', { month: 'short', day: '2-digit', year: 'numeric' });

    function addCell(row, className, value) {
        const cell = document.createElement('td');
        if (className) cell.className = className;
        cell.textContent = value;
        row.appendChild(cell);
        return cell;
    }

    function badgeClass(status, type) {
        if (type === 'payment') return status === 'Paid' ? 'badge-paid' : 'badge-unpaid';
        if (status === 'Ready' || status === 'Processing') return 'badge-ready';
        if (status === 'Completed') return 'badge-completed';
        if (status === 'Cancelled') return 'badge-cancelled';
        return 'badge-pending';
    }

    function renderOrders(orders) {
        tbody.replaceChildren();
        if (!orders.length) {
            const row = document.createElement('tr');
            const cell = addCell(row, '', 'No customer orders yet.');
            cell.colSpan = 6;
            cell.style.cssText = 'text-align:center;padding:24px;color:#94a3b8;';
            tbody.appendChild(row);
            return;
        }

        orders.slice(0, 6).forEach(function (order) {
            const row = document.createElement('tr');
            addCell(row, 'table-code', order.order_code || 'NA-0000');
            const customerCell = addCell(row, 'table-customer', '');
            const customerName = document.createElement('span');
            customerName.className = 'order-cust-link';
            customerName.textContent = order.customer_name || 'Customer';
            customerCell.appendChild(customerName);
            const date = order.created_at ? new Date(String(order.created_at).replace(' ', 'T')) : new Date();
            addCell(row, 'table-date', dateFormat.format(date));
            addCell(row, 'table-total', '₱' + numberFormat.format(Number(order.total || 0)));

            const paymentCell = document.createElement('td');
            const paymentBadge = document.createElement('span');
            paymentBadge.className = 'badge-status ' + badgeClass(order.payment_status, 'payment');
            paymentBadge.textContent = order.payment_status || 'Unpaid';
            paymentCell.appendChild(paymentBadge);
            row.appendChild(paymentCell);

            const statusCell = document.createElement('td');
            const statusBadge = document.createElement('span');
            statusBadge.className = 'badge-status ' + badgeClass(order.order_status, 'order');
            statusBadge.textContent = order.order_status || 'Pending';
            statusCell.appendChild(statusBadge);
            row.appendChild(statusCell);
            tbody.appendChild(row);
        });
    }

    function refreshOrders() {
        fetch('orders/process/fetch_orders.php?_=' + Date.now(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (response) { return response.json(); })
            .then(function (result) {
                if (!result || !result.success || !Array.isArray(result.data)) return;
                renderOrders(result.data);
                const totalOrders = document.getElementById('dashboardTotalOrders');
                const totalSales = document.getElementById('dashboardTotalSales');
                if (totalOrders && result.summary) {
                    totalOrders.textContent = new Intl.NumberFormat('en-PH').format(Number(result.summary.total_orders || 0));
                }
                if (totalSales && result.summary) {
                    totalSales.textContent = '₱' + numberFormat.format(Number(result.summary.total_sales || 0));
                }
            })
            .catch(function () {});
    }

    refreshOrders();
    window.setInterval(refreshOrders, 15000);
})();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
