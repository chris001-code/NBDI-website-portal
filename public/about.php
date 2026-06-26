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
    <h2>Our Vision</h2>
    <p>To raise a generation equipped to defend sound biblical doctrine with clarity and authority.</p>

    <h2>Our Mission</h2>
    <p>To provide structured theological education rooted in Scripture and apologetics.</p>

    <h2>Statement of Faith</h2>
    <p>We uphold the authority of the Holy Scriptures as the inspired Word of God.</p>
</section>

<section class="chancellor-section">
    <div class="container chancellor-flex">

        <div class="chancellor-text">
            <h2>Director's Address</h2>
            <p>
                Welcome to Nigeria Bible Defenders Institute. 
                At NBDI, we are committed to raising believers who are grounded 
                in sound doctrine and equipped to defend the faith with clarity and authority.
            </p>

            <p>
                Our mission is not just academic excellence, but spiritual formation,
                biblical integrity, and doctrinal precision. We invite you to join us
                in this journey of truth and transformation.
            </p>

            <p><strong>— Dr. [Nelson Akpan]</strong><br>
            Director, NBDI</p>
        </div>

        <div class="chancellor-image">
            <img src="..assets/images/director.png" alt="Chancellor">
        </div>

    </div>
</section>

<section class="page-section">
    <div class="container">

        <h2 style="color:#800000;">Board of Trustees</h2>

        <p>
            Nigeria Bible Defenders Institute is governed by a distinguished
            Board of Trustees responsible for strategic oversight, accountability,
            and preservation of doctrinal integrity.
        </p>

        <p>
            The Board ensures that NBDI remains committed to academic excellence,
            spiritual discipline, and institutional growth.
        </p>

        <br>

        <a href="trustees.php" class="btn-gold">Meet the Board of Trustees</a>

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
