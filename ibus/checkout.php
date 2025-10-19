<?php
session_start();
require 'db_connect.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

// Redirect if cart is empty
if(empty($_SESSION['cart'])){
    header("Location: shop.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$stmt = $db->prepare("SELECT firstname, lastname, email, contact_number, street, barangay, municipality, province, country FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Pre-fill variables
$firstname = $user['firstname'] ?? '';
$lastname = $user['lastname'] ?? '';
$fullname = trim("$firstname $lastname");
$email = $user['email'] ?? '';
$contact_number = $user['contact_number'] ?? '';
$street = $user['street'] ?? '';
$barangay = $user['barangay'] ?? '';
$municipality = $user['municipality'] ?? '';
$province = $user['province'] ?? '';
$country = $user['country'] ?? 'Philippines';

// Calculate cart total
$total = 0;
foreach($_SESSION['cart'] as $item){
    $total += $item['price'] * $item['quantity'];
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get submitted form data
    $customer_name = trim($_POST['customer_name']);
    $email = trim($_POST['email']);
    $region = trim($_POST['region']);
    $province = trim($_POST['province']);
    $city = trim($_POST['city']);
    $barangay = trim($_POST['barangay']);
    $street = trim($_POST['street']);
    $postal_code = trim($_POST['postal_code']);
    $contact_number = trim($_POST['contact_number']);
    $payment_method = $_POST['payment_method'];

    // Split name into firstname and lastname
    $name_parts = explode(' ', $customer_name, 2);
    $firstname = $name_parts[0] ?? '';
    $lastname = $name_parts[1] ?? '';

    // Full address
    $address = "$region, $province, $city, $barangay, $postal_code";

    // JSON encode items
    $items_json = json_encode($_SESSION['cart']);

    // 🟢 Update user profile info (so it's remembered next checkout)
    $update_user = $db->prepare("UPDATE users 
        SET firstname=?, lastname=?, email=?, contact_number=?, street=?, barangay=?, municipality=?, province=?, country=? 
        WHERE id=?");
    $update_user->execute([$firstname, $lastname, $email, $contact_number, $street, $barangay, $city, $province, $region, $user_id]);

    // 🟢 Insert order record
    $stmt = $db->prepare("INSERT INTO orders 
        (user_id, customer_name, email, address, payment_method, items, total, status, region, province, city, barangay, postal_code)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->execute([$user_id, $customer_name, $email, $address, $payment_method, $items_json, $total, 'Pending', $region, $province, $city, $barangay, $postal_code]);

    // 🟢 Store order details for thank-you page
    $_SESSION['order'] = [
        'tracking_number' => 'ORD' . strtoupper(uniqid()),
        'created_at' => date('Y-m-d H:i:s'),
        'customer_name' => $customer_name,
        'email' => $email,
        'payment_method' => $payment_method,
        'items' => $items_json,
        'total' => $total
    ];

    // Clear cart
    unset($_SESSION['cart']);
    header("Location: thankyou.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Checkout</h2>
    <div class="row">
        <!-- LEFT: Checkout Form -->
        <div class="col-md-7">
            <form method="POST">
                <div class="mb-3">
                    <label>Full Name</label>
                    <input type="text" name="customer_name" class="form-control" required value="<?= htmlspecialchars($fullname) ?>">
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($email) ?>">
                </div>

                <h5>Delivery Address</h5>
                <div class="mb-3">
                    <label>Region / Country</label>
                    <input type="text" name="region" class="form-control" required value="<?= htmlspecialchars($country) ?>">
                </div>
                <div class="mb-3">
                    <label>Province</label>
                    <input type="text" name="province" class="form-control" required value="<?= htmlspecialchars($province) ?>">
                </div>
                <div class="mb-3">
                    <label>City / Municipality</label>
                    <input type="text" name="city" class="form-control" required value="<?= htmlspecialchars($municipality) ?>">
                </div>
                <div class="mb-3">
                    <label>Barangay</label>
                    <input type="text" name="barangay" class="form-control" required value="<?= htmlspecialchars($barangay) ?>">
                </div>
                <div class="mb-3">
                    <label>Street</label>
                    <input type="text" name="street" class="form-control" value="<?= htmlspecialchars($street) ?>">
                </div>
                <div class="mb-3">
                    <label>Postal Code</label>
                    <input type="text" name="postal_code" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Contact Number</label>
                    <input type="text" name="contact_number" class="form-control" required value="<?= htmlspecialchars($contact_number) ?>">
                </div>

                <h5>Payment Method</h5>
                <div class="mb-3">
                    <select name="payment_method" class="form-control" required>
                        <option value="Cash on Delivery">Cash on Delivery</option>
                        <option value="GCash">GCash</option>
                        <option value="Paymaya">Paymaya</option>
                        <option value="Fund Transfer">Fund Transfer</option>
                    </select>
                </div>

                <button class="btn btn-success w-100" type="submit">Place Order</button>
            </form>
        </div>

        <!-- RIGHT: Cart Summary -->
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <?php foreach($_SESSION['cart'] as $item): ?>
                        <div class="d-flex justify-content-between mb-2 border-bottom pb-2">
                            <div>
                                <strong><?= htmlspecialchars($item['name']) ?></strong><br>
                                <small>Qty: <?= htmlspecialchars($item['quantity']) ?></small>
                            </div>
                            <div>₱<?= number_format($item['price'] * $item['quantity'], 2) ?></div>
                        </div>
                    <?php endforeach; ?>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total:</strong>
                        <strong>₱<?= number_format($total, 2) ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Optional Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
