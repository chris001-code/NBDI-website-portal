<?php
// CORE/auth/login.php

require_once __DIR__ . '/../init.php';       // starts session, connects to DB

// Check if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "Email and password are required.";
    } else {
        // Fetch official from DB
        $stmt = $conn->prepare("SELECT id, full_name, email, password, role_id FROM officials WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $official = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $official['password'])) {
                // Set session
                $_SESSION['official_id'] = $official['id'];
                $_SESSION['role_id']     = $official['role_id'];
                $_SESSION['logged_in']   = true;
                $_SESSION['full_name']   = $official['full_name'];

                // Redirect to admin dashboard
                header("Location: ../../public/admin/dashboard.php");
                exit();
            } else {
                $error = "Invalid credentials.";
            }
        } else {
            $error = "No account found with this email.";
        }
    }
}
?>