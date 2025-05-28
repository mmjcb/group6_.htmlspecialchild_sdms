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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
            <li><a href="#" onclick="openLogoutModal()">Logout</a></li>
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
            
            <div class="notification-container">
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
</div>
<!-- Logout Modal -->
<div id="logout-modal-overlay" class="logout-modal-overlay">
  <div class="logout-modal-content">
    <i class="fa-solid fa-right-from-bracket logout-modal-icon"></i>
    <h2>Log Out Confirmation</h2>
    <p>Are you sure you want to end your session?</p>
    <form action="logout.php" method="POST" class="logout-modal-actions">
      <button type="submit" class="logout-btn-danger">Log Out</button>
      <button type="button" onclick="closeLogoutModal()" class="logout-btn-cancel">Cancel</button>
    </form>
  </div>
</div>

<!-- Modal Styles -->
<style>
.logout-modal-overlay {
  display: none;
  position: fixed;
  top: 0; left: 0;
  width: 100vw; height: 100vh;
  background: rgba(0, 0, 0, 0.5);
  backdrop-filter: blur(2px);
  z-index: 9999;
}

.logout-modal-content {
  position: absolute;
  top: 50%; left: 50%;
  transform: translate(-50%, -50%);
  background: #ffffff;
  padding: 2rem 2.5rem;
  border-radius: 10px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
  width: 90%;
  max-width: 350px;
  text-align: center;
  font-family: Poppins, sans-serif;
}

.logout-modal-content h2 {
  margin-top: 1rem;
  font-size: 1.5rem;
  color: black;
}

.logout-modal-content p {
  color: black;
  margin: 0.5rem 0 1.5rem;
}

.logout-modal-icon {
  font-size: 5rem;
  color: rgb(0, 0, 0);
}

.logout-modal-actions {
  display: flex;
  justify-content: center;
  gap: 1rem;
}

.logout-btn-danger {
  padding: 0.6rem 1.2rem;
  border: none;
  border-radius: 4px;
  font-size: 1rem;
  cursor: pointer;
  transition: background 0.2s ease;
  background: rgb(0, 0, 0);
  color: white;
}

.logout-btn-cancel {
  padding: 0.6rem 1.2rem;
  border-radius: 4px;
  font-size: 1rem;
  cursor: pointer;
  transition: background 0.2s ease;
  background: rgb(255, 255, 255);
  color: black;
  border: 1px solid #000000;
}
</style>

<!-- Script to Open/Close Modal -->
<script>
function openLogoutModal() {
  document.getElementById('logout-modal-overlay').style.display = 'block';
}
function closeLogoutModal() {
  document.getElementById('logout-modal-overlay').style.display = 'none';
}
</script>



<script src="js/dashboard.js"></script>
</body>
</html>
