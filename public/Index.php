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


<section class="admission-section">
    <div class="container">
        <h1>2026 Admission Portal</h1>
        <p>Application closes in:</p>

        <div id="countdown">
            <div class="time-box">
                <span id="days">00</span>
                <small>Days</small>
            </div>
            <div class="time-box">
                <span id="hours">00</span>
                <small>Hours</small>
            </div>
            <div class="time-box">
                <span id="minutes">00</span>
                <small>Minutes</small>
            </div>
            <div class="time-box">
                <span id="seconds">00</span>
                <small>Seconds</small>
            </div>
        </div>

        <a href="apply.php" class="apply-btn" id="apply-btn">Apply Now</a>

    </div>
</section>


<section class="hero">
    <div class="container">
        <h2>Defending the Truth of God’s Word with Knowledge and Authority</h2>
        <p>
            NBDI equips believers, teachers, and ministers with sound biblical doctrine,
            structured theological training, and apologetic strength.
        </p>
        <div class="hero-buttons">
            <a href="faculties.php" class="btn-dark">Explore Programs</a>
        </div>
    </div>
</section>

<section class="about-preview">
    <div class="container">
        <h3>About NBDI</h3>
        <p>
            Nigeria Bible Defenders Institute is committed to training individuals
            to rightly divide the Word of Truth, defend the faith, and uphold sound doctrine.
        </p>
    </div>
</section>

<section class="program-highlights">
    <div class="container grid-3">
        <div class="card">
            <h4>Biblical Studies</h4>
            <p>Foundational and advanced understanding of Scripture.</p>
        </div>
        <div class="card">
            <h4>Christian Apologetics</h4>
            <p>Training believers to defend the faith intelligently.</p>
        </div>
        <div class="card">
            <h4>Doctrinal Theology</h4>
            <p>Structured study of core Christian doctrines.</p>
        </div>
    </div>
</section>

<div id="NEWS">
<h2>Latest News & Updates</h2>
<p>Stay informed about the latest developments, achievements, and opportunities at our institution.</p>
<div id="news1">
    <div id="o">
        <h4>Schoool Calendar</h4>
        <p>This is a clendar showing residential activities at NDBI</p>
        <img src="Screenshot_20250813-133021.jpg" style="height: 200px; width:200px;"></div>
</div>
</div>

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

<footer>

    <div class="container">
        <p>&copy; <?= date('Y'); ?> Nigeria Bible Defenders Institute (NBDI)</p>
    </div>
</footer>

<script>
    const deadline = new Date("march 31, 2026 12:32:00").getTime();

    const timer = setInterval(function() {
        const now = new Date().getTime();
        const distance = deadline - now;

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById("days").innerHTML = days;
        document.getElementById("hours").innerHTML = hours;
        document.getElementById("minutes").innerHTML = minutes;
        document.getElementById("seconds").innerHTML = seconds;

        if (distance < 0) {
            clearInterval(timer);
            
            // Update countdown message
            document.getElementById("countdown").innerHTML = "<h2>Admission Closed</h2>";

            // Hide the apply button
            const applyBtn = document.getElementById("apply-btn");
            if (applyBtn) {
                applyBtn.style.opacity = 0;
                applyBtn.style.pointerEvents = "none";
            }

            // Shrink the admission section
            const section = document.getElementById("admission-section");
            if (section) {
                section.style.height = "100px"; // Adjust as needed
                section.style.transition = "height 0.5s ease";
            }
        }
    }, 1000);
</script>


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


<script>
function toggleDropdown(event) {
    event.stopPropagation();
    document.getElementById("portalDropdown").classList.toggle("show");
}

window.onclick = function() {
    document.getElementById("portalDropdown").classList.remove("show");
}
</script>


</body>
</html>

