<?php 
$rooms = [
    ['name' => 'Room 1', 'beds_available' => 2],
    ['name' => 'Room 2', 'beds_available' => 0],
    ['name' => 'Room 3', 'beds_available' => 1],
    ['name' => 'Room 4', 'beds_available' => 0],
    ['name' => 'Room 5', 'beds_available' => 3],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CTRL+Room – Room Inventory</title>
    <link rel="stylesheet" href="css/room.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="layout">
        <div class="sidebar">
            <img src="/images/ctrlroom l.png" alt="logo" class="logo">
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
            </div>

            <div class="header-bar">
                <div class="search-bar">
                    <input type="text" id="searchInput" placeholder="Search room...">
                    <select id="filterSelect">
                        <option value="all">All Rooms</option>
                        <option value="available">Available Rooms</option>
                        <option value="occupied">Occupied Rooms</option>
                    </select>
                </div>
                <a href="actions_student/add.php" class="add-btn">
                    <i class="fa-solid fa-door-open"></i> Add Room
                </a>
            </div>

            <div class="room-cards">
                <?php foreach ($rooms as $room): ?>
                    <div class="room-card" 
                         data-name="<?= strtolower($room['name']) ?>" 
                         data-available="<?= $room['beds_available'] > 0 ? 'yes' : 'no' ?>">
                        <h4><?= $room['name'] ?></h4>
                        <p>Beds Available: <?= $room['beds_available'] ?></p>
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
    </script>
</body>
</html>
