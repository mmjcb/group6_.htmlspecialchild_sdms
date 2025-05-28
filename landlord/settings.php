<?php
require_once '../landlord_session.php';
require_once '../dbconn.php';
$conn = connectToDatabase(3306);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json; charset=utf-8');

    // Fetch landlord user record first
    $stmt = $conn->prepare("SELECT * FROM user WHERE user_type = 'landlord' LIMIT 1");
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'Landlord user not found.']);
        exit;
    }

    if ($_POST['action'] === 'change_password') {
        $currentPassword = $_POST['currentPassword'] ?? '';
        $newPassword = $_POST['newPassword'] ?? '';
        $confirmPassword = $_POST['confirmPassword'] ?? '';

        if (!$currentPassword || !$newPassword || !$confirmPassword) {
            echo json_encode(['success' => false, 'message' => 'Please fill all password fields.']);
            exit;
        }

        if ($newPassword !== $confirmPassword) {
            echo json_encode(['success' => false, 'message' => 'New passwords do not match.']);
            exit;
        }

        // Verify current password using password_verify on DB hash
                if (!password_verify($currentPassword, $user['password'])) {
                    echo json_encode(['success' => false, 'message' => 'Current password is incorrect.']);
                    exit;
                }

        // Hash new password
                $newHash = password_hash($newPassword, PASSWORD_DEFAULT);

        // Update DB with new password
                $updateStmt = $conn->prepare("UPDATE user SET password = :password WHERE user_type = 'landlord'");
                $updateStmt->execute(['password' => $newHash]);


        echo json_encode(['success' => true, 'message' => 'Password changed successfully!']);
        exit;
    }

    if ($_POST['action'] === 'change_username') {
        $currentUsername = trim($_POST['currentUsername'] ?? '');
        $newUsername = trim($_POST['newUsername'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if (!$currentUsername || !$newUsername || !$email) {
            echo json_encode(['success' => false, 'message' => 'Please fill all username fields.']);
            exit;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
            exit;
        }
        if ($user['username'] !== $currentUsername) {
            echo json_encode(['success' => false, 'message' => 'Current username does not match our records.']);
            exit;
        }
        if ($user['email_address'] !== $email) {
            echo json_encode(['success' => false, 'message' => 'Email does not match our records.']);
            exit;
        }

        // Check if new username already exists (excluding landlord user)
        $checkStmt = $conn->prepare("SELECT COUNT(*) FROM user WHERE username = :newUsername AND user_type != 'landlord'");
        $checkStmt->execute(['newUsername' => $newUsername]);
        $count = $checkStmt->fetchColumn();

        if ($count > 0) {
            echo json_encode(['success' => false, 'message' => 'New username is already taken.']);
            exit;
        }

        // Update username
        $updateStmt = $conn->prepare("UPDATE user SET username = :newUsername WHERE user_type = 'landlord'");
        $updateStmt->execute(['newUsername' => $newUsername]);

        echo json_encode(['success' => true, 'message' => 'Username updated successfully!']);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Invalid action']);
    exit;
}

// Fetch landlord email for frontend use
$stmt = $conn->prepare("SELECT email_address FROM user WHERE user_type = 'landlord' LIMIT 1");
$stmt->execute();
$landlord = $stmt->fetch(PDO::FETCH_ASSOC);

$landlordEmail = $landlord ? htmlspecialchars($landlord['email_address'], ENT_QUOTES | ENT_HTML5) : '';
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

    <div class="main-content">
        <div class="div2">
            <h2>Settings</h2>
            <button class="burger-btn" id="burgerBtn"><i class="fa fa-bars"></i></button>
        </div>

        <div class="div3">
            <div class="settings-card-item">
                <i class="fa-solid fa-bell"></i><strong> Profile Settings</strong>
                <div class="settings-buttons">
                    <button class="open-username-modal-btn" data-modal="usernameModal">Update Username</button>
                </div>
                <div class="settings-buttons">
                    <button class="open-password-modal-btn" id="openPasswordModal">Change Password</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Password Modal -->
<div id="passwordModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" id="closePasswordModal">&times;</span>
        <h3>Change Password</h3>

        <input type="password" id="currentPassword" placeholder="Current Password" required />
        <input type="password" id="newPassword" placeholder="New Password" required />
        <input type="password" id="confirmPassword" placeholder="Confirm Password" required />

        <div class="button-row">
            <button id="changePassword">Change Password</button>
            <button id="cancelPasswordChange">Cancel</button>
        </div>

        <div id="passwordError" class="error-message"></div>
        <div id="passwordSuccess" class="success-message"></div>
    </div>
</div>

<!-- Username Modal -->
<div id="usernameModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" id="closeUsernameModal">&times;</span>
        <h3>Update Username</h3>

        <input type="text" id="currentUsername" placeholder="Current Username" required />
        <input type="text" id="newUsername" placeholder="New Username" required />
        <input type="email" id="emailVerification" placeholder="Email Address" required />

        <div class="button-row">
            <button id="changeUsername">Update Username</button>
            <button id="cancelUsernameChange">Cancel</button>
        </div>

        <div id="usernameMessage" class="error-message"></div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Password modal elements
        const passwordModal = document.getElementById('passwordModal');
        const openPasswordModalBtn = document.getElementById('openPasswordModal');
        const closePasswordModalBtn = document.getElementById('closePasswordModal');
        const currentPasswordInput = document.getElementById('currentPassword');
        const newPasswordInput = document.getElementById('newPassword');
        const confirmPasswordInput = document.getElementById('confirmPassword');
        const passwordError = document.getElementById('passwordError');
        const passwordSuccess = document.getElementById('passwordSuccess');
        const changePasswordBtn = document.getElementById('changePassword');
        const cancelPasswordBtn = document.getElementById('cancelPasswordChange');

        function resetPasswordModal() {
            passwordError.textContent = '';
            passwordSuccess.textContent = '';
            currentPasswordInput.value = '';
            newPasswordInput.value = '';
            confirmPasswordInput.value = '';
        }

        openPasswordModalBtn.addEventListener('click', () => {
            passwordModal.classList.add('show');
            resetPasswordModal();
        });

        closePasswordModalBtn.addEventListener('click', () => {
            passwordModal.classList.remove('show');
        });

        cancelPasswordBtn.addEventListener('click', () => {
            passwordModal.classList.remove('show');
            resetPasswordModal();
        });

        changePasswordBtn.addEventListener('click', () => {
            const currentPass = currentPasswordInput.value.trim();
            const newPass = newPasswordInput.value.trim();
            const confirmPass = confirmPasswordInput.value.trim();

            if (!currentPass || !newPass || !confirmPass) {
                passwordError.textContent = 'Please fill all password fields.';
                passwordSuccess.textContent = '';
                return;
            }
            if (newPass !== confirmPass) {
                passwordError.textContent = 'New passwords do not match.';
                passwordSuccess.textContent = '';
                return;
            }

            passwordError.textContent = '';

            fetch('', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: new URLSearchParams({
                    action: 'change_password',
                    currentPassword: currentPass,
                    newPassword: newPass,
                    confirmPassword: confirmPass
                })
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        passwordSuccess.textContent = data.message;
                        passwordError.textContent = '';
                        setTimeout(() => {
                            passwordModal.classList.remove('show');
                            resetPasswordModal();
                        }, 2000);
                    } else {
                        passwordError.textContent = data.message || 'Error changing password.';
                        passwordSuccess.textContent = '';
                    }
                })
                .catch(() => {
                    passwordError.textContent = 'Error changing password.';
                    passwordSuccess.textContent = '';
                });
        });

        // Username modal elements
        const usernameModal = document.getElementById('usernameModal');
        const openUsernameModalBtns = document.querySelectorAll('.open-username-modal-btn');
        const closeUsernameModalBtn = document.getElementById('closeUsernameModal');
        const currentUsernameInput = document.getElementById('currentUsername');
        const newUsernameInput = document.getElementById('newUsername');
        const emailVerificationInput = document.getElementById('emailVerification');
        const changeUsernameBtn = document.getElementById('changeUsername');
        const cancelUsernameBtn = document.getElementById('cancelUsernameChange');
        const usernameMessage = document.getElementById('usernameMessage');

        // Pre-fill email verification with landlord email from PHP
        emailVerificationInput.value = '<?php echo $landlordEmail; ?>';

        function resetUsernameModal() {
            usernameMessage.textContent = '';
            currentUsernameInput.value = '';
            newUsernameInput.value = '';
            emailVerificationInput.value = '';
        }

        openUsernameModalBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                usernameModal.classList.add('show');
                resetUsernameModal();
            });
        });

        closeUsernameModalBtn.addEventListener('click', () => {
            usernameModal.classList.remove('show');
        });

        cancelUsernameBtn.addEventListener('click', () => {
            usernameModal.classList.remove('show');
            resetUsernameModal();
        });

        changeUsernameBtn.addEventListener('click', () => {
            const currentUser = currentUsernameInput.value.trim();
            const newUser = newUsernameInput.value.trim();
            const email = emailVerificationInput.value.trim();

            if (!currentUser || !newUser || !email) {
                usernameMessage.textContent = 'Please fill all username fields.';
                return;
            }

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                usernameMessage.textContent = 'Invalid email address.';
                return;
            }

            usernameMessage.textContent = '';

            fetch('', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: new URLSearchParams({
                    action: 'change_username',
                    currentUsername: currentUser,
                    newUsername: newUser,
                    email: email
                })
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        usernameMessage.style.color = 'green';
                        usernameMessage.textContent = data.message;
                        setTimeout(() => {
                            usernameModal.classList.remove('show');
                            resetUsernameModal();
                            usernameMessage.style.color = 'red';
                        }, 2000);
                    } else {
                        usernameMessage.style.color = 'red';
                        usernameMessage.textContent = data.message || 'Error updating username.';
                    }
                })
                .catch(() => {
                    usernameMessage.style.color = 'red';
                    usernameMessage.textContent = 'Error updating username.';
                });
        });

        // Sidebar burger toggle
        const sidebar = document.getElementById('sidebar');
        const burgerBtn = document.getElementById('burgerBtn');
        burgerBtn.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });
    });
</script>

<style>
    /* Minimal styling */
    .hidden { display: none; }
    .modal {
        display: none;
        position: fixed;
        z-index: 10;
        left: 0; top: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.5);
        justify-content: center;
        align-items: center;
    }
    .modal.show { display: flex; }
    .modal-content {
        background: white;
        padding: 1.5rem;
        border-radius: 0.3rem;
        max-width: 400px;
        width: 100%;
        position: relative;
    }
    .close-btn {
        position: absolute;
        top: 0.5rem;
        right: 1rem;
        cursor: pointer;
        font-size: 1.5rem;
    }
    .error-message {
        color: red;
        margin-top: 0.5rem;
    }
    .success-message {
        color: green;
        margin-top: 0.5rem;
    }
    .button-row {
        margin-top: 1rem;
        display: flex;
        justify-content: flex-end;
        gap: 0.5rem;
    }
    input {
        display: block;
        width: 100%;
        margin-top: 0.8rem;
        padding: 0.5rem;
        box-sizing: border-box;
    }
</style>
</body>
</html>
