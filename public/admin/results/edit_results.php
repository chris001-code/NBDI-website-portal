<?php
session_start();
require_once '../core/init.php';

if(!isset($_SESSION['admin_id'])){
    die("Access Denied");
}

$id = $_GET['id'];

$stmt = $db->prepare("SELECT * FROM results WHERE id=?");
$stmt->execute([$id]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);

/* UPDATE */
if(isset($_POST['update'])){
    $score = $_POST['score'];

    if($score >= 70) $grade = 'A';
    elseif($score >= 60) $grade = 'B';
    elseif($score >= 50) $grade = 'C';
    elseif($score >= 45) $grade = 'D';
    elseif($score >= 40) $grade = 'E';
    else $grade = 'F';

    $stmt = $db->prepare("UPDATE results SET score=?, grade=? WHERE id=?");
    $stmt->execute([$score, $grade, $id]);

    header("Location: manage_results.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Result</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h3>Edit Result</h3>

<form method="POST">
<input type="number" name="score" value="<?= $result['score']; ?>" class="form-control mb-3">
<button name="update" class="btn btn-success">Update</button>
</form>

</div>

</body>
</html>