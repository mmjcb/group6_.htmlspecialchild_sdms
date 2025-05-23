<?php 
// You can add PHP logic here later
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>CTRL+Room</title>
        <link rel="stylesheet" href="home.css">
        <link rel="icon" type="image/x-icon" href="/images/favicon.png">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>

    <body>
        <nav>
            <div class="nav-container">
                <img src="images/ctrlroom l.png" alt="CTRL+Room Logo">
            </div>
            
            <div class="nav-links">
                <form action="landlord/lnldlogin.php" method="post" class="nav-form">
                    <button type="submit" class="nav-button">
                        <i class="fa-solid fa-user-tie"></i> Log in
                    </button>
                </form>
            </div>
        </nav>

        <div class="hero-banner">
            <div class="intro-section">
                <h1>Easy Dorm Life. <br> Smart Management.</h1>
                <p>
                    <strong>CTRL+Room</strong> is a tool made for managing student dormitories. It helps you track rent, handle payments, and keep student records in one place. You can organize rooms, monitor finances, and store important information safely in a secure database. <br><br>
                    Everything is easy to find and update. Whether you're managing a small dorm or a big one, CTRL+Room keeps things clear and under control. MURA NA! COMFORTABLE PA! MAG DORM NA KAYO,
                </p>
            </div>
            <div class="hero-image">
                <img src="images/welcpage img.png" alt="Welcome Image">
            </div>
        </div>

        <footer>
            &copy; 2025 CTRL+Room. All rights reserved.
        </footer>
    </body>
</html>
