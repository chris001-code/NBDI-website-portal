<?php
session_start();
require_once '../../core/init.php';

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit;
}

/* Fetch student */
$stmt = $db->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$_SESSION['student_id']]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$student){
    session_destroy();
    header("Location: login.php");
    exit;
}

/* LEVEL LOGIC */
$currentYear = date('Y');
$yearsSpent = $currentYear - $student['admission_year'];

$level = $student['level'] ?? '100';
/* PAYMENTS */
$payStmt = $db->prepare("SELECT * FROM payments WHERE student_id=? ORDER BY created_at DESC");
$payStmt->execute([$student['id']]);
$payments = $payStmt->fetchAll(PDO::FETCH_ASSOC);

/* PAYMENT STATUS */
$requiredFees = ['School fees', 'Exam fee'];

$paidStmt = $db->prepare("SELECT fee_id FROM payments WHERE student_id=? AND status='Paid'");
$paidStmt->execute([$student['id']]);
$paidFees = $paidStmt->fetchAll(PDO::FETCH_COLUMN);

$missingFees = array_diff($requiredFees, $paidFees);
$paymentStatus = empty($missingFees) ? "Cleared" : "Pending";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NBDI-Student Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{
    --primary:#0B1C3D;
    --gold:#C8A951;
    --light:#F4F6F9;
}

body{
    background:var(--light);
    font-family: 'Segoe UI', sans-serif;
}

/* SIDEBAR */
.sidebar{
    width:250px;
    min-height:100vh;
    background:var(--primary);
    color:white;
    position:fixed;
}

.sidebar .brand{
    padding:20px;
    text-align:center;
    font-weight:bold;
    border-bottom:1px solid rgba(255,255,255,0.1);
}

.sidebar a{
    display:block;
    padding:14px 20px;
    color:white;
    text-decoration:none;
    transition:0.2s;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.1);
    padding-left:25px;
}

.sidebar a.active{
    background:rgba(255,255,255,0.15);
    border-left:4px solid var(--gold);
}

/* MAIN */
.main{
    margin-left:250px;
}

/* TOPBAR */
.topbar{
    background:white;
    padding:15px 20px;
    box-shadow:0 2px 6px rgba(0,0,0,0.05);
}

/* HERO */
.hero{
    background: linear-gradient(135deg, #0B1C3D, #1A2F6B);
    color:white;
    padding:25px;
    border-radius:14px;
    display:flex;
    justify-content:space-between;
    flex-wrap:wrap;
}

/* STATUS BOX */
.status-box{
    background:rgba(255,255,255,0.1);
    padding:10px 15px;
    border-radius:10px;
    margin-left:10px;
}

/* STAT CARD */
.stat-card{
    background:white;
    padding:18px;
    border-radius:12px;
    box-shadow:0 6px 15px rgba(0,0,0,0.05);
    transition:0.3s;
}

.stat-card:hover{
    transform:translateY(-4px);
}

/* CARD */
.card-modern{
    background:white;
    padding:20px;
    border-radius:14px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

/* AVATAR */
.avatar{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid var(--gold);
}

.table thead{
    background:#f8f9fa;
}

/* MOBILE */
@media(max-width:991px){
    .sidebar{
        left:-250px;
    }
    .sidebar.active{
        left:0;
    }
    .main{
        margin-left:0;
    }
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div class="brand">NBDI PORTAL</div>

    <a href="dashboard.php" class="active">Dashboard</a>
    <a href="get_courses.php">Courses</a>
    <a href="results.php">Results</a>
    <a href="payments.php">Payments</a>
    <a href="payment_verify.php">Pay Fees</a>
    <a href="profile.php">Profile</a>
    <a href="logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar d-flex justify-content-between">
        <button class="btn btn-sm d-lg-none" onclick="toggleSidebar()">☰</button>
        <strong>Dashboard</strong>
        <span><?= htmlspecialchars($student['firstname']); ?></span>
    </div>

    <div class="container-fluid p-4" style="max-width:1200px;">

        <!-- HERO -->
        <div class="hero mb-4">
            <div>
                <h4>Welcome back, <?= htmlspecialchars($student['firstname']); ?> 👋</h4>
                <small>Academic overview</small>
            </div>

            <div class="d-flex">
                <div class="status-box">
                    <small>Level</small><br>
                    <strong><?= $level; ?></strong>
                </div>

                <div class="status-box">
                    <small>Status</small><br>
                    <?php if($paymentStatus == "Cleared"): ?>
                        <strong class="text-success">Cleared</strong>
                    <?php else: ?>
                        <strong class="text-danger">Pending</strong>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- STATS -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <small>Programme</small>
                    <h5><?= htmlspecialchars($student['programme']); ?></h5>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <small>Reg Number</small>
                    <h5><?= htmlspecialchars($student['reg_no']); ?></h5>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <small>Admission Year</small>
                    <h5><?= htmlspecialchars($student['admission_year']); ?></h5>
                </div>
            </div>
        </div>

        <div class="row g-4">

            <!-- PAYMENTS -->
            <div class="col-lg-8">
                <div class="card-modern">
                    <div class="d-flex justify-content-between mb-3">
                        <h5>Payments</h5>

                        <?php if($paymentStatus != "Cleared"): ?>
                            <a href="payments.php" class="btn btn-dark btn-sm">Pay Now</a>
                        <?php endif; ?>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Fee</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>

                            <tbody>
                            <?php if(count($payments) > 0): ?>
                                <?php foreach($payments as $pay): ?>
                                <tr>
                                    <td><?= htmlspecialchars($pay['fee_id']); ?></td>
                                    <td>₦<?= number_format($pay['amount']); ?></td>
                                    <td>
                                        <?php if($pay['status']=="Paid"): ?>
                                            <span class="badge bg-success">Paid</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($pay['created_at']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No payments yet</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- PROFILE -->
            <div class="col-lg-4">
                <div class="card-modern text-center">
                    <img src="<?= !empty($student['passport']) 
                        ? '../../uploads/passports/'.$student['passport'] 
                        : 'https://via.placeholder.com/120'; ?>" 
                        class="avatar mb-3">

                    <h5><?= htmlspecialchars($student['firstname']." ".$student['surname']); ?></h5>
                    <p class="text-muted"><?= htmlspecialchars($student['email']); ?></p>
                    <small>Admitted: <?= htmlspecialchars($student['admission_year']); ?></small>
                </div>
            </div>

        </div>

    </div>

</div>

<script>
function toggleSidebar(){
    document.getElementById("sidebar").classList.toggle("active");
}
</script>

</body>
</html>