<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../../config/db_con.php';

$orders = [];
$summary = ['total_orders' => 0, 'total_sales' => 0];
if ($conn) {
    $summaryRes = $conn->query("SELECT COUNT(*) AS total_orders, COALESCE(SUM(CASE WHEN order_status <> 'Cancelled' THEN total ELSE 0 END), 0) AS total_sales FROM orders");
    if ($summaryRes && $summaryRow = $summaryRes->fetch_assoc()) {
        $summary = [
            'total_orders' => (int)$summaryRow['total_orders'],
            'total_sales' => (float)$summaryRow['total_sales'],
        ];
    }

    $res = $conn->query("SELECT order_code, customer_name, created_at, total, payment_status, order_status FROM orders ORDER BY created_at DESC LIMIT 6");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $orders[] = $row;
        }
    }
}

echo json_encode(['success' => true, 'data' => $orders, 'summary' => $summary]);
exit;

