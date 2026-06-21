<?Php
session_start();if(!isset($_SESSION['student_id'])){ header("Location: login.php"); exit; }?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <a class="navbar-brand px-3" href="#">Awash School Fee</a>
  <div class="collapse navbar-collapse">
    <ul class="navbar-nav me-auto">
      <li class="nav-item"><a class="nav-link" href="dashboard.php">Home</a></li>
      <li class="nav-item"><a class="nav-link" href="payment.php">Payment</a></li>
      <li class="nav-item"><a class="nav-link" href="receipt.php">Receipt</a></li>
      <li class="nav-item"><a class="nav-link" href="#">About Us</a></li>
    </ul>
    <ul class="navbar-nav">
      <li class="nav-item dropdown">
         <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Language</a>
         <ul class="dropdown-menu">
            <li><a class="dropdown-item">English</a></li>
            <li><a class="dropdown-item">Amharic</a><a href="Amharic.php"> </a></li>
            <li><a class="dropdown-item">Oromifa</a><a href=".php"> </a></li>
         </ul>
      </li>
      <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
    </ul>
  </div>
</nav>
<div class="container p-4">
   <h3>Welcome to Awash Bank School Fee Management System</h3>
   <p>This platform allows secure payment of school fees through Awash Bank.</p>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>