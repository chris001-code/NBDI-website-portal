<?php
session_start();
require_once '../../core/init.php';

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['student_id'];

/* 🔥 GET SETTINGS */
$stmt = $db->prepare("SELECT * FROM settings WHERE id=1");
$stmt->execute();
$settings = $stmt->fetch(PDO::FETCH_ASSOC);

$current_session  = $settings['current_session'];
$current_semester = $settings['current_semester'];

/* 🔥 GET STUDENT */
$stmt = $db->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$student){
    die("Student not found");
}

$programme = $student['programme'];

/* 🔥 STEP 1: COUNT REQUIRED FEES */
$stmt = $db->prepare("
    SELECT COUNT(*) as total_fees
    FROM fees
    WHERE programme=? AND session=? AND semester=?
");
$stmt->execute([$programme, $current_session, $current_semester]);
$feeData = $stmt->fetch(PDO::FETCH_ASSOC);

$totalFees = $feeData['total_fees'];

/* 🔥 STEP 2: COUNT PAID FEES */
$stmt = $db->prepare("
    SELECT COUNT(*) as paid_fees
    FROM payments
    WHERE student_id=? 
    AND session=? 
    AND semester=? 
    AND status='Paid'
");
$stmt->execute([$student_id, $current_session, $current_semester]);
$paidData = $stmt->fetch(PDO::FETCH_ASSOC);

$paidFees = $paidData['paid_fees'];

/* 🔥 FINAL CHECK */
if($totalFees == 0 || $paidFees < $totalFees){
    echo "<h3 style='color:red; text-align:center; margin-top:50px;'>
            Pay your fees to access result
          </h3>";
    exit;
}

/* 🔥 IF PASSED — FETCH RESULTS */
$stmt = $db->prepare("
    SELECT c.course_code, c.course_title, r.score, r.grade
    FROM results r
    JOIN courses c ON r.course_id = c.id
    WHERE r.student_id=? 
    AND r.session=? 
    AND r.semester=?
");
$stmt->execute([$student_id, $current_session, $current_semester]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html>
<head>
<title>My Results</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

<h3>My Results (<?= $current_session ?> - <?= $current_semester ?> Semester)</h3>

<?php if(empty($results)): ?>
    <div class="alert alert-warning">No results available yet.</div>
<?php else: ?>

<table class="table table-bordered">
<thead>
<tr>
<th>Course Code</th>
<th>Course Title</th>
<th>Score</th>
<th>Grade</th>
</tr>
</thead>

<tbody>
<?php foreach($results as $row): ?>
<tr>
<td><?= htmlspecialchars($row['course_code']) ?></td>
<td><?= htmlspecialchars($row['course_title']) ?></td>
<td><?= $row['score'] ?></td>
<td><?= $row['grade'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<?php endif; ?>

</body>
</html>
