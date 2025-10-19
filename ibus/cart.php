<?php
session_start();
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = 0;

// Function to determine text color based on background brightness
function getContrastColor($hexColor) {
    $hex = str_replace("#", "", $hexColor);
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));
    $brightness = (($r * 299) + ($g * 587) + ($b * 114)) / 1000;
    return ($brightness > 125) ? "#000000" : "#ffffff";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart - JI Woods Craps</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
        rel="stylesheet"
    >

    <style>
        body {
            background: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }
        .cart-container {
            margin-top: 50px;
            margin-bottom: 50px;
        }
        .cart-card {
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 25px;
        }
        .cart-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .product-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }
        .cart-info h5 {
            font-weight: 600;
            margin-bottom: 10px;
        }
        .cart-info p {
            margin-bottom: 6px;
        }
        .btn-back, .btn-checkout {
            margin-top: 25px;
            margin-right: 10px;
        }
        h2 {
            font-weight: 700;
            color: #212529;
        }
        h4.total {
            margin-top: 30px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container cart-container">
    <h2 class="mb-4 text-center">🛒 Your Cart</h2>

    <?php if (empty($cart)): ?>
        <div class="alert alert-info text-center py-4">
            Your cart is empty.
        </div>
        <div class="text-center">
            <a href="shop.php" class="btn btn-primary btn-back">Back to Shop</a>
        </div>

    <?php else: ?>
        <div class="row">
            <?php foreach ($cart as $item): 
                $subtotal = $item['price'] * $item['quantity'];
                $total += $subtotal;
                $color = isset($item['color']) ? $item['color'] : '#0d6efd';
                $textColor = getContrastColor($color);
            ?>
            <div class="col-md-4">
                <div class="cart-card" style="background: <?= htmlspecialchars($color) ?>; color: <?= htmlspecialchars($textColor) ?>;">
                    <img 
                        src="<?= htmlspecialchars($item['image']) ?>" 
                        class="product-img" 
                        alt="<?= htmlspecialchars($item['name']) ?>"
                    >
                    <div class="p-3 cart-info">
                        <h5><?= htmlspecialchars($item['name']) ?></h5>
                        <p>Price: ₱<?= number_format($item['price'], 2) ?></p>
                        <p>Quantity: <?= htmlspecialchars($item['quantity']) ?></p>
                        <p>Subtotal: ₱<?= number_format($subtotal, 2) ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center">
            <h4 class="total">Total: ₱<?= number_format($total, 2) ?></h4>
            <a href="shop.php" class="btn btn-secondary btn-back">Back to Shop</a>
            <a href="checkout.php" class="btn btn-success btn-checkout">Proceed to Checkout</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
