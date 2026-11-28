<?php
session_start();
require_once __DIR__ . '/../../../config/db_con.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 1);
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $status = in_array($_POST['status'] ?? '', ['Active', 'Inactive']) ? $_POST['status'] : 'Active';
    $image = trim($_POST['image'] ?? '');

    if (!empty($_FILES['image_file']['name']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../../../assets/images/products/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $ext = pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION);
        $newFilename = 'prod_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $uploadDir . $newFilename)) {
            $image = 'assets/images/products/' . $newFilename;
        }
    }

    if ($id <= 0 || empty($name)) {
        $_SESSION['adm_error'] = "Valid ID and product name are required.";
    } else {
        if (!empty($image)) {
            $stmt = $conn->prepare("UPDATE products SET name = ?, category_id = ?, price = ?, stock = ?, description = ?, image = ?, status = ? WHERE id = ?");
            $stmt->bind_param("sidissii", $name, $category_id, $price, $stock, $description, $image, $status, $id);
        } else {
            $stmt = $conn->prepare("UPDATE products SET name = ?, category_id = ?, price = ?, stock = ?, description = ?, status = ? WHERE id = ?");
            $stmt->bind_param("sidisii", $name, $category_id, $price, $stock, $description, $status, $id);
        }

        if ($stmt->execute()) {
            $_SESSION['adm_success'] = "Product updated successfully!";
        } else {
            $_SESSION['adm_error'] = "Failed to update product: " . $conn->error;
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

header("Location: ../manage_products.php");
exit;

