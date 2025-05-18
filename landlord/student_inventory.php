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
            <a href="actions_student/add.php" class="add-btn">
                <i class="fa-solid fa-user-plus"></i> Add Student
            </a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Room ID</th>
                    <th>Student ID</th>
                    <th>Student Name</th>
                    <th>Student Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>101</td>
                    <td>S001</td>
                    <td>Alice Johnson</td>
                    <td>Active</td>
                    <td class="action-buttons">
                        <a href="actions_student/view.php?id=S001" aria-label="View student Alice Johnson" title="View">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <a href="actions_student/edit.php?id=S001" aria-label="Edit student Alice Johnson" title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <a href="actions_student/delete.php?id=S001" aria-label="Delete student Alice Johnson" title="Delete" onclick="return confirm('Are you sure you want to delete this student?');">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <!-- More rows here -->
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
