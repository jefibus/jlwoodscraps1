<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Custom Wooden Order - JI Woods Craps</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark sticky-top" 
     style="background: rgba(0, 0, 0, 0.8); border-bottom: 2px solid #d4af37; z-index: 1030;">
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
        <li class="nav-item"><a class="nav-link" href="footer.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="customorder.php">Custom Orders</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
          <li class="nav-item"><a class="nav-link" href="order_history.php">Orders</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Hello, <?= $_SESSION['username']; ?></a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-lg">
        <div class="card-body">
          <h3 class="text-center mb-4">🪵 Custom Wooden Order</h3>
          <p class="text-muted text-center">Fill out the form below to create your personalized wooden product.</p>

          <form action="thankyou.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="productName" value="Custom Wooden Design">
            <input type="hidden" name="productPrice" value="To be quoted">

            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" name="fullname" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>

            <h5 class="mb-3">Address</h5>
            <div class="mb-3">
              <label for="region" class="form-label">Region</label>
              <input type="text" name="region" id="region" class="form-control" required placeholder="e.g., NCR">
            </div>
            <div class="mb-3">
              <label for="province" class="form-label">Province</label>
              <input type="text" name="province" id="province" class="form-control" required placeholder="e.g., Metro Manila">
            </div>
            <div class="mb-3">
              <label for="city" class="form-label">City/Municipality</label>
              <input type="text" name="city" id="city" class="form-control" required placeholder="e.g., Quezon City">
            </div>
            <div class="mb-3">
              <label for="barangay" class="form-label">Barangay</label>
              <input type="text" name="barangay" id="barangay" class="form-control" required placeholder="e.g., Commonwealth">
            </div>
            <div class="mb-3">
              <label for="postal_code" class="form-label">Postal Code (ZIP)</label>
              <input type="text" name="postal_code" id="postal_code" class="form-control" required placeholder="e.g., 1000">
              <small class="form-text text-muted">Look up your ZIP code at <a href="https://phlpost.gov.ph/zip-code-locator/" target="_blank">PHLPost</a>.</small>
            </div>
            <div class="mb-3">
              <label for="address_details" class="form-label">Street Address / Details</label>
              <textarea name="address_details" id="address_details" class="form-control" rows="3" required placeholder="House number, street, building, etc."></textarea>
            </div>

            <div class="mb-3">
              <label class="form-label">Wood Type</label>
              <select name="woodType" class="form-select" required>
                <option value="">-- Select --</option>
                <option value="Mahogany">Mahogany</option>
                <option value="Acacia">Acacia</option>
                <option value="Narra">Narra</option>
                <option value="Pine">Pine</option>
                <option value="Other">Other</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Preferred Size (in cm)</label>
              <input type="text" name="size" class="form-control" placeholder="e.g. 30 x 20 x 5">
            </div>
            <div class="mb-3">
              <label class="form-label">Engraving / Text (optional)</label>
              <input type="text" name="engraving" class="form-control" placeholder="e.g. Happy Anniversary, Juan & Maria">
            </div>
            <div class="mb-3">
              <label class="form-label">Special Instructions</label>
              <textarea name="instructions" class="form-control" rows="3" placeholder="Describe your design or request..."></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">Upload Design Sketch / Picture (optional)</label>
              <input type="file" name="designFile" class="form-control">
            </div>

            <button type="submit" class="btn btn-success w-100">Submit Custom Order</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>