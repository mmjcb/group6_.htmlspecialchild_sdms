<?php
// You can add PHP logic here later
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>CTRL+Room</title>
        <link rel="stylesheet" href="css/settings.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <link rel="icon" type="image/x-icon" href="/images/favicon.png">
    </head>

    <div class="layout">
        <div class="sidebar">
            <img src="/images/ctrlroom l.png" alt="logo" class="logo">
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="payments.php">Payments</a></li>
                <li><a href="settings.php">Settings</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="div2">
                <h2>Settings</h2>
            </div>

            <div id="sidebar-overlay" class="sidebar-overlay"></div>

            <div class="div3">
                <div class="settings-card-item"><i class="fa-solid fa-bell"></i><strong>Notifications</strong></a>
                    <form method="post" action="save_notifications.php">
                        <div class="notification-option">
                            <label for="email">Email Notifications</label>
                            <input type="checkbox" id="email" name="email">
                        </div>

                        <div class="notification-option">
                            <label for="sms">SMS Notifications</label>
                            <input type="checkbox" id="sms" name="sms">
                        </div>

                        <div class="notification-option">
                            <label for="app">In-App Notifications</label>
                            <input type="checkbox" id="app" name="app">
                        </div>

                        <div class="button-wrapper">
                            <button class="save-btn" type="submit">
                                Save Preferences
                            </button>
                        </div>
                    </form>

                </div>
                <div class="settings-card-item"><i class="fa-solid fa-credit-card"></i><strong>Payment Settings</strong></a></div>
            </div>
        </div>
    </div>

    <script>
        const burgerBtn = document.getElementById('burger-btn');
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        if (burgerBtn) {
            burgerBtn.addEventListener('click', () => {
                sidebar.classList.add('show');
                overlay.classList.add('show');
            });

            overlay.addEventListener('click', () => {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            });
        }
    </script>
</html>
