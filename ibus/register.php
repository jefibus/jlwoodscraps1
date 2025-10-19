<?php
session_start();
require_once "init_db.php";

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $barangay = trim($_POST['barangay'] ?? '');
    $municipality = trim($_POST['municipality'] ?? '');
    $province = trim($_POST['province'] ?? '');
    $country = 'Philippines';
    $contact_number = trim($_POST['contact_number'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!$firstname || !$lastname || !$email || !$password || !$confirm_password) {
        $message = "⚠️ Please fill out all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "⚠️ Invalid email format.";
    } elseif ($password !== $confirm_password) {
        $message = "⚠️ Passwords do not match.";
    } else {
        $check = $db->prepare("SELECT * FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->rowCount() > 0) {
            $message = "⚠️ Email already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $username = strtolower($firstname . '.' . $lastname);

            $stmt = $db->prepare("
                INSERT INTO users (firstname, lastname, barangay, municipality, province, country, contact_number, username, email, password)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $firstname, $lastname, $barangay, $municipality, $province,
                $country, $contact_number, $username, $email, $hashed_password
            ]);

            header("Location: login.php?registered=1");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register | JI Woods Craps</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-5">
  <div class="col-md-6 mx-auto">
    <div class="card shadow p-4 rounded-4">
      <h3 class="text-center mb-4">Create Account</h3>
      <?php if ($message): ?><div class="alert alert-danger"><?= $message ?></div><?php endif; ?>

      <form method="POST">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label>First Name</label>
            <input name="firstname" class="form-control" required>
          </div>
          <div class="col-md-6 mb-3">
            <label>Last Name</label>
            <input name="lastname" class="form-control" required>
          </div>
        </div>

        <div class="mb-3">
          <label>Barangay</label>
          <input name="barangay" class="form-control">
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label>Province</label>
            <select name="province" id="province" class="form-select" required>
              <option value="">Select Province</option>
            </select>
          </div>
          <div class="col-md-6 mb-3">
            <label>Municipality</label>
            <select name="municipality" id="municipality" class="form-select" required>
              <option value="">Select Municipality</option>
            </select>
          </div>
        </div>

        <div class="mb-3">
          <label>Contact Number (+63)</label>
          <input name="contact_number" class="form-control" placeholder="9123456789" required>
        </div>

        <div class="mb-3">
          <label>Email</label>
          <input name="email" type="email" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Password</label>
          <input name="password" type="password" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Confirm Password</label>
          <input name="confirm_password" type="password" class="form-control" required>
        </div>

        <button class="btn btn-primary w-100">Register</button>
      </form>

      <p class="text-center mt-3">Already have an account? <a href="login.php">Log in</a></p>
    </div>
  </div>
</div>

<!-- Link the provinces file -->
<script src="province.js"></script>

</body>
</html>
