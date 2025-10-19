<?php
// admin_dashboard.php - Admin dashboard with role-based access control

session_start();

// Restrict access to admins only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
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

// Handle order status update
if (isset($_POST['update_status']) && isset($_POST['order_id']) && isset($_POST['status'])) {
    $order_id = htmlspecialchars($_POST['order_id']);
    $status = htmlspecialchars($_POST['status']);
    $stmt = $db->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $order_id]);
}

// Fetch orders
$status_filter = isset($_GET['status']) ? htmlspecialchars($_GET['status']) : '';
$orders_query = "SELECT id, customer_name, total, status FROM orders";
if ($status_filter) {
    $orders_query .= " WHERE status = ?";
}
$stmt = $db->prepare($orders_query);
$stmt->execute($status_filter ? [$status_filter] : []);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch custom orders
$custom_orders = $db->query("SELECT id, customer_name, wood_type, status FROM custom_orders")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - JI Woods Craps</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .dashboard-card { margin: 20px 0; }
        .table-responsive { margin-top: 15px; }
        .status-btn { margin-right: 5px; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background: rgba(0, 0, 0, 0.8); border-bottom: 2px solid #d4af37; z-index: 1030;">
    <div class="container">
        <a class="navbar-brand fw-bold" href="admin_dashboard.php" style="color: #d4af37; font-size: 1.5rem;">
            <i class="fas fa-dice"></i> JI Woods Craps Admin
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <h2 class="text-center my-4 text-success">Admin Dashboard</h2>

    <!-- Order Summary -->
    <div class="card dashboard-card shadow-lg p-4">
        <h4>Order Summary</h4>
        <div class="mb-3">
            <a href="admin_dashboard.php?status=Pending" class="btn btn-warning status-btn">Pending</a>
            <a href="admin_dashboard.php?status=Shipped" class="btn btn-info status-btn">Shipped</a>
            <a href="admin_dashboard.php?status=Delivered" class="btn btn-success status-btn">Delivered</a>
            <a href="admin_dashboard.php" class="btn btn-secondary">All</a>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer Name</th>
                        <th>Total (PHP)</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= $order['id']; ?></td>
                        <td><?= htmlspecialchars($order['customer_name']); ?></td>
                        <td><?= number_format($order['total'], 2); ?></td>
                        <td><?= htmlspecialchars($order['status']); ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="order_id" value="<?= $order['id']; ?>">
                                <select name="status" class="form-select" style="width: auto; display: inline-block;">
                                    <option value="Pending" <?= $order['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Shipped" <?= $order['status'] === 'Shipped' ? 'selected' : ''; ?>>Shipped</option>
                                    <option value="Delivered" <?= $order['status'] === 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-primary btn-sm">Update</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Custom Orders -->
    <div class="card dashboard-card shadow-lg p-4">
        <h4>Custom Orders</h4>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer Name</th>
                        <th>Wood Type</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($custom_orders as $order): ?>
                    <tr>
                        <td><?= $order['id']; ?></td>
                        <td><?= htmlspecialchars($order['customer_name']); ?></td>
                        <td><?= htmlspecialchars($order['wood_type']); ?></td>
                        <td><?= htmlspecialchars($order['status']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>