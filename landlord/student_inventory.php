<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CTRL+Room</title>
    <link rel="stylesheet" href="css/student_inventory.css">
    <link rel="icon" type="image/x-icon" href="/images/favicon.png">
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
            <h2>Welcome, Pareng Landlord!</h2>
        </div>

        <div class="header-bar">
            <div class="search-bar">
                <input type="text" placeholder="Search student...">
                <button>Search</button>
            </div>
            <a href="views_students/student_form.php" class="add-btn">Add Student</a>
        </div>

        <table>
            <tr>
                <th>Room ID</th>
                <th>Student ID</th>
                <th>Student Name</th>
                <th>Student Status</th>
                <th>Actions</th>
            </tr>

            <tr>
                <td>101</td>
                <td>S001</td>
                <td>Alice Johnson</td>
                <td>Active</td>
                <td class="action-buttons">
                    <button>View</button>
                    <button>Edit</button>
                    <button>Delete</button>
                </td>
            </tr>
        </table>
    </div>
</div>

</body>
</html>
