<?php
session_start();
require_once '../../core/init.php';

if(!isset($_SESSION['admin_id']) || $_SESSION['admin_role'] !== 'super_admin'){
    die("Access Denied");
}

/* Handle Create Admin */
if(isset($_POST['create_admin'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

   // 1. Check if an admin with this role already exists
    $check = $db->prepare("SELECT id FROM admins WHERE role = ?");
    $check->execute([$role]);
    
    if($check->rowCount() > 0) {
        // 2. If they exist, stop and show a message
        $error = "An admin with the role '$role' already exists. You must delete the existing one first.";
        echo '<p style ="color:red; margin:40px">An admin with the role $role already exists. You must delete the existing one first.</p>';
    } else {
        // 3. If they don't exist, proceed with creation
        $stmt = $db->prepare("INSERT INTO admins (username, email, password, role) VALUES (?,?,?,?)");
        $stmt->execute([$name, $email, $password, $role]);
        echo'<p style ="color:green; margin:40px">Admin created successfully</p>';
        header("Location: admins.php?success=created"); // Refresh to show new list
        exit();
    }
}

/* Fetch Admins */
$admins = $db->query("SELECT * FROM admins ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h2>Admin Management</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">Back</a>

<!-- CREATE ADMIN -->
<div class="card p-3 mb-4">
<h5>Create New Admin</h5>

<form method="POST">
<div class="row">

<div class="col-md-3">
<input type="text" name="name" class="form-control" placeholder="Full Name" required>
</div>

<div class="col-md-3">
<input type="email" name="email" class="form-control" placeholder="Email" required>
</div>

<div class="col-md-2">
<input type="password" name="password" class="form-control" placeholder="Password" required>
</div>

<div class="col-md-2">
<select name="role" class="form-control" required>
<option value="">Select Role</option>
<option value="super_admin">Super Admin</option>
<option value="registrar">Registrar</option>
<option value="exam_officer">Exam Officer</option>
<option value="bursar">Bursar</option>
</select>
</div>

<div class="col-md-2">
<button type="submit" name="create_admin" class="btn btn-primary w-100">Create</button>
</div>

</div>
</form>
</div>

<!-- ADMIN LIST -->
<div class="card p-3">
<h5>All Admins</h5>

<table class="table table-bordered">
<tr>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Action</th>
</tr>

<?php foreach($admins as $a): ?>
<tr>
<td><?= htmlspecialchars($a['username']); ?></td>
<td><?= htmlspecialchars($a['email']); ?></td>
<td><?= htmlspecialchars($a['role']); ?></td>
<td>
<a href="../admin/delete_admin.php?id=<?= $a['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php endforeach; ?>

</table>
</div>

</div>

</body>
</html>