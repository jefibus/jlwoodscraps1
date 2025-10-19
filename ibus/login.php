<?php
session_start();
require_once "init_db.php";

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['firstname'] . ' ' . $user['lastname'];
        header("Location: shop.php"); // redirect after successful login
        exit;
    } else {
        $message = "❌ Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | JI Woods Craps</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="col-md-5 mx-auto">
    <div class="card shadow p-4 rounded-4">
      <h3 class="text-center mb-4">Login</h3>
      <?php if ($message): ?><div class="alert alert-danger"><?= $message ?></div><?php endif; ?>
      <?php if (isset($_GET['registered'])): ?><div class="alert alert-success">✅ Registration successful! Please log in.</div><?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label>Email</label>
          <input name="email" type="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Password</label>
          <input name="password" type="password" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100">Login</button>
      </form>
      <p class="text-center mt-3">Don’t have an account? <a href="register.php">Register</a></p>
    </div>
  </div>
</div>
</body>
</html>
