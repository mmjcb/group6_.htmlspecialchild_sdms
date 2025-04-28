<?php 
// You can add PHP logic here later
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>CTRL+Room</title>
        <link rel="stylesheet" href="home.css">
        <link rel="icon" type="image/x-icon" href="/images/favicon.png">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>
        
    <body>
        <nav>
            <div class="nav-container">
                <img src="images/ctrlroom l.png" alt="CTRL+Room Logo">
            <!-- </div>
            <div class="nav-links">
                <button>Admin</button>
                <button>Student</button>
            </div> -->

            <!-- <div class="burger" id="burger">
                <span></span>
                <span></span>
                <span></span>
            </div> -->
        </nav>

        <!-- <div class="sidebar" id="sidebar">
            <button>Admin</button>
            <button>Student</button>
        </div> -->

        <!-- <div class="sidebar-overlay" id="sidebar-overlay"></div> -->

        <div class="hero-banner">
            <div class="intro-section">
                <h1>Easy Dorm Life. <br> Smart Management.</h1>
                <p>
                <strong>CTRL+Room </strong>is a tool made for managing student dormitories. It helps you track rent, handle payments, and keep student records in one place. You can organize rooms, monitor finances, and store important information safely in a secure database. <br> <br> 
                Everything is easy to find and update. Whether you're managing a small dorm or a big one, CTRL+Room keeps things clear and under control.
                </p>
            </div>
            <div class="hero-image">
                <img src="images/welcpage img.png" alt="Welcome Image">
            </div>
        </div>

        <section class="user-login">
            <h3>Start Your Dorm Management Here!</h3>
            <div class="login-cards">
                <form action="landlord/lnldlogin.php" method="post">
                    <button type="submit" class="login-card">
                        <i class="fa-solid fa-user-tie"></i>
                        <span>Landlord</span>
                    </button>
                </form>

                <form action="student/stulogin.php" method="post">
                    <button type="submit" class="login-card">
                        <i class="fa-solid fa-users"></i>
                        <span>Student</span>
                    </button>
                </form>
            </div>
        </section>

        <footer>
            &copy; 2025 CTRL+Room. All rights reserved.
        </footer>

        <!-- <script>
            const burger = document.getElementById('burger');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            burger.addEventListener('click', () => {
                sidebar.classList.toggle('open');
                overlay.classList.toggle('show');
            });

            overlay.addEventListener('click', () => {
                sidebar.classList.remove('open');
                overlay.classList.remove('show');
            });
        </script> -->
    </body>
</html>
