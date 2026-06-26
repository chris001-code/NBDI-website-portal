<?php
require_once '../../core/init.php';
session_start();

$error = "";

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $db->prepare("SELECT * FROM applicants WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($password, $user['password'])){

        $_SESSION['applicant_id'] = $user['id'];

        if($user['force_password_change'] == 1){
            header("Location: change_password.php");
        } else {
            header("Location: dashboard.php");
        }
        exit;

    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Applicant Login</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-4">

<h2 class="text-center">Applicant Login</h2>

<?php if($error) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" placeholder="Enter Email" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" placeholder="Enter Password" required>
</div>

<button  type="submit" class="btn btn-primary w-100" name="login">Login</button>
<BR>
<a href="forgot_password.php" style="padding-top:50px;">Forgot Password?</a>

</form>

</div>
</div>
</div>

</body>
</html>

