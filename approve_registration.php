<?php  
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "awash_school_fees"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Approve or Reject actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action == 'approve') {
        $status = 'approved';
    } elseif ($action == 'reject') {
        $status = 'rejected';
    }

    $conn->query("UPDATE students SET status='$status' WHERE id=$id");
    header("Location: approve_registration.php");
    exit();
}

// Fetch all students
$sql = "SELECT * FROM students";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Approve Student Registration - Admin Panel</title>
<style>
body { font-family: Arial; background-color: #f3f6f9; margin: 0; padding: 20px; }
h1 { text-align: center; color: #003366; }
table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); margin-top: 20px; }
th, td { padding: 10px; border: 1px solid #ddd; text-align: center; font-size: 14px; }
th { background-color: #003366; color: white; }
img { width: 80px; height: 80px; border-radius: 8px; object-fit: cover; }
.btn { padding: 6px 12px; border: none; border-radius: 4px; color: white; cursor: pointer; text-decoration: none; font-weight: bold; margin:2px;}
.approve { background-color: #28a745; }
.reject { background-color: #dc3545; }
.approved { color: green; font-weight: bold; }
.rejected { color: red; font-weight: bold; }
.pending { color: orange; font-weight: bold; }
</style>
</head>
<body>

<h1>Approve or Reject Student Registration</h1>

<table>
<tr>
  <th>ID</th><th>Photo</th><th>Full Name</th><th>Mother's Name</th><th>Age</th>
  <th>Sex</th><th>School</th><th>NID</th><th>Email</th><th>Phone</th>
  <th>Account Number</th><th>Registered Date</th><th>Status</th><th>Action</th>
</tr>

<?php if ($result && $result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <?php
        // Check required fields
        $required_fields = ['full_name','age','mother_name','sex','school_name','nid_number','email','phone_number','account_number'];
        $all_filled = true;
        foreach($required_fields as $field){
            if(empty($row[$field])){
                $all_filled = false;
                break;
            }
        }
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td>
                <?php if (!empty($row['photo'])): ?>
                    <img src="<?php echo htmlspecialchars($row['photo']); ?>" alt="Student Photo">
                <?php else: ?>
                    <span>No photo</span>
                <?php endif; ?>
            </td>
            <td><?php echo htmlspecialchars($row['full_name']); ?></td>
            <td><?php echo htmlspecialchars($row['mother_name']); ?></td>
            <td><?php echo htmlspecialchars($row['age']); ?></td>
            <td><?php echo htmlspecialchars($row['sex']); ?></td>
            <td><?php echo htmlspecialchars($row['school_name']); ?></td>
            <td><?php echo htmlspecialchars($row['nid_number']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
            <td><?php echo htmlspecialchars($row['account_number']); ?></td>
            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
            <td>
                <?php
                if($row['status'] == 'approved') echo "<span class='approved'>Approved</span>";
                elseif($row['status'] == 'rejected') echo "<span class='rejected'>Rejected</span>";
                else echo "<span class='pending'>Pending</span>";
                ?>
            </td>
            <td>
                <!-- Always show buttons for admin to act -->
                <a href="?action=approve&id=<?php echo $row['id']; ?>" class="btn approve">Approve</a>
                <a href="?action=reject&id=<?php echo $row['id']; ?>" class="btn reject">Reject</a>
            </td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr><td colspan="14">No registration data found</td></tr>
<?php endif; ?>
</table>

</body>
</html>

<?php $conn->close(); ?>
