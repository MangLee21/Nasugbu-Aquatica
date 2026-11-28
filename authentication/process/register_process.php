<?php
session_start();
require_once __DIR__ . '/../../config/db_con.php'; // $conn (mysqli) defined here

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register_btn'])) {
    $full_name      = trim($_POST['full_name'] ?? '');
    $email          = trim($_POST['email'] ?? '');
    $contact_number = trim($_POST['contact_number'] ?? '');
    $address        = trim($_POST['address'] ?? '');
    $password       = $_POST['password'] ?? '';

    if (empty($full_name) || empty($email) || empty($contact_number) || empty($password)) {
        $_SESSION['error'] = "Please fill in all fields.";
        header("Location: ../register.php");
        exit();
    }

    // Check kung existing na ang email
    $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        $_SESSION['error'] = "Email is already registered.";
        $checkStmt->close();
        header("Location: ../register.php");
        exit();
    }
    $checkStmt->close();

    // Hash password at i-insert sa database
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $role = 'customer';

    $conn->begin_transaction();

    try {
        $insertStmt = $conn->prepare("INSERT INTO users (full_name, email, contact_number, password_hash, role) VALUES (?, ?, ?, ?, ?)");
        if (!$insertStmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        $insertStmt->bind_param("sssss", $full_name, $email, $contact_number, $password_hash, $role);

        if (!$insertStmt->execute()) {
            throw new Exception("Users insertion failed: " . $insertStmt->error);
        }

        // Kunin ang user_id gamit ang insert_id
        $user_id = $conn->insert_id;
        $insertStmt->close();

        // Awtomatikong i-insert ang profile sa customers table gamit ang $user_id (insert_id)
        $custStmt = $conn->prepare("INSERT INTO customers (user_id, name, phone, address) VALUES (?, ?, ?, ?)");
        if (!$custStmt) {
            throw new Exception("Prepare customers failed: " . $conn->error);
        }
        $custStmt->bind_param("isss", $user_id, $full_name, $contact_number, $address);

        if (!$custStmt->execute()) {
            throw new Exception("Customers insertion failed: " . $custStmt->error);
        }
        $custStmt->close();

        // I-commit ang database transaction kapag parehong tagumpay
        $conn->commit();

        $_SESSION['success'] = "Account created successfully! Please login.";
        header("Location: ../login.php");
        exit();
    } catch (Throwable $e) {
        $conn->rollback();
        $_SESSION['error'] = "Registration failed. Please try again.";
        header("Location: ../register.php");
        exit();
    }
} else {
    header("Location: ../register.php");
    exit();
}
