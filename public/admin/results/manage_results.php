<?php
session_start();
require_once '../../../core/init.php';

if (!isset($_SESSION['admin_id']) || ($_SESSION['admin_role'] !== 'exam_officer' && $_SESSION['admin_role'] !== 'super_admin')) {
    die("Access Denied");
}

/* DELETE RESULT */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    $stmt = $db->prepare("DELETE FROM results WHERE id=?");
    $stmt->execute([$id]);
}

/* FETCH RESULTS */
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
<title>Manage Results</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">

<h2>Manage Results</h2>

<a href="upload_result.php" class="btn btn-primary mb-3">Upload New</a>

<table class="table table-bordered">
<tr>
<th>Student</th>
<th>Course</th>
<th>Score</th>
<th>Grade</th>
<th>Action</th>
</tr>

<?php foreach($results as $r): ?>
<tr>
<td><?= $r['firstname'].' '.$r['surname']; ?></td>
<td><?= $r['course_code']; ?></td>
<td><?= $r['score']; ?></td>
<td><?= $r['grade']; ?></td>
<td>
<a href="edit_result.php?id=<?= $r['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="?delete=<?= $r['id']; ?>" class="btn btn-danger btn-sm"
onclick="return confirm('Delete this result?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>

</table>

</div>
</body>
</html>