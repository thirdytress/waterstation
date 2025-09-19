<?php
    require __DIR__ . '/classes/database.php';

$name = $_POST['name'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$order_type = $_POST['order_type'];
$pickup_option = $_POST['pickup_option'];
$payment_method = $_POST['payment_method'];
$products = $_POST['products'] ?? [];

$pdo->beginTransaction();

// Find or create customer
$stmt = $pdo->prepare("SELECT id FROM customers WHERE phone=?");
$stmt->execute([$phone]);
$customer = $stmt->fetch();

if ($customer) {
    $customer_id = $customer['id'];
} else {
    $stmt = $pdo->prepare("INSERT INTO customers (name, phone, address) VALUES (?,?,?)");
    $stmt->execute([$name, $phone, $address]);
    $customer_id = $pdo->lastInsertId();
}

$total = 0;
foreach ($products as $pid => $qty) {
    if ($qty > 0) {
        $stmt = $pdo->prepare("SELECT price FROM products WHERE id=?");
        $stmt->execute([$pid]);
        $price = $stmt->fetchColumn();
        $total += $price * $qty;
    }
}

$pickup_fee = 0;
if ($order_type === 'Refill' && $pickup_option === 'Yes') {
    $pickup_fee = 10.00;
}
$total += $pickup_fee;

// Insert order
$stmt = $pdo->prepare("INSERT INTO orders (customer_id, total_amount, payment_method, order_type, pickup_fee) VALUES (?,?,?,?,?)");
$stmt->execute([$customer_id, $total, $payment_method, $order_type, $pickup_fee]);
$order_id = $pdo->lastInsertId();

// Insert items
foreach ($products as $pid => $qty) {
    if ($qty > 0) {
        $stmt = $pdo->prepare("SELECT price FROM products WHERE id=?");
        $stmt->execute([$pid]);
        $price = $stmt->fetchColumn();
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)");
        $stmt->execute([$order_id, $pid, $qty, $price]);
    }
}

$pdo->commit();

header("Location: order_success.php?id=" . $order_id);
exit;
?>
