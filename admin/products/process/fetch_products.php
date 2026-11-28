<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../../config/db_con.php';

$products = [];
if ($conn) {
    $res = $conn->query("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $products[] = $row;
        }
    }
}

echo json_encode(['success' => true, 'data' => $products]);
exit;

