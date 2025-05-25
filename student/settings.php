<?php
//require_once '../student_session.php';
include '../dbconn.php';

$show_success_modal = false;

// Check if the success notification is set in the URL
if (basename($_SERVER['PHP_SELF']) === 'settings.php' && isset($_GET['notif_success']) && $_GET['notif_success'] == 1) {
    $show_success_modal = true;
}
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
                <form id="notificationForm" method="POST" action="save_notifications.php">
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
                        <input type="checkbox" id="inapp" name="app">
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

<!-- Success Modal -->
<div id="successModal" class="modal" style="display: none;">
    <div class="modal-content" style="text-align: center;">
        <span class="close" onclick="closeSuccessModal()">&times;</span>
        <i class="fa-solid fa-circle-check" style="font-size: 90px; color: #28a745; margin-bottom: 10px;"></i>
        <h3>Preferences Saved!</h3>
        <p>Your notification preferences have been successfully updated.</p>
    </div>
</div>

<!-- Error Modal -->
<div id="errorModal" class="modal" style="display: none;">
    <div class="modal-content" style="text-align: center;">
        <span class="close" onclick="closeErrorModal()">&times;</span>
        <i class="fa-solid fa-exclamation-triangle" style="font-size: 90px; color: #dc3545; margin-bottom: 10px;"></i>
        <h3>Error!</h3>
        <p>You must select at least one notification option.</p>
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

    function closeSuccessModal() {
        document.getElementById("successModal").style.display = "none";
    }

    function closeErrorModal() {
        document.getElementById("errorModal").style.display = "none";
    }

    window.onclick = function (event) {
        const successModal = document.getElementById("successModal");
        const errorModal = document.getElementById("errorModal");
        if (event.target === successModal) {
            successModal.style.display = "none";
        }
        if (event.target === errorModal) {
            errorModal.style.display = "none";
        }
    };

    <?php if ($show_success_modal): ?>
    window.onload = function () {
        document.getElementById("successModal").style.display = "block";
    };
    <?php endif; ?>

    if (window.location.search.includes('notif_success=1')) {
        window.history.replaceState(null, null, window.location.pathname);
    }

    document.getElementById('notificationForm').addEventListener('submit', function(event) {
        const emailCheckbox = document.getElementById('email').checked;
        const smsCheckbox = document.getElementById('sms').checked;
        const appCheckbox = document.getElementById('inapp').checked;

        if (!emailCheckbox && !smsCheckbox && !appCheckbox) {
            event.preventDefault(); // Prevent form submission
            document.getElementById("errorModal").style.display = "block"; // Show error modal
        }
    });
</script>
</html>
