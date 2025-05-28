<?php
require_once '../student_session.php';
require_once '../dbconn.php';
$conn = connectToDatabase(3307);;

// Get student details
$stmt = $conn->prepare("SELECT * FROM students WHERE student_id = :studentId");
$stmt->bindParam(':studentId', $studentId, PDO::PARAM_STR);
$stmt->execute();
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    echo "<p>Student not found.</p>";
    exit();
}

// Bed & Room
$stmt = $conn->prepare("SELECT bed_id, room_id FROM bed WHERE student_id = :studentId LIMIT 1");
$stmt->bindParam(':studentId', $studentId);
$stmt->execute();
$bedInfo = $stmt->fetch(PDO::FETCH_ASSOC);

$bed_id = $bedInfo['bed_id'] ?? 'N/A';
$room_id = $bedInfo['room_id'] ?? 'N/A';

// Lease Info
$stmt = $conn->prepare("SELECT lease_id, lease_startDate, lease_endDate FROM lease WHERE student_id = :studentId LIMIT 1");
$stmt->bindParam(':studentId', $studentId);
$stmt->execute();
$lease = $stmt->fetch(PDO::FETCH_ASSOC);

$leaseId = $lease['lease_id'] ?? 'N/A';
$start = isset($lease['lease_startDate']) ? new DateTime($lease['lease_startDate']) : null;
$end = isset($lease['lease_endDate']) ? new DateTime($lease['lease_endDate']) : null;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CTRL+Room - Student Dashboard</title>
    <link rel="stylesheet" href="css/view.css" />
    <link rel="icon" type="image/x-icon" href="/images/favicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
<div class="layout">
    <div class="sidebar">
        <img src="/images/ctrlroom l.png" alt="logo" class="logo">
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="payments.php">Payments</a></li>
            <li><a href="settings.php">Settings</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="div2">
            <h2><?= htmlspecialchars($student['first_name']) ?>'s Information</h2>
            <button id="burger-btn" class="burger-btn">&#9776;</button>
        </div>

        <div id="overlay" class="overlay"></div>

        <div class="content">
            <div class="card">
                <h3>Personal Details</h3>
                <p>Student ID</p>
                <h2><?= htmlspecialchars($student['student_id']) ?></h2>

                <p>Student Name</p>
                <h2><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></h2>

                <p>Address</p>
                <h2><?= htmlspecialchars($student['address']) ?></h2>

                <p>Contact Number</p>
                <h2><?= htmlspecialchars($student['contact_number']) ?></h2>

                <p>Email Address</p>
                <h2><?= htmlspecialchars($student['email']) ?></h2>

                <h3>Educational Details</h3>
                <p>Department</p>
                <h2><?= htmlspecialchars($student['department']) ?></h2>

                <p>Program</p>
                <h2><?= htmlspecialchars($student['program']) ?></h2>

                <p>Year Level</p>
                <h2><?= htmlspecialchars($student['year_level']) ?></h2>
            </div>

            <div class="card-row">
                <div class="card">
                    <h3>Lease Agreement</h3>
                    <p>Lease ID</p>
                    <h2><?= htmlspecialchars($leaseId) ?></h2>

                    <p>Start Date</p>
                    <h2><?= $start ? $start->format('M d, Y') : 'N/A' ?></h2>

                    <p>End Date</p>
                    <h2><?= $end ? $end->format('M d, Y') : 'N/A' ?></h2>
                </div>

                <div class="card">
                    <h3>Room & Bed</h3>
                    <p>Room Number</p>
                    <h2><?= htmlspecialchars($room_id) ?></h2>

                    <p>Bed Number</p>
                    <h2><?= htmlspecialchars($bed_id) ?></h2>
                </div>
            </div>

            <button class="back-button" onclick="history.back()">← Back to Dashboard</button>

        </div>
    </div>
</div>

<script>
    const burger = document.querySelector('.burger-btn');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.querySelector('.overlay');

    burger.addEventListener('click', () => {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('active');
    });

    overlay.addEventListener('click', () => {
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
    });
</script>
</body>
</html>
