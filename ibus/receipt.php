<?php
session_start();
$host = 'localhost';
$dbname = 'jiwoods_db';
$username = 'root';
$password = '';

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

if (!isset($_GET['order_id'])) {
    echo "<script>alert('No order found!'); window.location='shop.php';</script>";
    exit();
}

$order_id = $_GET['order_id'];

// Fetch order info
$stmt = $db->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo "<script>alert('Order not found!'); window.location='shop.php';</script>";
    exit();
}

// Fetch ordered items
$stmt_items = $db->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt_items->execute([$order_id]);
$items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt | JI Woods Crafts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow p-4">
        <h3 class="text-center mb-4">Order Receipt</h3>

        <h5>Order Details</h5>
        <p><strong>Order ID:</strong> <?= $order['id']; ?></p>
        <p><strong>Full Name:</strong> <?= htmlspecialchars($order['full_name']); ?></p>
        <p><strong>Contact Number:</strong> <?= htmlspecialchars($order['contact_number']); ?></p>
        <p><strong>Address:</strong> <?= htmlspecialchars($order['address']); ?></p>
        <p><strong>Payment Method:</strong> <?= htmlspecialchars($order['payment_method']); ?></p>
        <p><strong>Date:</strong> <?= $order['created_at']; ?></p>

        <h5 class="mt-4">Ordered Items</h5>
        <ul class="list-group mb-3">
            <?php foreach ($items as $item): ?>
                <li class="list-group-item d-flex justify-content-between">
                    <span><?= htmlspecialchars($item['product_name']); ?> (x<?= $item['quantity']; ?>)</span>
                    <strong>₱<?= number_format($item['subtotal'], 2); ?></strong>
                </li>
            <?php endforeach; ?>
        </ul>

        <h4 class="text-end">Total: ₱<?= number_format($order['total_amount'], 2); ?></h4>

        <div class="text-center mt-4">
            <button onclick="window.print()" class="btn btn-outline-primary">Print Receipt</button>
            <a href="shop.php" class="btn btn-secondary">Back to Shop</a>
        </div>
    </div>
</div>
</body>
</html>
