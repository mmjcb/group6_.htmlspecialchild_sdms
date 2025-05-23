<?php
include '../dbconn.php';

// Handle sort options
$validSorts = ['name_asc', 'name_desc', 'room_asc', 'room_desc', 'lease_asc', 'lease_desc'];
$sort = in_array($_GET['sort'] ?? '', $validSorts) ? $_GET['sort'] : 'name_asc';

$orderBy = match ($sort) {
    'name_asc' => 's.first_name ASC, s.last_name ASC',
    'name_desc' => 's.first_name DESC, s.last_name DESC',
    'room_asc' => 'b.room_id ASC',
    'room_desc' => 'b.room_id DESC',
    'lease_asc' => 'l.lease_id ASC',
    'lease_desc' => 'l.lease_id DESC',
    default => 's.first_name ASC, s.last_name ASC'
};

$stmt = $conn->prepare("
    SELECT 
        s.student_id, 
        s.first_name, 
        s.last_name, 
        b.room_id,
        l.lease_id
    FROM students s
    LEFT JOIN bed b ON b.student_id = s.student_id
    LEFT JOIN lease l ON s.student_id = l.student_id
    WHERE s.status = 'active'
    ORDER BY $orderBy
");
$stmt->execute();
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>CTRL+Room</title>
    <link rel="stylesheet" href="css/student_inventory.css" />
    <link rel="icon" type="image/x-icon" href="/images/favicon.png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" />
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
            <!-- <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTxz7qJ9pU6Xj2EJKaRDVz-9Bd0xh2LnMklGw&s" alt="landlord profile" /> -->
            <h2>Student Inventory</h2>
            <button class="burger-btn" id="burgerBtn" aria-label="Menu">
                <i class="fa fa-bars"></i>
            </button>
        </div>

        <div id="overlay" class="overlay hidden"></div>

        <div class="header-bar">
            <div class="search-sort-group">
                <div class="search-bar">
                    <input type="text" id="search-input" placeholder="Search..." aria-label="Search student" />
                </div>
                    <form method="get" class="sort-form">
                        <select name="sort" id="sort" onchange="this.form.submit()">
                            <option value="name_asc" <?= $sort == 'name_asc' ? 'selected' : '' ?>>Name (A-Z)</option>
                            <option value="name_desc" <?= $sort == 'name_desc' ? 'selected' : '' ?>>Name (Z-A)</option>
                            <option value="room_asc" <?= $sort == 'room_asc' ? 'selected' : '' ?>>Room ID (↑)</option>
                            <option value="room_desc" <?= $sort == 'room_desc' ? 'selected' : '' ?>>Room ID (↓)</option>
                            <option value="lease_asc" <?= $sort == 'lease_asc' ? 'selected' : '' ?>>Lease ID (↑)</option>
                            <option value="lease_desc" <?= $sort == 'lease_desc' ? 'selected' : '' ?>>Lease ID (↓)</option>
                        </select>
                    </form>
                </div>
            <a href="views_student/add.php" class="add-btn">
                <i class="fa-solid fa-user-plus"></i> Add Student
            </a>
        </div>


        <table>
            <thead>
                <tr>
                    <th>Room ID</th>
                    <th>Student ID</th>
                    <th>Student Name</th>
                    <th>Lease ID</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body">
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td data-label="Room ID"><?= htmlspecialchars($student['room_id']) ?></td>
                        <td data-label="Student ID"><?= htmlspecialchars($student['student_id']) ?></td>
                        <td data-label="Student Name"><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></td>
                        <td data-label="Lease ID"><?= htmlspecialchars($student['lease_id']) ?></td>
                        <td data-label="Actions" class="action-buttons">
                            <a href="views_student/view.php?id=<?= urlencode($student['student_id']) ?>" title="View">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="views_student/edit.php?id=<?= urlencode($student['student_id']) ?>" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="actions_student/delete.php" method="POST" onsubmit="return confirm('Delete this student?');" style="display:inline;">
                                <button type="submit" name="id" value="<?= htmlspecialchars($student['student_id']) ?>" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    // Live search functionality
    document.getElementById("search-input").addEventListener("keyup", function () {
        const keyword = this.value;
        const xhr = new XMLHttpRequest();
        xhr.open("GET", "actions_student/search.php?keyword=" + encodeURIComponent(keyword), true);
        xhr.onload = function () {
            if (this.status === 200) {
                document.getElementById("student-table-body").innerHTML = this.responseText;
            }
        };
        xhr.send();
    });

    // Sidebar burger menu toggle
    const burgerBtn = document.getElementById('burgerBtn');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('overlay');

    burgerBtn.addEventListener('click', () => {
        sidebar.classList.add('open');
        overlay.classList.remove('hidden');
    });

    overlay.addEventListener('click', () => {
        sidebar.classList.remove('open');
        overlay.classList.add('hidden');
    });
</script>

</body>
</html>
