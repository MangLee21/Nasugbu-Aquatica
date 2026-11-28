<?php
/**
 * Nasugbu Aquatica - Place Order (Cash on Delivery)
 * Validates the submitted delivery info, creates an order + order items, clears the cart,
 * then redirects to the order confirmation page.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/db_con.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['place_order_btn'])) {
    header('Location: ../checkout.php');
    exit;
}

// ---- Collect & sanitize input ----
$fullName      = trim($_POST['full_name'] ?? '');
$contactNumber = trim($_POST['contact_number'] ?? '');
$email         = trim($_POST['email'] ?? '');
$address       = trim($_POST['delivery_address'] ?? '');
$orderNote     = trim($_POST['order_note'] ?? '');
$paymentMethod = 'Cash on Delivery';

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    $_SESSION['checkout_error'] = 'Your cart is empty.';
    header('Location: ../checkout.php');
    exit;
}

// ---- Validate required fields ----
$errors = [];
if ($fullName === '')    $errors[] = 'Full name is required.';
if ($contactNumber === '') $errors[] = 'Contact number is required.';
if ($address === '')     $errors[] = 'Delivery address is required.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL) && $email !== '') {
    $errors[] = 'Please enter a valid email address.';
}
if ($errors) {
    $_SESSION['checkout_error'] = implode(' ', $errors);
    header('Location: ../checkout.php');
    exit;
}

// ---- Compute totals ----
$subtotal = 0.0;
foreach ($cart as $item) {
    $subtotal += (float)$item['price'] * (int)$item['qty'];
}
$deliveryFee = 50.00;
$total = $subtotal + $deliveryFee;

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

    // ---- Insert order items ----
    // The cart uses codes like "P001" while products.id is an integer, so (int)"P001" would be 0 and break the
    // foreign key. Look the product up by name instead; if it isn't in the DB, store NULL (allowed by the schema).
    $findProduct = $conn->prepare("SELECT id FROM products WHERE name = ? LIMIT 1");
    $itemStmt    = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, line_total) VALUES (?, ?, ?, ?, ?, ?)");

    foreach ($cart as $item) {
        $name      = (string)($item['name'] ?? 'Unknown Product');
        $qty       = max(1, (int)$item['qty']);
        $unitPrice = (float)$item['price'];
        $lineTotal = $unitPrice * $qty;

        $productDbId = null;
        $findProduct->bind_param("s", $name);
        $findProduct->execute();
        $found = $findProduct->get_result()->fetch_assoc();
        if ($found) {
            $productDbId = (int)$found['id'];
        }

        // bind_param needs real variables (not casts/expressions) because it binds by reference.
        $itemStmt->bind_param("iisdid", $orderId, $productDbId, $name, $unitPrice, $qty, $lineTotal);
        $itemStmt->execute();
    }
    $findProduct->close();
    $itemStmt->close();

    $conn->commit();
} catch (Throwable $e) {
    try { $conn->rollback(); } catch (Throwable $ignored) {}
    error_log('Nasugbu Aquatica place_order failed: ' . $e->getMessage());
    $_SESSION['checkout_error'] = 'Failed to place your order. Please try again.';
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