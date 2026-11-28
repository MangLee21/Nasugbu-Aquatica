<?php
$currentPage = 'monitoring';
$pageTitle = 'Aquarium Monitoring';
$baseUrl = '../../';

require_once __DIR__ . '/../../config/db_con.php';

// Handle manual test reading submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_reading'])) {
    $temp = (float)($_POST['temperature'] ?? 26.5);
    $status = $_POST['sensor_status'] ?? 'Connected';
    $conn->query("INSERT INTO temperature_data (temperature, sensor_status, created_at) VALUES ($temp, '$status', NOW())");
    $_SESSION['adm_success'] = "New temperature reading recorded: $temp °C";
    header("Location: aquarium_monitoring.php");
    exit;
}

// Fetch latest temperature reading
$latestTemp = 28.5;
$tempStatus = 'Normal';
$rTemp = $conn->query("SELECT temperature, sensor_status, created_at FROM temperature_data ORDER BY id DESC LIMIT 1");
if ($rTemp && $row = $rTemp->fetch_assoc()) {
    $latestTemp = (float)$row['temperature'];
    if ($latestTemp > 30.0) $tempStatus = 'Attention: High';
    elseif ($latestTemp < 24.0) $tempStatus = 'Attention: Low';
    else $tempStatus = 'Optimal';
}

require_once __DIR__ . '/../includes/header.php';
?>

<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;margin-bottom:20px;">
    <div>
        <h2 class="admin-section-title" style="font-size:1.25rem;font-weight:700;margin:0;">IoT Aquarium Water Parameters</h2>
        <p style="color:var(--adm-text-muted);font-size:0.85rem;margin:3px 0 0;">Real-time automated ESP32 telemetry for fish health and water stability.</p>
    </div>
    <div style="display:flex;gap:10px;">
        <button type="button" class="btn-adm btn-adm-secondary" onclick="location.reload()">
            <i class="bi bi-arrow-clockwise"></i> Refresh Telemetry
        </button>
        <button type="button" class="btn-adm btn-adm-primary" onclick="openModal('addReadingModal')">
            <i class="bi bi-plus-circle"></i> Log Reading
        </button>
    </div>
</div>

<?php if (isset($_SESSION['adm_success'])): ?>
    <div class="adm-alert-success">
        <i class="bi bi-check-circle-fill"></i><span><?= htmlspecialchars($_SESSION['adm_success']); unset($_SESSION['adm_success']); ?></span>
    </div>
<?php endif; ?>

<!-- 3 Monitoring Sensor Metric Cards -->
<section class="kpi-grid kpi-grid-3">
    <!-- Temperature -->
    <div class="kpi-card" style="border-left:4px solid #0ea5a8;">
        <div class="kpi-icon-box" style="background:#e6f7f2;color:#0ea5a8;">
            <i class="bi bi-thermometer-half"></i>
        </div>
        <div class="kpi-content">
            <span class="kpi-value"><?= number_format($latestTemp, 1) ?> °C</span>
            <span class="kpi-label">Water Temperature · <b style="color:<?= $latestTemp > 30 ? '#d97706' : '#059669' ?>;"><?= $tempStatus ?></b></span>
        </div>
    </div>

    <!-- Turbidity / Water Clarity -->
    <div class="kpi-card" style="border-left:4px solid #0284c7;">
        <div class="kpi-icon-box" style="background:#e0f2fe;color:#0284c7;">
            <i class="bi bi-droplet-half"></i>
        </div>
        <div class="kpi-content">
            <span class="kpi-value">Clear</span>
            <span class="kpi-label">Water Clarity (Turbidity) · <b>98% purity</b></span>
        </div>
    </div>

    <!-- Water Level -->
    <div class="kpi-card" style="border-left:4px solid #10b981;">
        <div class="kpi-icon-box" style="background:#ecfdf5;color:#10b981;">
            <i class="bi bi-water"></i>
        </div>
        <div class="kpi-content">
            <span class="kpi-value">88 %</span>
            <span class="kpi-label">Tank Water Level · <b>Stable Depth</b></span>
        </div>
    </div>
</section>

