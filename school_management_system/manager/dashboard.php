<?php
session_start();
if ($_SESSION['role'] != 'admin') {
  header("Location: ../login.php");
  exit();
}
include('../includes/config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">
  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <nav class="col-md-2 d-none d-md-block bg-dark sidebar text-white vh-100">
        <div class="p-3">
          <h4 class="text-center">Admin Panel</h4>
          <ul class="nav flex-column mt-4">
            <li class="nav-item"><a href="dashboard.php" class="nav-link text-white">🏠 Dashboard</a></li>
            <li class="nav-item"><a href="manage_users.php" class="nav-link text-white">👤 Manage Users</a></li>
            <li class="nav-item"><a href="reports.php" class="nav-link text-white">📊 Reports</a></li>
            <li class="nav-item"><a href="../logout.php" class="nav-link text-danger">🚪 Logout</a></li>
          </ul>
        </div>
      </nav>

      <!-- Main content -->
      <main class="col-md-10 ms-sm-auto px-md-4 py-4">
        <h2 class="mb-4">Welcome, Admin</h2>

        <!-- Dashboard Cards -->
        <div class="row g-3">
          <div class="col-md-3">
            <div class="card shadow-sm border-0">
              <div class="card-body">
                <h5 class="card-title">Total Students</h5>
                <h3>250</h3>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card shadow-sm border-0">
              <div class="card-body">
                <h5 class="card-title">Total Teachers</h5>
                <h3>30</h3>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card shadow-sm border-0">
              <div class="card-body">
                <h5 class="card-title">Revenue</h5>
                <h3>$15,000</h3>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card shadow-sm border-0">
              <div class="card-body">
                <h5 class="card-title">Expenses</h5>
                <h3>$5,200</h3>
              </div>
            </div>
          </div>
        </div>

        <!-- Chart Example -->
        <div class="card mt-4 shadow-sm border-0">
          <div class="card-body">
            <h5 class="card-title">Monthly Finance Overview</h5>
            <canvas id="financeChart" height="100"></canvas>
          </div>
        </div>
      </main>
    </div>
  </div>

  <script>
    const ctx = document.getElementById('financeChart');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
          label: 'Revenue',
          data: [1200, 1900, 3000, 2500, 3200, 4000],
          borderWidth: 1
        },
        {
          label: 'Expenses',
          data: [800, 1000, 1500, 1200, 1800, 2000],
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        scales: { y: { beginAtZero: true } }
      }
    });
  </script>
</body>
</html>
