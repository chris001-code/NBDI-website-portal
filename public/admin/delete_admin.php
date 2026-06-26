<?php
session_start();
require_once '../../core/init.php';

if(!isset($_SESSION['admin_id']) || $_SESSION['admin_role'] !== 'super_admin'){
    die("Access Denied");
}

$id = $_GET['id'] ?? 0;

/* Prevent self-delete (critical) */
if($id == $_SESSION['admin_id']){
    die("You cannot delete yourself");
}

$stmt = $db->prepare("DELETE FROM admins WHERE id=?");
$stmt->execute([$id]);

header("Location: admins.php");
exit;