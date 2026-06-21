<?php
include('config.php');

// Get search, filter, and report type
$search = $_GET['search'] ?? '';
$filter = $_GET['filter'] ?? 'all';
$report_type = $_GET['report'] ?? 'students';

// ====================================
// STUDENT REPORT LOGIC
// ====================================
if ($report_type == 'students') {
    $query = "SELECT * FROM students WHERE 1";
    if (!empty($search)) {
        $query .= " AND (full_name LIKE '%$search%' OR school_name LIKE '%$search%' OR status LIKE '%$search%')";
    }
    if ($filter == 'approved') $query .= " AND status='Approved'";
    elseif ($filter == 'pending') $query .= " AND status='Pending'";
    elseif ($filter == 'rejected') $query .= " AND status='Rejected'";
    $query .= " ORDER BY id ASC";
    $students_result = $conn->query($query);

    // Summary counts
    $total_students = $conn->query("SELECT COUNT(*) AS total FROM students")->fetch_assoc()['total'];
    $approved       = $conn->query("SELECT COUNT(*) AS total FROM students WHERE status='Approved'")->fetch_assoc()['total'];
    $pending        = $conn->query("SELECT COUNT(*) AS total FROM students WHERE status='Pending'")->fetch_assoc()['total'];
    $rejected       = $conn->query("SELECT COUNT(*) AS total FROM students WHERE status='Rejected'")->fetch_assoc()['total'];
}

