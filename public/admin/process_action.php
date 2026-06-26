<?php
require_once '../../core/init.php';
session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

$id = $_POST['id'];
$action = $_POST['action'];
$message = $_POST['message'];

$stmt = $db->prepare("UPDATE applicants SET status = ?, admin_message = ?, reviewed_at = NOW() WHERE id = ?");
$stmt->execute([$action, $message, $id]);

// Get applicant email
$stmt = $db->prepare("SELECT email FROM applicants WHERE id = ?");
$stmt->execute([$id]);
$email = $stmt->fetchColumn();

/*
You can integrate PHPMailer here to send real email.
For now we simulate:
*/

mail($email, "Application Status Update", "Your application status: $action \n\n$message");

header("Location: applicants.php");
exit;
