<?php
session_start();
require_once '../../core/init.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$error = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $reg_no = $_POST['reg_no'];
    $password = $_POST['password'];

    $stmt = $db->prepare("SELECT * FROM students WHERE reg_no = ?");
    $stmt->execute([$reg_no]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user){

        if(password_verify($password, $user['password'])){

            // ✅ Correct session name
            $_SESSION['student_id'] = $user['id'];

            header("Location: dashboard.php");
            exit;

        } else {
            $error = "Incorrect password.";
        }

    } else {
        $error = "Reg No not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

<h2>Student Login</h2>

<?php if($error): ?>
    <p style="color:red;"><?= $error; ?></p>
<?php endif; ?>

<form method="POST">
    <input type="reg_no" name="reg_no" placeholder="Student Registration Number" required><br><br>
    <input type="password" name="password" placeholder="Enter Password" required><br><br>

    <button type="submit">Login</button>
</form>

<br>
<a href="forgot_password.php">Forgot Password?</a>

</body>
</html>