<?php
session_start();
require_once __DIR__ . '/../../../config/db_con.php';

$id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);

if ($id > 0) {
    // Check if product is in any order
    $chk = $conn->prepare("SELECT COUNT(*) AS c FROM order_items WHERE product_id = ?");
    $chk->bind_param("i", $id);
    $chk->execute();
    $cnt = $chk->get_result()->fetch_assoc()['c'] ?? 0;
    $chk->close();

    if ($cnt > 0) {
        // Soft delete / archive by setting status to Inactive
        $stmt = $conn->prepare("UPDATE products SET status = 'Inactive' WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        $_SESSION['adm_success'] = "Product is linked to previous customer orders, so its status was set to Inactive (Archived).";
    } else {
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $_SESSION['adm_success'] = "Product deleted permanently!";
        } else {
            $_SESSION['adm_error'] = "Failed to delete product: " . $conn->error;
        }
        $stmt->close();
    }
} else {
    $_SESSION['adm_error'] = "Invalid product ID.";
}

if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    echo json_encode([
        'success' => empty($_SESSION['adm_error']),
        'message' => $_SESSION['adm_success'] ?? $_SESSION['adm_error'] ?? ''
    ]);
    unset($_SESSION['adm_success'], $_SESSION['adm_error']);
    exit;
}

header("Location: ../manage_products.php");
exit;

