<?php
require_once '../../core/init.php';
session_start();

$error = "";
$success = "";

if(isset($_POST['reset'])){

    $email = trim($_POST['email']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if($new_password !== $confirm_password){
        $error = "Passwords do not match.";
    } else {

        $stmt = $db->prepare("SELECT * FROM applicants WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user){

            $hashed = password_hash($new_password, PASSWORD_DEFAULT);

            $update = $db->prepare("UPDATE applicants SET password=?, force_password_change=0 WHERE id=?");
            $update->execute([$hashed, $user['id']]);

            $success = "Password updated successfully.";

        } else {
            $error = "Email not found.";
        }
    }
}
?>

<h2>Applicant Password Reset</h2>

<?php if($error) echo "<p style='color:red;'>$error</p>"; ?>
<?php if($success) echo "<p style='color:green;'>$success</p>"; ?>

<form method="POST">
    <input type="email" name="email" placeholder="Enter Email" required><br><br>
    <input type="password" name="new_password" placeholder="New Password" required><br><br>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required><br><br>

    <button type="submit" name="reset">Reset Password</button>
</form>

<br>
<a href="login.php">Back to Login</a>