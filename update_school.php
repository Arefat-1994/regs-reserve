<?php
include('config.php');

$search = "";
if (isset($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
}

// Fetch schools based on search or all if empty
$sql = "SELECT * FROM schools WHERE school_name LIKE '%$search%' OR school_account LIKE '%$search%'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
<title>Update School Info</title>
<style>
body { font-family: Arial; background: #f9f9f9; padding: 20px; }
input, button { padding: 8px; margin: 5px; }
table { border-collapse: collapse; width: 100%; }
th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
th { background-color: #005baa; color: white; }
a { text-decoration: none; color: white; padding: 5px 10px; background: #28a745; border-radius: 3px; }
a:hover { background: #218838; }
</style>
</head>
<body>

<h2>Update School Information</h2>

<form method="get">
    <input type="text" name="search" placeholder="Search by school name or account" value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
    <a href="update_school.php">Show All</a>
</form>

<hr>

<table>
<tr>
    <th>ID</th>
    <th>School Name</th>
    <th>Account Number</th>
    <th>Action</th>
</tr>

<?php if($result && $result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['school_name']); ?></td>
            <td><?php echo htmlspecialchars($row['school_account']); ?></td>
            <td><a href="edit_school.php?id=<?php echo $row['id']; ?>">Edit</a></td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr><td colspan="4">No schools found</td></tr>
<?php endif; ?>
</table>

</body>
</html>
