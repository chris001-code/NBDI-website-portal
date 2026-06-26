<?php
session_start();
require_once '../../core/init.php';

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['student_id'];

/* 🔥 FETCH SYSTEM SETTINGS (CURRENT SESSION + SEMESTER) */
$stmt = $db->prepare("SELECT * FROM settings WHERE id=1");
$stmt->execute();
$settings = $stmt->fetch(PDO::FETCH_ASSOC);

$current_session  = $_GET['session']  ?? $settings['current_session'];
$current_semester = $_GET['semester'] ?? $settings['current_semester'];

/* 🔥 GET STUDENT INFO */
$stmt = $db->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$student){
    session_destroy();
    header("Location: login.php");
    exit;
}

$programme = $student['programme'];

/* 🔥 FETCH ALL SESSIONS FOR DROPDOWN */
$stmt = $db->prepare("SELECT * FROM sessions ORDER BY id DESC");
$stmt->execute();
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* 🔥 STEP 1: GET ALL FEES */
$stmt = $db->prepare("
    SELECT * FROM fees 
    WHERE programme=? AND semester=? AND session=?
    ORDER BY id ASC
");
$stmt->execute([$programme, $current_semester, $current_session]);
$fees = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* 🔥 STEP 2: ATTACH PAYMENT STATUS */
$payments = [];

foreach($fees as $fee){

    $payStmt = $db->prepare("
        SELECT status FROM payments 
        WHERE student_id=? 
        AND fee_id=? 
        AND semester=? 
        AND session=?
        LIMIT 1
    ");

    $payStmt->execute([
        $student_id,
        $fee['id'],
        $current_semester,
        $current_session
    ]);

    $payment = $payStmt->fetch(PDO::FETCH_ASSOC);

    $payments[] = [
        'payment_id' => $fee['id'],
        'fee_name'   => $fee['fee_name'],
        'amount'     => $fee['amount'],
        'semester'   => $fee['semester'],
        'session'    => $fee['session'],
        'status'     => $payment['status'] ?? 'Pending'
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>NBDI Student Portal - Payments</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f4f6f9; font-family:Segoe UI,sans-serif; }
.sidebar { width:240px; position:fixed; height:100%; background:#002147; color:white; padding-top:20px; }
.sidebar a { color:white; display:block; padding:12px 20px; text-decoration:none; }
.sidebar a:hover { background:#003366; }
.content { margin-left:240px; padding:20px; }
.badge-paid { background:#28a745; padding:5px 10px; border-radius:4px; color:white; }
.badge-pending { background:#ffc107; padding:5px 10px; border-radius:4px; }
.btn-pay { background:#28a745; color:white; border:none; padding:6px 12px; border-radius:4px; }
@media(max-width:768px){
    .sidebar { width:100%; position:relative; }
    .content { margin-left:0; }
}
</style>
</head>

<body>

<div class="sidebar">
    <h4 class="text-center">NBDI Portal</h4>
    <hr>
    <a href="dashboard.php">Dashboard</a>
    <a href="results.php">Results</a>
    <a href="payments.php">Payments</a>
    <a href="profile.php">Profile</a>
    <a href="logout.php">Logout</a>
</div>

<div class="content">

<h3>My Payments</h3>
<p>Hello, <strong><?= htmlspecialchars($student['firstname'].' '.$student['surname']); ?></strong></p>

<!-- 🔥 FILTER -->
<form method="GET" class="mb-3">

    <!-- Semester -->
    <select name="semester" class="form-select d-inline w-auto">
        <option value="First" <?= $current_semester=='First'?'selected':'' ?>>First Semester</option>
        <option value="Second" <?= $current_semester=='Second'?'selected':'' ?>>Second Semester</option>
    </select>

    <!-- Session (DYNAMIC) -->
    <select name="session" class="form-select d-inline w-auto">
        <?php foreach($sessions as $sess): ?>
            <option value="<?= $sess['name'] ?>" 
                <?= $current_session == $sess['name'] ? 'selected' : '' ?>>
                <?= $sess['name'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button class="btn btn-dark btn-sm">Load</button>
</form>

<?php if(empty($payments)): ?>
    <div class="alert alert-warning">
        No fees available for this semester.
    </div>
<?php else: ?>

<table class="table table-bordered">
<thead>
<tr>
<th>Fee</th>
<th>Amount</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php foreach($payments as $fee): ?>
<tr>
<td><?= htmlspecialchars($fee['fee_name']) ?></td>
<td>₦<?= number_format($fee['amount']) ?></td>

<td>
<?php if($fee['status'] === 'Paid'): ?>
    <span class="badge-paid">Paid</span>
<?php else: ?>
    <span class="badge-pending">Pending</span>
<?php endif; ?>
</td>

<td>
<?php if($fee['status'] !== 'Paid'): ?>
<form method="POST" action="mark_payment.php">
    <input type="hidden" name="fee_id" value="<?= $fee['payment_id'] ?>">
    <input type="hidden" name="semester" value="<?= $fee['semester'] ?>">
    <input type="hidden" name="session" value="<?= $fee['session'] ?>">
    <span class="text-muted">Awaiting verification</span>
</form>
<?php else: ?>
    <span style="color:gray;">-</span>
<?php endif; ?>
</td>

</tr>
<?php endforeach; ?>
</tbody>
</table>

<?php endif; ?>

</div>

</body>
</html>