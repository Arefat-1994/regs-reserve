<?php 
include 'db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['register']) || isset($_POST['preview'])) {

        // Collect form data
        $full_name   = trim($_POST['full_name']);
        $age         = intval($_POST['age']);
        $mother_name = trim($_POST['mother_name']);
        $sex         = trim($_POST['sex']);
        $school_name = trim($_POST['school_name']);
        $nid_number  = trim($_POST['nid']);  // matches your table column
        $email       = trim($_POST['email']);
        $password    = $_POST['password'];
        $confirm     = $_POST['confirm_password'];
        $phone_number= trim($_POST['phone']);
        $awashChoice = $_POST['awash_choice'];

        // Determine Awash account (for preview & registration)
        if ($awashChoice === "Yes" && !empty($_POST['account_number'])) {
            $account_number = $_POST['account_number'];
        } else {
            $account_number = "013" . substr(str_shuffle("0123456789"), 0, 10);
        }

        // Password validation
        if ($password !== $confirm) {
            $message = "❌ Passwords do not match. Please try again.";
        } else {
            // Hash password
            $password_hash = password_hash($password, PASSWORD_BCRYPT);

            // Handle photo upload
            $photo = "";
            if (!empty($_FILES['photo']['name'])) {
                $uploadDir = "assets/uploads/";
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                $photo = $uploadDir . time() . "_" . basename($_FILES['photo']['name']);
                move_uploaded_file($_FILES['photo']['tmp_name'], $photo);
            }

            // Check for duplicate email or phone
            $check = $conn->prepare("SELECT * FROM students WHERE email=? OR phone_number=?");
            $check->bind_param("ss", $email, $phone_number);
            $check->execute();
            $res = $check->get_result();
            if ($res->num_rows > 0) {
                $message = "⚠️ A student with this email or phone already exists!";
            } else {
                // Insert data
                $stmt = $conn->prepare("INSERT INTO students 
                    (full_name, age, mother_name, sex, school_name, nid_number, email, password_hash, phone_number, account_number, photo, created_at, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 'pending')");
                
                $stmt->bind_param("sisssssssss", 
                    $full_name, 
                    $age, 
                    $mother_name, 
                    $sex, 
                    $school_name, 
                    $nid_number, 
                    $email, 
                    $password_hash, 
                    $phone_number, 
                    $account_number, 
                    $photo
                );

                if ($stmt->execute()) {
                    // Success, redirect to login
                    echo "<script>
                        alert('✅ Registration successful! Your Awash Account: $account_number');
                        window.location.href='login.php';
                    </script>";
                    exit;
                } else {
                    $message = "❌ Database Error: " . $stmt->error;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Awash Bank School Fee Registration</title>
<style>
  html, body { margin:0; padding:0; min-height:100vh; font-family:Arial; background-image:url('Sea.jpg'), url('showcase.jpg'); background-blend-mode:overlay; background-size:cover; display:flex; justify-content:center; align-items:center; overflow-y:auto;}
  form { background-color:rgba(255,255,255,0.9); padding:30px 40px; border-radius:5px; box-shadow:0 0 15px rgba(0,0,0,0.2); width:60%; max-width:600px; display:flex; flex-direction:column; }
  #preview { display:none; }
  h2 { text-align:center; color:#004d99; margin-bottom:20px; }
  label { display:block; margin-bottom:5px; color:#333; }
  input, select { width:100%; padding:10px; margin-bottom:10px; border:1px solid #ccc; border-radius:5px; box-sizing:border-box; }
  input[type="file"] { background:#fff; }
  .btn { padding:10px 20px; margin:5px; background-color:#004d99; color:white; border:none; border-radius:5px; cursor:pointer; transition: background-color 0.3s; }
  .btn:hover { background-color:#0066cc; }
  .btn-link { background:none; color:#004d99; text-decoration:none; text-align:center; }
  .btn-link:hover { color:#0066cc; }
  .preview-field { padding:10px; margin-bottom:10px; border:1px solid #ccc; border-radius:5px; background-color:#f9f9f9; }
</style>
</head>
<body>
<div class="form-section">
<h2>Student Registration</h2>
<?php if($message) echo "<div style='color:red; text-align:center;'>$message</div>"; ?>
<form id="regForm" method="POST" enctype="multipart/form-data">
  <label>Full Name</label><input name="full_name" required>
  <label>Age</label><input name="age" type="number" required>
  <label>Mother Name</label><input name="mother_name" required>
  <label>Gender</label><select name="sex" required>
    <option value="">Select Gender</option><option>Male</option><option>Female</option>
  </select>
  <label>Select School</label><select name="school_name" required>
    <option value="">Select School</option>
    <option>Geeze</option><option>Mewada</option><option>South</option><option>Sitra</option><option>Nolawi</option>
  </select>
  <label>National ID</label><input name="nid" required>
  <label>Email</label><input name="email" type="email" required>
  <label>Phone</label><input name="phone" required>
  <label>Password</label><input name="password" type="password" required>
  <label>Confirm Password</label><input name="confirm_password" type="password" required>
  <label>Do you have an Awash Account?</label>
  <select name="awash_choice" id="awash_choice" onchange="toggleAccount()">
    <option value="">Select</option><option>No</option><option>Yes</option>
  </select>
  <input name="account_number" id="account_number" placeholder="Enter Your Account Number" style="display:none;">
  <label>Photo:</label><input type="file" name="photo" accept="image/*">
  <button type="button" class="btn" onclick="previewForm()">Submit</button>
  <button type="submit" name="register" class="btn" id="registerBtn" style="display:none;">Register</button>
</form>
<a href="login.php" class="btn-link">Login here if you have an account</a>
</div>

<div id="preview">
<h2>Review Your Information</h2>
<div id="previewContent"></div>
<button type="button" class="btn" onclick="editForm()">Edit</button>
<button type="button" class="btn" onclick="registerForm()">Register</button>
</div>

<script>
function toggleAccount() {
  const choice = document.getElementById('awash_choice').value;
  document.getElementById('account_number').style.display = (choice === 'Yes') ? 'block' : 'none';
}
function previewForm() {
  const form = document.getElementById('regForm');
  const data = new FormData(form);
  let html = '';
  let accountPreview = '';
  data.forEach((v,k) => {
    if(k!=='photo' && k!=='password' && k!=='confirm_password' && k!=='account_number') {
      html += `<b>${k.replace('_',' ')}:</b> <div class='preview-field'>${v}</div>`;
    }
  });
  // Account number preview
  const awashChoice = data.get('awash_choice');
  if(awashChoice==='Yes' && data.get('account_number')) {
    accountPreview = data.get('account_number');
  } else if (awashChoice==='No') {
    accountPreview = '013' + Math.floor(1000000000 + Math.random()*9000000000);
  } else {
    accountPreview = 'Select an option';
  }
  html += `<b>Awash Account:</b><div class='preview-field'>${accountPreview}</div>`;
  
  // Photo preview
  const file = data.get('photo');
  if(file && file.name) {
    const imgUrl = URL.createObjectURL(file);
    html += `<b>Photo:</b><div class='preview-field'><img src='${imgUrl}' style='max-width:150px;'></div>`;
  }
  document.getElementById('previewContent').innerHTML = html;
  document.querySelector('.form-section').style.display='none';
  document.getElementById('preview').style.display='block';
}
function editForm(){
  document.querySelector('.form-section').style.display='block';
  document.getElementById('preview').style.display='none';
}
function registerForm(){
  document.getElementById('registerBtn').click();
}
</script>
</body>
</html>
