<?php
global $conn;
include_once '../../dbconn.php';

$student_id = $_GET['id'] ?? '';

if (!$student_id) {
    die("Student ID not provided.");
}

$stmt = $conn->prepare("
    SELECT 
        s.student_id, s.first_name, s.last_name, s.address, s.contact_number, s.email,
        s.department, s.program, s.year_level,
        l.lease_id, l.lease_startDate, l.lease_endDate, l.rent_amount, l.payment_schedule,
        b.bed_id, b.room_id
    FROM students s
    LEFT JOIN lease l ON s.student_id = l.student_id
    LEFT JOIN bed b ON s.student_id = b.student_id
    WHERE s.student_id = :student_id
");

$stmt->execute([':student_id' => $student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// Return the $student array to the including script
return $student;
