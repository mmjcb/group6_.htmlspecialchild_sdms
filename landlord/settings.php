<?php
require_once '../landlord_session.php';
require_once '../dbconn.php';
// session_start();

$usernameUpdated = isset($_SESSION['username_updated']);
$passwordUpdated = isset($_SESSION['password_updated']);
unset($_SESSION['username_updated'], $_SESSION['password_updated']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>CTRL+Room - Settings</title>
  <link rel="stylesheet" href="css/settings.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="icon" type="image/x-icon" href="/images/favicon.png" />
</head>
<body>
<div class="layout">
  <!-- Sidebar -->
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

  <!-- Overlay -->
  <div id="sidebar-overlay" class="sidebar-overlay"></div>

  <!-- Main Content -->
  <div class="main-content">
    <div class="div2">
      <h2>Settings</h2>
      <button class="burger-btn" id="burgerBtn" aria-label="Menu">
        <i class="fa fa-bars"></i>
      </button>
    </div>

    <div class="div3">
      <div class="settings-card-item">
        <i class="fa-solid fa-bell"></i><strong> Profile Settings</strong> 
        <div class="settings-buttons">
            <button class="open-modal-btn" data-modal="usernameModal">Update Username</button>           
        </div>
        <div class="settings-buttons">
           <button class="open-modal-btn" data-modal="passwordModal">Change Password</button> 
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Username Modal -->
<div id="usernameModal" class="modal">
  <div class="modal-content">
    <span class="close-btn" data-close="usernameModal">&times;</span>
    <h3>Update Username</h3>
    <div class="success-message" id="usernameSuccess" style="display: none; color: green; text-align: center; margin-bottom: 10px;">
      Username updated successfully!
    </div>
    <form method="POST" action="update_username.php" novalidate>
      <input type="text" name="new_username" placeholder="New Username" required />
      <div class="button-row">
        <button type="submit">Update Username</button>
      </div>
    </form>
  </div>
</div>

<!-- Password Modal -->
<div id="passwordModal" class="modal">
  <div class="modal-content">
    <span class="close-btn" data-close="passwordModal">&times;</span>
    <h3>Change Password</h3>
    <div class="success-message" id="passwordSuccess" style="display: none; color: green; text-align: center; margin-bottom: 10px;">
      Password changed successfully!
    </div>
    <form method="POST" action="update_password.php" novalidate>
      <input type="password" name="new_password" placeholder="New Password" required />
      <input type="password" name="confirm_password" placeholder="Confirm Password" required />
      <div class="button-row">
        <button type="submit">Change Password</button>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  // Sidebar toggle
  const burgerBtn = document.getElementById("burgerBtn");
  const sidebar = document.getElementById("sidebar");
  const overlay = document.getElementById("sidebar-overlay");

  burgerBtn.addEventListener("click", () => {
    sidebar.classList.add("active");
    overlay.classList.add("active");
  });

  overlay.addEventListener("click", () => {
    sidebar.classList.remove("active");
    overlay.classList.remove("active");
  });

  // Modal open
  document.querySelectorAll(".open-modal-btn").forEach(button => {
    button.addEventListener("click", () => {
      const modalId = button.getAttribute("data-modal");
      document.getElementById(modalId).classList.add("show");
    });
  });

  // Modal close
  document.querySelectorAll(".close-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      const modalId = btn.getAttribute("data-close");
      document.getElementById(modalId).classList.remove("show");
    });
  });

  // Close modal on outside click
  window.addEventListener("click", (event) => {
    document.querySelectorAll(".modal").forEach(modal => {
      if (event.target === modal) {
        modal.classList.remove("show");
      }
    });
  });

  // Show success messages if set
  <?php if ($usernameUpdated): ?>
    const usernameModal = document.getElementById("usernameModal");
    const usernameSuccess = document.getElementById("usernameSuccess");
    usernameModal.classList.add("show");
    usernameSuccess.style.display = "block";
    setTimeout(() => {
      usernameModal.classList.remove("show");
      usernameSuccess.style.display = "none";
    }, 3000);
  <?php endif; ?>

  <?php if ($passwordUpdated): ?>
    const passwordModal = document.getElementById("passwordModal");
    const passwordSuccess = document.getElementById("passwordSuccess");
    passwordModal.classList.add("show");
    passwordSuccess.style.display = "block";
    setTimeout(() => {
      passwordModal.classList.remove("show");
      passwordSuccess.style.display = "none";
    }, 3000);
  <?php endif; ?>
});
</script>
</body>
</html>
