<?php
require __DIR__ . '/classes/database.php';  
$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT o.*, c.name, c.phone, c.address FROM orders o JOIN customers c ON o.customer_id=c.id WHERE o.id=?");
$stmt->execute([$id]);
$order = $stmt->fetch();

$stmt = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id=p.id WHERE oi.order_id=?");
$stmt->execute([$id]);
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Order Success</title></head>
<body>
    <h1>Order Successful</h1>
    <p>Order ID: <?= $order['id'] ?></p>
    <p>Name: <?= htmlspecialchars($order['name']) ?></p>
    <p>Phone: <?= htmlspecialchars($order['phone']) ?></p>
    <p>Address: <?= htmlspecialchars($order['address']) ?></p>
    <p>Order Type: <?= $order['order_type'] ?></p>
    <p>Pickup Fee: ₱<?= number_format($order['pickup_fee'],2) ?></p>
    <p>Total: ₱<?= number_format($order['total_amount'],2) ?></p>

    <h3>Items</h3>
    <ul>
        <?php foreach ($items as $i): ?>
            <li><?= $i['quantity'] ?> × <?= htmlspecialchars($i['name']) ?> (₱<?= $i['price'] ?>)</li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
