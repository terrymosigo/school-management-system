 <?php
session_start();
include __DIR__ . '/../includes/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: ../login.php?role=admin");
  exit();
}
?>
<?php
// STEP 2: Handle form submission
if (isset($_POST['create_user'])) {

    $name  = $_POST['name'];
    $email = $_POST['email'];
    $role  = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO users (name, email, password, role)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssss", $name, $email, $password, $role);

    if ($stmt->execute()) {
        $success = "✅ User created successfully!";
    } else {
        $error = "❌ Failed to create user.";
    }
}
?>
<!-- STEP 3: HTML FORM -->
<!DOCTYPE html>
<html>
<head>
  <title>Create User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow p-4">

    <?php if (!empty($success)): ?>
      <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
      <input name="name" class="form-control mb-2" placeholder="Full Name" required>
      <input name="email" type="email" class="form-control mb-2" placeholder="Email" required>

      <select name="role" class="form-select mb-2">
        <option value="teacher">Teacher</option>
        <option value="secretary">Secretary</option>
        <option value="director">Director</option>
      </select>

      <input name="password" type="password" class="form-control mb-3" placeholder="Password" required>

      <button name="create_user" class="btn btn-primary w-100">
        Create User
      </button>
    </form>

  </div>
</div>

</body>
</html>
