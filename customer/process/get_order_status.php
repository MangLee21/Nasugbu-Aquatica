<?php
/**
 * Nasugbu Aquatica - Get Order Status API (JSON)
 * Returns the current order_status and payment_status for real-time polling.
 */
header('Content-Type: application/json');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/db_con.php';

$orderId = (int)($_GET['id'] ?? 0);
if ($orderId <= 0 || !$conn) {
    echo json_encode(['success' => false, 'message' => 'Invalid order ID']);
    exit;
}

$stmt = $conn->prepare("SELECT id, order_code, order_status, payment_status, updated_at FROM orders WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $orderId);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$res) {
    echo json_encode(['success' => false, 'message' => 'Order not found']);
    exit;
}

echo json_encode([
    'success'        => true,
    'order_id'       => (int)$res['id'],
    'order_code'     => $res['order_code'],
    'order_status'   => $res['order_status'],
    'payment_status' => $res['payment_status'],
    'updated_at'     => $res['updated_at']
]);
exit;
