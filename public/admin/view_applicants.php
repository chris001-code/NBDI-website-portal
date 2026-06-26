<?php
require_once '../../core/init.php';


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

if(!isset($_GET['id'])){
    die("Invalid applicant ID.");
}

$id = $_GET['id'];

// Fetch applicant info
$stmt = $db->prepare("SELECT * FROM applicants WHERE id = ?");
$stmt->execute([$id]);
$applicant = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$applicant){
    die("Applicant not found.");
}

// Handle approval
if($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'approve'){

    // Generate temporary password
    $plain_password = substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZ23456789"), 0, 8);
    $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

    // Generate Reg No: NBDI/DBS/YY/001
    $year = date('y'); // last 2 digits
    $programme_code = 'DBS'; // Diploma in Biblical Studies
    $stmt_count = $db->prepare("SELECT COUNT(*) FROM students WHERE programme=? AND YEAR(created_at)=?");
    $stmt_count->execute([$programme_code, date('Y')]);
    $count = $stmt_count->fetchColumn();
    $sequence = str_pad($count + 1, 3, '0', STR_PAD_LEFT);
    $reg_no = "NBDI/$programme_code/$year/$sequence";

    // Insert into students table with all migrated fields
    $stmt = $db->prepare("INSERT INTO students (
        application_id, firstname, othername, surname, email, password, dob, gender, marital_status, phone, 
        address, state, lga, nationality, city, religion, sponsor, occupation, leadership, 
        school1, certificate1, year1, school2, certificate2, year2, school3, certificate3, year3,
        passport, transcript, reg_no, programme, level
    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

    $stmt->execute([
        $applicant['application_id'],
        $applicant['firstname'],
        $applicant['othername'],
        $applicant['surname'],
        $applicant['email'],
        $hashed_password,
        $applicant['dob'],
        $applicant['gender'],
        $applicant['marital_status'],
        $applicant['phone'],
        $applicant['address'],
        $applicant['state'],
        $applicant['lga'],
        $applicant['nationality'],
        $applicant['city'],
        $applicant['religion'],
        $applicant['sponsor'],
        $applicant['occupation'],
        $applicant['leadership'],
        $applicant['passport'],
        $reg_no,
        'Diploma in Biblical Studies',
        '100 Level'
    ]);

    $student_id = $db->lastInsertId();

    // Update applicant status and link student
    $db->prepare("UPDATE applicants SET status='approved', student_id=? WHERE id=?")->execute([$student_id, $id]);

    // Save temporary password in session to show once
    $_SESSION['new_student_password'] = $plain_password;

    // Generate provisional admission letter PDF
    $mpdf = new \Mpdf\Mpdf();
    $template = file_get_contents('../../templates/admission_template.html');
    $letter_html = str_replace(
        ['{{name}}','{{reg_no}}','{{programme}}','{{level}}','{{session}}','{{temp_password}}','{{admission_date}}'],
        [
            $applicant['firstname'].' '.$applicant['surname'],
            $reg_no,
            'Diploma in Biblical Studies',
            '100 Level',
            '2025/2026',
            $plain_password,
            date('d M, Y')
        ],
        $template
    );
    $mpdf->WriteHTML($letter_html);
    $letter_path = "../../uploads/admission_letters/{$reg_no}_admission_letter.pdf";
    $mpdf->Output($letter_path, \Mpdf\Output\Destination::FILE);

    // Update applicant with letter path
    $db->prepare("UPDATE applicants SET admission_letter=? WHERE id=?")->execute([$letter_path, $id]);

    header("Location: view_applicant.php?id=".$id);
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>View Applicant - NBDI Admin</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f6f9; margin:0; padding:0; }
        .navbar { background:#002147; color:white; padding:15px; }
        .navbar h1 { margin:0; font-size:20px; }
        .container { padding:20px; }
        .card { background:white; padding:20px; margin-bottom:20px; border-radius:6px; box-shadow:0 2px 5px rgba(0,0,0,0.1); }
        .btn { padding:8px 15px; border:none; cursor:pointer; border-radius:4px; text-decoration:none; margin-right:5px; }
        .btn-approve { background:#28a745; color:white; }
        .btn-reject { background:#dc3545; color:white; }
        .status-pending { color:orange; font-weight:bold; }
        .status-approved { color:green; font-weight:bold; }
        .status-rejected { color:red; font-weight:bold; }
        table { width:100%; border-collapse: collapse; margin-top:10px; }
        table th, table td { padding:8px; border:1px solid #ddd; }
        table th { background:#f1f1f1; }
        img { max-width:150px; border-radius:6px; margin-top:5px; }
    </style>
</head>
<body>
<div class="navbar"><h1>NBDI Admin Portal</h1></div>
<div class="container">

<h2>Applicant Profile</h2>
<a href="applicants.php">⬅ Back to Applicants</a>
<hr>

<div class="card">
    <h3>Application Details</h3>
    <p><strong>Application ID:</strong> <?= htmlspecialchars($applicant['application_id']); ?></p>
    <p><strong>Status:</strong>
        <?php
        $status = $applicant['status'] ?? 'pending';
        $class = "status-" . $status;
        ?>
        <span class="<?= $class; ?>"><?= ucfirst($status); ?></span>
    </p>

    <?php if($status === 'pending'): ?>
    <form method="POST">
        <button class="btn btn-approve" name="action" value="approve">✅ Approve</button>
        <button class="btn btn-reject" name="action" value="reject">❌ Reject</button>
    </form>
    <?php elseif($status === 'approved'): ?>
        <p style="color:green;"><strong>Approved. Temporary password available to applicant.</strong></p>
        <?php if(!empty($applicant['admission_letter'])): ?>
            <p><a href="<?= $applicant['admission_letter']; ?>" target="_blank" class="btn btn-approve">Download Admission Letter</a></p>
        <?php endif; ?>
    <?php elseif($status === 'rejected'): ?>
        <p style="color:red;"><strong>Rejected.</strong></p>
    <?php endif; ?>
</div>

<div class="card">
    <h3>Personal Information</h3>
    <?php if(!empty($applicant['passport'])): ?>
        <img src="../../uploads/passports/<?= $applicant['passport']; ?>" alt="Passport">
    <?php endif; ?>
    <p><strong>Name:</strong> <?= htmlspecialchars($applicant['firstname']." ".$applicant['othername']." ".$applicant['surname']); ?></p>
    <p><strong>DOB:</strong> <?= $applicant['dob']; ?></p>
    <p><strong>Gender:</strong> <?= $applicant['gender']; ?></p>
    <p><strong>Marital Status:</strong> <?= $applicant['marital_status']; ?></p>
    <p><strong>Phone:</strong> <?= $applicant['phone']; ?></p>
    <p><strong>Email:</strong> <?= $applicant['email']; ?></p>
    <p><strong>Address:</strong> <?= $applicant['address'].", ".$applicant['city'].", ".$applicant['state']; ?></p>
</div>

<div class="card">
    <h3>Additional Information</h3>
    <p><strong>Religion:</strong> <?= $applicant['religion']; ?></p>
    <p><strong>Sponsor:</strong> <?= $applicant['sponsor']; ?></p>
    <p><strong>Occupation:</strong> <?= $applicant['occupation']; ?></p>
    <p><strong>Leadership Experience:</strong> <?= $applicant['leadership']; ?></p>
</div>

<div class="card">
    <h3>Academic Background</h3>
    <table>
        <tr><th>School</th><th>Certificate</th><th>Year</th></tr>
        <tr><td><?= $applicant['school1']; ?></td><td><?= $applicant['certificate1']; ?></td><td><?= $applicant['year1']; ?></td></tr>
        <tr><td><?= $applicant['school2']; ?></td><td><?= $applicant['certificate2']; ?></td><td><?= $applicant['year2']; ?></td></tr>
        <tr><td><?= $applicant['school3']; ?></td><td><?= $applicant['certificate3']; ?></td><td><?= $applicant['year3']; ?></td></tr>
    </table>
</div>

<div class="card">
    <h3>Uploads</h3>
    <?php if(!empty($applicant['passport'])): ?>
        <p><strong>Passport:</strong><br><img src="../../uploads/passports/<?= $applicant['passport']; ?>" alt="Passport"></p>
    <?php endif; ?>
    <?php if(!empty($applicant['transcript'])): ?>
        <p><strong>Transcript:</strong> <a href="../../uploads/transcripts/<?= $applicant['transcript']; ?>" target="_blank">Download Transcript</a></p>
    <?php endif; ?>
</div>

</div>
</body>
</html>