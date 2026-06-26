<?php
function redirect($path) {
    header("Location: " . APP_URL . "/" . $path);
    exit;
}

function esc($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}
function checkFinancialClearance($student_id){

    global $conn;

    $required_fee = 50000; // later fetch from fees table

    $stmt = $conn->prepare("
    SELECT SUM(amount) as total
    FROM payments
    WHERE student_id = ?
    AND status IN ('confirmed','auto_confirmed')
    ");

    $stmt->bind_param("i",$student_id);
    $stmt->execute();

    $result = $stmt->get_result()->fetch_assoc();

    if($result['total'] >= $required_fee){

        $stmt2 = $conn->prepare("
        UPDATE financial_clearance
        SET is_cleared = 1,
        cleared_at = NOW()
        WHERE student_id = ?
        ");

        $stmt2->bind_param("i",$student_id);
        $stmt2->execute();

    }

}