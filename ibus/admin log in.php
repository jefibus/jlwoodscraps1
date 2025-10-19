<?php
// admin_login.php - Admin login page

session_start();

// Redirect logged-in admins to dashboard
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
    header("Location: admin_dashboard.php");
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

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Validate inputs
    if (empty($email) || empty($password)) {
        $error = "All fields are required!";
    } else {
        // Fetch admin by email and check role
        $stmt = $db->prepare("SELECT id, firstname, lastname, email, password, role FROM users WHERE email = ? AND role = 'admin'");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['username'] = $user['firstname'] . ' ' . $user['lastname'];
            $_SESSION['role'] = $user['role'];

            // Redirect to admin dashboard
            header("Location: admin_dashboard.php");
            exit;
        } else {
            $error = "Invalid email or password, or not an admin account!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login - JI Woods Craps</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --accent-gold: #d4af37;
      --text-light: #f8f5f0;
      --wood-dark: #7a5c48;
    }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(rgba(122, 92, 72, 0.85), rgba(122, 92, 72, 0.9)), 
                  repeating-linear-gradient(135deg, var(--wood-dark) 0px, var(--wood-dark) 20px, #a88a6e 20px, #a88a6e 40px);
      color: var(--text-light);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
    }
    .login-card {
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(10px);
      border-radius: 15px;
      padding: 40px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
      border: 1px solid var(--accent-gold);
      max-width: 400px;
      width: 100%;
    }
    .login-card h2 {
      color: var(--accent-gold);
      text-align: center;
      margin-bottom: 30px;
    }
    .form-control {
      border-radius: 50px;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid var(--accent-gold);
      color: var(--text-light);
    }
    .form-control::placeholder { color: rgba(248, 245, 240, 0.7); }
    .btn-primary {
      background: var(--accent-gold);
      border: none;
      border-radius: 50px;
      font-weight: bold;
      transition: all 0.3s ease;
    }
    .btn-primary:hover {
      background: #c19a2a;
      transform: translateY(-3px);
    }
    .error-msg { color: #ffcccc; text-align: center; }
    .position-relative i { cursor: pointer; color: var(--accent-gold); }
  </style>
</head>
<body>
  <div class="login-card">
    <h2><i class="fas fa-sign-in-alt me-2"></i> Admin Login</h2>
    
    <?php if ($error): ?>
      <div class="error-msg mb-3"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
      <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Email Address" required>
      </div>
      <div class="mb-3 position-relative">
        <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
        <i class="fas fa-eye position-absolute top-50 end-0 translate-middle-y me-3" id="togglePassword"></i>
      </div>
      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
    <p class="text-center mt-3">Customer? <a href="login.php" style="color: var(--accent-gold);">Login as Customer</a></p>
  </div>

  <script>
    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function() {
      const type = document.getElementById('password').type === 'password' ? 'text' : 'password';
      document.getElementById('password').type = type;
      this.classList.toggle('fa-eye-slash');
    });
  </script>
</body>
</html>