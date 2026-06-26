<?php
session_start();
require_once '../core/init.php';

// Access control
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_role'] !== 'bursar') {
    die("Access Denied");
}

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fee_name = trim($_POST['fee_name']);
    $amount = $_POST['amount'];
    $programme = $_POST['programme'];
    $semester = $_POST['semester'];
    $session = $_POST['session'];

    if (!$fee_name || !$amount || !$programme || !$semester || !$session) {
        $error = "All fields are required.";
    } else {
        $stmt = $db->prepare("
            INSERT INTO fees (fee_name, amount, programme, semester, session)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$fee_name, $amount, $programme, $semester, $session]);

        $success = "Fee created successfully.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Fee</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h2>Create New Fee</h2>

<?php if($error) echo "<p class='text-danger'>$error</p>"; ?>
<?php if($success) echo "<p class='text-success'>$success</p>"; ?>

<form method="POST">

<div class="mb-3">
<label>Fee Name</label>
<input type="text" name="fee_name" class="form-control" placeholder="e.g School Fee" required>
</div>

<div class="mb-3">
<label>Amount</label>
<input type="number" name="amount" class="form-control" required>
</div>

<div class="mb-3">
<label>Programme</label>
<input type="text" name="programme" class="form-control" required>
</div>

<div class="mb-3">
<label>Semester</label>
<select name="semester" class="form-control">
<option value="First">First</option>
<option value="Second">Second</option>
</select>
</div>

<div class="mb-3">
<label>Session</label>
<input type="text" name="session" class="form-control" placeholder="2025/2026" required>
</div>

<button type="submit" class="btn btn-primary">Create Fee</button>

</form>

</div>

</body>
</html>