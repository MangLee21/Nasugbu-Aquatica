<?php
$currentPage = 'reports';
$pageTitle = 'Reports';
$baseUrl = '../../';

require_once __DIR__ . '/../../config/db_con.php';

// ── Period selection ──────────────────────────────────────────
$days = (int)($_GET['days'] ?? 90);
if (!in_array($days, [7, 30, 90, 365], true)) $days = 90;

$fromDate = date('Y-m-d 00:00:00', strtotime("-{$days} days"));

// ── KPI aggregates over the selected period ───────────────────
$revenue = 0.0;
$orderCount = 0;
$itemsSold = 0;
$avgOrder = 0.0;

if ($conn) {
    $sql = "SELECT COALESCE(SUM(o.total), 0) AS revenue,
                   COUNT(o.id) AS orders,
                   COALESCE(SUM(oi.qty), 0) AS items
            FROM orders o
            LEFT JOIN (
                SELECT order_id, SUM(quantity) AS qty FROM order_items GROUP BY order_id
            ) oi ON oi.order_id = o.id
            WHERE o.order_status != 'Cancelled'
              AND o.created_at >= ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $fromDate);
    if ($stmt->execute()) {
        $row = $stmt->get_result()->fetch_assoc();
        $revenue   = (float)$row['revenue'];
        $orderCount = (int)$row['orders'];
        $itemsSold = (int)$row['items'];
        $avgOrder  = $orderCount > 0 ? $revenue / $orderCount : 0.0;
    }
    $stmt->close();
}

// ── Sales buckets: daily for short periods, monthly otherwise ──
$useDaily = $days <= 30;
$bucketLabels = [];
$bucketData   = [];
for ($i = $days - 1; $i >= 0; $i--) {
    $ts  = strtotime("-{$i} days");
    $key = $useDaily ? date('Y-m-d', $ts) : date('Y-m', $ts);
    if (!in_array($key, $bucketLabels, true)) {
        $bucketLabels[] = $key;
        $bucketData[$key] = 0.0;
    }
}
if ($conn) {
    $fmt = $useDaily ? '%Y-%m-%d' : '%Y-%m';
    $sql = "SELECT DATE_FORMAT(created_at, '$fmt') AS m, SUM(total) AS s
            FROM orders
            WHERE order_status != 'Cancelled' AND created_at >= ?
            GROUP BY m";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $fromDate);
    if ($stmt->execute()) {
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            if (isset($bucketData[$row['m']])) $bucketData[$row['m']] = (float)$row['s'];
        }
    }
    $stmt->close();
}
$monthLabelsFmt = array_map(
    fn($k) => $useDaily ? date('M d', strtotime($k)) : date('M y', strtotime($k . '-01')),
    $bucketLabels
);
$monthValues    = array_values($bucketData);
$monthMax       = max($monthValues) > 0 ? ceil(max($monthValues) / 2000) * 2000 : 2000;

// ── Sales by category (revenue share) ─────────────────────────
$catSales = [];
if ($conn) {
    $sql = "SELECT c.name AS cat, COALESCE(SUM(oi.line_total), 0) AS rev
            FROM order_items oi
            JOIN orders o ON o.id = oi.order_id
            LEFT JOIN products p ON p.id = oi.product_id
            LEFT JOIN categories c ON c.id = p.category_id
            WHERE o.order_status != 'Cancelled' AND o.created_at >= ?
            GROUP BY c.id
            ORDER BY rev DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $fromDate);
    if ($stmt->execute()) {
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $catSales[] = ['name' => $row['cat'] ?: 'Uncategorized', 'revenue' => (float)$row['rev']];
        }
    }
    $stmt->close();
}

// ── Top products by revenue ───────────────────────────────────
$topProducts = [];
if ($conn) {
    $sql = "SELECT p.id, p.name, p.image, p.category_id, c.name AS category,
                   SUM(oi.quantity) AS units, SUM(oi.line_total) AS revenue
            FROM order_items oi
            JOIN orders o ON o.id = oi.order_id
            LEFT JOIN products p ON p.id = oi.product_id
            LEFT JOIN categories c ON c.id = p.category_id
            WHERE o.order_status != 'Cancelled' AND o.created_at >= ?
            GROUP BY p.id
            ORDER BY revenue DESC
            LIMIT 10";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $fromDate);
    if ($stmt->execute()) {
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $topProducts[] = $row;
        }
    }
    $stmt->close();
}

// ── Orders for CSV export ─────────────────────────────────────
$exportOrders = [];
if ($conn) {
    $sql = "SELECT * FROM orders WHERE created_at >= ? ORDER BY id ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $fromDate);
    if ($stmt->execute()) {
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) $exportOrders[] = $row;
    }
    $stmt->close();
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="cat-toolbar">
    <div class="rep-period-select">
        <select id="reportPeriod" class="select-filter-pill" onchange="changePeriod(this.value)">
            <option value="7" <?= $days === 7 ? 'selected' : '' ?>>Last 7 days</option>
            <option value="30" <?= $days === 30 ? 'selected' : '' ?>>Last 30 days</option>
            <option value="90" <?= $days === 90 ? 'selected' : '' ?>>Last 90 days</option>
            <option value="365" <?= $days === 365 ? 'selected' : '' ?>>Last 12 months</option>
        </select>
    </div>
    <button type="button" class="btn-adm btn-adm-outline" onclick="exportCSV()">
        <i class="bi bi-download"></i> Export orders (CSV)
    </button>
