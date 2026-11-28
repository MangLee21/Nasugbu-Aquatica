<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../../config/db_con.php';

$customers = [];
if ($conn) {
    $res = $conn->query("SELECT c.*, u.email, COUNT(o.id) AS total_orders, IFNULL(SUM(o.total), 0) AS total_spent FROM customers c LEFT JOIN users u ON c.user_id = u.id LEFT JOIN orders o ON c.id = o.customer_id GROUP BY c.id ORDER BY c.id ASC");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $customers[] = $row;
        }
    }
}

echo json_encode(['success' => true, 'data' => $customers]);
exit;

