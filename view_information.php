<?php
include 'db.php'; // database connection

$search = "";
$sql = "SELECT * FROM students";

// Handle search
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT * FROM students 
            WHERE full_name LIKE '%$search%' 
               OR phone_number LIKE '%$search%' 
               OR email LIKE '%$search%' 
               OR account_number LIKE '%$search%' 
               OR school_name LIKE '%$search%'";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Student Registrations</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f9f9f9; }
        table { border-collapse: collapse; width: 100%; background: white; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #005baa; color: white; }
        img { width: 80px; height: 80px; object-fit: cover; border-radius: 5px; }
        input[type="text"] { padding: 5px; width: 300px; }
        button { padding: 5px 10px; margin-left: 5px; }
    </style>
</head>
<body>

<h2>All Registered Students</h2>

<form method="GET">
    <input type="text" name="search" placeholder="Search by Name, Phone, Email, Account, School" value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
    <a href="view_information.php"><button type="button">Show All</button></a>
</form>

<br>

<table>
    <tr>
        <th>ID</th>
        <th>Photo</th>
        <th>Full Name</th>
        <th>Mother's Name</th>
        <th>Age</th>
        <th>Sex</th>
        <th>School</th>
        <th>NID</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Account</th>
        <th>Registered Date</th>
        <th>Status</th>
    </tr>

<?php if($result && $result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td>
                <?php if(!empty($row['photo'])): ?>
                    <img src="<?php echo htmlspecialchars($row['photo']); ?>" alt="Photo">
                <?php else: ?>
                    No Photo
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
                    if($row['status']=='approved') echo "<span style='color:green;font-weight:bold;'>Approved</span>";
                    elseif($row['status']=='rejected') echo "<span style='color:red;font-weight:bold;'>Rejected</span>";
                    else echo "<span style='color:orange;font-weight:bold;'>Pending</span>";
                ?>
            </td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr><td colspan="13">No students found</td></tr>
<?php endif; ?>
</table>

</body>
</html>

<?php $conn->close(); ?>
