<?php
//global $conn;
include '../dbconn.php';
$conn = connectToDatabase(3307);
require_once '../landlord_session.php';

$sql = "SELECT room_id, room_numOfBeds, room_occupiedBeds FROM room";
$stmt = $conn->prepare($sql);
$stmt->execute();

$rooms = [];
$rows = $stmt->fetchAll();

if ($rows) {
    foreach ($rows as $row) {
        $row['room_vacantBeds'] = $row['room_numOfBeds'] - $row['room_occupiedBeds'];
        $row['name'] = (string)$row['room_id'];  // use room_id as name for search
        $rooms[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>CTRL+Room</title>
    <link rel="stylesheet" href="css/room.css"/>
    <script src="js/room_inventory.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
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
            <h2>Manage Rooms</h2>
            <button id="burger-btn" class="burger-btn" aria-label="Toggle sidebar">&#9776;</button>
        </div>

        <div class="overlay"></div>

        <div class="header-bar">
            <div class="search-bar">
                <input
                    type="text"
                    id="searchInput"
                    placeholder="Search by Room ID..."
                    aria-label="Search room by ID"
                />
                <select id="filterSelect" aria-label="Filter rooms">
                    <option value="all">All Rooms</option>
                    <option value="available">Rooms with Vacancies</option>
                    <option value="occupied">Rooms with Occupied Beds</option>
                </select>
            </div>
        </div>

        <div class="room-cards">
            <?php foreach ($rooms as $room): ?>
                <div class="room-card"
                     data-name="<?= strtolower(htmlspecialchars($room['name'])) ?>"
                     data-available="<?= $room['room_vacantBeds'] > 0 ? 'yes' : 'no' ?>"
                     data-occupied="<?= $room['room_occupiedBeds'] > 0 ? 'yes' : 'no' ?>">
                    <h2>ROOM <?= htmlspecialchars($room['name']) ?>
                        <button class="actionsbuttons view-btn"
                                data-room-id="<?= htmlspecialchars($room['room_id']) ?>"
                                title="View Beds"
                                style="margin-left: 10px;">
                            <i class="fa fa-eye"></i>
                        </button>
                    </h2>
                    <div class="room-info">
                        <p>Total Beds: <strong><?= htmlspecialchars($room['room_numOfBeds']) ?></strong></p>
                        <p>Occupied Beds: <strong><?= htmlspecialchars($room['room_occupiedBeds']) ?></strong></p>
                        <p>Vacant Beds: <strong><?= htmlspecialchars($room['room_vacantBeds']) ?></strong></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<div id="bedModal" class="modal">
    <div class="modal-content">
        <span class="close-btn">&times;</span>
        <div id="modal-body"></div>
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

</body>
</html>