// ====================================
// PAYMENT REPORT LOGIC
// ====================================
if ($report_type == 'payments') {
    $payments_query = "SELECT * FROM payments WHERE 1";
    if (!empty($search)) {
        $payments_query .= " AND (full_name LIKE '%$search%' OR phone_number LIKE '%$search%' OR school_account LIKE '%$search%')";
    }
    if ($filter == 'approved') $payments_query .= " AND status='Approved'";
    elseif ($filter == 'pending') $payments_query .= " AND status='Pending'";
    elseif ($filter == 'failed') $payments_query .= " AND status='Rejected'";
    $payments_query .= " ORDER BY id DESC";
    $payments_result = $conn->query($payments_query);

    // Summary counts
    $total_payments = $conn->query("SELECT COUNT(*) AS total FROM payments")->fetch_assoc()['total'];
    $total_approved = $conn->query("SELECT COUNT(*) AS total FROM payments WHERE status='Approved'")->fetch_assoc()['total'];
    $total_pending  = $conn->query("SELECT COUNT(*) AS total FROM payments WHERE status='Pending'")->fetch_assoc()['total'];
    $total_failed   = $conn->query("SELECT COUNT(*) AS total FROM payments WHERE status='Rejected'")->fetch_assoc()['total'];
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Report - Students & Payments</title>
<style>
body { font-family: Arial, sans-serif; padding: 20px; background: #f9f9f9; }
h2 { text-align: center; color: #005baa; }
.report-box {
    background: white; border-radius: 10px; padding: 20px;
    box-shadow: 0 0 8px rgba(0,0,0,0.1); width: 70%; margin: 20px auto;
}
button, input[type=submit], a.btn, select {
    padding: 8px 16px; border: none; border-radius: 5px;
    cursor: pointer; margin: 5px; text-decoration: none;
}
button { background: #005baa; color: white; }
.filter-btn { background: #888; color: white; padding: 6px 14px; border-radius: 5px; text-decoration: none; }
.active { background: #005baa !important; }
.print-btn { background: #28a745; }
.pdf-btn { background: #dc3545; }
table {
    width: 100%; border-collapse: collapse; background: white;
    box-shadow: 0 0 5px rgba(0,0,0,0.1); margin-top: 20px;
}
th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
th { background: #005baa; color: white; }
.search-bar { text-align: center; margin: 10px; }
input[type=text] {
    padding: 8px; width: 300px; border-radius: 5px; border: 1px solid #ccc;
}
select { background: #005baa; color: white; }
</style>
<script>
function downloadPDF() {
    const printWindow = window.open('', '_blank');
    printWindow.document.write('<html><head><title>Admin Report</title>');
    printWindow.document.write('<style>table{width:100%;border-collapse:collapse;}th,td{border:1px solid #ddd;padding:8px;text-align:center;}th{background:#005baa;color:white;}body{font-family:Arial;}</style>');
    printWindow.document.write('</head><body>');
    printWindow.document.write('<h2 style="text-align:center;">Admin Report</h2>');
    printWindow.document.write(document.querySelector('.report-box').outerHTML);
    printWindow.document.write(document.querySelector('table').outerHTML);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
}
</script>
</head>
<body>

<h2>📊 Admin Report Dashboard</h2>

<!-- DROPDOWN SELECT -->
<div class="search-bar">
    <form method="get">
        <label><b>Select Report Type:</b></label>
        <select name="report" onchange="this.form.submit()">
            <option value="students" <?php echo $report_type=='students'?'selected':''; ?>>Registered Students Report</option>
            <option value="payments" <?php echo $report_type=='payments'?'selected':''; ?>>Payment Report</option>
        </select>
    </form>
</div>

<?php if($report_type=='students'): ?>
    <!-- ============================= -->
    <!-- REGISTERED STUDENTS REPORT -->
    <!-- ============================= -->
    <div class="report-box">
        <p>👥 Total Students: <b><?php echo $total_students; ?></b></p>
        <p>✅ Approved Students: <b><?php echo $approved; ?></b></p>
        <p>⌛ Pending Students: <b><?php echo $pending; ?></b></p>
        <p>🚫 Rejected Students: <b><?php echo $rejected; ?></b></p>
        <button class="print-btn" onclick="window.print()">🖨️ Print Report</button>
        <button class="pdf-btn" onclick="downloadPDF()">📥 Download as PDF</button>
    </div>

    <div class="search-bar">
        <form method="get">
            <input type="hidden" name="report" value="students">
            <input type="text" name="search" placeholder="Search by name, school, or status" value="<?php echo htmlspecialchars($search); ?>">
            <input type="submit" value="Search">
            <a href="?report=students&filter=all" class="filter-btn <?php echo $filter=='all'?'active':''; ?>">All</a>
            <a href="?report=students&filter=approved" class="filter-btn <?php echo $filter=='approved'?'active':''; ?>">Approved</a>
            <a href="?report=students&filter=pending" class="filter-btn <?php echo $filter=='pending'?'active':''; ?>">Pending</a>
            <a href="?report=students&filter=rejected" class="filter-btn <?php echo $filter=='rejected'?'active':''; ?>">Rejected</a>
        </form>
    </div>

    <h3 style="text-align:center;">Registered Students</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>School</th>
            <th>Phone</th>
            <th>Account</th>
            <th>Status</th>
            <th>Registered</th>
        </tr>
        <?php if($students_result && $students_result->num_rows>0): ?>
            <?php while($row = $students_result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                <td><?php echo htmlspecialchars($row['school_name']); ?></td>
                <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
                <td><?php echo htmlspecialchars($row['account_number']); ?></td>
                <td><?php echo $row['status']; ?></td>
                <td><?php echo $row['created_at'] ?? 'N/A'; ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7">No records found</td></tr>
        <?php endif; ?>
    </table>

<?php else: ?>
    <!-- ============================= -->
    <!-- PAYMENT REPORT -->
    <!-- ============================= -->
    <div class="report-box">
        <p>💰 Total Payments: <b><?php echo $total_payments; ?></b></p>
        <p>✅ Approved Payments: <b><?php echo $total_approved; ?></b></p>
        <p>⌛ Pending Payments: <b><?php echo $total_pending; ?></b></p>
        <p>❌ Failed Payments: <b><?php echo $total_failed; ?></b></p>
        <button class="print-btn" onclick="window.print()">🖨️ Print Report</button>
        <button class="pdf-btn" onclick="downloadPDF()">📥 Download as PDF</button>
    </div>

    <div class="search-bar">
        <form method="get">
            <input type="hidden" name="report" value="payments">
            <input type="text" name="search" placeholder="Search by name, phone, or school account" value="<?php echo htmlspecialchars($search); ?>">
            <input type="submit" value="Search">
            <a href="?report=payments&filter=all" class="filter-btn <?php echo $filter=='all'?'active':''; ?>">All</a>
            <a href="?report=payments&filter=approved" class="filter-btn <?php echo $filter=='approved'?'active':''; ?>">Approved</a>
            <a href="?report=payments&filter=pending" class="filter-btn <?php echo $filter=='pending'?'active':''; ?>">Pending</a>
            <a href="?report=payments&filter=failed" class="filter-btn <?php echo $filter=='failed'?'active':''; ?>">Failed</a>
        </form>
    </div>

    <h3 style="text-align:center;">Payment Records</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Phone</th>
            <th>School Account</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
        <?php if($payments_result && $payments_result->num_rows>0): ?>
            <?php while($row = $payments_result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
                <td><?php echo htmlspecialchars($row['school_account']); ?></td>
                <td><?php echo $row['amount'] ?? 'N/A'; ?></td>
                <td><?php echo $row['status']; ?></td>
                <td><?php echo $row['created_at'] ?? 'N/A'; ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7">No records found</td></tr>
        <?php endif; ?>
    </table>
<?php endif; ?>

</body>
</html>