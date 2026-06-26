<?php
session_start();
require_once '../../core/init.php';

// Access control
if (!isset($_SESSION['student_id'])) {
    die("Access Denied");
}

$student_id = $_SESSION['student_id'];

/* FETCH STUDENT */
$stmt = $db->prepare("SELECT programme, admission_year FROM students WHERE id=?");
$stmt->execute([$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$student){
    die("Invalid student");
}

$programme = $student['programme'];

/* AUTO DETECT LEVEL */
$currentYear = date('Y');
$yearsSpent = $currentYear - $student['admission_year'];

if($yearsSpent <= 0) $level = "100";
elseif($yearsSpent == 1) $level = "200";
else $level = "300";

/* SEMESTER CONTROL */
$allowedSemesters = ['First','Second'];

$current_semester = $_GET['semester'] ?? 'First';

if(!in_array($current_semester, $allowedSemesters)){
    $current_semester = 'First';
}

/* FETCH COURSES (NOW CORRECT) */
$stmt = $db->prepare("
    SELECT course_code, course_name, unit 
    FROM courses 
    WHERE programme=? AND level=? AND semester=? 
    ORDER BY course_code
");

$stmt->execute([$programme, $level, $current_semester]);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Courses</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
    font-family:Segoe UI;
}

.card{
    border:none;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}
</style>
</head>

<body class="container py-4">

<div class="card p-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>
            <?= htmlspecialchars($programme) ?> - 
            <?= $level ?> Level 
            (<?= htmlspecialchars($current_semester) ?> Semester)
        </h4>

        <!-- Semester Switch -->
        <div>
            <a href="?semester=First" class="btn btn-sm btn-outline-dark">First</a>
            <a href="?semester=Second" class="btn btn-sm btn-outline-dark">Second</a>
        </div>
    </div>

    <?php if(!empty($courses)): ?>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Course Code</th>
                    <th>Course Name</th>
                    <th>Unit</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach($courses as $c): ?>
                <tr>
                    <td><?= htmlspecialchars($c['course_code']) ?></td>
                    <td><?= htmlspecialchars($c['course_name']) ?></td>
                    <td><?= htmlspecialchars($c['unit']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php else: ?>
        <div class="alert alert-warning">
            No courses found for this semester and level.
        </div>
    <?php endif; ?>

</div>

</body>
</html>