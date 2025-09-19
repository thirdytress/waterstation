<?php
require __DIR__ . '/classes/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->execute([$status, $id]);
}

$orders = $pdo->query("SELECT o.*, c.name, c.phone FROM orders o JOIN customers c ON o.customer_id=c.id ORDER BY o.created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Admin Panel</title></head>
<body>
    <h1>Admin Panel</h1>
    <table border="1">
        <tr>
            <th>ID</th><th>Customer</th><th>Phone</th><th>Total</th><th>Status</th><th>Action</th>
        </tr>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td><?= $o['id'] ?></td>
                <td><?= htmlspecialchars($o['name']) ?></td>
                <td><?= htmlspecialchars($o['phone']) ?></td>
                <td>₱<?= number_format($o['total_amount'],2) ?></td>
                <td><?= $o['status'] ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="id" value="<?= $o['id'] ?>">
                        <select name="status">
                            <option value="Pending" <?= $o['status']==='Pending'?'selected':'' ?>>Pending</option>
                            <option value="Out for Delivery" <?= $o['status']==='Out for Delivery'?'selected':'' ?>>Out for Delivery</option>
                            <option value="Delivered" <?= $o['status']==='Delivered'?'selected':'' ?>>Delivered</option>
                        </select>
                        <button type="submit">Update</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
