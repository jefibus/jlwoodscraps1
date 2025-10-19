<?php
$pdo = new PDO("mysql:host=localhost;dbname=jiwoods_db", "root", "");
$stmt = $pdo->query("SELECT * FROM orders ORDER BY id DESC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Orders List</h2>
<table border="1" cellpadding="8" cellspacing="0">
<tr>
    <th>ID</th>
    <th>Customer</th>
    <th>Contact</th>
    <th>Address</th>
    <th>Total</th>
    <th>Status</th>
    <th>Date</th>
</tr>
<?php foreach ($orders as $order): ?>
<tr>
    <td><?= $order['id']; ?></td>
    <td><?= htmlspecialchars($order['full_name']); ?></td>
    <td><?= htmlspecialchars($order['contact_number']); ?></td>
    <td><?= htmlspecialchars($order['complete_address']); ?></td>
    <td>₱<?= number_format($order['total_amount'], 2); ?></td>
    <td><?= $order['status']; ?></td>
    <td><?= $order['order_date']; ?></td>
</tr>
<?php endforeach; ?>
</table>
