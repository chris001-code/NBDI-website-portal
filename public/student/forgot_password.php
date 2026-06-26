<?php
require_once '../../core/init.php';
session_start();

$error = "";
$success = "";

if(isset($_POST['reset'])){

    $reg_no = trim($_POST['reg_no']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if($new_password !== $confirm_password){
        $error = "Passwords do not match.";
    } else {

        $stmt = $db->prepare("SELECT * FROM students WHERE reg_no = ?");
        $stmt->execute([$reg_no]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user){

            $hashed = password_hash($new_password, PASSWORD_DEFAULT);

            $update = $db->prepare("UPDATE students SET password=?, force_password_change=0 WHERE id=?");
            $update->execute([$hashed, $user['id']]);

            $success = "Password updated successfully.";

        } else {
            $error = "Reg No not found.";
        }
    }
}
?>

<h2>Student Password Reset</h2>

<?php if($error) echo "<p style='color:red;'>$error</p>"; ?>
<?php if($success) echo "<p style='color:green;'>$success</p>"; ?>

<form method="POST">
    <input type="reg_no" name="reg_no" placeholder="Enter Reg No" required><br><br>
    <input type="password" name="new_password" placeholder="New Password" required><br><br>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required><br><br>

    <button type="submit" name="reset">Reset Password</button>
</form>

<br>
<a href="login.php">Back to Login</a>