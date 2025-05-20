<?php

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>CTRL+Room</title>
    <link rel="stylesheet" href="../css/addr.css" />
    <link rel="icon" type="image/x-icon" href="/images/favicon.png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <style>
        /* Basic styles for errors */
        .error { color: red; font-size: 0.9em; }
        .form-step { display: none; }
        .form-step.active { display: block; }
        .buttons { margin: 10px 5px; }
    </style>
</head>
<body>
    <div class="layout">
        <div class="sidebar">
            <img src="/images/ctrlroom l.png" alt="logo" class="logo" />
            <ul>
                <li><a href="../dashboard.php">Dashboard</a></li>
                <li><a href="../student_inventory.php">Students</a></li>
                <li><a href="../room_inventory.php">Room</a></li>
                <li><a href="../payments.php">Payments</a></li>
                <li><a href="../settings.php">Settings</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>

</body>
</html>
