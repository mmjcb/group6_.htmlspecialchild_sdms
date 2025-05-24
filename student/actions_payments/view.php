<?php

// Make sure $studentId is set — you can pass it from session or GET/POST
if (!isset($studentId)) {
    // Example fallback: get from session
    session_start();
    $studentId = $_SESSION['student_id'] ?? null;
    if (!$studentId) {
        die("Student ID not found.");
    }
}

// Get student full name
$stmt = $conn->prepare("SELECT first_name, last_name FROM students WHERE student_id = :student_id");
$stmt->bindParam(':student_id', $studentId);
$stmt->execute();
$student = $stmt->fetch(PDO::FETCH_ASSOC);

$studentName = $student ? $student['first_name'] . ' ' . $student['last_name'] : 'Student';

$stmt = $conn->prepare("
    SELECT bed_id, room_id 
    FROM bed 
    WHERE student_id = :student_id 
    LIMIT 1
");
$stmt->bindParam(':student_id', $studentId);
$stmt->execute();
$bedInfo = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$bedInfo) {
    die("No bed assignment found for this student.");
}

$bed_id = $bedInfo['bed_id'];       // This *is* the bed number
$room_id = $bedInfo['room_id'];     // This *is* the room number

$bedNumber = $bed_id;
$roomNumber = $room_id;

// Get lease details (lease_id, startDate, endDate)
$stmt = $conn->prepare("SELECT lease_id, lease_startDate, lease_endDate FROM lease WHERE student_id = :student_id LIMIT 1");
$stmt->bindParam(':student_id', $studentId);
$stmt->execute();
$lease = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$lease) {
    die("No lease found for this student.");
}

$leaseId = $lease['lease_id'];
$start = new DateTime($lease['lease_startDate']);
$end = new DateTime($lease['lease_endDate']);

// Payment history
$stmt = $conn->prepare("SELECT payment_id, payment_date, payment_amount, payment_method FROM payment WHERE lease_id = :lease_id ORDER BY payment_date DESC");
$stmt->bindParam(':lease_id', $leaseId);
$stmt->execute();
$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Totals
$stmt = $conn->prepare("SELECT SUM(payment_amount) AS total_paid, MAX(payment_date) AS last_payment_date FROM payment WHERE lease_id = :lease_id");
$stmt->bindParam(':lease_id', $leaseId);
$stmt->execute();
$result = $stmt->fetch(PDO::FETCH_ASSOC);

$total_paid = $result['total_paid'] ?? 0;
$last_payment_date = $result['last_payment_date'] ?? date('Y-m-d');

// Rent calculations
$monthly_rent = 700;
$interval = $start->diff($end);
$months = $interval->y * 12 + $interval->m + 1;
$total_rent_due = $months * $monthly_rent;
$balance = $total_rent_due - $total_paid;

// Pending months calculation
$pendingCount = 0;
$current = clone $start;
$remaining = $total_paid;

while ($current <= $end) {
    if ($remaining >= $monthly_rent) {
        $remaining -= $monthly_rent;
    } else {
        $pendingCount++;
    }
    $current->modify('+1 month');
}

// You can now use $studentName, $bed_id, $room_id, $leaseId, $total_paid, $balance, $pendingCount, etc.
?>
