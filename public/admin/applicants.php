<?php
require_once '../../core/init.php';
session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

$stmt = $db->query("SELECT id, application_id, firstname, surname, email, status FROM applicants ORDER BY id DESC");
$applicants = $stmt->fetchAll();
?>

<h2>All Applicants</h2>

<table border="1" cellpadding="8">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php foreach($applicants as $a): ?>
<tr>
        <td><?= $a['firstname'] . " " . $a['surname']; ?></td>
        <td><?= $a['email']; ?></td>
        <td><?= ucfirst($a['status'] ?? 'pending'); ?></td>
        <td><a href="view_applicants.php?id=<?= $a['id']; ?>">View</a></td>
</tr>
<?php endforeach; ?>
</table>
