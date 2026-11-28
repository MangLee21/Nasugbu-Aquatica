<?php
/**
 * Seed order_items with line items that sum exactly to each order's subtotal.
 * Idempotent: truncates order_items first, then rebuilds from the products table.
 */
require_once __DIR__ . '/../config/db_con.php';

$items = [
    // order_id => [ [product_id, quantity], ... ]
    1 => [ [14, 1], [8, 2] ],              // NA-1003: 540 + 165*2 = 870
    2 => [ [6, 1], [8, 1], [9, 1] ],      // NA-1015: 150 + 165 + 95 = 410
    3 => [ [7, 1], [9, 1] ],              // NA-1013: 120 + 95 = 215
    4 => [ [17, 2] ],                     // NA-1011: 210*2 = 420
    5 => [ [5, 2] ],                      // NA-1012: 85*2 = 170
    6 => [ [17, 1], [10, 1] ],            // NA-1024: 210 + 140 = 350
];

$conn->query("SET FOREIGN_KEY_CHECKS = 0");
$conn->query("TRUNCATE TABLE order_items");
$conn->query("SET FOREIGN_KEY_CHECKS = 1");

$stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, line_total) VALUES (?, ?, ?, ?, ?, ?)");

foreach ($items as $orderId => $lines) {
    foreach ($lines as [$productId, $qty]) {
        $p = $conn->query("SELECT name, price FROM products WHERE id = " . (int)$productId)->fetch_assoc();
        if (!$p) { echo "Missing product id $productId\n"; continue; }
        $lineTotal = (float)$p['price'] * (int)$qty;
        $stmt->bind_param("iisdid", $orderId, $productId, $p['name'], $p['price'], $qty, $lineTotal);
        $stmt->execute();
        echo "Order $orderId: {$p['name']} x$qty = ₱" . number_format($lineTotal, 2) . "\n";
    }
}
$stmt->close();

// Verify each order's items sum to its subtotal
$res = $conn->query("SELECT o.id, o.order_code, o.subtotal, COALESCE(SUM(oi.line_total),0) AS items_total FROM orders o LEFT JOIN order_items oi ON oi.order_id = o.id GROUP BY o.id ORDER BY o.id ASC");
echo "\nVerification:\n";
while ($r = $res->fetch_assoc()) {
    $ok = abs((float)$r['subtotal'] - (float)$r['items_total']) < 0.01 ? 'OK' : 'MISMATCH';
    echo "{$r['order_code']}: subtotal={$r['subtotal']} items_total={$r['items_total']} [$ok]\n";
}
echo "Done seeding order_items.\n";
