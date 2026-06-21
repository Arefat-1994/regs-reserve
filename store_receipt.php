<?php
// store_receipt.php
header('Content-Type: application/json');
require_once "db.php";
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!isset($data['receipt_id'])) {
    echo json_encode(['ok'=>false, 'error'=>'Missing receipt_id']); exit;
}
$id = intval($data['receipt_id']);
$upd = $conn->prepare("UPDATE receipts SET stored = 1 WHERE id = ?");
$upd->bind_param("i", $id);
if ($upd->execute()) echo json_encode(['ok'=>true]);
else echo json_encode(['ok'=>false, 'error'=>$conn->error]);
$upd->close();
