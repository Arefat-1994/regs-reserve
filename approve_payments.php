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

    $conn->query("UPDATE payments SET status='$status' WHERE id=$id");
    header("Location: approve_payments.php");
    exit();
}

// Handle search
$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';

$search_sql = "WHERE 1=1"; // Default to always true
if(!empty($search)) {
    $search_safe = $conn->real_escape_string($search);
    $search_sql .= " AND (s.full_name LIKE '%$search_safe%' 
                    OR s.phone_number LIKE '%$search_safe%' 
                    OR p.school_account LIKE '%$search_safe%' 
                    OR p.fee_type LIKE '%$search_safe%')";
}

if(!empty($status_filter) && in_array($status_filter, ['approved','rejected','pending'])) {
    $search_sql .= " AND p.status='$status_filter'";
}

// Fetch payments with join
$sql = "SELECT p.*, s.full_name, s.phone_number FROM payments p LEFT JOIN students s ON p.student_id = s.id $search_sql ORDER BY p.created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Approve Payments - Admin Panel</title>
<style>
body { font-family: Arial; background-color: #f3f6f9; margin: 0; padding: 20px; }
h1 { text-align: center; color: #003366; }
table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); margin-top: 20px; }
th, td { padding: 10px; border: 1px solid #ddd; text-align: center; font-size: 14px; }
th { background-color: #003366; color: white; }
.btn { padding: 6px 12px; border: none; border-radius: 4px; color: white; cursor: pointer; text-decoration: none; font-weight: bold; margin:2px;}
.approve { background-color: #28a745; }
.reject { background-color: #dc3545; }
.approved { color: green; font-weight: bold; }
.rejected { color: red; font-weight: bold; }
.pending { color: orange; font-weight: bold; }
form { margin-bottom: 20px; }
input[type="text"] { padding: 8px; width: 250px; }
select, button { padding: 8px 12px; }
</style>
</head>
<body>

<h1>Approve or Reject Payments</h1>

<!-- Search Form -->
<form method="get">
    <input type="text" name="search" placeholder="Search by Name, Phone, School Account, Fee Type" value="<?php echo htmlspecialchars($search); ?>">
    <select name="status">
        <option value="">All Status</option>
        <option value="pending" <?php if($status_filter=='pending') echo 'selected'; ?>>Pending</option>
        <option value="approved" <?php if($status_filter=='approved') echo 'selected'; ?>>Approved</option>
        <option value="rejected" <?php if($status_filter=='rejected') echo 'selected'; ?>>Rejected</option>
    </select>
    <button type="submit">Search</button>
    <?php if($search || $status_filter): ?>
        <a href="approve_payments.php">Reset</a>
    <?php endif; ?>
</form>

<table>
<tr>
  <th>ID</th><th>Student ID</th><th>Full Name</th><th>Phone Number</th><th>Fee Type</th>
  <th>Amount</th><th>School Account</th><th>Created At</th><th>Status</th><th>Action</th>
</tr>

<?php if ($result && $result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['student_id']; ?></td>
            <td><?php echo htmlspecialchars($row['full_name']); ?></td>
            <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
            <td><?php echo htmlspecialchars($row['fee_type']); ?></td>
            <td><?php echo htmlspecialchars($row['amount']); ?></td>
            <td><?php echo htmlspecialchars($row['school_account']); ?></td>
            <td><?php echo $row['created_at']; ?></td>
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
    <tr><td colspan="10">No payments found</td></tr>
<?php endif; ?>
</table>

</body>
</html>

<?php $conn->close(); ?>