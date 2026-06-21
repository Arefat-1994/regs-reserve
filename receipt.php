<?php
include 'header.php';
include 'db.php';

$student_id = $_SESSION['student_id'] ?? null;
if(!$student_id){
    header("Location: login.php");
    exit;
}

// Fetch student info
$student_stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$student_stmt->bind_param("i", $student_id);
$student_stmt->execute();
$student = $student_stmt->get_result()->fetch_assoc();

// Fetch school account
$school_account = '';
if ($student && !empty($student['school_name'])) {
    $school_stmt = $conn->prepare("SELECT school_account FROM schools WHERE school_name = ?");
    $school_stmt->bind_param("s", $student['school_name']);
    $school_stmt->execute();
    $school_result = $school_stmt->get_result();
    $school = $school_result->fetch_assoc();
    $school_account = $school['school_account'] ?? 'Not found';
}

// Handle single receipt view or history
$payment_id = $_GET['payment_id'] ?? null;
if ($payment_id) {
    // Fetch specific payment
    $pay_stmt = $conn->prepare("SELECT * FROM payments WHERE id=? AND student_id=?");
    $pay_stmt->bind_param("ii", $payment_id, $student_id);
    $pay_stmt->execute();
    $payment = $pay_stmt->get_result()->fetch_assoc();
    
    if (!$payment) {
        echo "<div class='alert alert-danger'>Payment not found.</div>";
        exit;
    }
} else {
    // History with date filter
    $date_filter = $_GET['date'] ?? '';
    $where_clause = $student_id ? "WHERE student_id=?" : "";
    $params = $student_id ? [$student_id] : [];
    $types = $student_id ? "i" : "";
    
    if (!empty($date_filter)) {
        $where_clause .= ($student_id ? " AND " : "WHERE ") . "DATE(created_at) = ?";
        $params[] = $date_filter;
        $types .= "s";
    }
    
    $stmt = $conn->prepare("SELECT * FROM payments $where_clause ORDER BY created_at DESC");
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
}
?>

<style>
.receipt-paper {
    background: white;
    border: 1px solid #ccc;
    padding: 20px;
    margin: 20px 0;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    max-width: 600px;
    font-family: Arial, sans-serif;
}
.receipt-header {
    text-align: center;
    border-bottom: 2px solid #004d99;
    padding-bottom: 10px;
    margin-bottom: 20px;
}
.receipt-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-bottom: 20px;
}
.receipt-footer {
    text-align: center;
    border-top: 1px solid #ccc;
    padding-top: 10px;
    font-size: 0.9em;
    color: #666;
}
.qr-code {
    text-align: center;
    margin: 10px 0;
}
.qr-code img {
    border: 1px solid #ddd;
    border-radius: 5px;
}
.btn-group {
    margin-top: 20px;
}
@media print {
    .btn-group { display: none; }
    body { background: white; }
    .qr-code img { max-width: 100px; }
}
</style>

<div class="container mt-5">
    <h3>📄 Payment Receipts</h3>

    <?php if ($payment_id && $payment): ?>
        <!-- Single Receipt View -->
        <div class="receipt-paper">
            <div class="receipt-header">
                <h4>Awash Bank School Fee Receipt</h4>
                <p>Receipt No: <?= "RCN_".str_pad($payment['id'],10,'0',STR_PAD_LEFT) ?></p>
                <p>Date: <?= date('Y-m-d H:i:s', strtotime($payment['created_at'])) ?></p>
            </div>

            <div class="receipt-details">
                <div><strong>Student Name:</strong> <?= htmlspecialchars($student['full_name']) ?></div>
                <div><strong>Age:</strong> <?= $student['age'] ?></div>
                <div><strong>School:</strong> <?= htmlspecialchars($student['school_name']) ?></div>
                <div><strong>School Account:</strong> <?= htmlspecialchars($school_account) ?></div>
                <div><strong>Student Account:</strong> <?= htmlspecialchars($student['account_number']) ?></div>
                <div><strong>Phone:</strong> <?= htmlspecialchars($student['phone_number']) ?></div>
                <div><strong>Fee Type:</strong> <?= htmlspecialchars($payment['fee_type']) ?></div>
                <div><strong>Amount:</strong> <?= $payment['amount'] ?> Birr</div>
                <div><strong>NID:</strong> <?= htmlspecialchars($student['nid_number']) ?></div>
                <div><strong>Email:</strong> <?= htmlspecialchars($student['email']) ?></div>
            </div>

            <div class="qr-code">
                <img src="https://chart.googleapis.com/chart?chs=150x150&cht=qr&chl=Receipt:<?= $payment['id'] ?>|Student:<?= $student['full_name'] ?>|Amount:<?= $payment['amount'] ?>|Date:<?= $payment['created_at'] ?>" alt="QR Code">
                <p>Scan for digital receipt</p>
            </div>

            <div class="receipt-footer">
                <p>Thank you for your payment. This is an official receipt from Awash Bank School Fees System.</p>
                <p>Generated on <?= date('Y-m-d H:i:s') ?></p>
            </div>
        </div>

        <div class="btn-group">
            <button class="btn btn-primary" onclick="window.print()">🖨️ Print</button>
            <button class="btn btn-success" onclick="downloadReceipt(<?= $payment['id'] ?>)">📥 Download</button>
            <a href="receipt.php" class="btn btn-secondary">📋 History</a>
        </div>

        <script>
        function downloadReceipt(id) {
            window.open('generate_pdf.php?id=' + id, '_blank');
        }
        </script>

    <?php else: ?>
        <!-- History View -->
        <form method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-4">
                    <label>Select Date:</label>
                    <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($date_filter) ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary mt-4">Filter</button>
                </div>
                <?php if (!empty($date_filter)): ?>
                <div class="col-md-2">
                    <a href="receipt.php" class="btn btn-secondary mt-4">Clear</a>
                </div>
                <?php endif; ?>
            </div>
        </form>

        <?php if($result->num_rows > 0): ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Receipt No</th>
                    <th>Fee Type</th>
                    <th>Amount (Birr)</th>
                    <th>School Account</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($payment = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= "RCN_".str_pad($payment['id'],10,'0',STR_PAD_LEFT) ?></td>
                    <td><?= htmlspecialchars($payment['fee_type']) ?></td>
                    <td><?= $payment['amount'] ?></td>
                    <td><?= htmlspecialchars($payment['school_account']) ?></td>
                    <td><?= date('Y-m-d', strtotime($payment['created_at'])) ?></td>
                    <td>
                        <a href="receipt.php?payment_id=<?= $payment['id'] ?>" class="btn btn-info btn-sm">View</a>
                        <button class="btn btn-primary btn-sm" onclick="window.open('generate_pdf.php?id=<?= $payment['id'] ?>')">Download</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p>No payments found for the selected date.</p>
        <?php endif; ?>

        <a href="dashboard.php" class="btn btn-secondary mt-3">🏠 Home</a>
    <?php endif; ?>
</div>