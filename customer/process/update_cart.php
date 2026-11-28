<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/db_con.php';
require_once __DIR__ . '/../includes/products_data.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = trim($_POST['product_id'] ?? '');
    $qty        = (int)($_POST['quantity'] ?? 1);
    $userId     = (int)($_SESSION['user_id'] ?? 0);

    $targetId = is_numeric($product_id) ? (int)$product_id : (preg_match('/(\d+)/', $product_id, $m) ? (int)$m[1] : null);

    if ($product_id !== '') {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$product_id]);
            if ($userId > 0 && $targetId !== null && $conn) {
                $del = $conn->prepare("DELETE FROM cart_items WHERE user_id = ? AND product_id = ?");
                $del->bind_param("ii", $userId, $targetId);
                $del->execute();
                $del->close();
            }
            $_SESSION['toast'] = ['type' => 'success', 'message' => 'Item removed'];
        } else {
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['qty'] = $qty;
            }
            if ($userId > 0 && $targetId !== null && $conn) {
                $upd = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE user_id = ? AND product_id = ?");
                $upd->bind_param("iii", $qty, $userId, $targetId);
                $upd->execute();
                $upd->close();
            }
            $_SESSION['toast'] = ['type' => 'success', 'message' => 'Cart updated'];
        }
    }
}

$redirect = $_SERVER['HTTP_REFERER'] ?? '../cart.php';
header("Location: $redirect");
exit;


