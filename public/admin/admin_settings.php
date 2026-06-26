<?php
session_start();
require_once '../../core/init.php';

/* 🔒 RESTRICT ACCESS */
// Access control
if (!isset($_SESSION['admin_id']) || ($_SESSION['admin_role'] !== 'bursar' && $_SESSION['admin_role'] !== 'super_admin')) {
    die("Access Denied");
}

/* 🔥 FETCH CURRENT SETTINGS */
$stmt = $db->prepare("SELECT * FROM settings WHERE id=1");
$stmt->execute();
$settings = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$settings){
    die("Settings not initialized.");
}

/* 🔥 HANDLE FORM SUBMISSION */
$error = "";
$success = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $session  = trim($_POST['session']);
    $semester = $_POST['semester'];

    /* 🔥 VALIDATION 1: FORMAT (YYYY/YYYY) */
    if(!preg_match('/^\d{4}\/\d{4}$/', $session)){
        $error = "Invalid session format. Use YYYY/YYYY (e.g. 2025/2026)";
    } else {

        list($start, $end) = explode('/', $session);

        /* 🔥 VALIDATION 2: LOGICAL YEARS */
        if((int)$end !== (int)$start + 1){
            $error = "Session years must be consecutive (e.g. 2025/2026)";
        } else {

            /* 🔥 CHECK / INSERT INTO sessions TABLE */
            $stmt = $db->prepare("SELECT id FROM sessions WHERE name=?");
            $stmt->execute([$session]);

            if(!$stmt->fetch()){
                $stmt = $db->prepare("INSERT INTO sessions (name, is_active) VALUES (?, 0)");
                $stmt->execute([$session]);
            }

            /* 🔥 UPDATE SETTINGS */
            $stmt = $db->prepare("
                UPDATE settings 
                SET current_session=?, current_semester=? 
                WHERE id=1
            ");
            $stmt->execute([$session, $semester]);

            $success = "Settings updated successfully";

            // Refresh settings after update
            $stmt = $db->prepare("SELECT * FROM settings WHERE id=1");
            $stmt->execute();
            $settings = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Settings</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4" style="background:#f4f6f9;">

<div class="container">

<h3 class="mb-4">System Settings</h3>

<?php if($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<?php if($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<form method="POST">

    <!-- SESSION INPUT -->
    <div class="mb-3">
        <label class="form-label">Current Session</label>
        <input 
            type="text" 
            name="session" 
            class="form-control"
            value="<?= htmlspecialchars($settings['current_session']) ?>"
            placeholder="e.g. 2025/2026"
            required
        >
    </div>

    <!-- SEMESTER SELECT -->
    <div class="mb-3">
        <label class="form-label">Current Semester</label>
        <select name="semester" class="form-select">
            <option value="First" <?= $settings['current_semester']=='First'?'selected':'' ?>>First Semester</option>
            <option value="Second" <?= $settings['current_semester']=='Second'?'selected':'' ?>>Second Semester</option>
        </select>
    </div>

    <button class="btn btn-primary">Update Settings</button>

</form>

</div>

</body>
</html>