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
  <a class="navbar-brand px-3" href="#">አዋሽ የትምህርት ቤት ክፍያ</a>
  <div class="collapse navbar-collapse">
    <ul class="navbar-nav me-auto">
      <li class="nav-item"><a class="nav-link" href="dashboard.php">ቤት</a></li>
      <li class="nav-item"><a class="nav-link" href="payment.php">ክፍያ</a></li>
      <li class="nav-item"><a class="nav-link" href="receipt.php">ደረሰኝ</a></li>
      <li class="nav-item"><a class="nav-link" href="#"> ስለ እኛ</a></li>
    </ul>
    <ul class="navbar-nav">
      <li class="nav-item dropdown">
         <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">ቀንቀ</a>
         <ul class="dropdown-menu">
            <li><a class="dropdown-item">እንግሊዝኛ</a><a href="English.php"> </a></li>
            <li><a class="dropdown-item">አማርኛ</a></li>
            <li><a class="dropdown-item">ኦሮምኛ</a></li>
         </ul>
      </li>
      <li class="nav-item"><a class="nav-link" href="logout.php">መዉጣት</a></li>
    </ul>
  </div>
</nav>
<div class="container p-4">
   <h3>እንካን ወደ አዋሽ ባንክ የትምህርት ቤት ክፍያ ፕላትፎርም በሰላም መጡ</h3>
   <p>ይህ ፕላት ፎርም ለተጠቃሚዎች አመች ሆኖ የተገነባ በመሆኑ ተጠቃሚዎች በቀላሉ የትምህርት ቤት ክፍያቸዉን እንዲከፍሉ ያስችላል</p>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>