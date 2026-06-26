<?php
session_start();
require_once '../../core/init.php';

// Access control (bursar + super admin)
if (!isset($_SESSION['admin_id']) || 
   !in_array($_SESSION['admin_role'], ['bursar','super_admin'])) {
    die("Access Denied");
}

/* HANDLE MANUAL VERIFICATION */
if(isset($_POST['verify'])){
    $payment_id = $_POST['payment_id'];

    $stmt = $db->prepare("UPDATE payments SET status='Paid' WHERE id=?");
    $stmt->execute([$payment_id]);
}

/* FETCH PAYMENTS (FIXED JOIN) */
$stmt = $db->query("
SELECT 
    p.id,
    s.firstname,
    s.surname,
    s.reg_no,
    f.fee_name,
    f.amount,
    p.semester,
    p.session,
    p.status
FROM payments p
JOIN students s ON p.student_id = s.id
LEFT JOIN fees f ON p.fee_id = f.id
ORDER BY p.id DESC
");

$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Verify Payments</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h2>Payment Verification</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">Back</a>

<table class="table table-bordered table-hover">
<thead class="table-light">
<tr>
<th>Student</th>
<th>Reg No</th>
<th>Fee</th>
<th>Amount</th>
<th>Semester</th>
<th>Session</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php foreach($payments as $p): ?>
<tr>
<td><?= htmlspecialchars($p['firstname'].' '.$p['surname']); ?></td>
<td><?= htmlspecialchars($p['reg_no']); ?></td>

<td>
<?= $p['fee_name'] 
    ? htmlspecialchars($p['fee_name']) 
    : '<span class="text-danger">Invalid Fee</span>'; ?>
</td>

<td>₦<?= number_format($p['amount'] ?? 0); ?></td>

<td><?= htmlspecialchars($p['semester'] ?? '-'); ?></td>
<td><?= htmlspecialchars($p['session'] ?? '-'); ?></td>

<td>
<?php if($p['status'] == 'Paid'): ?>
<span class="badge bg-success">Paid</span>
<?php else: ?>
<span class="badge bg-warning text-dark">Pending</span>
<?php endif; ?>
</td>

<td>
<?php if($p['status'] != 'Paid'): ?>
<form method="POST">
<input type="hidden" name="payment_id" value="<?= $p['id']; ?>">
<button name="verify" class="btn btn-success btn-sm">Mark as Paid</button>
</form>
<?php else: ?>
-
<?php endif; ?>
</td>

</tr>
<?php endforeach; ?>
</tbody>

</table>

</div>

</body>
</html>