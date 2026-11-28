<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/db_con.php';

$remove_id = trim($_GET['id'] ?? $_POST['id'] ?? $_GET['remove'] ?? '');
$userId    = (int)($_SESSION['user_id'] ?? 0);
$success   = false;

$targetId = is_numeric($remove_id) ? (int)$remove_id : (preg_match('/(\d+)/', $remove_id, $m) ? (int)$m[1] : null);

if ($remove_id !== '') {
    if (isset($_SESSION['cart'][$remove_id])) {
        unset($_SESSION['cart'][$remove_id]);
    }
    if ($userId > 0 && $targetId !== null && $conn) {
        $del = $conn->prepare("DELETE FROM cart_items WHERE user_id = ? AND product_id = ?");
        $del->bind_param("ii", $userId, $targetId);
        $del->execute();
        $del->close();
    }
    $_SESSION['toast'] = [
        'type'    => 'success',
        'message' => 'Item removed'
    ];
    $success = true;
}

if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success'    => $success,
        'message'    => 'Item removed',
        'cart_count' => isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0
    ]);
    exit;
}

$redirect = $_SERVER['HTTP_REFERER'] ?? '../cart.php';
header("Location: $redirect");
exit;


