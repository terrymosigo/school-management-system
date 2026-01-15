<?php
include __DIR__ . '/includes/config.php';
session_start();

$role = $_GET['role'] ?? 'admin';
$roleTitle = ucfirst($role) . " Login";

if (isset($_POST['login'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $query = $conn->prepare("SELECT * FROM users WHERE email=? AND role=?");
  $query->bind_param("ss", $email, $role);
  $query->execute();
  $result = $query->get_result();

  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    if (password_verify($password, $row['password'])) {
      $_SESSION['user_id'] = $row['id'];
      $_SESSION['role'] = $row['role'];

      header("Location: /school_management_system/admin/dashboard.php");
      exit();
    } else {
      $error = "Invalid password.";
    }
  } else {
    $error = "No account found for this role.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= $roleTitle ?> | SMS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="assets/css/login.css">
</head>

<body class="login-body d-flex align-items-center justify-content-center">

  <div class="login-card animate-card">
    <h3 class="text-center fw-bold mb-2"><?= $roleTitle ?></h3>
    <p class="text-center text-muted mb-4">Enter your credentials</p>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger text-center">
        <?= $error ?>
      </div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email"
               class="form-control form-control-lg" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password"
               class="form-control form-control-lg" required>
      </div>

      <button name="login" class="btn btn-primary btn-lg w-100">
        Login
      </button>
    </form>

    <div class="text-center mt-3">
      <a href="forgot-password.php" class="text-decoration-none small">
        Forgot password?
      </a>
    </div>

    <?php if ($role === 'admin'): ?>
      <div class="text-center mt-2">
        <a href="register-admin.php" class="small text-decoration-none">
          Create Admin Account
        </a>
      </div>
    <?php endif; ?>

    <div class="text-center mt-4">
      <small class="text-muted">
        © <?= date('Y'); ?> St Carl Hall Academy
      </small>
    </div>
  </div>

</body>
</html>
