<?php
session_start();
require_once '../../core/init.php';
if(!isset($_SESSION['student_id'])){ header("Location: login.php"); exit; }

$student_id = $_SESSION['student_id'];
$stmt = $db->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// Password change logic
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['password'])){
    $new_pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $db->prepare("UPDATE students SET password=? WHERE id=?")->execute([$new_pass,$student_id]);
    $msg = "Password updated successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile - NBDI Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>My Profile</h2>

    <p><strong>Reg No:</strong> <?= htmlspecialchars($student['reg_no']); ?></p>
    <p><strong>Name:</strong> <?= htmlspecialchars($student['firstname'].' '.$student['surname']); ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($student['email']); ?></p>
    <p><strong>Programme:</strong> <?= htmlspecialchars($student['programme']); ?></p>
    <p><strong>Level:</strong> <?= htmlspecialchars($student['level']); ?></p>

    <hr>
    <h4>Change Password</h4>
    <?php if(isset($msg)) echo "<p class='text-success'>$msg</p>"; ?>
    <form method="POST">
        <input type="password" name="password" class="form-control mb-2" placeholder="New Password" required>
        <button type="submit" class="btn btn-primary">Update Password</button>
    </form>
</div>
</body>
</html>