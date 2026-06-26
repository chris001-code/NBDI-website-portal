<?php include 'partials/header.php'; ?>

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
                <a href="login.php" class="btn-outline">Portal</a>
                <a href="apply.php" class="btn-gold">Apply Now</a>
            </div>
        </nav>

    </div>
</header>

<div id="tele">
    <div>
    <h2>CONTACT US</h2>
    <p>Email: nbdi876@gmail.com</p>
    <p>Phone: 0807371088</p>
    <p>25 Etonko Street, Calabar, Nigeria</p>
    </div>
    <div id="form2">
    <form>
        <label>First Name:</label>
        <input type="text" required placeholder="Enter your first name">
        <label>Last Name:</label>
        <input type="text" required placeholder="Enter your last name">
        <label>Email:</label>
        <input type="email" required placeholder="Enter your email">
        <label>Message:</label>
        <textarea required placeholder="Leave a message"></textarea>
        <input type="submit" value="Send">
    </form>
    </div>
</div>

