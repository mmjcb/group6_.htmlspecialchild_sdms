<?php
// room_inventory.php

// Define rooms: each has 8 beds total
$rooms = [
    ['room_id' => 101, 'room_occupiedBeds' => 3],
    ['room_id' => 102, 'room_occupiedBeds' => 8],
    ['room_id' => 103, 'room_occupiedBeds' => 5],
    ['room_id' => 104, 'room_occupiedBeds' => 6],
    ['room_id' => 105, 'room_occupiedBeds' => 0],
];

// Set total beds, calculate vacant beds, and set name as room_id string only
foreach ($rooms as &$room) {
    $room['room_numOfBeds'] = 8;
    $room['room_vacantBeds'] = 8 - $room['room_occupiedBeds'];
    $room['name'] = (string)$room['room_id'];  // just the room ID as string
}
unset($room); // break reference
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>CTRL+Room</title>
    <link rel="stylesheet" href="css/room.css" />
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
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTxz7qJ9pU6Xj2EJKaRDVz-9Bd0xh2LnMklGw&s" alt="landlord profile">
                <h2>Manage Rooms</h2>
                <button id="burger-btn" class="burger-btn" aria-label="Toggle sidebar">&#9776;</button>
            </div>

        <div class="overlay"></div>


        <div class="header-bar">
            <div class="search-bar">
                <input type="text" id="searchInput" placeholder="Search room..." />
                <select id="filterSelect">
                    <option value="all">All Rooms</option>
                    <option value="available">Available Rooms</option>
                    <option value="occupied">Occupied Rooms</option>
                </select>
            </div>
            <a href="views_room/add.php" class="add-btn">
                <i class="fa-solid fa-door-open"></i> Add Room
            </a>
        </div>


            <div class="room-cards">
                <?php foreach ($rooms as $room): ?>
                    <div class="room-card" 
                         data-name="<?= strtolower(htmlspecialchars($room['name'])) ?>" 
                         data-available="<?= $room['room_vacantBeds'] > 0 ? 'yes' : 'no' ?>">
                        <h2>Room <?= htmlspecialchars($room['name']) ?></h2>
                        <p>Total Beds: <?= $room['room_numOfBeds'] ?></p>
                        <p>Occupied Beds: <?= $room['room_occupiedBeds'] ?></p>
                        <p>Vacant Beds: <?= $room['room_vacantBeds'] ?></p>

                        <div class="actions">
                            <a href="view.php?id=<?= $room['room_id'] ?>" class="actionsbuttons" title="View"><i class="fa fa-eye"></i></a>
                            <a href="edit.php?id=<?= $room['room_id'] ?>" class="actionsbuttons" title="Edit"><i class="fa fa-pen"></i></a>
                            <a href="delete.php?id=<?= $room['room_id'] ?>" class="actionsbuttons" title="Delete" onclick="return confirm('Are you sure you want to delete this room?');"><i class="fa fa-trash"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('searchInput');
        const filterSelect = document.getElementById('filterSelect');
        const roomCards = document.querySelectorAll('.room-card');

        function filterRooms() {
            const query = searchInput.value.toLowerCase();
            const filter = filterSelect.value;

            roomCards.forEach(card => {
                const name = card.dataset.name;
                const available = card.dataset.available;

                const matchesSearch = name.includes(query);
                const matchesFilter =
                    filter === 'all' ||
                    (filter === 'available' && available === 'yes') ||
                    (filter === 'occupied' && available === 'no');

                card.style.display = matchesSearch && matchesFilter ? 'flex' : 'none';
            });
        }

        searchInput.addEventListener('input', filterRooms);
        filterSelect.addEventListener('change', filterRooms);


        const burgerBtn = document.getElementById('burger-btn');
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.querySelector('.overlay');  // fixed selector here

        burgerBtn.addEventListener('click', () => {
            sidebar.classList.add('active');
            overlay.classList.add('active');
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        });



    </script>
</body>
</html>
