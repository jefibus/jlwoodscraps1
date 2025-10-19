<?php
session_start();
if(!isset($_SESSION['order'])){
    header("Location: shop.php");
    exit;
}
$order = $_SESSION['order'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Thank You</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
<h2>🎉 Thank You for Your Order!</h2>
<p>Receipt No: <?= $order['tracking_number']; ?></p>
<p>Date: <?= $order['created_at']; ?></p>
<p>Billed To: <?= $order['customer_name']; ?> (<?= $order['email']; ?>)</p>
<p>Payment Method: <?= $order['payment_method']; ?></p>
<h4>Items</h4>
<table class="table">
<tr><th>Product</th><th>Price</th><th>Qty</th><th>Amount</th></tr>
<?php 
$items = json_decode($order['items'], true);
foreach($items as $item):
?>
<tr>
<td><?= $item['name']; ?></td>
<td>₱<?= number_format($item['price'],2); ?></td>
<td><?= $item['quantity']; ?></td>
<td>₱<?= number_format($item['price']*$item['quantity'],2); ?></td>
</tr>
<?php endforeach; ?>
<tr>
<td colspan="3">Total</td>
<td>₱<?= number_format($order['total'],2); ?></td>
</tr>
</table>
<a href="shop.php" class="btn btn-primary">Back to Shop</a>
</div>
</body>
</html>
