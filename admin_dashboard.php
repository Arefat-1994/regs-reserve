<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Awash Bank School System</title>
    <style>
        body { font-family: Arial; margin: 0; }
        .topbar {
            background: #005baa;
            color: white;
            padding: 15px;
            text-align: right;
        }
        .sidebar {
            width: 220px;
            background: #222;
            color: white;
            position: fixed;
            top: 0; bottom: 0;
            left: -220px;
            transition: 0.3s;
            padding-top: 50px;
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
        }
        .sidebar a:hover { background: #005baa; }
        .menu-btn { font-size: 25px; cursor: pointer; margin-left: 20px; color: white; }
    </style>
</head>
<body>
    <div class="topbar">
        <span class="menu-btn" onclick="toggleMenu()">☰</span>
        <span>Welcome, <?php echo $_SESSION['admin']; ?> | <a href="logout.php" style="color:white;">Logout</a></span>
    </div>

    <div class="sidebar" id="sidebar">
        <a href="admin_dashboard.php">🏠 Home</a>
        <a href="generate_report.php">📊 Generate Report</a>
        <a href="update_school.php">🏫 Update School Info</a>
        <a href="approve_registration.php">✅ Approve Registration</a>
        <a href="approve_payments.php">💰 Approve Payments</a>
        <a href="view_information.php">📖 View Information</a>
        <a href="reset_password.php">🔐 Reset Password</a>
        
    </div>

    <div style="margin-left:20px; margin-top:60px;">
        <h2>Welcome to Awash Bank School Management System</h2>
        <p>This dashboard allows you to manage school accounts, student registrations, payments, and reports.</p>
    </div>

    <script>
        function toggleMenu() {
            const sidebar = document.getElementById('sidebar');
            sidebar.style.left = sidebar.style.left === '0px' ? '-220px' : '0px';
        }
    </script>
</body>
</html>
