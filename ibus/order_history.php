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

// Handle cancellation
if (isset($_POST['cancel_order'])) {
    $order_id = $_POST['order_id'];
    $type = $_POST['type']; // 'standard' or 'custom'
    $table = ($type === 'standard') ? 'orders' : 'custom_orders';
    $stmt = $db->prepare("UPDATE $table SET status = 'Cancelled' WHERE id = ? AND user_id = ? AND status = 'Pending'");
    $stmt->execute([$order_id, $_SESSION['user_id']]);
    header("Location: order_history.php");
    exit();
}

// Fetch standard orders
$stmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$standard_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch custom orders
$stmt = $db->prepare("SELECT * FROM custom_orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$custom_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order History - JI Woods Craps</title>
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
  <h2 class="text-center mb-4">Your Order History</h2>

  <h4>Standard Orders</h4>
  <table class="table table-bordered bg-white">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Date</th>
        <th>Total</th>
        <th>Status</th>
        <th>Tracking</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($standard_orders)): ?>
        <tr><td colspan="6" class="text-center">No standard orders found.</td></tr>
      <?php else: ?>
        <?php foreach ($standard_orders as $order): ?>
          <tr>
            <td><?= $order['id']; ?></td>
            <td><?= $order['created_at']; ?></td>
            <td>₱<?= number_format($order['total'], 2); ?></td>
            <td><?= $order['status']; ?></td>
            <td><?= $order['tracking_number'] ? $order['tracking_number'] : 'Not available'; ?></td>
            <td>
              <a href="track_order.php?id=<?= $order['id']; ?>&type=standard" class="btn btn-sm btn-info">Track</a>
              <?php if ($order['status'] === 'Pending'): ?>
                <form method="POST" style="display:inline;">
                  <input type="hidden" name="order_id" value="<?= $order['id']; ?>">
                  <input type="hidden" name="type" value="standard">
                  <button type="submit" name="cancel_order" class="btn btn-sm btn-danger" onclick="return confirm('Cancel this order?')">Cancel</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>

  <h4>Custom Orders</h4>
  <table class="table table-bordered bg-white">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Date</th>
        <th>Wood Type</th>
        <th>Status</th>
        <th>Tracking</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($custom_orders)): ?>
        <tr><td colspan="6" class="text-center">No custom orders found.</td></tr>
      <?php else: ?>
        <?php foreach ($custom_orders as $order): ?>
          <tr>
            <td><?= $order['id']; ?></td>
            <td><?= $order['created_at']; ?></td>
            <td><?= $order['wood_type']; ?></td>
            <td><?= $order['status']; ?></td>
            <td><?= $order['tracking_number'] ? $order['tracking_number'] : 'Not available'; ?></td>
            <td>
              <a href="track_order.php?id=<?= $order['id']; ?>&type=custom" class="btn btn-sm btn-info">Track</a>
              <?php if ($order['status'] === 'Pending'): ?>
                <form method="POST" style="display:inline;">
                  <input type="hidden" name="order_id" value="<?= $order['id']; ?>">
                  <input type="hidden" name="type" value="custom">
                  <button type="submit" name="cancel_order" class="btn btn-sm btn-danger" onclick="return confirm('Cancel this order?')">Cancel</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>