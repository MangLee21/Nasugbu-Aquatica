<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/db_con.php';
require_once __DIR__ . '/../includes/products_data.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = trim($_POST['product_id'] ?? '');
    $qty        = max(1, (int)($_POST['quantity'] ?? 1));

    if (empty($_SESSION['user_id'])) {
        $loginUrl = '../authentication/login.php';
        $msg = 'Please log in first to add items to your cart.';
        $_SESSION['toast'] = ['type' => 'error', 'message' => $msg];

        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'redirect' => $loginUrl, 'message' => $msg]);
            exit;
        }
        header("Location: $loginUrl");
        exit;
    }

    $userId = (int)$_SESSION['user_id'];
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $targetId = is_numeric($product_id) ? (int)$product_id : (preg_match('/(\d+)/', $product_id, $m) ? (int)$m[1] : null);
    $dbProductId = null;
    $productName = '';
    $productPrice = 0.0;
    $productStock = 0;
    $productCategory = 'General';
    $productImage = '';

    if ($conn) {
        if ($targetId !== null) {
            $stmt = $conn->prepare("SELECT p.id, p.name, p.price, p.stock, p.image, c.name AS cat_name FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE p.id = ? LIMIT 1");
            $stmt->bind_param("i", $targetId);
            $stmt->execute();
            $pRow = $stmt->get_result()->fetch_assoc();
            $stmt->close();
        }
        if (empty($pRow)) {
            $stmt = $conn->prepare("SELECT p.id, p.name, p.price, p.stock, p.image, c.name AS cat_name FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE p.name = ? LIMIT 1");
            $stmt->bind_param("s", $product_id);
            $stmt->execute();
            $pRow = $stmt->get_result()->fetch_assoc();
            $stmt->close();
        }
        if (!empty($pRow)) {
            $dbProductId     = (int)$pRow['id'];
            $productName     = $pRow['name'];
            $productPrice    = (float)$pRow['price'];
            $productStock    = (int)$pRow['stock'];
            $productCategory = $pRow['cat_name'] ?? 'General';
            $productImage    = $pRow['image'] ?? '';
        }
    }

    if (!$dbProductId) {
        foreach ($allProducts as $p) {
            if ($p['id'] === $product_id || strcasecmp($p['name'], $product_id) === 0) {
                $productName     = $p['name'];
                $productPrice    = (float)$p['price'];
                $productStock    = (int)$p['stock'];
                $productCategory = $p['category'] ?? 'General';
                $productImage    = $p['image'] ?? '';
                if ($targetId !== null) $dbProductId = $targetId;
                break;
            }
        }
    }

    if (empty($productImage) && !empty($allProducts)) {
        foreach ($allProducts as $p) {
            if ((isset($p['id']) && $p['id'] === $product_id) || strcasecmp($p['name'], $productName) === 0) {
                $productImage = $p['image'] ?? '';
                break;
            }
        }
    }

    if ($dbProductId && $productStock > 0) {
        $cartKey = 'P' . str_pad((string)$dbProductId, 3, '0', STR_PAD_LEFT);

        if ($conn) {
            $chk = $conn->prepare("SELECT quantity FROM cart_items WHERE user_id = ? AND product_id = ? LIMIT 1");
            $chk->bind_param("ii", $userId, $dbProductId);
            $chk->execute();
            $row = $chk->get_result()->fetch_assoc();
            $chk->close();

            $currQty = $row ? (int)$row['quantity'] : 0;
            $newQty = min($productStock, $currQty + $qty);

            $ins = $conn->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE quantity = ?");
            $ins->bind_param("iiii", $userId, $dbProductId, $newQty, $newQty);
            $ins->execute();
            $ins->close();
        } else {
            $currQty = isset($_SESSION['cart'][$cartKey]) ? (int)$_SESSION['cart'][$cartKey]['qty'] : 0;
            $newQty = min($productStock, $currQty + $qty);
        }

        $finalImage = resolveProductImageUrl($productImage, $productName, $cartKey);

        $_SESSION['cart'][$cartKey] = [
            'id'         => $cartKey,
            'product_id' => $dbProductId,
            'name'       => $productName,
            'category'   => $productCategory,
            'price'      => $productPrice,
            'image'      => $finalImage,
            'qty'        => $newQty
        ];

        $toastMsg = $productName . ' added to cart';
        $_SESSION['toast'] = ['type' => 'success', 'message' => $toastMsg];

        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => true, 'message' => $toastMsg, 'cart_count' => count($_SESSION['cart'])]);
            exit;
        }
    } elseif ($dbProductId && $productStock <= 0) {
        $toastMsg = 'Sorry, this item is out of stock.';
        $_SESSION['toast'] = ['type' => 'error', 'message' => $toastMsg];

        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => $toastMsg, 'cart_count' => count($_SESSION['cart'])]);
            exit;
        }
    }
}

$redirect = $_SERVER['HTTP_REFERER'] ?? '../shop.php';
header("Location: $redirect");
exit;



