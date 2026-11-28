<?php
session_start();
require_once __DIR__ . '/../../../config/db_con.php';

$id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);

if ($id > 0) {
    // Check if products exist in this category
    $chk = $conn->prepare("SELECT COUNT(*) AS c FROM products WHERE category_id = ?");
    $chk->bind_param("i", $id);
    $chk->execute();
    $cnt = $chk->get_result()->fetch_assoc()['c'] ?? 0;
    $chk->close();

    if ($cnt > 0) {
        $_SESSION['adm_error'] = "Cannot delete category: $cnt products are currently assigned to it.";
    } else {
        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $_SESSION['adm_success'] = "Category deleted successfully!";
        } else {
            $_SESSION['adm_error'] = "Failed to delete category: " . $conn->error;
        }
        $stmt->close();
    }
} else {
    $_SESSION['adm_error'] = "Invalid category ID.";
}

if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    echo json_encode([
        'success' => empty($_SESSION['adm_error']),
        'message' => $_SESSION['adm_success'] ?? $_SESSION['adm_error'] ?? ''
    ]);
    unset($_SESSION['adm_success'], $_SESSION['adm_error']);
    exit;
}

header("Location: ../manage_categories.php");
exit;

