<?php
require_once '../../core/init.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) exit;

// Extract data from request
$tx_id      = $data['tx_id'] ?? null;
$tx_ref     = $data['tx_ref'] ?? null;
$student_id = $data['student_id'] ?? null;
$fee_name   = $data['fee_name'] ?? null;
$amount     = $data['amount'] ?? null;
$semester   = $data['semester'] ?? null;
$session    = $data['session'] ?? null;

if (!$tx_id || !$student_id || !$fee_name || !$semester || !$session) {
    echo json_encode(['success' => false, 'error' => 'Missing required parameters']);
    exit;
}

// Flutterwave secret key
$secret_key = "FLWSECK_TEST-YOURSECRET-HERE";

// Verify transaction via Flutterwave API
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.flutterwave.com/v3/transactions/$tx_id/verify");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer $secret_key"]);
$result = curl_exec($ch);
curl_close($ch);

$response = json_decode($result, true);

// Check API response
if (!isset($response['status']) || $response['status'] !== 'success') {
    echo json_encode(['success' => false, 'error' => 'Transaction verification failed']);
    exit;
}

// Map fee_name → fee_id
$stmt = $db->prepare("SELECT id FROM fees WHERE fee_name=? AND semester=? AND session=?");
$stmt->execute([$fee_name, $semester, $session]);
$fee_id = $stmt->fetchColumn();

if (!$fee_id) {
    echo json_encode(['success' => false, 'error' => 'Fee not found for this semester/session']);
    exit;
}

// Update payment record
$stmt = $db->prepare("
    UPDATE payments 
    SET status='Paid', verified_at=NOW(), tx_id=? 
    WHERE student_id=? AND fee_id=? AND semester=? AND session=?
");
$stmt->execute([$tx_id, $student_id, $fee_id, $semester, $session]);

if ($stmt->rowCount() > 0) {
    echo json_encode(['success' => true, 'message' => 'Payment verified successfully']);
} else {
    echo json_encode(['success' => false, 'error' => 'No matching payment record found to update']);
}