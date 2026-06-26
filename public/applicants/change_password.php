<?php
require_once '../../core/init.php';
session_start();

if(!isset($_SESSION['applicant_id'])){
    header("Location: login.php");
    exit;
}

$error = "";

if(isset($_POST['change'])){

    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if($new_password !== $confirm_password){
        $error = "Passwords do not match.";
    } else {

        $hashed = password_hash($new_password, PASSWORD_DEFAULT);

        $update = $db->prepare("UPDATE applicants SET password=?, force_password_change=0 WHERE id=?");
        $update->execute([$hashed, $_SESSION['applicant_id']]);

        header("Location: dashboard.php");
        exit;
    }
}
?>

<h2>Change Password</h2>

<?php if($error) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
    <input type="password" name="new_password" placeholder="New Password" required><br><br>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required><br><br>

    <button type="submit" name="change">Update Password</button>
</form>