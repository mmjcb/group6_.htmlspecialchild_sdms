<?php
$student = include '../actions_student/view.php';

if (!$student) {
    echo "<p>Student not found.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Student</title>
</head>
<body>
<h2>Personal Information</h2>
<p><strong>Student ID:</strong> <?= htmlspecialchars($student['student_id']) ?></p>
<p><strong>Name:</strong> <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></p>

<h2>Address</h2>
<p><strong>Address:</strong> <?= htmlspecialchars($student['address']) ?></p>

<h2>Contact Information</h2>
<p><strong>Contact Number:</strong> <?= htmlspecialchars($student['contact_number']) ?></p>
<p><strong>Email Address:</strong> <?= htmlspecialchars($student['email']) ?></p>

<h2>Educational Details</h2>
<p><strong>Department:</strong> <?= htmlspecialchars($student['department']) ?></p>
<p><strong>Program:</strong> <?= htmlspecialchars($student['program']) ?></p>
<p><strong>Year Level:</strong> <?= htmlspecialchars($student['year_level']) ?></p>

<h2>Lease Agreement</h2>
<p><strong>Lease ID:</strong> <?= htmlspecialchars($student['lease_id']) ?></p>
<p><strong>Start Date:</strong> <?= htmlspecialchars($student['lease_startDate']) ?></p>
<p><strong>End Date:</strong> <?= htmlspecialchars($student['lease_endDate']) ?></p>
<p><strong>Rent Amount:</strong> <?= htmlspecialchars($student['rent_amount']) ?></p>
<p><strong>Payment Schedule:</strong> <?= htmlspecialchars($student['payment_schedule']) ?></p>

<h2>Room Assignment</h2>
<p><strong>Room Number:</strong> <?= htmlspecialchars($student['room_id']) ?></p>

<h2>Bed Assignment</h2>
<p><strong>Bed Number:</strong> <?= htmlspecialchars($student['bed_id']) ?></p>
</body>
</html>
