<?php
require_once '../../core/init.php';
session_start();

$error = "";
$success = "";

if(isset($_POST['reset'])){

    $email = trim($_POST['email']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if(empty($email) || empty($new_password) || empty($confirm_password)){
        $error = "All fields are required.";
    }
    elseif($new_password !== $confirm_password){
        $error = "Passwords do not match.";
    }
    else{

        $stmt = $db->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if($admin){

            $hashed = password_hash($new_password, PASSWORD_DEFAULT);

            $update = $db->prepare("UPDATE admins SET password=?, force_password_change=0 WHERE id=?");
            $update->execute([$hashed, $admin['id']]);

            $success = "Password updated successfully. You can now login.";

        } else {
            $error = "Admin email not found.";
        }
    }
}
?>

<h2>Admin Password Reset</h2>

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