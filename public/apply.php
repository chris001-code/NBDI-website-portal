<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../core/init.php';

$success = "";
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    try{

        // Collect form data
        $surname = $_POST['surname'];
        $firstname = $_POST['firstname'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $othername = $_POST['othername'];
        $dob = $_POST['dob'];
        $gender = $_POST['gender'];
        $marital_status = $_POST['marital_status'];
        $lga = $_POST['lga'];
        $email = $_POST['email'];
        $nationality = $_POST['nationality'];
        $state = $_POST['state'];
        $city = $_POST['city'];
        $religion = $_POST['religion'];
        $sponsor = $_POST['sponsor'];
        $occupation = $_POST['occupation'];
        $leadership = $_POST['leadership'];
        $school1 = $_POST['school1'];
        $certificate1 = $_POST['certificate1'];
        $year1 = $_POST['year1'];
        $school2 = $_POST['school2'];
        $certificate2 = $_POST['certificate2'];
        $year2 = $_POST['year2'];
        $school3 = $_POST['school3'];
        $certificate3 = $_POST['certificate3'];
        $year3 = $_POST['year3'];


        // Generate Application ID
        $year = date("Y");
        $stmt = $db->query("SELECT COUNT(*) as total FROM applicants");
        $count = $stmt->fetch()['total'] + 1;
        $application_id = "NBDI-" . $year . "-" . str_pad($count, 4, "0", STR_PAD_LEFT);

        // Generate Password
        $plain_password = substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZ23456789"), 0, 8);
        $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

        // Handle Passport Upload
        $passport_name = "";

        if(isset($_FILES['passport']) && $_FILES['passport']['error'] == 0){

            $ext = pathinfo($_FILES['passport']['name'], PATHINFO_EXTENSION);
            $passport_name = uniqid("passport_", true) . "." . $ext;

            $upload_path = "../uploads/passports/" . $passport_name;

            if(!is_dir("../uploads/passports/")){
                mkdir("../uploads/passports/", 0777, true);
            }

            move_uploaded_file($_FILES['passport']['tmp_name'], $upload_path);
        }

        $transcript_name = "";

if(isset($_FILES['transcript']) && $_FILES['transcript']['error'] == 0){

    $ext = pathinfo($_FILES['transcript']['name'], PATHINFO_EXTENSION);
    $transcript_name = uniqid("transcript_", true) . "." . $ext;

    $upload_path = "../uploads/transcripts/" . $transcript_name;

    if(!is_dir("../uploads/transcripts/")){
        mkdir("../uploads/transcripts/", 0777, true);
    }

    move_uploaded_file($_FILES['transcript']['tmp_name'], $upload_path);
}

        // Insert into database
        $stmt = $db->prepare("INSERT INTO applicants
        (application_id, firstname, surname, othername,dob, gender, marital_status, email, phone, address, lga, state, nationality, city, religion, sponsor, occupation, leadership,school1,
            certificate1,
            year1,
            school2,
            certificate2,
            year2,
            school3,
            certificate3,
            year3,
            transcript,
            passport,
            password)
        VALUES (
?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
)");


        $stmt->execute([
            $application_id,
            $firstname,
            $surname,
            $othername,
            $dob,
            $gender,
            $marital_status,
            $email,
            $phone,
            $address,
            $lga,
            $nationality,
            $city,
            $state,
            $religion,
            $sponsor,
            $occupation,
            $leadership,
            $school1,
            $certificate1,
            $year1,
            $school2,
            $certificate2,
            $year2,
            $school3,
            $certificate3,
            $year3,
            $transcript_name,
            $passport_name,
            $hashed_password
        ]);

        // Send Email (basic version)
        $subject = "NBDI Applicant Portal Login Details";

        $message = "
Dear $firstname,

Your application has been received successfully.

Application ID: $application_id
Login Email: $email
Temporary Password: $plain_password

Login here:
http://localhost/institution/public/applicant/login.php

Nigeria Bible Defenders Institute
Training To Defend
";
echo "Email sent to: " . $email;

@mail($email, $subject, $message);

// TEMPORARY DEBUG
echo "<h3>Application Successful</h3>";
echo "<p>Email: $email</p>";
echo "<p>Temporary Password: <strong>$plain_password</strong></p>";
echo '<a href="../../applicants/login.php" class="btn btn-primary">Login</a>';
exit;


    }catch(Exception $e){
    die($e->getMessage());
}

}
?>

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
                <h1 style = "color: black;">Nigeria Bible Defenders Institute</h1>
                <p class="motto">Training To Defend</p>
            </div>
        </div>

    </div>
</header>
<script>
    // Set opening and closing dates
    const openDate = new Date("January 01, 2026 00:00:00").getTime();
    const closeDate = new Date("March 01, 2026 23:59:59").getTime();

    const countdownElement = document.getElementById("countdown");
    const form = document.getElementById("applicationForm");
    const closedMsg = document.getElementById("closedMsg");

    const timer = setInterval(function() {
    const now = new Date().getTime();

    if (now < openDate) {
        // Before opening date
        const distance = openDate - now;
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        countdownElement.innerHTML =
        "Applications open in: " + days + "d " + hours + "h " +
        minutes + "m " + seconds + "s ";

    } else if (now >= openDate && now <= closeDate) {
        // During application period
        clearInterval(timer);
        countdownElement.innerHTML = "✅ Applications are now OPEN!";
        form.classList.remove("hidden");
    } else {
        // After closing date
        clearInterval(timer);
        countdownElement.innerHTML = "";
        closedMsg.classList.remove("hidden");
    }
    }, 1000);
</script>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admission Application</title>

<style>

body{
    font-family: Arial, sans-serif;
    background:#f4f6f9;
    margin:0;
    padding:0;
}

.container{
    width:90%;
    max-width:1000px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

h2{
    border-bottom:2px solid #185adb;
    padding-bottom:5px;
    margin-top:40px;
}

.row{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
}

.form-group{
    margin-bottom:15px;
    flex:1;
}

label{
    display:block;
    margin-bottom:5px;
    font-weight:bold;
}

input, select{
    width:100%;
    padding:8px;
    border:1px solid #ccc;
    border-radius:5px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th, table td{
    border:1px solid #ccc;
    padding:8px;
}

button{
    background:#185adb;
    color:white;
    padding:12px 20px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-weight:bold;
}

button:hover{
    background:#0f3fa5;
}

@media(max-width:768px){
    .row{
        flex-direction:column;
    }
}

</style>
</head>
<body>
<div class="nav-links" id="navLinks">
    <a href="index.php">Home</a>
</div>
<div class="container">

<h1>Admission Application Form</h1>

<?php if($success): ?>
    <div style="color:green; margin-bottom:15px;">
        <?= $success; ?>
    </div>
<?php endif; ?>

<?php if($error): ?>
    <div style="color:red; margin-bottom:15px;">
        <?= $error; ?>
    </div>
<?php endif; ?>


<form method="POST" enctype="multipart/form-data">


<!-- PERSONAL INFO -->
<h2>Personal Information</h2>

<div class="row">
    <div class="form-group">
        <label>Surname</label>
        <input type="text" name="surname" required>
    </div>

    <div class="form-group">
        <label>First Name</label>
        <input type="text" name="firstname" required>
    </div>

    <div class="form-group">
        <label>Other Name</label>
        <input type="text" name="othername">
    </div>
</div>

<div class="row">
    <div class="form-group">
        <label>Date of Birth</label>
        <input type="date" name="dob" required>
    </div>

    <div class="form-group">
        <label>Gender</label>
        <select name="gender" required>
            <option value="">Select</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>
    </div>

    <div class="form-group">
        <label>Marital Status</label>
        <select name="marital_status">
            <option value="">Select</option>
            <option>Single</option>
            <option>Married</option>
            <option>Divorced</option>
        </select>
    </div>
</div>


<!-- CONTACT INFO -->
<h2>Contact Information</h2>

<div class="form-group">
    <label>Email</label>
    <input type="email" name="email" required>
</div>

<div class="form-group">
    <label>Phone Number</label>
    <input type="tel" name="phone" maxlength="11" required>
</div>

<div class="form-group">
    <label>Residential Address</label>
    <input type="text" name="address" required>
</div>

<div class="row">
    <div class="form-group">
        <label>State of Origin</label>
        <input type="text" name="state" required>
    </div>

    <div class="form-group">
        <label>Local Government Area</label>
        <input type="text" name="lga" required>
    </div>
</div>

<div class="form-group">
    <label>Nationality</label>
<select name="nationality" required>
  <option value="">--Select a country--</option>
  <option value="AF">Afghanistan</option>
  <option value="AL">Albania</option>
  <option value="DZ">Algeria</option>
  <option value="AS">American Samoa</option>
  <option value="AD">Andorra</option>
  <option value="AO">Angola</option>
  <option value="AI">Anguilla</option>
  <option value="AQ">Antarctica</option>
  <option value="AG">Antigua and Barbuda</option>
  <option value="AR">Argentina</option>
  <option value="AM">Armenia</option>
  <option value="AW">Aruba</option>
  <option value="AU">Australia</option>
  <option value="AT">Austria</option>
  <option value="AZ">Azerbaijan</option>
  <option value="BS">Bahamas</option>
  <option value="BH">Bahrain</option>
  <option value="BD">Bangladesh</option>
  <option value="BB">Barbados</option>
  <option value="BY">Belarus</option>
  <option value="BE">Belgium</option>
  <option value="BZ">Belize</option>
  <option value="BJ">Benin</option>
  <option value="BM">Bermuda</option>
  <option value="BT">Bhutan</option>
  <option value="BO">Bolivia</option>
  <option value="BA">Bosnia and Herzegovina</option>
  <option value="BW">Botswana</option>
  <option value="BR">Brazil</option>
  <option value="IO">British Indian Ocean Territory</option>
  <option value="BN">Brunei</option>
  <option value="BG">Bulgaria</option>
  <option value="BF">Burkina Faso</option>
  <option value="BI">Burundi</option>
  <option value="KH">Cambodia</option>
  <option value="CM">Cameroon</option>
  <option value="CA">Canada</option>
  <option value="CV">Cape Verde</option>
  <option value="KY">Cayman Islands</option>
  <option value="CF">Central African Republic</option>
  <option value="TD">Chad</option>
  <option value="CL">Chile</option>
  <option value="CN">China</option>
  <option value="CX">Christmas Island</option>
  <option value="CC">Cocos (Keeling) Islands</option>
  <option value="CO">Colombia</option>
  <option value="KM">Comoros</option>
  <option value="CG">Congo - Brazzaville</option>
  <option value="CD">Congo - Kinshasa</option>
  <option value="CK">Cook Islands</option>
  <option value="CR">Costa Rica</option>
  <option value="CI">Côte d’Ivoire</option>
  <option value="HR">Croatia</option>
  <option value="CU">Cuba</option>
  <option value="CY">Cyprus</option>
  <option value="CZ">Czech Republic</option>
  <option value="DK">Denmark</option>
  <option value="DJ">Djibouti</option>
  <option value="DM">Dominica</option>
  <option value="DO">Dominican Republic</option>
  <option value="EC">Ecuador</option>
  <option value="EG">Egypt</option>
  <option value="SV">El Salvador</option>
  <option value="GQ">Equatorial Guinea</option>
  <option value="ER">Eritrea</option>
  <option value="EE">Estonia</option>
  <option value="SZ">Eswatini</option>
  <option value="ET">Ethiopia</option>
  <option value="FJ">Fiji</option>
  <option value="FI">Finland</option>
  <option value="FR">France</option>
  <option value="GF">French Guiana</option>
  <option value="PF">French Polynesia</option>
  <option value="GA">Gabon</option>
  <option value="GM">Gambia</option>
  <option value="GE">Georgia</option>
  <option value="DE">Germany</option>
  <option value="GH">Ghana</option>
  <option value="GI">Gibraltar</option>
  <option value="GR">Greece</option>
  <option value="GL">Greenland</option>
  <option value="GD">Grenada</option>
  <option value="GP">Guadeloupe</option>
  <option value="GU">Guam</option>
  <option value="GT">Guatemala</option>
  <option value="GN">Guinea</option>
  <option value="GW">Guinea-Bissau</option>
  <option value="GY">Guyana</option>
  <option value="HT">Haiti</option>
  <option value="HN">Honduras</option>
  <option value="HK">Hong Kong SAR</option>
  <option value="HU">Hungary</option>
  <option value="IS">Iceland</option>
  <option value="IN">India</option>
  <option value="ID">Indonesia</option>
  <option value="IR">Iran</option>
  <option value="IQ">Iraq</option>
  <option value="IE">Ireland</option>
  <option value="IL">Israel</option>
  <option value="IT">Italy</option>
  <option value="JM">Jamaica</option>
  <option value="JP">Japan</option>
  <option value="JO">Jordan</option>
  <option value="KZ">Kazakhstan</option>
  <option value="KE">Kenya</option>
  <option value="KI">Kiribati</option>
  <option value="KW">Kuwait</option>
  <option value="KG">Kyrgyzstan</option>
  <option value="LA">Laos</option>
  <option value="LV">Latvia</option>
  <option value="LB">Lebanon</option>
  <option value="LS">Lesotho</option>
  <option value="LR">Liberia</option>
  <option value="LY">Libya</option>
  <option value="LI">Liechtenstein</option>
  <option value="LT">Lithuania</option>
  <option value="LU">Luxembourg</option>
  <option value="MO">Macao SAR</option>
  <option value="MG">Madagascar</option>
  <option value="MW">Malawi</option>
  <option value="MY">Malaysia</option>
  <option value="MV">Maldives</option>
  <option value="ML">Mali</option>
  <option value="MT">Malta</option>
  <option value="MH">Marshall Islands</option>
  <option value="MQ">Martinique</option>
  <option value="MR">Mauritania</option>
  <option value="MU">Mauritius</option>
  <option value="YT">Mayotte</option>
  <option value="MX">Mexico</option>
  <option value="FM">Micronesia</option>
  <option value="MD">Moldova</option>
  <option value="MC">Monaco</option>
  <option value="MN">Mongolia</option>
  <option value="ME">Montenegro</option>
  <option value="MS">Montserrat</option>
  <option value="MA">Morocco</option>
  <option value="MZ">Mozambique</option>
  <option value="MM">Myanmar (Burma)</option>
  <option value="NA">Namibia</option>
  <option value="NR">Nauru</option>
  <option value="NP">Nepal</option>
  <option value="NL">Netherlands</option>
  <option value="NC">New Caledonia</option>
  <option value="NZ">New Zealand</option>
  <option value="NI">Nicaragua</option>
  <option value="NE">Niger</option>
  <option value="NG">Nigeria</option>
  <option value="NU">Niue</option>
  <option value="KP">North Korea</option>
  <option value="MK">North Macedonia</option>
  <option value="MP">Northern Mariana Islands</option>
  <option value="NO">Norway</option>
  <option value="OM">Oman</option>
  <option value="PK">Pakistan</option>
  <option value="PW">Palau</option>
  <option value="PS">Palestinian Territories</option>
  <option value="PA">Panama</option>
  <option value="PG">Papua New Guinea</option>
  <option value="PY">Paraguay</option>
  <option value="PE">Peru</option>
  <option value="PH">Philippines</option>
  <option value="PL">Poland</option>
  <option value="PT">Portugal</option>
  <option value="PR">Puerto Rico</option>
  <option value="QA">Qatar</option>
  <option value="RE">Réunion</option>
  <option value="RO">Romania</option>
  <option value="RU">Russia</option>
  <option value="RW">Rwanda</option>
  <option value="WS">Samoa</option>
  <option value="SM">San Marino</option>
  <option value="ST">São Tomé and Príncipe</option>
  <option value="SA">Saudi Arabia</option>
  <option value="SN">Senegal</option>
  <option value="RS">Serbia</option>
  <option value="SC">Seychelles</option>
  <option value="SL">Sierra Leone</option>
  <option value="SG">Singapore</option>
  <option value="SK">Slovakia</option>
  <option value="SI">Slovenia</option>
  <option value="SB">Solomon Islands</option>
  <option value="SO">Somalia</option>
  <option value="ZA">South Africa</option>
  <option value="KR">South Korea</option>
  <option value="SS">South Sudan</option>
  <option value="ES">Spain</option>
  <option value="LK">Sri Lanka</option>
  <option value="SD">Sudan</option>
  <option value="SR">Suriname</option>
  <option value="SE">Sweden</option>
  <option value="CH">Switzerland</option>
  <option value="SY">Syria</option>
  <option value="TW">Taiwan</option>
  <option value="TJ">Tajikistan</option>
  <option value="TZ">Tanzania</option>
  <option value="TH">Thailand</option>
  <option value="TL">Timor-Leste</option>
  <option value="TG">Togo</option>
  <option value="TO">Tonga</option>
  <option value="TT">Trinidad and Tobago</option>
  <option value="TN">Tunisia</option>
  <option value="TR">Turkey</option>
  <option value="TM">Turkmenistan</option>
  <option value="TC">Turks and Caicos Islands</option>
  <option value="TV">Tuvalu</option>
  <option value="UG">Uganda</option>
  <option value="UA">Ukraine</option>
  <option value="AE">United Arab Emirates</option>
  <option value="GB">United Kingdom</option>
  <option value="US">United States</option>
  <option value="UY">Uruguay</option>
  <option value="UZ">Uzbekistan</option>
  <option value="VU">Vanuatu</option>
  <option value="VA">Vatican City</option>
  <option value="VE">Venezuela</option>
  <option value="VN">Vietnam</option>
  <option value="VI">Virgin Islands (U.S.)</option>
  <option value="EH">Western Sahara</option>
  <option value="YE">Yemen</option>
  <option value="ZM">Zambia</option>
  <option value="ZW">Zimbabwe</option>
</select>
</div>


<!-- ADDITIONAL INFO -->
<h2>Additional Information</h2>

<div class="form-group">
    <label>City</label>
    <input type="text" name="city" required>
</div>

<div class="form-group">
    <label>Religious Affiliation</label>
    <input type="text" name="religion">
</div>

<div class="form-group">
    <label>Name of Sponsor (Optional)</label>
    <input type="text" name="sponsor">
</div>

<div class="form-group">
    <label>Occupation</label>
    <select name="occupation">
        <option value="">Select</option>
        <option>Self-employed</option>
        <option>Student</option>
        <option>Unemployed</option>
        <option>Civil Servant</option>
    </select>
</div>

<div class="form-group">
    <label>
        <input type="checkbox" name="leadership" value="Yes">
        Do you have leadership experience?
    </label>
</div>


<!-- ACADEMIC BACKGROUND -->
<h2>Academic Background</h2>

<table>
<tr>
    <th>School</th>
    <th>Certificate</th>
    <th>Year</th>
</tr>

<tr>
    <td><input type="text" name="school1"></td>
    <td><input type="text" name="certificate1"></td>
    <td><input type="text" name="year1"></td>
</tr>

<tr>
    <td><input type="text" name="school2"></td>
    <td><input type="text" name="certificate2"></td>
    <td><input type="text" name="year2"></td>
</tr>

<tr>
    <td><input type="text" name="school3"></td>
    <td><input type="text" name="certificate3"></td>
    <td><input type="text" name="year3"></td>
</tr>
</table>


<!-- UPLOADS -->
<h2>Uploads</h2>

<div class="form-group">
    <label>Upload Passport</label>
    <input type="file" name="passport" accept="image/*" required>
</div>

<div class="form-group">
    <label>Upload Highest Academic Transcript</label>
    <input type="file" name="transcript" accept=".pdf,.jpg,.png" required>
</div>



<!-- DECLARATION -->
<h2>Declaration</h2>

<div class="form-group2" style="display:flex;">
    <label id ="2">
        <input type="checkbox" name="declaration" required>I declare that the information provided is correct.
    </label>
</div>

<div class="form-group">
    <button type="submit">Submit Application</button>
</div>

</form>

</div>

</body>
</html>

<footer>
    <div class="">
        <p>&copy; <?= date('Y'); ?> Nigeria Bible Defenders Institute (NBDI)</p>
    </div>
</footer>