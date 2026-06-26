<?php
session_start();
require_once '../../core/init.php';

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    die("Invalid request");
}

$student_id = $_SESSION['student_id'];
$fee_id     = $_POST['fee_id'] ?? null;
$semester   = $_POST['semester'] ?? null;
$session    = $_POST['session'] ?? null;

if(!$fee_id || !$semester || !$session){
    die("Missing data");
}

/* 🔥 CHECK EXISTING PAYMENT */
$stmt = $db->prepare("
    SELECT id, status 
    FROM payments 
    WHERE student_id=? AND fee_id=? AND semester=? AND session=?
    LIMIT 1
");
$stmt->execute([$student_id, $fee_id, $semester, $session]);
$existing = $stmt->fetch(PDO::FETCH_ASSOC);

if($existing){

    if($existing['status'] === 'Paid'){
        die("Already marked as paid.");
    }

    /* UPDATE TO PAID */
    $stmt = $db->prepare("
        UPDATE payments 
        SET status='Paid', verified_at=NOW()
        WHERE id=?
    ");
    $stmt->execute([$existing['id']]);

} else {

    /* CREATE + MARK PAID */
    $level = $student['level']; // or compute it

    $stmt = $db->prepare("
        INSERT INTO payments 
        (student_id, fee_id, amount, level, semester, session, status, created_at, verified_at)
        VALUES (?, ?, 
            (SELECT amount FROM fees WHERE id=?),
            ?, ?, ?, 'Paid', NOW(), NOW()
        )
    ");

    $stmt->execute([
        $student_id,
        $fee_id,
        $fee_id,
        $level,
        $semester,
        $session
    ]);
}

/* REDIRECT BACK */
header("Location: payments.php?semester=$semester&session=$session");
exit;