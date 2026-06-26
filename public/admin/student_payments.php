<?php
session_start();
require_once '../../core/init.php';

if(!isset($_SESSION['admin_id']) || ($_SESSION['admin_role'] !== 'bursar' && $_SESSION['admin_role'] !== 'super_admin')) {
    die("Access Denied");
}

$student_id = $_GET['id'] ?? null;

$stmt = $db->prepare("
    SELECT 
        s.firstname, s.surname, s.reg_no, s.programme,
        p.amount, p.level, p.semester, p.session, p.status,
        f.fee_name,
        p.created_at
    FROM payments p
    JOIN students s ON p.student_id = s.id
    JOIN fees f ON p.fee_id = f.id
    WHERE s.id=?
    ORDER BY p.created_at DESC
");
$stmt->execute([$student_id]);

$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

if(!$payments){
    die("No payment records found.");
}

$student = $payments[0];
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Payment Details</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h3><?= htmlspecialchars($student['firstname'].' '.$student['surname']) ?></h3>
<p><strong>Reg No:</strong> <?= $student['reg_no'] ?></p>
<p><strong>Programme:</strong> <?= $student['programme'] ?></p>

<table class="table table-bordered mt-3">
<thead>
<tr>
<th>Fee</th>
<th>Amount</th>
<th>Level</th>
<th>Semester</th>
<th>Session</th>
<th>Status</th>
<th>Date</th>
</tr>
</thead>

<tbody>
<?php foreach($payments as $p): ?>
<tr>
<td><?= htmlspecialchars($p['fee_name']) ?></td>
<td>₦<?= number_format($p['amount']) ?></td>
<td><?= htmlspecialchars($p['level']) ?></td>
<td><?= htmlspecialchars($p['semester']) ?></td>
<td><?= htmlspecialchars($p['session']) ?></td>

<td>
<?php if($p['status']=='Paid'): ?>
    <span class="badge bg-success">Paid</span>
<?php else: ?>
    <span class="badge bg-warning">Pending</span>
<?php endif; ?>
</td>

<td><?= htmlspecialchars($p['created_at']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<a href="index.php" class="btn btn-secondary">Back</a>

</div>

</body>
</html>