<?php
session_start();
require_once __DIR__ . '/../../../config/db_con.php';

$id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);

if ($id > 0) {
    // Get current status
    $stmt = $conn->prepare("SELECT status, name FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $prod = $res->fetch_assoc();
    $stmt->close();

    if ($prod) {
        $newStatus = ($prod['status'] === 'Active') ? 'Inactive' : 'Active';
        $up = $conn->prepare("UPDATE products SET status = ? WHERE id = ?");
        $up->bind_param("si", $newStatus, $id);
        if ($up->execute()) {
            $actionWord = ($newStatus === 'Active') ? 'shown (Active)' : 'hidden (Inactive)';
            $_SESSION['adm_success'] = "Product '{$prod['name']}' is now {$actionWord}.";
            $success = true;
            $msg = $_SESSION['adm_success'];
        } else {
            $_SESSION['adm_error'] = "Failed to update status: " . $conn->error;
            $success = false;
            $msg = $_SESSION['adm_error'];
        }
        $up->close();
    } else {
        $_SESSION['adm_error'] = "Product not found.";
        $success = false;
        $msg = $_SESSION['adm_error'];
        $newStatus = null;
    }
} else {
    $_SESSION['adm_error'] = "Invalid product ID.";
    $success = false;
    $msg = $_SESSION['adm_error'];
    $newStatus = null;
}

if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    echo json_encode([
        'success' => $success,
        'message' => $msg,
        'new_status' => $newStatus ?? null,
        'id' => $id
    ]);
    unset($_SESSION['adm_success'], $_SESSION['adm_error']);
    exit;
}

header("Location: ../manage_products.php");
exit;
