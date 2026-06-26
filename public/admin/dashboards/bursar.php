<?php
require_once '../../core/init.php';

// Access control
if (!isset($_SESSION['admin_id']) || ($_SESSION['admin_role'] !== 'bursar' && $_SESSION['admin_role'] !== 'super_admin')) {
    die("Access Denied");
}

// --- FILTERS ---
$stmt = $db->prepare("SELECT * FROM settings WHERE id=1");
$stmt->execute();
$settings = $stmt->fetch(PDO::FETCH_ASSOC);

$current_session  = $settings['current_session'];
$current_semester = $settings['current_semester'];
$search = trim($_GET['search'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

// --- REQUIRED FEES (to determine defaulters) ---
$requiredFees = ['School fee', 'Exam fee', 'Development', 'Student Union']; // adjust as needed

// --- TOTAL REVENUE ---
$revStmt = $db->prepare("
    SELECT SUM(amount) 
    FROM payments 
    WHERE status='Paid' 
    AND semester=? 
    AND session=?
");
$revStmt->execute([$current_semester, $current_session]);
$totalRevenue = $revStmt->fetchColumn() ?? 0;

// --- SEARCH FILTER ---
$whereClause = '';
$params = [];
if ($search) {
    $whereClause = "WHERE s.firstname LIKE ? OR s.surname LIKE ? OR s.reg_no LIKE ? OR s.programme LIKE ?";
    $params = ["%$search%", "%$search%", "%$search%", "%$search%"];
}

// --- TOTAL STUDENTS FOR PAGINATION ---
$countStmt = $db->prepare("SELECT COUNT(*) FROM students s $whereClause");
$countStmt->execute($params);
$totalStudents = $countStmt->fetchColumn();
$totalPages = ceil($totalStudents / $perPage);

// --- FETCH STUDENTS ---
$query = "
SELECT s.id, s.firstname, s.surname, s.reg_no, s.programme
FROM students s
$whereClause
ORDER BY s.id DESC
LIMIT $perPage OFFSET $offset
";
$stmt = $db->prepare($query);
$stmt->execute($params);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// --- FETCH STUDENT PAYMENTS ---
$studentPayments = [];
if ($students) {
    $ids = implode(',', array_column($students, 'id'));
    $payStmt = $db->query("
        SELECT student_id, fee_id, amount, status, semester, session
        FROM payments
        WHERE student_id IN ($ids)
        AND semester = ".$db->quote($current_semester)."
        AND session = ".$db->quote($current_session)."
    ");
    $allPayments = $payStmt->fetchAll(PDO::FETCH_ASSOC);

    // Organize payments per student
    foreach ($allPayments as $p) {
        $studentPayments[$p['student_id']][] = $p;
    }
}

// --- DETERMINE DEFAULTERS ---
$defaulters = [];
foreach ($students as $s) {
    $paidFees = array_column($studentPayments[$s['id']] ?? [], 'fee_name');
    $missing = array_diff($requiredFees, $paidFees);
    if (!empty($missing)) $defaulters[] = $s;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bursar Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

<h2>Welcome <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Bursar') ?></h2>

<!-- FILTERS -->
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <select name="semester" class="form-select">
            <option value="First" <?= $current_semester=='First'?'selected':'' ?>>First Semester</option>
            <option value="Second" <?= $current_semester=='Second'?'selected':'' ?>>Second Semester</option>
        </select>
    </div>
    <div class="col-md-3">
        <select name="session" class="form-select">
            <option value="2025/2026" <?= $current_session=='2025/2026'?'selected':'' ?>>2025/2026</option>
            <option value="2024/2025" <?= $current_session=='2024/2025'?'selected':'' ?>>2024/2025</option>
        </select>
    </div>
    <div class="col-md-3">
        <input type="text" name="search" class="form-control" placeholder="Search name, reg no, programme" value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-md-3">
        <button class="btn btn-dark">Apply</button>
        <a href="index.php" class="btn btn-secondary">Reset</a>
    </div>
</form>

<!-- TOTAL REVENUE -->
<div class="alert alert-success">
    Total Revenue (<?= $current_semester ?> Semester, <?= $current_session ?> Academic session): 
    <strong>₦<?= number_format($totalRevenue) ?></strong>
</div>

<!-- STUDENT LIST -->
<h4>Students</h4>
<table class="table table-bordered table-hover">
<thead class="table-light">
<tr>
<th>Name</th>
<th>Reg No</th>
<th>Programme</th>
<th>Payments Made</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php if($students): ?>
    <?php foreach($students as $s): 
        $payments = $studentPayments[$s['id']] ?? [];
        $paidFees = array_column($payments, 'fee_id');
        $missing = array_diff($requiredFees, $paidFees);
        $status = empty($missing) ? 'Cleared' : 'Not Cleared';
    ?>
    <tr>
        <td><?= htmlspecialchars($s['firstname'].' '.$s['surname']) ?></td>
        <td><?= htmlspecialchars($s['reg_no']) ?></td>
        <td><?= htmlspecialchars($s['programme']) ?></td>
        <td><?= count($payments) ?> Payments</td>
        <td>
            <?php if($status=='Cleared'): ?>
                <span class="badge bg-success">Cleared</span>
            <?php else: ?>
                <span class="badge bg-danger">Not Cleared</span>
            <?php endif; ?>
        </td>
        <td>
            <a href="student_payments.php?id=<?= $s['id'] ?>" class="btn btn-dark btn-sm">View Payments</a>
        </td>
    </tr>
    <?php endforeach; ?>
<?php else: ?>
<tr><td colspan="6" class="text-center">No students found.</td></tr>
<?php endif; ?>
</tbody>
</table>

<!-- DEFAULTERS -->
<h4 class="mt-4">Defaulters</h4>
<?php if($defaulters): ?>
<table class="table table-bordered">
<tr><th>Name</th><th>Reg No</th><th>Programme</th></tr>
<?php foreach($defaulters as $d): ?>
<tr>
<td><?= htmlspecialchars($d['firstname'].' '.$d['surname']) ?></td>
<td><?= htmlspecialchars($d['reg_no']) ?></td>
<td><?= htmlspecialchars($d['programme']) ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php else: ?>
<p class="text-success">No defaulters 🎉</p>
<?php endif; ?>

<!-- PAGINATION -->
<?php if($totalPages > 1): ?>
<nav>
<ul class="pagination">
<?php for($i=1;$i<=$totalPages;$i++): ?>
<li class="page-item <?= ($i==$page)?'active':'' ?>">
<a class="page-link" href="?search=<?= urlencode($search) ?>&semester=<?= $current_semester ?>&session=<?= $current_session ?>&page=<?= $i ?>"><?= $i ?></a>
</li>
<?php endfor; ?>
</ul>
</nav>
<?php endif; ?>

<a href="admin_settings.php" class="btn btn-primary">Semester/Session Settings</a>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>








<?php
session_start();
require_once '../../core/init.php';

/* 🔒 ACCESS CONTROL */
if (!isset($_SESSION['admin_id']) || ($_SESSION['admin_role'] !== 'bursar' && $_SESSION['admin_role'] !== 'super_admin')) {
    die("Access Denied");
}

/* 🔥 SETTINGS */
$current_semester = $_GET['semester'] ?? 'First';
$current_session  = $_GET['session'] ?? '2025/2026';
$search = trim($_GET['search'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

/* 🔥 HANDLE PAYMENT VERIFICATION */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_paid'])) {

    $student_id = $_POST['student_id'];
    $fee_id     = $_POST['fee_id'];

    $stmt = $db->prepare("
        INSERT INTO payments (student_id, fee_id, amount, semester, session, status, created_at, verified_at)
        VALUES (?, ?, 
            (SELECT amount FROM fees WHERE id=?),
            ?, ?, 'Paid', NOW(), NOW())
        ON DUPLICATE KEY UPDATE status='Paid', verified_at=NOW()
    ");

    $stmt->execute([
        $student_id,
        $fee_id,
        $fee_id,
        $current_semester,
        $current_session
    ]);

    header("Location: bursar.php?semester=$current_semester&session=$current_session");
    exit;
}

/* 🔥 FETCH REQUIRED FEES (FROM DB, NOT HARD CODED) */
$feeStmt = $db->prepare("
    SELECT id, fee_name 
    FROM fees 
    WHERE semester=? AND session=?
");
$feeStmt->execute([$current_semester, $current_session]);
$requiredFees = $feeStmt->fetchAll(PDO::FETCH_ASSOC);
$requiredFeeIds = array_column($requiredFees, 'id');

/* 🔥 TOTAL REVENUE */
$revStmt = $db->prepare("
    SELECT SUM(amount) 
    FROM payments 
    WHERE status='Paid' AND semester=? AND session=?
");
$revStmt->execute([$current_semester, $current_session]);
$totalRevenue = $revStmt->fetchColumn() ?? 0;

/* 🔥 SEARCH */
$whereClause = '';
$params = [];
if ($search) {
    $whereClause = "WHERE s.firstname LIKE ? OR s.surname LIKE ? OR s.reg_no LIKE ?";
    $params = ["%$search%", "%$search%", "%$search%"];
}

/* 🔥 STUDENTS */
$query = "
SELECT s.id, s.firstname, s.surname, s.reg_no, s.programme
FROM students s
$whereClause
ORDER BY s.id DESC
LIMIT $perPage OFFSET $offset
";
$stmt = $db->prepare($query);
$stmt->execute($params);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* 🔥 PAYMENTS */
$studentPayments = [];
if ($students) {
    $ids = implode(',', array_column($students, 'id'));

    $payStmt = $db->query("
        SELECT student_id, fee_id, status
        FROM payments
        WHERE student_id IN ($ids)
        AND semester = ".$db->quote($current_semester)."
        AND session = ".$db->quote($current_session)."
    ");

    foreach ($payStmt->fetchAll(PDO::FETCH_ASSOC) as $p) {
        $studentPayments[$p['student_id']][] = $p;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Bursar Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">

<h3>Bursar Dashboard</h3>

<div class="alert alert-success">
Revenue: ₦<?= number_format($totalRevenue) ?>
</div>

<table class="table table-bordered">
<thead>
<tr>
<th>Name</th>
<th>Reg No</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php foreach($students as $s): 

    $payments = $studentPayments[$s['id']] ?? [];
    $paidIds = array_column(
        array_filter($payments, fn($p) => $p['status']=='Paid'),
        'fee_id'
    );

    $missing = array_diff($requiredFeeIds, $paidIds);
    $cleared = empty($missing);
?>

<tr>
<td><?= htmlspecialchars($s['firstname'].' '.$s['surname']) ?></td>
<td><?= htmlspecialchars($s['reg_no']) ?></td>

<td>
<?= $cleared 
    ? '<span class="badge bg-success">Cleared</span>' 
    : '<span class="badge bg-danger">Not Cleared</span>' ?>
</td>

<td>
<?php if(!$cleared): ?>

    <?php foreach($requiredFees as $fee): ?>
        <?php if(!in_array($fee['id'], $paidIds)): ?>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="student_id" value="<?= $s['id'] ?>">
                <input type="hidden" name="fee_id" value="<?= $fee['id'] ?>">
                <button name="mark_paid" class="btn btn-sm btn-success mb-1">
                    Pay <?= $fee['fee_name'] ?>
                </button>
            </form>
        <?php endif; ?>
    <?php endforeach; ?>

<?php else: ?>
    <span class="text-muted">All Paid</span>
<?php endif; ?>
</td>

</tr>

<?php endforeach; ?>
</tbody>
</table>

</div>
</body>
</html>