<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>School Management System</title>

  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Custom CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold text-primary" href="#">Greenfield Academy</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
          <!-- Dropdown for Login -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-primary fw-semibold" href="#" id="loginDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Login
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="loginDropdown">
            <li><a class="dropdown-item" href="login.php?role=admin">Admin</a></li>
            <li><a class="dropdown-item" href="login.php?role=manager">Manager</a></li>
            <li><a class="dropdown-item" href="login.php?role=secretary">Secretary</a></li>
            <li><a class="dropdown-item" href="login.php?role=teacher">Teacher</a></li>

          
        </ul>
      </div>
    </div>
  </nav>

  <!-- ===== HERO SECTION ===== -->
  <section class="hero text-center text-white d-flex align-items-center justify-content-center">
    <div class="container">
      <h1 class="display-4 fw-bold">Welcome to St Carl Hall Academy</h1>
      <p class="lead mb-4">Empowering education through technology. Manage, monitor, and grow smarter.</p>
      <a href="#roles" class="btn btn-primary btn-lg rounded-pill">Get Started</a>
    </div>
  </section>

  <!-- ===== ABOUT SECTION ===== -->
  <section id="about" class="py-5 text-center">
    <div class="container">
      <h2 class="fw-bold mb-4 text-primary">About the System</h2>
      <p class="text-muted">Our School Management System streamlines academic operations by connecting administrators, teachers, students, and finance teams — ensuring smooth communication and efficient record-keeping.</p>
    </div>
  </section>

 

  <!-- ===== CONTACT SECTION ===== -->
   
  <section id="contact" class="py-5 text-center">
    <div class="container">
      <h2 class="fw-bold mb-4 text-primary">Contact Us</h2>
      <p>St Carl Hall Academy, Kisii, Kenya</p>
      <p>Email: info@greenfieldacademy.ac.ke | Phone: +254 712315764</p>
    </div>
  </section>

  <!-- ===== FOOTER ===== -->
  <footer class="py-3 bg-primary text-white text-center">
    <small>© 2025 St Carl Hall Academy. All rights reserved.</small>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
