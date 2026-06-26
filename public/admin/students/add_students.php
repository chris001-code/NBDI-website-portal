<?php
session_start();
require_once '../../../core/init.php';

// Access control
if (!isset($_SESSION['admin_id']) || !in_array($_SESSION['admin_role'], ['exam_officer','super_admin'])) {
    die("Access Denied");
}

$error = $success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = trim($_POST['firstname']);
    $surname = trim($_POST['surname']);
    $reg_no = trim($_POST['reg_no']);
    $programme = trim($_POST['programme']);
    $admission_year = (int)$_POST['admission_year'];
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validate inputs
    if (!$firstname || !$surname || !$reg_no || !$programme || !$admission_year || !$email || !$password) {
        $error = "All fields are required.";
    } else {
        // Check if reg_no or email already exists
        $stmt = $db->prepare("SELECT COUNT(*) FROM students WHERE reg_no=? OR email=?");
        $stmt->execute([$reg_no, $email]);
        if ($stmt->fetchColumn() > 0) {
            $error = "A student with this registration number or email already exists.";
        } else {
            // Insert student
            $stmt = $db->prepare("INSERT INTO students (firstname, surname, reg_no, programme, admission_year, email, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt->execute([$firstname, $surname, $reg_no, $programme, $admission_year, $email, $hashed_password]);

            // Automatically create portal account (same info is already in students table)
            $student_id = $db->lastInsertId();

            $success = "Student added successfully. Portal created for login: $email";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

<h2>Add New Student</h2>
<a href="index.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

<?php if($error) echo "<p class='text-danger'>$error</p>"; ?>
<?php if($success) echo "<p class='text-success'>$success</p>"; ?>

<form method="POST">
<div class="mb-3">
<label>First Name</label>
<input type="text" name="firstname" class="form-control" required>
</div>

<div class="mb-3">
<label>Surname</label>
<input type="text" name="surname" class="form-control" required>
</div>

<div class="mb-3">
<label>Registration Number</label>
<input type="text" name="reg_no" class="form-control" required>
</div>

<div class="mb-3">
<label>Programme</label>
<input type="text" name="programme" class="form-control" required>
</div>

<div class="mb-3">
<label>Admission Year</label>
<input type="number" name="admission_year" class="form-control" min="2000" max="<?= date('Y') ?>" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button type="submit" class="btn btn-primary">Add Student & Create Portal</button>
</form>

</div>
</body>
</html>