<?php  
session_start();
include('config.php');

// Check database connection first
if ($conn->connect_error) {
    die("<h3 style='color:red;'>❌ Database connection failed: " . $conn->connect_error . "</h3>");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Ensure values are not empty
    if (!empty($username) && !empty($password)) {

        // Prepare and execute SQL query
        $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $_SESSION['admin'] = $username;
            header("Location: admin_dashboard.php");
            exit;
        } else {
            $error = "❌ Invalid username or password!";
        }

        $stmt->close();
    } else {
        $error = "⚠️ Please enter both username and password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - Awash Bank School Fees System</title>
    <style>
        body {
            background: #f5f5f5;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            width: 340px;
        }
        h2 {
            text-align: center;
            color: #0078D7;
        }
        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #0078D7;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background-color: #005fa3;
        }
        .error {
            color: red;
            text-align: center;
            margin-top: 8px;
        }
    </style>
</head>
<body>
<form method="POST" action="">
    <h2>Admin Login</h2>
    <input type="text" name="username" placeholder="Enter Username" required>
    <input type="password" name="password" placeholder="Enter Password" required>
    <button type="submit">Login</button>
    <p class="error"><?php echo isset($error) ? $error : ""; ?></p>
</form>
</body>
</html>
