<?php
session_start();
require_once __DIR__ . '/../../../config/db_con.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $icon = trim($_POST['icon'] ?? 'bi-tag');
    $description = trim($_POST['description'] ?? '');

    if ($id <= 0 || empty($name)) {
        $_SESSION['adm_error'] = "Valid ID and category name are required.";
    } else {
        $stmt = $conn->prepare("UPDATE categories SET name = ?, icon = ?, description = ? WHERE id = ?");
        $stmt->bind_param("sssi", $name, $icon, $description, $id);
        if ($stmt->execute()) {
            $_SESSION['adm_success'] = "Category updated successfully!";
        } else {
            $_SESSION['adm_error'] = "Failed to update category: " . $conn->error;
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

header("Location: ../manage_categories.php");
exit;

