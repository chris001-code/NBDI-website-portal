<?php
require_once '../../core/init.php';
session_start();

// Check if applicant is logged in
if(!isset($_SESSION['applicant_id'])){
    header("Location: login.php");
    exit;
}

// Fetch applicant info
$stmt = $db->prepare("SELECT * FROM applicants WHERE id=?");
$stmt->execute([$_SESSION['applicant_id']]);
$applicant = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$applicant){
    die("Applicant not found.");
}

// Show temporary password once
$temp_password = $_SESSION['new_student_password'] ?? null;
if($temp_password){
    unset($_SESSION['new_student_password']); // show only once
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>NBDI Applicant Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f4f6f9; font-family:Arial, sans-serif; }
        .container { margin-top:30px; }
        .card { margin-bottom:20px; border-radius:8px; padding:20px; box-shadow:0 2px 6px rgba(0,0,0,0.08); }
        .profile-img { width:120px; height:120px; object-fit:cover; border-radius:10px; }
        .btn-download { background:#002147; color:white; padding:8px 15px; border-radius:5px; text-decoration:none; }
    </style>
</head>
<body>
<div class="container">

<h2>Welcome, <?= htmlspecialchars($applicant['firstname'].' '.$applicant['surname']); ?></h2>

<?php if($applicant['status'] === 'approved'): ?>
    <div class="card">
        <h4>Admission Approved ✅</h4>
        <?php if($temp_password): ?>
            <p><strong>Temporary Password:</strong> <?= $temp_password; ?></p>
            <p>Use this along with your <strong>Reg No:</strong> <?= $applicant['student_id'] ? $db->prepare("SELECT reg_no FROM students WHERE id=?")->execute([$applicant['student_id']])->fetchColumn() : 'N/A'; ?> to log in to your student account.</p>
        <?php endif; ?>

        <?php if(!empty($applicant['admission_letter']) && file_exists($applicant['admission_letter'])): ?>
            <p><a href="<?= $applicant['admission_letter']; ?>" class="btn-download" target="_blank">Download Provisional Admission Letter (PDF)</a></p>
        <?php endif; ?>
    </div>
<?php elseif($applicant['status'] === 'pending'): ?>
    <div class="card">
        <h4>Application Pending ⏳</h4>
        <p>Your application is being reviewed. Please check back later.</p>
    </div>
<?php elseif($applicant['status'] === 'rejected'): ?>
    <div class="card">
        <h4>Application Rejected ❌</h4>
        <p>Unfortunately, your application was not successful.</p>
    </div>
<?php endif; ?>

<div class="card">
    <h4>Personal Information</h4>
    <?php if(!empty($applicant['passport'])): ?>
        <img src="../../uploads/passports/<?= $applicant['passport']; ?>" class="profile-img" alt="Passport">
    <?php endif; ?>
    <p><strong>Name:</strong> <?= htmlspecialchars($applicant['firstname'].' '.$applicant['othername'].' '.$applicant['surname']); ?></p>
    <p><strong>Date of Birth:</strong> <?= $applicant['dob']; ?></p>
    <p><strong>Gender:</strong> <?= $applicant['gender']; ?></p>
    <p><strong>Email:</strong> <?= $applicant['email']; ?></p>
    <p><strong>Phone:</strong> <?= $applicant['phone']; ?></p>
    <p><strong>Address:</strong> <?= $applicant['address'].", ".$applicant['city'].", ".$applicant['state']; ?></p>
</div>

<div class="card">
    <h4>Academic Background</h4>
    <table class="table table-bordered">
        <thead>
            <tr><th>School</th><th>Certificate</th><th>Year</th></tr>
        </thead>
        <tbody>
            <tr><td><?= $applicant['school1']; ?></td><td><?= $applicant['certificate1']; ?></td><td><?= $applicant['year1']; ?></td></tr>
            <tr><td><?= $applicant['school2']; ?></td><td><?= $applicant['certificate2']; ?></td><td><?= $applicant['year2']; ?></td></tr>
            <tr><td><?= $applicant['school3']; ?></td><td><?= $applicant['certificate3']; ?></td><td><?= $applicant['year3']; ?></td></tr>
        </tbody>
    </table>
</div>

</div>
</body>
</html>