<?php
include('config.php');
$id = $_GET['id'];
$newPassword = '123456';
$hashed = password_hash($newPassword, PASSWORD_DEFAULT);

$sql = "UPDATE students SET password='$hashed' WHERE id='$id'";
if ($conn->query($sql)) {
    echo "<script>alert('Password reset to 123456 successfully!'); window.location='reset_password.php';</script>";
} else {
    echo "Error resetting password.";
}
?>
