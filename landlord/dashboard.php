<?php
global $conn;
require_once '../landlord_session.php';
require_once '../dbconn.php';

$conn = connectToDatabase(3307);

// Count active students
$countStmt = $conn->query("SELECT COUNT(*) as total FROM students WHERE status = 'active'");
$studentCount = $countStmt->fetch()['total'];

$sql = "SELECT room_id, room_numOfBeds, room_occupiedBeds FROM room";
$stmt = $conn->prepare($sql);
$stmt->execute();

$rooms = [];
$rows = $stmt->fetchAll();

$totalAvailableRooms = 0;
$totalAvailableBeds = 0;

if ($rows) {
    foreach ($rows as $row) {
        $vacantBeds = $row['room_numOfBeds'] - $row['room_occupiedBeds'];
        $row['room_vacantBeds'] = $vacantBeds;
        $row['name'] = (string)$row['room_id'];
        $rooms[] = $row;

        // Count available room if it has at least one vacant bed
        if ($vacantBeds > 0) {
            $totalAvailableRooms++;
            $totalAvailableBeds += $vacantBeds;
        }
    }
}

$notifStmt = $conn->query("
    SELECT s.student_id, CONCAT(s.first_name, ' ', s.last_name) AS student_name, 
           p.payment_amount, p.payment_date
    FROM payment p
    JOIN lease l ON l.lease_id = p.lease_id
    JOIN students s ON s.student_id = l.student_id
    WHERE p.payment_method = 'online'
    ORDER BY p.payment_date DESC
    LIMIT 5
");
$notifications = $notifStmt->fetchAll();



// Get total payment made
$totalPaymentStmt = $conn->query("SELECT SUM(payment_amount) AS total_payment FROM payment");
$totalPayment = $totalPaymentStmt->fetch()['total_payment'];
$totalPaymentFormatted = number_format($totalPayment, 2);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>CTRL+Room</title>
    <link rel="stylesheet" href="css/dashboard.css" />
    <link rel="icon" type="image/x-icon" href="/images/favicon.png" />
</head>
<body>

<div class="layout">
    <div class="sidebar">
        <img src="/images/ctrlroom l.png" alt="logo" class="logo" />
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="student_inventory.php">Students</a></li>
            <li><a href="room_inventory.php">Room</a></li>
            <li><a href="payments.php">Payments</a></li>
            <li><a href="settings.php">Settings</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">

        <div class="div2">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTxz7qJ9pU6Xj2EJKaRDVz-9Bd0xh2LnMklGw&s" alt="landlord profile">
            <h2>Landlord Dashboard</h2>
            <button id="burger-btn" class="burger-btn">&#9776;</button>
        </div>
        <!-- Sidebar Overlay -->
        <div id="sidebar-overlay" class="sidebar-overlay"></div>

        <div class="div3">
            <div class="card-header">
                <h4>Number of Student Boarders</h4>
            </div>
            <div class="card-body">
                <h1><?= $studentCount ?> Students</h1>
            </div>
            <div class="card-footer">
                <a href="student_inventory.php">View List</a>
            </div>
        </div>

        <div class="div4">
            <div class="card-header">
                <h4>Available Rooms and Beds</h4>
            </div>
            <div class="card-body">
                <h1><?= $totalAvailableRooms ?> Rooms</h1>
            </div>
            <div class="card-body">
                <h1><?= $totalAvailableBeds ?> Beds</h1>
            </div>
            <div class="card-footer">
                <a href="room_inventory.php">View List</a>
            </div>
        </div>


        <div class="div5">
            <div class="card-header">
                <h4>Payments</h4>
            </div>
            <div class="card-body">
                <h1>Php <?= $totalPaymentFormatted ?></h1>
            </div>
            <div class="card-footer">
                <a href="payments.php">View List</a>
            </div>
        </div>

        <div class="div6">
            <h4>Notifications</h4>

            <?php foreach ($notifications as $notif): ?>
                <div class="notification-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTxz7qJ9pU6Xj2EJKaRDVz-9Bd0xh2LnMklGw&s" alt="landlord profile" />
                    <div class="notification-text">
                        <h5><?= htmlspecialchars($notif['student_id']) ?> - <?= htmlspecialchars($notif['student_name']) ?></h5>
                        <p><?= htmlspecialchars($notif['student_name']) ?> has paid
                            <strong>Php <?= number_format($notif['payment_amount'], 2) ?></strong>
                            on <?= date('F j, Y \a\t g:i A', strtotime($notif['payment_date'])) ?>.</p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    </div>
</div>

<script src="js/dashboard.js"></script>
</body>
</html>
