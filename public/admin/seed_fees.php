<?php
require_once '../../core/init.php';

// Define the semester and session
$semester = 'First';       // e.g., First, Second
$session  = '2025/2026';   // e.g., 2025/2026

// Define fee amounts
$fees = [
    'School Fees' => 50000,
    'Exam Fees'   => 10000
];

// Get all students
$stmt = $db->query("SELECT id FROM students");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($students as $student) {
    $student_id = $student['id'];

    foreach ($fees as $fee_type => $amount) {
        // Check if this fee already exists for the student in this semester/session
        $check = $db->prepare("SELECT COUNT(*) FROM payments WHERE student_id=? AND fee_type=? AND semester=? AND session=?");
        $check->execute([$student_id, $fee_type, $semester, $session]);
        $exists = $check->fetchColumn();

        if (!$exists) {
            // Insert pending fee
            $insert = $db->prepare("INSERT INTO payments (student_id, fee_type, amount, semester, session, status) VALUES (?, ?, ?, ?, ?, 'Pending')");
            $insert->execute([$student_id, $fee_type, $amount, $semester, $session]);
        }
    }
}

echo "Pending fees seeded successfully for semester $semester, session $session.";
?>