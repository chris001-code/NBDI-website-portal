<?php require_once '../core/init.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Faculties - <?= APP_NAME; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
                <select id="upgrade-select" class="btn-gold">
                    <option selected disabled>Portal</option>
                    <option value="admin" data-url="admin/login.php">Admin Portal</option>
                    <option value="students" data-url="student/login.php">Student Portal</option>
                    <option value="applicants" data-url="applicants/login.php">Applicant Portal</option>
                </select>

                <script>
                document.getElementById("upgrade-select").addEventListener("change", function () {
                    const selectedOption = this.options[this.selectedIndex];
                    const url = selectedOption.getAttribute("data-url");

                    if (url && url !== "#") {
                        // Navigate to the page if a URL is provided
                        window.location.href = url;
                    } else {
                        // Otherwise, show a "Coming Soon" alert
                        alert(selectedOption.text + " — Coming Soon");
                    }
                });
                </script>
            </div>
        </nav>

    </div>
</header>


<section class="hero">
    <div class="container">
        <h2>Our Faculties & Programs</h2>
        <p>Structured theological education designed to equip believers for ministry and apologetics.</p>
    </div>
</section>


<section class="page-section">
    <div class="container grid-3">

        <div class="card">
            <h3>Faculty of Biblical Studies</h3>
            <p>
                Intensive study of Old and New Testament Scriptures,
                hermeneutics, and exegetical interpretation.
            </p>
        </div>

        <div class="card">
            <h3>Faculty of Christian Apologetics</h3>
            <p>
                Training believers to defend the Christian faith
                using logic, scripture, and historical evidence.
            </p>
        </div>

        <div class="card">
            <h3>Faculty of Doctrinal Theology</h3>
            <p>
                Systematic study of core Christian doctrines including
                Christology, Pneumatology, and Ecclesiology.
            </p>
        </div>

        <div class="card">
            <h3>Faculty of Ministry & Leadership</h3>
            <p>
                Practical leadership training for pastors,
                teachers, evangelists, and church workers.
            </p>
        </div>

        <div class="card">
            <h3>Faculty of Church History</h3>
            <p>
                Exploration of early church foundations,
                reformation movements, and global Christianity.
            </p>
        </div>

        <div class="card">
            <h3>Faculty of Missions & Evangelism</h3>
            <p>
                Equipping believers for outreach,
                cross-cultural missions, and soul-winning strategies.
            </p>
        </div>

    </div>
</section>


<footer>
    <div class="container">
        <p>&copy; <?= date('Y'); ?> Nigeria Bible Defenders Institute (NBDI)</p>
    </div>
</footer>


<script>
function toggleMenu() {
    const nav = document.getElementById("navLinks");
    nav.style.display = nav.style.display === "flex" ? "none" : "flex";
}
</script>

</body>
</html>
