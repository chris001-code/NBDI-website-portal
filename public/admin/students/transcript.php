<?php
session_start();
require_once '../../core/init.php';

if(!isset($_SESSION['student_id'])){
    die("Access Denied");
}

$student_id = $_SESSION['student_id'];

$stmt = $db->prepare("
SELECT r.*, c.course_code, c.unit
FROM results r
JOIN courses c ON r.course_id=c.id
WHERE r.student_id=?
");
$stmt->execute([$student_id]);

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* GPA CALCULATION */
$total_points = 0;
$total_units = 0;

foreach($results as $r){

    $grade = $r['grade'];
    $unit = $r['unit'];

    switch($grade){
        case 'A': $point = 5; break;
        case 'B': $point = 4; break;
        case 'C': $point = 3; break;
        case 'D': $point = 2; break;
        case 'E': $point = 1; break;
        default: $point = 0;
    }

    $total_points += ($point * $unit);
    $total_units += $unit;
}

$gpa = $total_units > 0 ? round($total_points / $total_units, 2) : 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Transcript</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h2>Academic Transcript</h2>

<table class="table table-bordered">
<tr>
<th>Course</th>
<th>Score</th>
<th>Grade</th>
<th>Unit</th>
</tr>

<?php foreach($results as $r): ?>
<tr>
<td><?= $r['course_code']; ?></td>
<td><?= $r['score']; ?></td>
<td><?= $r['grade']; ?></td>
<td><?= $r['unit']; ?></td>
</tr>
<?php endforeach; ?>

</table>

<h4>GPA: <?= $gpa ?></h4>

</div>

</body>
</html>