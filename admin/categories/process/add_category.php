<?php
session_start();
require_once __DIR__ . '/../../../config/db_con.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $icon = trim($_POST['icon'] ?? 'bi-tag');
    $description = trim($_POST['description'] ?? '');

    if (empty($name)) {
        $_SESSION['adm_error'] = "Category name is required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO categories (name, icon, description) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $icon, $description);
        if ($stmt->execute()) {
            $_SESSION['adm_success'] = "Category '$name' created successfully!";
        } else {
            $_SESSION['adm_error'] = "Failed to add category: " . $conn->error;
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

