<?php require_once '../core/init.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="top-header">
    <div class="container header-flex">

        <div class="logo-area">
            <img src="../assets/images/logo.jpeg" alt="NBDI Logo" class="logo">
            <div class="title-area">
                <h1>Nigeria Bible Defenders Institute</h1>
                <p class="motto">Training To Defend</p>
            </div>
        </div>

        <nav>
            <div class="menu-icon" onclick="toggleMenu()">☰</div>

            <div class="nav-links" id="navLinks">
                <a href="index.php">Home</a>
                <a href="about.php">About</a>
                <a href="faculties.php">Faculties</a>
                <a href="admission.php">Admission</a>
            </div>
        </nav>

    </div>
</header>

<section class="container page-section">
    <div class="card">
        <h2>Admission Requirements</h2>
        <ul>
            <li>Commitment to biblical doctrine</li>
            <li>Ability to study Scripture diligently</li>
            <li>Completion of application form</li>
        </ul>

        <h3>Application Process</h3>
        <ol>
            <li>Complete online application</li>
            <li>Application review</li>
            <li>Admission notification</li>
        </ol>

        <a href="apply.php" class="btn-gold">Start Application</a>
        <a href="../applicants/login.php" class="btn-gold">Applicants Login</a>
    </div>
</section>

<script>
function toggleMenu() {
    const nav = document.getElementById("navLinks");

    if (nav.style.display === "flex") {
        nav.style.display = "none";
    } else {
        nav.style.display = "flex";
    }
}
</script>

<footer>
    <div class="container">
        <p>&copy; <?= date('Y'); ?> Nigeria Bible Defenders Institute (NBDI)</p>
    </div>
</footer>

