<?php
require_once '../../core/init.php';

$stmt = $db->query("
SELECT r.*, s.firstname, s.surname, c.course_code
FROM results r
JOIN students s ON r.student_id=s.id
JOIN courses c ON r.course_id=c.id
ORDER BY r.id DESC
");

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Exam Officer</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h2>Results Management</h2>

<a href="results/upload_result.php" class="btn btn-primary mb-3">Upload Result</a>

<table class="table table-bordered">
<tr>
<th>Student</th>
<th>Course</th>
<th>Score</th>
<th>Grade</th>
</tr>

<?php foreach($results as $r): ?>
<tr>
<td><?= $r['firstname'].' '.$r['surname']; ?></td>
<td><?= $r['course_code']; ?></td>
<td><?= $r['score']; ?></td>
<td><?= $r['grade']; ?></td>
</tr>
<?php endforeach; ?>

</table>

</div>

</body>
</html>