</div>

<!-- KPI Row -->
<section class="rep-kpi-grid">
    <div class="rep-kpi-card">
        <div class="rep-kpi-icon rep-kpi-revenue"><i class="bi bi-cash-stack"></i></div>
        <div class="rep-kpi-content">
            <span class="rep-kpi-value">&#8369;<?= number_format($revenue, 2) ?></span>
            <span class="rep-kpi-label">Revenue</span>
        </div>
    </div>
    <div class="rep-kpi-card">
        <div class="rep-kpi-icon rep-kpi-orders"><i class="bi bi-receipt"></i></div>
        <div class="rep-kpi-content">
            <span class="rep-kpi-value"><?= number_format($orderCount) ?></span>
            <span class="rep-kpi-label">Orders</span>
        </div>
    </div>
    <div class="rep-kpi-card">
        <div class="rep-kpi-icon rep-kpi-items"><i class="bi bi-basket2"></i></div>
        <div class="rep-kpi-content">
            <span class="rep-kpi-value"><?= number_format($itemsSold) ?></span>
            <span class="rep-kpi-label">Items sold</span>
        </div>
    </div>
    <div class="rep-kpi-card">
        <div class="rep-kpi-icon rep-kpi-avg"><i class="bi bi-graph-up-arrow"></i></div>
        <div class="rep-kpi-content">
            <span class="rep-kpi-value">&#8369;<?= number_format($avgOrder, 2) ?></span>
            <span class="rep-kpi-label">Average order value</span>
        </div>
    </div>
</section>

<!-- Charts Row -->
<section class="rep-chart-grid">
    <div class="admin-card">
        <div class="card-header-flex">
            <h2 class="card-title-main">Monthly Sales</h2>
        </div>
        <div style="position:relative;height:300px;width:100%;">
            <canvas id="monthlyChart"></canvas>
        </div>
    </div>
    <div class="admin-card">
        <div class="card-header-flex">
            <h2 class="card-title-main">Sales by Category</h2>
        </div>
        <div style="position:relative;height:300px;width:100%;">
            <canvas id="categoryChart"></canvas>
        </div>
    </div>
</section>

<!-- Top Products Table -->
<section class="admin-card" style="margin-top:22px;">
    <div class="card-header-flex">
        <h2 class="card-title-main">Top Products by Revenue</h2>
    </div>
    <div class="table-responsive">
        <table class="admin-table reports-top-products">
            <thead>
                <tr>
                    <th style="width:60px;">#</th>
                    <th>PRODUCT</th>
                    <th style="width:140px;">UNITS SOLD</th>
                    <th style="width:140px;text-align:right;">REVENUE</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($topProducts)): ?>
                    <tr><td colspan="4" style="text-align:center;padding:32px;color:#94a3b8;">No sales data for this period.</td></tr>
                <?php else: foreach ($topProducts as $i => $prod):
                    $thumb = !empty($prod['image']) ? $baseUrl . htmlspecialchars($prod['image']) : '';
                    $emoji = [1 => '🐟', 2 => '🌿', 3 => '🍤', 4 => '⚙️', 5 => '🏰', 6 => '💧'][(int)$prod['category_id']] ?? '📦';
                ?>
                    <tr>
                        <td class="table-code"><?= $i + 1 ?></td>
                        <td><div class="prod-info-cell">
                            <?php if ($thumb): ?>
                                <div class="prod-thumb-container"><img src="<?= $thumb ?>" alt="<?= htmlspecialchars($prod['name']) ?>" loading="lazy" onerror="this.src='<?= $baseUrl ?>assets/images/logo/logo.png'"></div>
                            <?php else: ?>
                                <div class="prod-thumb-container prod-thumb-emoji"><span><?= $emoji ?></span></div>
                            <?php endif; ?>
                            <a href="javascript:void(0)" class="prod-title-link"><?= htmlspecialchars($prod['name']) ?></a>
                        </div></td>
                        <td><?= (int)$prod['units'] ?></td>
                        <td style="text-align:right;" class="table-total">&#8369;<?= number_format((float)$prod['revenue'], 2) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</section>

<script>
const REPORT_DAYS = <?= (int)$days ?>;
const MONTH_LABELS = <?= json_encode($monthLabelsFmt) ?>;
const MONTH_VALUES = <?= json_encode($monthValues) ?>;
const MONTH_MAX    = <?= (int)$monthMax ?>;
const CAT_DATA     = <?= json_encode($catSales) ?>;

