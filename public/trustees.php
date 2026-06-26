<?php require_once '../core/init.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Board of Trustees - <?= APP_NAME; ?></title>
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



    <!-- Trustees -->
    <div class="section1">
    <h2 style="color:#800000;">Board of Trustees</h2>
    
    <div class="trustees">
        <div class="trustee">
        <img src="ChatGPT Image Aug 7, 2025, 02_50_32 AM.png" alt="Trustee 1">
        <h3>Ekeng Okon</h3>
        <p>Secretary / Registrar</p>
        </div>
        <div class="trustee">
        <img src="ChatGPT Image Aug 7, 2025, 02_50_32 AM.png" alt="Trustee 2" class="null">
        <h3>Bishop Smauel Ikpat</h3>
        <p>Vice Chairman</p>
        </div>
        <div class="trustee">
        <img src="ChatGPT Image Aug 7, 2025, 02_50_32 AM.png" alt="Trustee 3">
        <h3>Item Peter</h3>
        <p>Deputy Secretary / Ass. Registrar</p>
        </div>
        <div class="trustee">
        <img src="ChatGPT Image Aug 7, 2025, 02_50_32 AM.png" alt="Trustee 4">
        <h3>Prof. Sunday Effiong</h3>
        <p>Director of Academic Affairs</p>
        </div>
    </div>

    <div class="trustees1">
        <div class="trustee1"><img src="ChatGPT Image Aug 7, 2025, 02_50_32 AM.png" alt="Trustee 1">
        <h3>Dr. Nelson Akpan</h3>
        <p>Director of the school</p>
        </div>
        <div class="trustee1"><img src="ChatGPT Image Aug 7, 2025, 02_50_32 AM.png" alt="Trustee 1">
        <h3>Bishop Maurice Edet</h3>
        <p>Chairman Board of Trustees</p>
        </div>
        <div class="trustee1"><img src="ChatGPT Image Aug 7, 2025, 02_50_32 AM.png" alt="Trustee 1">
        <h3>Dr. Stephen Coco-Bassey</h3>
        <p>Deputy Director of the school</p>
        </div>
    </div>

    <div class="trustees">
        <div class="trustee">
        <img src="ChatGPT Image Aug 7, 2025, 02_50_32 AM.png" alt="Trustee 1">
        <h3>Bishop (Barr.) Bassey Ugbaja</h3>
        <p>Attorney</p>
        </div>
        <div class="trustee">
        <img src="ChatGPT Image Aug 7, 2025, 02_50_32 AM.png" alt="Trustee 2">
        <h3>Matthew Ukam</h3>
        <p>Bursar</p>
        </div>
        <div class="trustee">
        <img src="ChatGPT Image Aug 7, 2025, 02_50_32 AM.png" alt="Trustee 3">
        <h3>Min. Emmanuel Iheanacho</h3>
        <p>Head-Ministerial / Internship</p>
        </div>
        <div class="trustee">
        <img src="ChatGPT Image Aug 7, 2025, 02_50_32 AM.png" alt="Trustee 4">
        <h3></h3>
        <p>Head-Chapel / Extra-Curricular</p>
        </div>
        <div class="trustee">
        <img src="ChatGPT Image Aug 7, 2025, 02_50_32 AM.png" alt="Trustee 1">
        <h3>Min. Ita Johnson</h3>
        <p>Head-Faculty Affairs</p>
        </div>
        <div class="trustee">
        <img src="ChatGPT Image Aug 7, 2025, 02_50_32 AM.png" alt="Trustee 2" class="null">
        <h3>Min. Bassey Ibokette</h3>
        <p>Head-Examination Officer</p>
        </div>
        <div class="trustee">
        <img src="ChatGPT Image Aug 7, 2025, 02_50_32 AM.png" alt="Trustee 3">
        <h3>Evang. Mboutidem Effiong</h3>
        <p>School Attendant / Documentation Officer</p>
        </div>
        <div class="trustee">
        <img src="ChatGPT Image Aug 7, 2025, 02_50_32 AM.png" alt="Trustee 4">
        <h3>Comr. Asuquo Nya</h3>
        <p>Student Leader</p>
        </div>
    </div>
    </div>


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
