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
            <li><a href="logout.php">Logout</a></li>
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
</body>
</html>
