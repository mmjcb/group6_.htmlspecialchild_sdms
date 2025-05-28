<?php
require_once '../landlord_session.php';
require_once '../dbconn.php';
$conn = connectToDatabase(3307);

// Handle sort options
$validSorts = ['name_asc', 'name_desc', 'room_asc', 'room_desc', 'lease_asc', 'lease_desc'];
$sort = in_array($_POST['sort'] ?? '', $validSorts) ? $_POST['sort'] : 'name_asc';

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
    <div class="sidebar" id="sidebar">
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
            <h2>Student Inventory</h2>
            <button class="burger-btn" id="burgerBtn" aria-label="Menu">
                <i class="fa fa-bars"></i>
            </button>
        </div>

        <div id="overlay" class="overlay hidden"></div>

        <div class="header-bar">
            <div class="search-sort-group">
                <div class="search-bar">
                    <input type="text" id="search-input" placeholder="Search Student..." aria-label="Search student" />
                </div>
                <form class="sort-form" id="sortForm" method="post">
                    <select id="sortSelect" name="sort" onchange="document.getElementById('sortForm').submit();">
                        <option disabled selected>Sort by</option>
                        <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Name (A-Z)</option>
                        <option value="name_desc" <?= $sort === 'name_desc' ? 'selected' : '' ?>>Name (Z-A)</option>
                        <option value="room_asc" <?= $sort === 'room_asc' ? 'selected' : '' ?>>Room (Low to High)</option>
                        <option value="room_desc" <?= $sort === 'room_desc' ? 'selected' : '' ?>>Room (High to Low)</option>
                        <option value="lease_asc" <?= $sort === 'lease_asc' ? 'selected' : '' ?>>Lease (Low to High)</option>
                        <option value="lease_desc" <?= $sort === 'lease_desc' ? 'selected' : '' ?>>Lease (High to Low)</option>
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
                            <a href="views_student/view.php?id=<?= urlencode($student['student_id']) ?>" title="View"><i class="fa-solid fa-eye"></i></a>
                            <a href="views_student/edit.php?id=<?= urlencode($student['student_id']) ?>" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                            <a href="#" class="delete-btn" data-id="<?= htmlspecialchars($student['student_id']) ?>" data-name="<?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?>"
                                title="Delete"><i class="fa-solid fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div id="deleteModal" class="modal-overlay hidden">
    <div class="modal-box">
        <h3>Confirm Deletion</h3>
        <p id="deleteMessage">Are you sure you want to delete this student?</p>
        <form action="actions_student/delete.php" method="POST">
            <input type="hidden" name="id" id="deleteStudentId">
            <div class="modal-buttons">
                <button type="submit" class="confirm-btn">Delete</button>
                <button type="button" class="cancel-btn">Cancel</button>
            </div>
        </form>
    </div>
</div>

</div>


<script src="js/student_inventory.js"></script>
</body>
</html>
