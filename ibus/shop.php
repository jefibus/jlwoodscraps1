<?php
session_start();
require 'db_connect.php';

$products = $db->query("SELECT * FROM products")->fetchAll(PDO::FETCH_ASSOC);

// Handle Add to Cart
if(isset($_POST['add_to_cart'])){
    $product_id = $_POST['product_id'];
    $product = $db->prepare("SELECT * FROM products WHERE id=?");
    $product->execute([$product_id]);
    $p = $product->fetch(PDO::FETCH_ASSOC);

    if(!$p) die("Product not found");

    $cart_item = [
        'id' => $p['id'],
        'name' => $p['name'],
        'price' => $p['price'],
        'image' => $p['image'],
        'quantity' => 1
    ];

    if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    $_SESSION['cart'][] = $cart_item;
    header("Location: cart.php");
    exit;
}

// Function to decide text color based on background brightness
function getContrastColor($hexColor) {
    $hex = str_replace("#", "", $hexColor);
    $r = hexdec(substr($hex,0,2));
    $g = hexdec(substr($hex,2,2));
    $b = hexdec(substr($hex,4,2));
    $brightness = (($r*299)+($g*587)+($b*114))/1000;
    return ($brightness > 125) ? "#000000" : "#ffffff";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Shop - JI Woods Crafts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5e9da;
        }

        /* ========== HEADER STYLES ========== */
        header {
            background: linear-gradient(145deg, #8b5a2b, #a97448);
            color: #fff;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
            border-bottom: 3px solid #4b2e05;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        header::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://www.transparenttextures.com/patterns/wood-pattern.png');
            opacity: 0.15;
            z-index: 0;
        }

        header * {
            position: relative;
            z-index: 1;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            letter-spacing: 1px;
            text-shadow: 1px 1px 2px #00000055;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            margin-left: 25px;
            font-size: 1.1rem;
            font-weight: 500;
            transition: color 0.3s, transform 0.2s;
        }

        nav a:hover {
            color: #ffd27f;
            transform: scale(1.05);
        }

        /* ========== CARD STYLES ========== */
        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            color: #fff;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }
        .btn-add {
            border: none;
            border-radius: 5px;
            padding: 8px 15px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .btn-add:hover {
            transform: scale(1.05);
            opacity: 0.9;
        }
        .card-img-top {
            object-fit: cover;
            height: 200px;
            background: #fff;
        }
    </style>
</head>
<body>

<!-- 🌲 WOODEN HEADER -->
<header>
    <div class="logo">JI Woods Crafts</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<!-- 🛒 SHOP SECTION -->
<div class="container mt-5">
    <h2 class="mb-4">Shop</h2>
    <div class="row">
        <?php foreach($products as $p): ?>
            <?php 
                $color = isset($p['color']) ? $p['color'] : '#0d6efd'; 
                $textColor = getContrastColor($color);
            ?>
            <div class="col-md-4">
                <div class="card mb-4" style="background: <?= $color ?>;">
                    <img src="<?= $p['image']; ?>" class="card-img-top" alt="">
                    <div class="card-body" style="color: <?= $textColor ?>;">
                        <h5 class="card-title"><?= $p['name']; ?></h5>
                        <p class="card-text">₱<?= number_format($p['price'],2); ?></p>
                        <form method="POST">
                            <input type="hidden" name="product_id" value="<?= $p['id']; ?>">
                            <button class="btn-add" style="background: <?= $textColor ?>; color: <?= $color ?>;" type="submit" name="add_to_cart">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <a href="cart.php" class="btn btn-success">Go to Cart</a>
</div>

</body>
</html>
