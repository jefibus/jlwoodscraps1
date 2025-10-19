<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>JI Woods Craps - Handcrafted Wooden Gaming Gear</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --wood-light: #d7c9b8;
      --wood-medium: #a88a6e;
      --wood-dark: #7a5c48;
      --accent-gold: #d4af37;
      --text-dark: #3a2e26;
      --text-light: #f8f5f0;
    }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f7f3ef;
      color: var(--text-dark);
      overflow-x: hidden;
    }

    /* Navbar */
    .navbar {
      background: rgba(0, 0, 0, 0.85);
      border-bottom: 2px solid var(--accent-gold);
    }
    .navbar-brand {
      color: var(--accent-gold) !important;
      font-size: 1.8rem;
      letter-spacing: 1px;
    }
    .nav-link {
      color: #fff !important;
      transition: color 0.3s;
    }
    .nav-link:hover {
      color: var(--accent-gold) !important;
    }

    /* Hero Section */
    .hero {
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.7)),
                  url('https://images.unsplash.com/photo-1616627983297-4c24386a5c1e?auto=format&fit=crop&w=1350&q=80');
      background-size: cover;
      background-position: center;
      color: var(--text-light);
      text-align: center;
      padding: 8rem 1rem;
    }
    .hero h1 {
      font-size: 3.5rem;
      font-weight: 700;
      color: var(--accent-gold);
    }
    .hero p {
      font-size: 1.3rem;
      margin-bottom: 2rem;
      color: var(--wood-light);
    }
    .btn-primary {
      background: var(--accent-gold);
      border: none;
      padding: 12px 30px;
      border-radius: 50px;
      transition: all 0.3s;
      color: #000;
      font-weight: bold;
    }
    .btn-primary:hover {
      background: #c19a2a;
      transform: translateY(-3px);
    }

    /* Featured Section */
    .featured {
      background: #fff;
      padding: 5rem 0;
    }
    .featured h2 {
      text-align: center;
      font-weight: bold;
      color: var(--wood-dark);
      margin-bottom: 3rem;
    }
    .product-card {
      border: none;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 5px 20px rgba(0,0,0,0.15);
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .product-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.25);
    }
    .product-card img {
      height: 220px;
      object-fit: cover;
      width: 100%;
    }
    .product-card .card-body {
      text-align: center;
    }
    .product-card .card-title {
      color: var(--wood-dark);
      font-weight: 600;
      font-size: 1.2rem;
    }
    .product-card .price {
      color: var(--accent-gold);
      font-weight: 700;
    }

    /* Footer */
    footer {
      background: var(--wood-dark);
      color: var(--text-light);
      padding: 2rem 0;
    }
    footer a {
      color: var(--accent-gold);
      text-decoration: none;
    }
    footer a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">JI Woods Craps</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav ms-auto">
        <?php if (isset($_SESSION['user_id'])): ?>
          <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
          <li class="nav-item"><a class="nav-link" href="footer.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="customorder.php">Custom Orders</a></li>
          <li class="nav-item"><a class="nav-link" href="order_history.php">Orders</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Hello, <?= htmlspecialchars($_SESSION['username']); ?></a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero">
  <div class="container">
    <h1>Welcome to JI Woods Craps</h1>
    <p>Handcrafted Wooden Gaming Gear — Made with Precision and Passion</p>
    <?php if (isset($_SESSION['user_id'])): ?>
      <a href="shop.php" class="btn btn-primary btn-lg">Shop Now</a>
    <?php else: ?>
      <a href="login.php" class="btn btn-primary btn-lg">Login to Shop</a>
    <?php endif; ?>
  </div>
</section>

<!-- Featured Products -->
<section class="featured">
  <div class="container">
    <h2>Featured Wooden Crafts</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card product-card">
          <img src="http:c:\Users\RACHELLE IBUS\Pictures\DIY-Cabinet-Doors.jpg " alt="Wooden Dice Tray">
          <div class="card-body">
            <h5 class="card-title">Wooden Dice Tray</h5>
            <p class="price">₱1,299</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card product-card">
          <img src="https://images.unsplash.com/photo-1589820296156-2454b68e4d29?auto=format&fit=crop&w=800&q=80" alt="Luxury Card Holder">
          <div class="card-body">
            <h5 class="card-title">Luxury Card Holder</h5>
            <p class="price">₱899</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card product-card">
          <img src="https://images.unsplash.com/photo-1592078615290-9d3c5e9b4f13?auto=format&fit=crop&w=800&q=80" alt="Wooden Game Box">
          <div class="card-body">
            <h5 class="card-title">Classic Game Box</h5>
            <p class="price">₱1,599</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer>
  <div class="container text-center">
    <p class="mb-1">&copy; 2025 JI Woods Craps. All rights reserved.</p>
    <p>
      Follow us:
      <a href="#"><i class="fab fa-facebook mx-1"></i></a>
      <a href="#"><i class="fab fa-instagram mx-1"></i></a>
      <a href="#"><i class="fab fa-twitter mx-1"></i></a>
    </p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
