<?php
global $conn;
require_once '../../dbconn.php';
$conn = connectToDatabase(3307);


$student_id = $_GET['id'] ?? '';

if (!$student_id) {
    die("Student ID not provided.");
}

$stmt = $conn->prepare("
    SELECT 
        s.student_id, s.first_name, s.last_name, s.address, s.contact_number, s.email,
        s.department, s.program, s.year_level,
        l.lease_id, l.lease_startDate, l.lease_endDate,
        b.bed_id, b.room_id
    FROM students s
    LEFT JOIN lease l ON s.student_id = l.student_id
    LEFT JOIN bed b ON s.student_id = b.student_id
    WHERE s.student_id = :student_id
");

$stmt->execute([':student_id' => $student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    return null;
}
$total_paid = 0.00;
$balance = 0.00;
$payments = [];
$start = null;
$end = null;

$lease_id = $student['lease_id'] ?? null;

if ($lease_id) {
    // Get total paid
    $stmt = $conn->prepare("SELECT SUM(payment_amount) FROM payment WHERE lease_id = ?");
    $stmt->execute([$lease_id]);
    $total_paid = $stmt->fetchColumn() ?? 0.00;

    // Set fixed rent
    $rent_amount = 700.00;

    // Calculate months between start and end
    $start = new DateTime($student['lease_startDate']);
    $end = new DateTime($student['lease_endDate']);
    $interval = $start->diff($end);
    $months = ($interval->y * 12) + $interval->m + 1;

    $expected_total = $months * $rent_amount;
    $balance = $expected_total - $total_paid;

    // Get all payments (updated to include payment_id)
    $stmt = $conn->prepare("SELECT payment_id, payment_date, payment_amount, payment_method FROM payment WHERE lease_id = ? ORDER BY payment_date DESC");
    $stmt->execute([$lease_id]);
    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Attach calculated info to student
    $student['total_paid'] = $total_paid;
    $student['balance'] = $balance;
    $student['payments'] = $payments;
}

// Return enriched student array
$student['total_paid'] = $total_paid;
$student['balance'] = $balance;
$student['payments'] = $payments;
$student['lease_start'] = $start;
$student['lease_end'] = $end;
return $student;
?>