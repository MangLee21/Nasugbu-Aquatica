<?php
/**
 * Nasugbu Aquatica - Place Customer Order
 * Validates the submitted delivery info, creates an order + order items, clears the cart,
 * then redirects to the order confirmation page.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/db_con.php';
require_once __DIR__ . '/../includes/order_pricing.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['place_order_btn'] ?? '') !== '1') {
    header('Location: ../checkout.php');
    exit;
}

// ---- Collect & sanitize input ----
$fullName      = trim($_POST['full_name'] ?? '');
$contactNumber = trim($_POST['contact_number'] ?? '');
$email         = trim($_POST['email'] ?? '');
$address       = trim($_POST['delivery_address'] ?? '');
$orderNote     = trim($_POST['order_note'] ?? '');
$paymentMethod = trim($_POST['payment_method'] ?? '');

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    $_SESSION['checkout_error'] = 'Your cart is empty.';
    header('Location: ../checkout.php');
    exit;
}

if (!$conn) {
    $_SESSION['checkout_error'] = 'The store database is unavailable. Please try again shortly.';
    header('Location: ../checkout.php');
    exit;
}

// ---- Validate required fields ----
$errors = [];
if ($fullName === '')    $errors[] = 'Full name is required.';
if ($contactNumber === '') $errors[] = 'Contact number is required.';
if ($address === '')     $errors[] = 'Delivery address is required.';
if ($paymentMethod !== 'Cash on Delivery') {
    $errors[] = 'Please select a valid payment method.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) && $email !== '') {
    $errors[] = 'Please enter a valid email address.';
}
if ($errors) {
    $_SESSION['checkout_error'] = implode(' ', $errors);
    header('Location: ../checkout.php');
    exit;
}

// ---- Determine customer_id if logged in ----
$customerId = null;
if (!empty($_SESSION['user_id'])) {
    $customerLookup = $conn->prepare("SELECT id FROM customers WHERE user_id = ? LIMIT 1");
    $userId = (int) $_SESSION['user_id'];
    $customerLookup->bind_param("i", $userId);
    $customerLookup->execute();
    $customerRow = $customerLookup->get_result()->fetch_assoc();
    $customerLookup->close();
    if ($customerRow) {
        $customerId = (int) $customerRow['id'];
    }
}

// Make mysqli throw exceptions (same behaviour on every PHP version) so we can roll back cleanly.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Everything below is ONE transaction: either the order AND all its items are saved, or nothing is.
    $conn->begin_transaction();

    // Re-read each cart item from the database so the receipt uses current names,
    // prices and stock instead of values that may have gone stale in the session.
    $productLookup = $conn->prepare("SELECT id, name, price, stock FROM products WHERE id = ? AND status = 'Active' LIMIT 1 FOR UPDATE");
    $orderLines = [];
    $subtotal = 0.0;
    foreach ($cart as $cartKey => $item) {
        $productDbId = (int)($item['product_id'] ?? 0);
        if ($productDbId <= 0) {
            $cartId = (string)($item['id'] ?? $cartKey);
            if (preg_match('/(\\d+)/', $cartId, $matches)) {
                $productDbId = (int)$matches[1];
            }
        }
        if ($productDbId <= 0) {
            throw new DomainException('A product in your cart is no longer available. Please review your cart.');
        }

        $productLookup->bind_param('i', $productDbId);
        $productLookup->execute();
        $product = $productLookup->get_result()->fetch_assoc();
        if (!$product) {
            throw new DomainException('A product in your cart is no longer available. Please review your cart.');
        }

        $quantity = max(1, (int)($item['qty'] ?? 1));
        if ((int)$product['stock'] < $quantity) {
            throw new DomainException($product['name'] . ' does not have enough stock for the quantity in your cart. Please update your cart.');
        }

        $unitPrice = (float)$product['price'];
        $lineTotal = $unitPrice * $quantity;
        $subtotal += $lineTotal;
        $orderLines[] = [
            'product_id' => (int)$product['id'],
            'name' => $product['name'],
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'line_total' => $lineTotal,
        ];
    }
    $productLookup->close();

    $deliveryFee = aquaticaDeliveryFee((float)$subtotal);
    $total = $subtotal + $deliveryFee;

    // ---- Generate order code NA-<number> (based on the highest existing number) ----
    $nextNum = 1;
    $res = $conn->query("SELECT MAX(CAST(SUBSTRING(order_code, 4) AS UNSIGNED)) AS max_num FROM orders WHERE order_code REGEXP '^NA-[0-9]+$' FOR UPDATE");
    if ($res && ($row = $res->fetch_assoc()) && $row['max_num'] !== null) {
        $nextNum = (int)$row['max_num'] + 1;
    }
    $orderCode = 'NA-' . str_pad((string)$nextNum, 4, '0', STR_PAD_LEFT);

    // ---- Insert order (Delivery because the customer gave a delivery address and pays the delivery fee) ----
    $fulfillment = 'Delivery';
    $noteValue   = ($orderNote === '') ? null : $orderNote;
    $stmt = $conn->prepare("INSERT INTO orders (order_code, customer_id, customer_name, customer_phone, delivery_address, fulfillment_type, order_note, subtotal, delivery_fee, total, payment_method, payment_status, order_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Unpaid', 'Pending')");
    $stmt->bind_param("sisssssddds", $orderCode, $customerId, $fullName, $contactNumber, $address, $fulfillment, $noteValue, $subtotal, $deliveryFee, $total, $paymentMethod);
    $stmt->execute();
    $orderId = $stmt->insert_id;
    $stmt->close();

    // ---- Insert order items using database product IDs and current prices ----
    $itemStmt    = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, line_total) VALUES (?, ?, ?, ?, ?, ?)");

    foreach ($orderLines as $line) {
        $productDbId = $line['product_id'];
        $name = $line['name'];
        $unitPrice = $line['unit_price'];
        $qty = $line['quantity'];
        $lineTotal = $line['line_total'];
        $itemStmt->bind_param("iisdid", $orderId, $productDbId, $name, $unitPrice, $qty, $lineTotal);
        $itemStmt->execute();
    }
    $itemStmt->close();

    $conn->commit();
} catch (Throwable $e) {
    try { $conn->rollback(); } catch (Throwable $ignored) {}
    error_log('Nasugbu Aquatica place_order failed: ' . $e->getMessage());
    $_SESSION['checkout_error'] = $e instanceof DomainException
        ? $e->getMessage()
        : 'Failed to place your order. Please try again.';
    header('Location: ../checkout.php');
    exit;
}

// ---- Clear the cart from session and database ----
$_SESSION['cart'] = [];
if (!empty($_SESSION['user_id']) && $conn) {
    $clearCartStmt = $conn->prepare("DELETE FROM cart_items WHERE user_id = ?");
    $clearCartStmt->bind_param("i", $userId);
    $clearCartStmt->execute();
    $clearCartStmt->close();
}

// ---- Redirect to confirmation (the confirmation page itself is the success message) ----
header("Location: ../order_confirmation.php?order=" . urlencode($orderCode));
exit;
