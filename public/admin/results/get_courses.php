<?php
session_start();
require_once '../../../core/init.php';

// Access control
if (!isset($_SESSION['admin_id']) || !in_array($_SESSION['admin_role'], ['exam_officer','super_admin'])) {
    die("Access Denied");
}

// Handle add/edit/delete course
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $action = $_POST['action'] ?? '';

    if($action === 'add'){
        $programme = $_POST['programme'];
        $course_code = $_POST['course_code'];
        $course_name = $_POST['course_name'];
        $semester = $_POST['semester'];
        $unit = (int)$_POST['unit'];
        $level = (int)$_POST['level'];

        // Prevent duplicate
        $stmt = $db->prepare("SELECT id FROM courses WHERE programme=? AND course_code=? AND semester=?");
        $stmt->execute([$programme, $course_code, $semester]);
        if($stmt->fetch()) die("Course already exists");

        $stmt = $db->prepare("INSERT INTO courses (course_code, course_name, programme, level, semester, unit) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$course_code, $course_name, $programme, $level, $semester, $unit]);
        echo "<script>alert('Course added successfully');</script>";
    }

    elseif($action === 'delete'){
        $course_id = (int)$_POST['course_id'];
        $stmt = $db->prepare("DELETE FROM courses WHERE id=?");
        $stmt->execute([$course_id]);
        echo "<script>alert('Course deleted');</script>";
    }

    elseif($action === 'edit'){
        $course_id = (int)$_POST['course_id'];
        $course_name = $_POST['course_name'];
        $unit = (int)$_POST['unit'];
        $stmt = $db->prepare("UPDATE courses SET course_name=?, unit=? WHERE id=?");
        $stmt->execute([$course_name, $unit, $course_id]);
        echo "<script>alert('Course updated');</script>";
    }
}

// Fetch programmes for dropdown
$programmes = $db->query("SELECT DISTINCT programme FROM courses")->fetchAll(PDO::FETCH_COLUMN);

// Handle filtering
$selected_programme = $_POST['filter_programme'] ?? '';
$selected_level = $_POST['filter_level'] ?? '';
$selected_semester = $_POST['filter_semester'] ?? '';

$courses = [];
if($selected_programme && $selected_level && $selected_semester){
    $stmt = $db->prepare("SELECT * FROM courses WHERE programme=? AND level=? AND semester=? ORDER BY course_code");
    $stmt->execute([$selected_programme, $selected_level, $selected_semester]);
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Course Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<h2>Admin Course Management</h2>

<!-- Filter courses -->
<form method="POST" class="mb-3">
<div class="row g-2">
<div class="col">
<select name="filter_programme" class="form-control" required>
<option value="">Select Programme</option>
<?php foreach($programmes as $p): ?>
<option value="<?= $p ?>" <?= ($selected_programme==$p)?'selected':'' ?>><?= $p ?></option>
<?php endforeach; ?>
</select>
</div>
<div class="col">
<input type="number" name="filter_level" placeholder="Level" class="form-control" value="<?= $selected_level ?>" required>
</div>
<div class="col">
<select name="filter_semester" class="form-control" required>
<option value="">Select Semester</option>
<option value="First" <?= ($selected_semester=='First')?'selected':'' ?>>First</option>
<option value="Second" <?= ($selected_semester=='Second')?'selected':'' ?>>Second</option>
</select>
</div>
<div class="col">
<button type="submit" class="btn btn-primary">Filter</button>
</div>
</div>
</form>

<!-- Add new course -->
<h4>Add New Course</h4>
<form method="POST" class="mb-4 row g-2">
<input type="hidden" name="action" value="add">
<div class="col"><input type="text" name="course_code" placeholder="Course Code" class="form-control" required></div>
<div class="col"><input type="text" name="course_name" placeholder="Course Name" class="form-control" required></div>
<div class="col"><input type="number" name="unit" placeholder="Unit" class="form-control" required></div>
<div class="col"><input type="text" name="programme" placeholder="Programme" class="form-control" required></div>
<div class="col"><input type="number" name="level" placeholder="Level" class="form-control" required></div>
<div class="col">
<select name="semester" class="form-control" required>
<option value="First">First</option>
<option value="Second">Second</option>
</select>
</div>
<div class="col"><button type="submit" class="btn btn-success">Add Course</button></div>
</form>

<!-- Display courses -->
<?php if(!empty($courses)): ?>
<table class="table table-bordered">
<thead>
<tr><th>Code</th><th>Name</th><th>Unit</th><th>Actions</th></tr>
</thead>
<tbody>
<?php foreach($courses as $c): ?>
<tr>
<td><?= $c['course_code'] ?></td>
<td><?= $c['course_name'] ?></td>
<td><?= $c['unit'] ?></td>
<td>
<form method="POST" style="display:inline-block">
<input type="hidden" name="action" value="delete">
<input type="hidden" name="course_id" value="<?= $c['id'] ?>">
<button type="submit" class="btn btn-danger btn-sm">Delete</button>
</form>
<form method="POST" style="display:inline-block">
<input type="hidden" name="action" value="edit">
<input type="hidden" name="course_id" value="<?= $c['id'] ?>">
<input type="text" name="course_name" value="<?= $c['course_name'] ?>" required>
<input type="number" name="unit" value="<?= $c['unit'] ?>" required>
<button type="submit" class="btn btn-warning btn-sm">Edit</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php endif; ?>

</body>
</html>