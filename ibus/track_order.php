<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$host = 'localhost';
$dbname = 'jiwoods_db';
$username = 'root';
$password = '';

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

$id = $_GET['id'] ?? 0;
$type = $_GET['type'] ?? '';
$table = ($type === 'standard') ? 'orders' : 'custom_orders';

$stmt = $db->prepare("SELECT * FROM $table WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Order not found or you don't have access.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Track Order #<?= $id ?> - JI Woods Craps</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background: rgba(0, 0, 0, 0.8); border-bottom: 2px solid #d4af37; z-index: 1030;">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php" style="color: #d4af37; font-size: 1.5rem;">
      <i class="fas fa-dice"></i> JI Woods Craps
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
        <li class="nav-item"><a class="nav-link" href="customorder.php">Custom Orders</a></li>
        <li class="nav-item"><a class="nav-link" href="order_history.php">Orders</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Hello, <?= $_SESSION['username']; ?></a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-5">
  <h2 class="text-center mb-4">Track Order #<?= $id ?> (<?= ucfirst($type); ?>)</h2>
  <div class="card shadow-lg p-4">
    <p><strong>Date:</strong> <?= $order['created_at']; ?></p>
    <p><strong>Status:</strong> <?= $order['status']; ?></p>
    <p><strong>Tracking Number:</strong> <?= $order['tracking_number'] ? $order['tracking_number'] : 'Not available yet'; ?></p>
    <p><strong>Address:</strong> <?= nl2br($order['address']); ?></p>
    <p><strong>Postal Code:</strong> <?= $order['postal_code']; ?></p>
    <?php if ($type === 'standard'): ?>
      <p><strong>Total:</strong> ₱<?= number_format($order['total'], 2); ?></p>
      <p><strong>Items:</strong> <?= htmlspecialchars($order['items']); ?></p>
    <?php else: ?>
      <p><strong>Wood Type:</strong> <?= $order['wood_type']; ?></p>
      <p><strong>Size:</strong> <?= $order['size']; ?></p>
      <p><strong>Engraving:</strong> <?= $order['engraving']; ?></p>
      <p><strong>Instructions:</strong> <?= $order['instructions']; ?></p>
    <?php endif; ?>
    <div class="text-center mt-4">
      <a href="order_history.php" class="btn btn-secondary">Back to Orders</a>
    </div>
  </div>
</div>
</body>
</html>