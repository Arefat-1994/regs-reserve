<?php
include('config.php');

if (isset($_POST['search'])) {
    $search = $_POST['search'];
    $query = "SELECT * FROM students WHERE full_name LIKE '%$search%' OR student_id LIKE '%$search%' OR phone_number LIKE '%$search%'";
    $result = $conn->query($query);
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Reset Student Password</title>
<style>
body { font-family: Arial; padding: 20px; }
input, button { padding: 8px; margin: 5px; }
</style>
</head>
<body>
<h2>Reset Student Password</h2>
<form method="POST">
    <input type="text" name="search" placeholder="Search by Name, ID or Phone" required>
    <button type="submit">Search</button>
</form>
<hr>
<?php if(isset($result)) { ?>
<table border="1" cellpadding="8">
<tr><th>ID</th><th>Name</th><th>Phone</th><th>Reset Password</th></tr>
<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['student_id']; ?></td>
    <td><?php echo $row['full_name']; ?></td>
    <td><?php echo $row['phone_number']; ?></td>
    <td><a href="reset_password_action.php?id=<?php echo $row['id']; ?>">Reset</a></td>
</tr>
<?php } ?>
</table>
<?php } ?>
</body>
</html>
