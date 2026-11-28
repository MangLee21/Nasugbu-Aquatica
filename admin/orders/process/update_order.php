<?php
session_start();
require_once __DIR__ . '/../../../config/db_con.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $payment_status = in_array($_POST['payment_status'] ?? '', ['Paid', 'Unpaid']) ? $_POST['payment_status'] : 'Unpaid';
    $order_status = in_array($_POST['order_status'] ?? '', ['Pending', 'Processing', 'Ready', 'Completed', 'Cancelled']) ? $_POST['order_status'] : 'Pending';

    if ($id <= 0) {
        $_SESSION['adm_error'] = "Invalid order ID.";
    } else {
        $stmt = $conn->prepare("UPDATE orders SET payment_status = ?, order_status = ?, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("ssi", $payment_status, $order_status, $id);
        if ($stmt->execute()) {
            $_SESSION['adm_success'] = "Order #$id status updated to $order_status ($payment_status)!";
        } else {
            $_SESSION['adm_error'] = "Failed to update order: " . $conn->error;
        }
        $stmt->close();
    }
}

if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    echo json_encode([
        'success' => empty($_SESSION['adm_error']),
        'message' => $_SESSION['adm_success'] ?? $_SESSION['adm_error'] ?? ''
    ]);
    unset($_SESSION['adm_success'], $_SESSION['adm_error']);
    exit;
}

header("Location: ../manage_orders.php");
exit;

