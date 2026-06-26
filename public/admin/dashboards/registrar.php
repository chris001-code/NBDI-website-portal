<?php
require_once '../../core/init.php';

// Access control
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_role'] !== 'registrar') {
    die("Access Denied");
}

$registrar_name = $_SESSION['admin_name'] ?? 'Registrar';

// Handle Add Student
$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_student'])) {
    $firstname = trim($_POST['firstname']);
    $surname = trim($_POST['surname']);
    $reg_no = trim($_POST['reg_no']);
    $programme = trim($_POST['programme']);
    $admission_year = (int)$_POST['admission_year'];
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!$firstname || !$surname || !$reg_no || !$programme || !$admission_year || !$email || !$password) {
        $error = "All fields are required.";
    } else {
        $stmt = $db->prepare("SELECT COUNT(*) FROM students WHERE reg_no=? OR email=?");
        $stmt->execute([$reg_no, $email]);
        if ($stmt->fetchColumn() > 0) {
            $error = "A student with this registration number or email already exists.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO students (firstname, surname, reg_no, programme, admission_year, email, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$firstname, $surname, $reg_no, $programme, $admission_year, $email, $hashed_password]);
            $success = "Student added successfully. Portal created for login: $email";
        }
    }
}

// Handle search and pagination
$search = trim($_GET['search'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

$whereClause = '';
$params = [];
if ($search) {
    $whereClause = "WHERE firstname LIKE ? OR surname LIKE ? OR reg_no LIKE ? OR programme LIKE ?";
    $params = ["%$search%", "%$search%", "%$search%", "%$search%"];
}

// Total count for pagination
$countStmt = $db->prepare("SELECT COUNT(*) FROM students $whereClause");
$countStmt->execute($params);
$totalStudents = $countStmt->fetchColumn();
$totalPages = ceil($totalStudents / $perPage);

// Fetch students for current page
$query = "SELECT * FROM students $whereClause ORDER BY id DESC LIMIT $perPage OFFSET $offset";
$stmt = $db->prepare($query);
$stmt->execute($params);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Registrar Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

<h2>Welcome <?= htmlspecialchars($registrar_name) ?></h2>
<p class="text-muted">Manage student records below.</p>

<!-- Add Student Form -->
<button class="btn btn-success mb-3" type="button" data-bs-toggle="collapse" data-bs-target="#addStudentForm">Add New Student</button>
<div class="collapse mb-4" id="addStudentForm">
<?php if($error) echo "<p class='text-danger'>$error</p>"; ?>
<?php if($success) echo "<p class='text-success'>$success</p>"; ?>
<form method="POST" class="row g-2">
<input type="hidden" name="add_student" value="1">
<div class="col-md-3"><input type="text" name="firstname" placeholder="First Name" class="form-control" required></div>
<div class="col-md-3"><input type="text" name="surname" placeholder="Surname" class="form-control" required></div>
<div class="col-md-2"><input type="text" name="reg_no" placeholder="Reg No" class="form-control" required></div>
<div class="col-md-2"><input type="text" name="programme" placeholder="Programme" class="form-control" required></div>
<div class="col-md-2"><input type="number" name="admission_year" placeholder="Admission Year" class="form-control" min="2000" max="<?= date('Y') ?>" required></div>
<div class="col-md-3 mt-2"><input type="email" name="email" placeholder="Email" class="form-control" required></div>
<div class="col-md-3 mt-2"><input type="password" name="password" placeholder="Password" class="form-control" required></div>
<div class="col-md-2 mt-2"><button type="submit" class="btn btn-primary">Add Student</button></div>
</form>
</div>

<!-- Search Form -->
<form method="GET" class="row g-2 mb-3">
<div class="col-md-4"><input type="text" name="search" class="form-control" placeholder="Search by name, reg no, or programme" value="<?= htmlspecialchars($search) ?>"></div>
<div class="col-md-2"><button type="submit" class="btn btn-primary">Search</button></div>
<div class="col-md-2"><a href="index.php" class="btn btn-secondary">Reset</a></div>
</form>

<!-- Students Table -->
<table class="table table-bordered table-hover">
<thead class="table-light">
<tr>
<th>Name</th>
<th>Reg No</th>
<th>Programme</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php if($students): ?>
    <?php foreach($students as $s): ?>
    <tr>
    <td><?= htmlspecialchars($s['firstname'].' '.$s['surname']); ?></td>
    <td><?= htmlspecialchars($s['reg_no']); ?></td>
    <td><?= htmlspecialchars($s['programme']); ?></td>
    <td>
        <a href="../edit_student.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="../delete_student.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
    </td>
    </tr>
    <?php endforeach; ?>
<?php else: ?>
<tr><td colspan="4" class="text-center">No students found.</td></tr>
<?php endif; ?>
</tbody>
</table>

<!-- Pagination -->
<?php if($totalPages > 1): ?>
<nav>
<ul class="pagination">
<?php for($i=1;$i<=$totalPages;$i++): ?>
<li class="page-item <?= ($i==$page)?'active':'' ?>">
<a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= $i ?>"><?= $i ?></a>
</li>
<?php endfor; ?>
</ul>
</nav>
<?php endif; ?>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>