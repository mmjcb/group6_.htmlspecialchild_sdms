<?php
global $conn;
include '../dbconn.php';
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
            <div class="search-bar" style="display:flex; gap: 8px; align-items:center;">
                <input
                        type="text"
                        id="student-search"
                        placeholder="Search..."
                        oninput="searchStudent(this.value)"
                        style="padding: 6px;"
                />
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
            <!-- Results loaded via AJAX -->
            </tbody>
        </table>
    </div>
</div>

<script>
    let debounce;
    function searchStudent(keyword) {
        clearTimeout(debounce);
        debounce = setTimeout(() => {
            const xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function () {
                if (this.readyState === 4 && this.status === 200) {
                    document.getElementById("student-table-body").innerHTML = this.responseText;
                }
            };
            xhr.open("GET", "actions_student/search.php?keyword=" + encodeURIComponent(keyword), true);
            xhr.send();
        }, 300); // Delay to reduce request frequency
    }

    window.onload = () => {
        searchStudent('');
    };
</script>

</body>
</html>
