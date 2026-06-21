<?php
include 'db.php';
session_start();
if(!isset($_SESSION['student_id'])){ header("Location: login.php"); exit; }
$student_id = $_SESSION['student_id'];
$result = $conn->query("SELECT p.id AS payment_id, p.fee_type, p.amount, p.created_at, r.receipt_number, r.qr_code_path
                        FROM payments p
                        LEFT JOIN receipts r ON r.payment_id=p.id
                        WHERE p.student_id=$student_id
                        ORDER BY p.created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Receipt History</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container p-4">
<h3>Receipt History</h3>
<table class="table table-bordered">
<thead>
<tr>
<th>#</th>
<th>Receipt No</th>
<th>Fee Type</th>
<th>Amount</th>
<th>Date</th>
<th>QR Code</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php $count=1; while($row=$result->fetch_assoc()): ?>
<tr>
<td><?=$count++?></td>
<td><?=$row['receipt_number']??"Pending"?></td>
<td><?=$row['fee_type']?></td>
<td><?=$row['amount']?></td>
<td><?=$row['created_at']?></td>
<td><?php if($row['qr_code_path']): ?><img src="<?=$row['qr_code_path']?>" width="80"><?php endif;?></td>
<td><?php if($row['receipt_number']): ?>
<a href="receipt.php?pid=<?=$row['payment_id']?>" class="btn btn-primary btn-sm">View</a>
<a href="<?=$row['qr_code_path']?>" download class="btn btn-success btn-sm">Download QR</a>
<?php else: ?>Pending<?php endif;?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
<a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
</body>
</html>
