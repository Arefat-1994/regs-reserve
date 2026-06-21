<?php
// generate_pdf.php
include 'db.php';
include 'header.php'; // Assuming it handles session

$student_id = $_SESSION['student_id'] ?? null;
$payment_id = intval($_GET['id'] ?? 0);

if (!$student_id || !$payment_id) {
    die('Invalid access.');
}

// Fetch student info
$student_stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$student_stmt->bind_param("i", $student_id);
$student_stmt->execute();
$student = $student_stmt->get_result()->fetch_assoc();

// Fetch payment
$pay_stmt = $conn->prepare("SELECT * FROM payments WHERE id=? AND student_id=?");
$pay_stmt->bind_param("ii", $payment_id, $student_id);
$pay_stmt->execute();
$payment = $pay_stmt->get_result()->fetch_assoc();

if (!$payment || !$student) {
    die('Payment not found.');
}

// Fetch school account
$school_account = '';
if (!empty($student['school_name'])) {
    $school_stmt = $conn->prepare("SELECT school_account FROM schools WHERE school_name = ?");
    $school_stmt->bind_param("s", $student['school_name']);
    $school_stmt->execute();
    $school_result = $school_stmt->get_result();
    $school = $school_result->fetch_assoc();
    $school_account = $school['school_account'] ?? 'Not found';
}

// Set headers for HTML download
$receipt_no = "RCN_" . str_pad($payment['id'], 10, '0', STR_PAD_LEFT);
header('Content-Type: text/html; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $receipt_no . '.html"');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Output the HTML content
echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . $receipt_no . ' - Awash Bank School Fee Receipt</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: white;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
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
        .receipt-details div {
            padding: 5px 0;
        }
        .receipt-details strong {
            display: block;
        }
        .qr-code {
            text-align: center;
            margin: 20px 0;
        }
        .qr-code img {
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .receipt-footer {
            text-align: center;
            border-top: 1px solid #ccc;
            padding-top: 10px;
            font-size: 0.9em;
            color: #666;
        }
        @media print {
            body { box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="receipt-header">
        <h4>Awash Bank School Fee Receipt</h4>
        <p><strong>Receipt No:</strong> ' . $receipt_no . '</p>
        <p><strong>Date:</strong> ' . date('Y-m-d H:i:s', strtotime($payment['created_at'])) . '</p>
    </div>

    <div class="receipt-details">
        <div><strong>Student Name:</strong> ' . htmlspecialchars($student['full_name']) . '</div>
        <div><strong>Age:</strong> ' . $student['age'] . '</div>
        <div><strong>School:</strong> ' . htmlspecialchars($student['school_name']) . '</div>
        <div><strong>School Account:</strong> ' . htmlspecialchars($school_account) . '</div>
        <div><strong>Student Account:</strong> ' . htmlspecialchars($student['account_number']) . '</div>
        <div><strong>Phone:</strong> ' . htmlspecialchars($student['phone_number']) . '</div>
        <div><strong>NID:</strong> ' . htmlspecialchars($student['nid_number']) . '</div>
        <div><strong>Email:</strong> ' . htmlspecialchars($student['email']) . '</div>
        <div><strong>Fee Type:</strong> ' . htmlspecialchars($payment['fee_type']) . '</div>
        <div><strong>Amount:</strong> ' . $payment['amount'] . ' Birr</div>
    </div>

    <div class="qr-code">
        <img src="https://chart.googleapis.com/chart?chs=150x150&cht=qr&chl=Receipt:' . $payment['id'] . '|Student:' . $student['full_name'] . '|Amount:' . $payment['amount'] . '|Date:' . $payment['created_at'] . '" alt="QR Code">
        <p>Scan for digital receipt</p>
    </div>

    <div class="receipt-footer">
        <p>Thank you for your payment. This is an official receipt from Awash Bank School Fees System.</p>
        <p>Generated on ' . date('Y-m-d H:i:s') . '</p>
    </div>
</body>
</html>';
?>