const CAT_COLORS = ['#0ea5a8', '#1e3a8a', '#34d399', '#f59e0b', '#818cf8', '#e11d48', '#0ea5e9', '#a78bfa', '#f97316', '#10b981'];

document.addEventListener('DOMContentLoaded', function () {
    Chart.defaults.font.family = 'Poppins';
    const isInitialDark = document.documentElement.getAttribute('data-theme') === 'dark';

    // ── Monthly Sales (bar) ──
    window.myMonthlyChart = new Chart(document.getElementById('monthlyChart'), {
        type: 'bar',
        data: {
            labels: MONTH_LABELS,
            datasets: [{
                label: 'Revenue (₱)',
                data: MONTH_VALUES,
                backgroundColor: '#0ea5a8',
                hoverBackgroundColor: '#087f91',
                borderRadius: 6,
                maxBarThickness: 56
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: isInitialDark ? '#0d1e33' : '#071d32',
                    padding: 10,
                    cornerRadius: 8,
                    callbacks: {
                        label: ctx => '₱' + Number(ctx.parsed.y).toLocaleString('en-US', { minimumFractionDigits: 2 })
                    }
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 11 } } },
                y: {
                    beginAtZero: true,
                    max: MONTH_MAX,
                    ticks: {
                        stepSize: 2000,
                        color: '#94a3b8',
                        font: { size: 11 },
                        callback: v => '₱' + Number(v).toLocaleString()
                    },
                    grid: { color: isInitialDark ? 'rgba(30, 58, 95, 0.7)' : 'rgba(226,232,240,0.7)', drawBorder: false }
                }
            }
        }
    });

    // ── Sales by Category (doughnut) ──
    window.myCategoryChart = new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
            labels: CAT_DATA.map(c => c.name),
            datasets: [{
                data: CAT_DATA.map(c => c.revenue),
                backgroundColor: CAT_COLORS,
                borderWidth: 2,
                borderColor: isInitialDark ? '#0d1e33' : '#ffffff',
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '62%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 14,
                        color: '#94a3b8',
                        font: { size: 11, family: 'Poppins' }
                    }
                },
                tooltip: {
                    backgroundColor: isInitialDark ? '#0d1e33' : '#071d32',
                    padding: 10,
                    cornerRadius: 8,
                    callbacks: {
                        label: ctx => ' ₱' + Number(ctx.parsed).toLocaleString('en-US', { minimumFractionDigits: 2 })
                    }
                }
            }
        }
    });

    // ── Dynamic Theme Switcher Listener ──
    window.addEventListener('aquatica:themechange', function(e) {
        const isDark = e.detail && e.detail.theme === 'dark';
        if (window.myMonthlyChart) {
            if (window.myMonthlyChart.options.scales && window.myMonthlyChart.options.scales.y) {
                window.myMonthlyChart.options.scales.y.grid.color = isDark ? 'rgba(30, 58, 95, 0.7)' : 'rgba(226,232,240,0.7)';
            }
            if (window.myMonthlyChart.options.plugins && window.myMonthlyChart.options.plugins.tooltip) {
                window.myMonthlyChart.options.plugins.tooltip.backgroundColor = isDark ? '#0d1e33' : '#071d32';
            }
            window.myMonthlyChart.update();
        }
        if (window.myCategoryChart) {
            if (window.myCategoryChart.data.datasets && window.myCategoryChart.data.datasets[0]) {
                window.myCategoryChart.data.datasets[0].borderColor = isDark ? '#0d1e33' : '#ffffff';
            }
            if (window.myCategoryChart.options.plugins && window.myCategoryChart.options.plugins.tooltip) {
                window.myCategoryChart.options.plugins.tooltip.backgroundColor = isDark ? '#0d1e33' : '#071d32';
            }
            window.myCategoryChart.update();
        }
    });
});

function changePeriod(days) {
    const url = new URL(window.location.href);
    url.searchParams.set('days', days);
    window.location.href = url.toString();
}

function exportCSV() {
    const rows = <?= json_encode(array_map(function ($o) {
        return [
            $o['order_code'],
            $o['customer_name'],
            $o['customer_phone'],
            $o['fulfillment_type'],
            number_format((float)$o['subtotal'], 2),
            number_format((float)$o['delivery_fee'], 2),
            number_format((float)$o['total'], 2),
            $o['payment_status'],
            $o['order_status'],
            $o['created_at']
        ];
    }, $exportOrders)) ?>;

    const header = ['Order Code', 'Customer', 'Phone', 'Fulfillment', 'Subtotal', 'Delivery Fee', 'Total', 'Payment Status', 'Order Status', 'Created At'];
    const csv = [header.join(',')].concat(rows.map(r => r.map(cell => '"' + String(cell).replace(/"/g, '""') + '"').join(','))).join('\n');

    const blob = new Blob(['﻿' + csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'nasugbu_aquatica_orders_last_<?= (int)$days ?>_days.csv';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(link.href);
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
