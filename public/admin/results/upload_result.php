<?php
session_start();
require_once '../../../core/init.php';

// Access control
if (!isset($_SESSION['admin_id']) || !in_array($_SESSION['admin_role'], ['exam_officer','super_admin'])) {
    die("Access Denied");
}

// Fetch all programmes
$programmes = $db->query("SELECT DISTINCT programme FROM students")->fetchAll(PDO::FETCH_COLUMN);

// Initialize variables
$students = $courses = [];
$mode = $_POST['mode'] ?? 'bulk';
$selected_programme = $_POST['programme'] ?? '';
$selected_level = $_POST['level'] ?? '';
$selected_semester = $_POST['semester'] ?? '';
$selected_session = $_POST['session'] ?? '';
$selected_course_id = $_POST['course_id'] ?? '';
$selected_student_id = $_POST['student_id'] ?? '';
$override = isset($_POST['override']) ? 1 : 0;

// -------------------- LOAD DATA --------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'load') {

    if ($mode === 'bulk') {
        // Load all students in the selected programme
        $stmt = $db->prepare("SELECT *, (? - admission_year + 1) * 100 AS student_level FROM students WHERE programme=? ORDER BY surname, firstname");
        $stmt->execute([date('Y'), $selected_programme]);
        $all_students = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Optional level filter
        if ($selected_level) {
            $students = array_filter($all_students, fn($s) => $s['student_level'] == $selected_level);
        } else {
            $students = $all_students;
        }

        // Load courses for programme + semester
        $stmt = $db->prepare("SELECT * FROM courses WHERE programme=? AND semester=? ORDER BY course_code");
        $stmt->execute([$selected_programme, $selected_semester]);
        $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } elseif ($mode === 'single') {
        // Fetch selected student
        $stmt = $db->prepare("SELECT * FROM students WHERE id=?");
        $stmt->execute([$selected_student_id]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($student) {
            $students = [$student];

            // Calculate student level
            $level = (date('Y') - $student['admission_year'] + 1) * 100;

            // Load courses for student's programme + semester
            $stmt = $db->prepare("SELECT * FROM courses WHERE programme=? AND semester=? ORDER BY course_code");
            $stmt->execute([$student['programme'], $selected_semester]);
            $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
}

// -------------------- PROCESS SUBMISSION --------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'submit') {
    $scores = $_POST['score'] ?? [];
    $selected_semester = $_POST['semester'];
    $selected_session = $_POST['session'];
    $mode = $_POST['mode'];

    foreach ($scores as $student_id => $score_array) {
        foreach ($score_array as $course_id => $score) {
            if ($score === '') continue;

            // Grade calculation
            if ($score >= 70) $grade = 'A';
            elseif ($score >= 60) $grade = 'B';
            elseif ($score >= 50) $grade = 'C';
            elseif ($score >= 45) $grade = 'D';
            elseif ($score >= 40) $grade = 'E';
            else $grade = 'F';

            // Check existing result
            $check = $db->prepare("SELECT id, score, grade FROM results WHERE student_id=? AND course_id=? AND semester=? AND session=?");
            $check->execute([$student_id, $course_id, $selected_semester, $selected_session]);
            $existing = $check->fetch(PDO::FETCH_ASSOC);

            if (!$existing) {
                $insert = $db->prepare("INSERT INTO results (student_id, course_id, score, grade, semester, session) VALUES (?, ?, ?, ?, ?, ?)");
                $insert->execute([$student_id, $course_id, $score, $grade, $selected_semester, $selected_session]);
            } else {
                if ($override) {
                    // Audit trail
                    $audit = $db->prepare("INSERT INTO result_audit (result_id, old_score, old_grade, new_score, new_grade, changed_by) VALUES (?, ?, ?, ?, ?, ?)");
                    $audit->execute([$existing['id'], $existing['score'], $existing['grade'], $score, $grade, $_SESSION['admin_id']]);

                    $update = $db->prepare("UPDATE results SET score=?, grade=? WHERE id=?");
                    $update->execute([$score, $grade, $existing['id']]);
                } else {
                    die("Result exists for student. Enable overwrite to update.");
                }
            }
        }
    }

    echo "<script>alert('Scores processed successfully'); window.location='upload_results_unified.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Unified Result Upload</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Unified Result Upload</h2>

<form method="POST" class="row g-2 mb-3">
<input type="hidden" name="action" value="load">

<div class="col-auto">
<select name="mode" class="form-select" onchange="this.form.submit()">
<option value="bulk" <?= ($mode==='bulk')?'selected':'' ?>>Bulk Entry</option>
<option value="single" <?= ($mode==='single')?'selected':'' ?>>Single Student</option>
</select>
</div>

<div class="col">
<select name="programme" class="form-control" required>
<option value="">Select Programme</option>
<?php foreach($programmes as $p): ?>
<option value="<?= $p ?>" <?= ($selected_programme==$p)?'selected':'' ?>><?= $p ?></option>
<?php endforeach; ?>
</select>
</div>

<?php if ($mode==='bulk'): ?>
<div class="col">
<input type="number" name="level" placeholder="Level e.g 100" class="form-control" value="<?= $selected_level ?>">
</div>
<?php elseif($mode==='single'): ?>
<div class="col">
<select name="student_id" class="form-control" required>
<option value="">Select Student</option>
<?php
$all_students = $db->query("SELECT * FROM students ORDER BY surname, firstname")->fetchAll(PDO::FETCH_ASSOC);
foreach($all_students as $s){
    $sel = ($selected_student_id==$s['id'])?'selected':'';
    echo "<option value='{$s['id']}' $sel>{$s['surname']} {$s['firstname']} ({$s['programme']})</option>";
}
?>
</select>
</div>
<?php endif; ?>

<div class="col">
<select name="semester" class="form-control" required>
<option value="">Select Semester</option>
<option value="First" <?= ($selected_semester=='First')?'selected':'' ?>>First</option>
<option value="Second" <?= ($selected_semester=='Second')?'selected':'' ?>>Second</option>
</select>
</div>

<div class="col">
<input type="text" name="session" placeholder="Session e.g 2025/2026" class="form-control" value="<?= $selected_session ?>" required>
</div>

<div class="col-auto">
<button type="submit" class="btn btn-primary">Load Students & Courses</button>
</div>
</form>

<?php if(!empty($students) && !empty($courses)): ?>
<form method="POST">
<input type="hidden" name="action" value="submit">
<input type="hidden" name="mode" value="<?= $mode ?>">
<input type="hidden" name="programme" value="<?= $selected_programme ?>">
<input type="hidden" name="semester" value="<?= $selected_semester ?>">
<input type="hidden" name="session" value="<?= $selected_session ?>">
<?php if($mode==='bulk'): ?>
<input type="hidden" name="level" value="<?= $selected_level ?>">
<div class="mb-3">
<label>Select Course</label>
<select name="course_id" class="form-control" required>
<option value="">Select Course</option>
<?php foreach($courses as $c): ?>
<option value="<?= $c['id'] ?>" <?= ($selected_course_id==$c['id'])?'selected':'' ?>><?= $c['course_code'].' - '.$c['course_name'] ?></option>
<?php endforeach; ?>
</select>
</div>
<?php endif; ?>

<div class="form-check mb-3">
<input type="checkbox" class="form-check-input" name="override" value="1" <?= ($override)?'checked':'' ?>>
<label class="form-check-label">Allow overwrite existing results</label>
</div>

<table class="table table-bordered">
<thead><tr><th>Student Name</th><th>Score</th></tr></thead>
<tbody>
<?php foreach($students as $s): ?>
<tr>
<td><?= $s['surname'].' '.$s['firstname'] ?></td>
<td>
<?php if($mode==='bulk'): ?>
<input type="number" name="score[<?= $s['id'] ?>][<?= $selected_course_id ?>]" min="0" max="100" class="form-control" required>
<?php elseif($mode==='single'): ?>
<?php foreach($courses as $c): ?>
<?= $c['course_code'] ?>: <input type="number" name="score[<?= $s['id'] ?>][<?= $c['id'] ?>]" min="0" max="100" class="form-control mb-1">
<?php endforeach; ?>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<button type="submit" class="btn btn-success">Submit Scores</button>
</form>
<?php endif; ?>

</body>
</html>