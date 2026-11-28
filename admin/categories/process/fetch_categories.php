<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../../config/db_con.php';

$categories = [];
if ($conn) {
    $res = $conn->query("SELECT c.*, COUNT(p.id) AS product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id ORDER BY c.id ASC");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $categories[] = $row;
        }
    }
}

echo json_encode(['success' => true, 'data' => $categories]);
exit;

