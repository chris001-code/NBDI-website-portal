<?php
require_once '../../core/init.php';

/* Get JSON input */
$data = json_decode(file_get_contents("php://input"), true);

/* Validate event */
if($data['status'] === 'successful'){

    $reference = $data['tx_ref'];

    /* Update payment */
    $stmt = $db->prepare("UPDATE payments SET status='Paid' WHERE reference=?");
    $stmt->execute([$reference]);
}