<!-- Sensor Telemetry History Table & Real-time Graph -->
<div class="dashboard-grid">
    <div class="admin-card">
        <div class="card-header-flex">
            <h2 class="card-title-main">Temperature Trend (°C)</h2>
            <span class="badge-status badge-paid">Live Sensor</span>
        </div>
        <div style="position:relative;height:280px;width:100%;">
            <canvas id="tempChart"></canvas>
        </div>
    </div>

    <div class="admin-card">
        <div class="card-header-flex">
            <h2 class="card-title-main">Sensor Status</h2>
        </div>
        <div style="display:flex;flex-direction:column;gap:14px;">
            <div class="sensor-status-item">
                <div>
                    <strong>ESP32 Microcontroller</strong>
                    <div style="font-size:0.78rem;color:#64748b;">Wi-Fi Station · 192.168.1.45</div>
                </div>
                <span class="badge-status badge-paid">Online</span>
            </div>

            <div class="sensor-status-item">
                <div>
                    <strong>DS18B20 Temp Probe</strong>
                    <div style="font-size:0.78rem;color:#64748b;">Submerged in Main Tank</div>
                </div>
                <span class="badge-status badge-paid">Active</span>
            </div>

            <div class="sensor-status-item">
                <div>
                    <strong>Turbidity Optical Sensor</strong>
                    <div style="font-size:0.78rem;color:#64748b;">Filter Chamber</div>
                </div>
                <span class="badge-status badge-paid">Active</span>
            </div>

            <div class="sensor-status-item">
                <div>
                    <strong>Ultrasonic Depth Meter</strong>
                    <div style="font-size:0.78rem;color:#64748b;">Tank Rim</div>
                </div>
                <span class="badge-status badge-paid">Active</span>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Log Manual Reading -->
<div class="modal-overlay" id="addReadingModal">
    <div class="modal-card">
        <div class="modal-header">
            <h3><i class="bi bi-thermometer-sun me-2"></i> Log Temperature Reading</h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('addReadingModal')">&times;</button>
        </div>
        <form action="aquarium_monitoring.php" method="POST">
            <input type="hidden" name="add_reading" value="1">
            <div class="modal-body">
                <div class="form-group-adm">
                    <label>Water Temperature (°C) *</label>
                    <input type="number" step="0.1" name="temperature" class="form-control-adm" value="27.5" required>
                    <small style="color:#64748b;font-size:0.75rem;">Standard tropical community range is 24.0°C – 28.0°C.</small>
                </div>
                <div class="form-group-adm">
                    <label>Sensor Hardware Status</label>
                    <select name="sensor_status" class="form-control-adm">
                        <option value="Connected">Connected (Normal)</option>
                        <option value="Disconnected">Disconnected (Testing)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-adm btn-adm-secondary" onclick="closeModal('addReadingModal')">Cancel</button>
                <button type="submit" class="btn-adm btn-adm-primary">Save Reading</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('tempChart').getContext('2d');
    const isInitialDark = document.documentElement.getAttribute('data-theme') === 'dark';

    window.myTempChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['12:00 PM', '02:00 PM', '04:00 PM', '06:00 PM', '08:00 PM', '10:00 PM'],
            datasets: [{
                label: 'Temperature (°C)',
                data: [26.8, 27.2, 28.1, 28.5, 29.0, <?= $latestTemp ?>],
                borderColor: '#0ea5a8',
                backgroundColor: 'rgba(14, 165, 168, 0.12)',
                borderWidth: 3,
                tension: 0.35,
                fill: true,
                pointRadius: 4,
                pointBackgroundColor: '#0ea5a8'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#94a3b8', font: { family: 'Poppins', size: 11 } }
                },
                y: {
                    min: 20,
                    max: 35,
                    ticks: {
                        color: '#94a3b8',
                        font: { family: 'Poppins', size: 11 },
                        callback: v => v + ' °C'
                    },
                    grid: {
                        color: isInitialDark ? 'rgba(30, 58, 95, 0.7)' : 'rgba(226, 232, 240, 0.7)',
                        drawBorder: false
                    }
                }
            },
            plugins: {
                tooltip: {
                    backgroundColor: isInitialDark ? '#0d1e33' : '#071d32',
                    padding: 10,
                    cornerRadius: 8
                }
            }
        }
    });

    window.addEventListener('aquatica:themechange', function(e) {
        if (!window.myTempChart) return;
        const isDark = e.detail && e.detail.theme === 'dark';
        if (window.myTempChart.options.scales && window.myTempChart.options.scales.y) {
            window.myTempChart.options.scales.y.grid.color = isDark ? 'rgba(30, 58, 95, 0.7)' : 'rgba(226, 232, 240, 0.7)';
        }
        if (window.myTempChart.options.plugins && window.myTempChart.options.plugins.tooltip) {
            window.myTempChart.options.plugins.tooltip.backgroundColor = isDark ? '#0d1e33' : '#071d32';
        }
        window.myTempChart.update();
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
