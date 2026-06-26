<?php
require_once '../../core/init.php';


if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

// Count applicants
$count = $db->query("SELECT COUNT(*) FROM applicants")->fetchColumn();
?>

</head>
<body>

<div class="navbar">
    <h1>NBDI Admin Portal</h1>
</div>

<div class="container">

<h2>Admin Control Panel</h2>

<hr>

<h3>Admissions</h3>
<ul>
    <li><a href="applicants.php">Manage Applicants</a></li>
</ul>

<h3>Students</h3>
<ul>
    <li><a href="students/add_students.php">Manage Students</a></li>
</ul>

<h3>Academics</h3>
<ul>
    <li><a href="results/get_courses.php">Courses</a></li>
    <li><a href="results/manage_results.php">Results</a></li>
</ul>

<h3>Finance</h3>
<ul>
    <li><a href="verify_payments.php">Payments</a></li>
    <li><a href="#">Invoices</a></li>
</ul>

<h3>System</h3>
<ul>
    <li><a href="../admin/admins.php">Admin Users</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>
<a href="logout.php">Logout</a>
</div>
</body>
</html>
<?php

$total_students = $db->query("SELECT COUNT(*) FROM students")->fetchColumn();
$total_payments = $db->query("SELECT COUNT(*) FROM payments")->fetchColumn();
$total_courses = $db->query("SELECT COUNT(*) FROM courses")->fetchColumn();

?>

<!DOCTYPE html>
<html>
<head>
<title>Super Admin Dashboard</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f9;
        }

        .navbar {
            background: #002147;
            color: white;
            padding: 15px;
        }

        .navbar h1 {
            margin: 0;
            font-size: 20px;
        }

        .container {
            padding: 20px;
        }
        a{
            text-decoration:none;
            background-color
        }
    </style>
</head>

<body>

<div class="container mt-4">

<h2>Super Admin Dashboard</h2>

<a href="../logout.php" class="btn btn-danger">Logout</a>

<hr>

<div class="row">

<div class="col-md-4">
<div class="card p-3">
<h4>Total Students</h4>
<h2><?= $total_students ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card p-3">
<h4>Total Payments</h4>
<h2><?= $total_payments ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card p-3">
<h4>Total Courses</h4>
<h2><?= $total_courses ?></h2>
</div>
</div>

</div>

</div>

</body>
</html>