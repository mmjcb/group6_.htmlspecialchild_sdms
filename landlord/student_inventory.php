<?php

global $conn;
include '../dbconn.php';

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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTxz7qJ9pU6Xj2EJKaRDVz-9Bd0xh2LnMklGw&s" alt="landlord profile" />
            <h2>Student Inventory</h2>
        </div>

        <div class="header-bar">
            <form action="student_inventory.php" method="GET" class="search-bar" style="display:flex; gap: 8px; align-items:center;">
                <input
                    type="text"
                    name="search"
                    placeholder="Search student..."
                    value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                    aria-label="Search student"
                />
                <button type="submit">Search</button>
            </form>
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
            <tbody>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?= htmlspecialchars($student['room_id']) ?></td>
                    <td><?= htmlspecialchars($student['student_id']) ?></td>
                    <td><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></td>
                    <td><?= htmlspecialchars($student['lease_id']) ?></td>
                    <td class="action-buttons">
                        <a href="actions_student/search.php?id=<?= urlencode($student['student_id']) ?>" title="View">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <a href="views_student/edit.php?id=<?= urlencode($student['student_id']) ?>" title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="actions_student/delete.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this student?');" style="display:inline;">
                            <button type="submit" name="id" value="<?= htmlspecialchars($student['student_id']) ?>" title="Delete" style="background:none; border:none; padding:0; cursor:pointer;">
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

</body>
</html>
