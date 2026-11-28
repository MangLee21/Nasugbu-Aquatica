<?php
session_start();
require_once __DIR__ . '/../../config/db_con.php'; // $conn (mysqli) defined here

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_btn'])) {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "Please enter both email and password.";
        header("Location: ../login.php");
        exit();
    }

    $stmt = $conn->prepare("SELECT id, full_name, email, password_hash, role FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password_hash'])) {
            $_SESSION['user_id']   = $row['id'];
            $_SESSION['full_name'] = $row['full_name'];
            $_SESSION['email']     = $row['email'];
            $_SESSION['role']      = $row['role'];

            $loggedInUserId = (int)$row['id'];
            $stmt->close();

            // Restore cart_items from database into $_SESSION['cart']
            if ($conn) {
                require_once __DIR__ . '/../../customer/includes/products_data.php';
                $cStmt = $conn->prepare("
                    SELECT c.product_id, c.quantity, p.name, p.price, p.image, cat.name AS category_name 
                    FROM cart_items c 
                    JOIN products p ON p.id = c.product_id 
                    LEFT JOIN categories cat ON cat.id = p.category_id 
                    WHERE c.user_id = ?
                ");
                $cStmt->bind_param("i", $loggedInUserId);
                $cStmt->execute();
                $cRes = $cStmt->get_result();
                $_SESSION['cart'] = [];
                while ($cRow = $cRes->fetch_assoc()) {
                    $pKey = 'P' . str_pad((string)$cRow['product_id'], 3, '0', STR_PAD_LEFT);
                    $img = resolveProductImageUrl($cRow['image'], $cRow['name'], $pKey);
                    $_SESSION['cart'][$pKey] = [
                        'id'         => $pKey,
                        'product_id' => (int)$cRow['product_id'],
                        'name'       => $cRow['name'],
                        'category'   => $cRow['category_name'] ?? 'General',
                        'price'      => (float)$cRow['price'],
                        'image'      => $img,
                        'qty'        => (int)$cRow['quantity']
                    ];
                }
                $cStmt->close();
            }

            // Redirect base sa role ng user
            if ($row['role'] === 'admin') {
                header("Location: ../../admin/dashboard.php");
            } else {
                header("Location: ../../index.php");
            }
            exit();
        } else {
            $_SESSION['error'] = "Incorrect password.";
        }
    } else {
        $_SESSION['error'] = "No account found with that email.";
    }

    $stmt->close();
    header("Location: ../login.php");
    exit();
} else {
    header("Location: ../login.php");
    exit();
}