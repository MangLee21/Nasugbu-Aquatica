<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../../config/db_con.php';

$orders = [];
if ($conn) {
    $res = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $orders[] = $row;
        }
    }
}

echo json_encode(['success' => true, 'data' => $orders]);
exit;

