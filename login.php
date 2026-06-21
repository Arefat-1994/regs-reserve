<?Php
include 'db.php';session_start();$msg="";if($_SERVER["REQUEST_METHOD"]=="POST"){
    $email = $_POST['email'];
    $pass  = $_POST['password'];
    $res = $conn->query("SELECT * FROM students WHERE email='$email'");
    if($res && $res->num_rows>0){
        $row=$res->fetch_assoc();
        if(password_verify($pass,$row['password_hash'])){
            $_SESSION['student_id']=$row['id'];
            header("Location: dashboard.php");
            exit;
        }
    }
    $msg="Invalid login attempt! <a href='register.php'>Register here</a>";
}?>
<!DOCTYPE html>
<html>
<head><title>Login</title>
<style>
  body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background-image: url('Sea.jpg'), url('showcase.jpg');
    background-blend-mode: overlay;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  form {
    background-color: rgba(255, 255, 255, 0.9);
    padding: 30px 40px;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0,0,0,0.2);
    width: 300px;
  }

  h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #004d99;
  }

  label {
    display: block;
    margin-bottom: 5px;
    color: #333;
  }

  input[type="text"],
  input[type="password"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
  }

  input[type="submit"] {
    width: 100%;
    padding: 10px;
    background-color: #004d99;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
  }

  input[type="submit"]:hover {
    background-color: #0066cc;
  }
</style>

</head>
<body>
<h2>Login</h2>
<?php if($msg) echo "<div class='alert alert-danger'>$msg</div>"; ?>
<form method="POST"><br><br>
<label>Enter email</label>
  <input class="form-control mb-2" name="email" type="email" placeholder="Email" required><br><br>
  <label>Enter password</label>
  <input class="form-control mb-2" name="password" type="password" placeholder="Password" required><br><br>
  <button class="btn btn-primary">Login</button>
</form>
</body>
</html>