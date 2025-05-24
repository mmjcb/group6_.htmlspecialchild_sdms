<?php
session_start();
require_once '../dbconn.php';

$inputId = ''; // Prevent "undefined variable" warning
$passwordError = '';
$idError = '';
$showErrors = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['ajax_action']) && isset($_POST['id'], $_POST['password'])) {
        $inputId = trim($_POST['id']);
        $inputPassword = trim($_POST['password']);

        $stmt = $conn->prepare("SELECT * FROM user WHERE BINARY username = :username AND user_type = 'student'");
        $stmt->bindParam(':username', $inputId);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $user['user_status'] === 'archived') {
            $passwordError = "Your account has been archived. Please contact the administrator.";
            $showErrors = true;
        } elseif ($user && password_verify($inputPassword, $user['password'])) {
            $_SESSION['user_id'] = $user['username'];
            session_regenerate_id(true);

            if (isset($_POST['remember'])) {
                $token = bin2hex(random_bytes(32));
                $hashed_token = password_hash($token, PASSWORD_DEFAULT);
                $expiry = date('Y-m-d H:i:s', time() + 86400 * 30);

                $stmt = $conn->prepare("UPDATE user SET remember_token = :token, remember_expiry = :expiry WHERE id = :id");
                $stmt->execute([
                    ':token' => $hashed_token,
                    ':expiry' => $expiry,
                    ':id' => $user['id']
                ]);

                setcookie('remember_token_student', $token, [
                    'expires' => time() + 86400 * 30,
                    'path' => '/',
                    'httponly' => true,
                    'secure' => isset($_SERVER['HTTPS']),
                    'samesite' => 'Strict'
                ]);
            } else {
                $stmt = $conn->prepare("UPDATE user SET remember_token = NULL, remember_expiry = NULL WHERE id = :id");
                $stmt->execute([':id' => $user['id']]);

                setcookie('remember_token_student', '', time() - 3600, '/');
            }

            header("Location: dashboard.php");
            exit();
        } else {
            if (!$user) {
                $passwordError = "Invalid Student ID.";
            } elseif (!password_verify($inputPassword, $user['password'])) {
                $passwordError = "Invalid Password.";
            }
            $showErrors = true;
        }
    }

    if (isset($_POST['ajax_action'])) {
        header('Content-Type: application/json');
        $response = ['success' => false, 'message' => '', 'step' => 1];
        $action = $_POST['ajax_action'];
        $username = trim($_POST['username'] ?? '');

        switch ($action) {
            case 'check_username':
                $stmt = $conn->prepare("SELECT email_address FROM user WHERE BINARY username = :username AND user_type = 'student'");
                $stmt->execute([':username' => $username]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($user) {
                    $_SESSION['fp_username'] = $username;
                    $_SESSION['fp_email'] = $user['email_address'];
                    $response = ['success' => true, 'step' => 2];
                } else {
                    $response['message'] = "Username not found.";
                }
                break;

            case 'verify_email':
                $email = $_POST['email'] ?? '';
                if (isset($_SESSION['fp_email']) && $email === $_SESSION['fp_email']) {
                    $_SESSION['fp_verified'] = true;
                    $response = ['success' => true, 'step' => 3];
                } else {
                    $response['message'] = "Email doesn't match our records.";
                }
                break;

            case 'reset_password':
                $new = $_POST['new_password'] ?? '';
                $confirm = $_POST['confirm_password'] ?? '';
                if ($new && $confirm && $new === $confirm && isset($_SESSION['fp_username'])) {
                    $hash = password_hash($new, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("UPDATE user SET password = :password WHERE BINARY username = :username AND user_type = 'student'");
                    $stmt->execute([':password' => $hash, ':username' => $_SESSION['fp_username']]);

                    unset($_SESSION['fp_username'], $_SESSION['fp_email'], $_SESSION['fp_verified']);
                    $response = ['success' => true, 'message' => "Password updated successfully."];
                } else {
                    $response['message'] = "Passwords don't match or are empty.";
                }
                break;

            default:
                $response['message'] = "Invalid action.";
        }

        echo json_encode($response);
        exit();
    }
}

// Auto-login via remember_token cookie for students
if (empty($_SESSION['user_id']) && isset($_COOKIE['remember_token_student'])) {
    $token = $_COOKIE['remember_token_student'];

    $stmt = $conn->prepare("SELECT id, username, remember_token, remember_expiry FROM user WHERE remember_expiry > NOW() AND user_type = 'student' AND user_status != 'archived'");
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($users as $user) {
        if (password_verify($token, $user['remember_token'])) {
            // Store the username (student ID) in session
            $_SESSION['user_id'] = $user['username'];
            session_regenerate_id(true);
            header("Location: dashboard.php");
            exit();
        }
    }
}


    // Clear invalid token cookie
    setcookie('remember_token_student', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'httponly' => true,
        'secure' => isset($_SERVER['HTTPS']),
        'samesite' => 'Strict'
    ]);


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>CTRL+Room | Student Log In</title>
    <link rel="stylesheet" href="css/studentlogin.css" />
    <link rel="icon" type="image/x-icon" href="/images/favicon.png" />
    <style>
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0; top: 0; width: 100%; height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background: #fff;
            margin: 10% auto;
            padding: 20px;
            border-radius: 6px;
            max-width: 400px;
            position: relative;
        }
        .close-btn {
            position: absolute;
            top: 10px; right: 15px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            border: none;
            background: none;
        }
        .error-message {
            color: red;
            margin-top: 6px;
        }
        .success-message {
            color: green;
            margin-top: 6px;
        }
        .hidden {
            display: none;
        }
        .login-container img {
            max-width: 180px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
<div class="login-container">
    <img src="/images/ctrlroom l.png" alt="CTRL+Room Logo" />
    <h2>Student Login</h2>

    <form action="" method="post" autocomplete="off">
        <div class="input-group">
            <input
                    type="text"
                    id="id"
                    name="id"
                    placeholder="Student ID"
                    autocomplete="off"
                    value="<?= htmlspecialchars($inputId) ?>"
                    required
            >
            <?php if ($showErrors && $idError): ?>
                <p class="error-message"><?= htmlspecialchars($idError) ?></p>
            <?php endif; ?>
        </div>

        <div class="input-group">
            <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Password"
                    autocomplete="new-password"
                    required
            >
            <?php if ($showErrors && $passwordError): ?>
                <p class="error-message"><?= htmlspecialchars($passwordError) ?></p>
            <?php endif; ?>
        </div>

        <div class="options-row">
            <label><input type="checkbox" name="remember" /> Remember Me</label>
            <a href="#" id="forgotPasswordLink">Forgot Password?</a>
        </div>
        <input type="submit" value="Log In" />
    </form>
</div>

<!-- Forgot Password Modal -->
<div id="forgotPasswordModal" class="modal">
    <div class="modal-content">
        <button class="close-btn" id="modalCloseBtn">&times;</button>
        <h3>Forgot Password</h3>

        <div id="step1" class="step">
            <p>Enter your username:</p>
            <input type="text" id="fp_username" placeholder="Student ID" />
            <p class="error-message" id="step1_error"></p>
            <button id="step1_next">Next</button>
        </div>

        <div id="step2" class="step hidden">
            <p>Please enter your email address (for verification):</p>
            <input type="email" id="fp_email" placeholder="Email address" />
            <p class="error-message" id="step2_error"></p>
            <button id="step2_back">Back</button>
            <button id="step2_next">Verify Email</button>
        </div>

        <div id="step3" class="step hidden">
            <p>Reset your password:</p>
            <input type="password" id="fp_new_password" placeholder="New password" />
            <input type="password" id="fp_confirm_password" placeholder="Confirm password" />
            <p class="error-message" id="step3_error"></p>
            <p class="success-message" id="step3_success"></p>
            <button id="step3_back">Back</button>
            <button id="step3_reset">Reset Password</button>
        </div>
    </div>
</div>

<script>
    const modal = document.getElementById('forgotPasswordModal');
    const closeBtn = document.getElementById('modalCloseBtn');
    const forgotPasswordLink = document.getElementById('forgotPasswordLink');

    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const step3 = document.getElementById('step3');

    const step1_error = document.getElementById('step1_error');
    const step2_error = document.getElementById('step2_error');
    const step3_error = document.getElementById('step3_error');
    const step3_success = document.getElementById('step3_success');

    forgotPasswordLink.addEventListener('click', e => {
        e.preventDefault();
        openModal();
    });

    closeBtn.addEventListener('click', () => {
        closeModal();
    });

    window.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeModal();
        }
    });

    function openModal() {
        modal.style.display = 'block';
        showStep(1);
        clearMessages();
        clearInputs();
    }

    function closeModal() {
        modal.style.display = 'none';
    }

    function showStep(num) {
        step1.classList.toggle('hidden', num !== 1);
        step2.classList.toggle('hidden', num !== 2);
        step3.classList.toggle('hidden', num !== 3);
        clearMessages();
    }

    function clearMessages() {
        step1_error.textContent = '';
        step2_error.textContent = '';
        step3_error.textContent = '';
        step3_success.textContent = '';
    }

    function clearInputs() {
        document.getElementById('fp_username').value = '';
        document.getElementById('fp_email').value = '';
        document.getElementById('fp_new_password').value = '';
        document.getElementById('fp_confirm_password').value = '';
    }

    // Step 1: Check username
    document.getElementById('step1_next').addEventListener('click', () => {
        const username = document.getElementById('fp_username').value.trim();
        if (!username) {
            step1_error.textContent = 'Please enter your username.';
            return;
        }
        fetch('', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: new URLSearchParams({
                ajax_action: 'check_username',
                username: username
            })
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showStep(2);
                } else {
                    step1_error.textContent = data.message;
                }
            })
            .catch(() => {
                step1_error.textContent = 'An error occurred. Please try again.';
            });
    });

    // Step 2: Back and Verify Email
    document.getElementById('step2_back').addEventListener('click', () => {
        showStep(1);
    });
    document.getElementById('step2_next').addEventListener('click', () => {
        const email = document.getElementById('fp_email').value.trim();
        if (!email) {
            step2_error.textContent = 'Please enter your email address.';
            return;
        }
        fetch('', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: new URLSearchParams({
                ajax_action: 'verify_email',
                email: email
            })
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showStep(3);
                } else {
                    step2_error.textContent = data.message;
                }
            })
            .catch(() => {
                step2_error.textContent = 'An error occurred. Please try again.';
            });
    });

    // Step 3: Back and Reset Password
    document.getElementById('step3_back').addEventListener('click', () => {
        showStep(2);
    });
    document.getElementById('step3_reset').addEventListener('click', () => {
        const newPassword = document.getElementById('fp_new_password').value;
        const confirmPassword = document.getElementById('fp_confirm_password').value;
        if (!newPassword || !confirmPassword) {
            step3_error.textContent = 'Please fill out both password fields.';
            return;
        }
        if (newPassword !== confirmPassword) {
            step3_error.textContent = 'Passwords do not match.';
            return;
        }
        fetch('', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: new URLSearchParams({
                ajax_action: 'reset_password',
                new_password: newPassword,
                confirm_password: confirmPassword
            })
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    step3_success.textContent = data.message;
                    step3_error.textContent = '';
                    setTimeout(() => closeModal(), 2000);
                } else {
                    step3_error.textContent = data.message;
                }
            })
            .catch(() => {
                step3_error.textContent = 'An error occurred. Please try again.';
            });
    });
</script>
</body>
</html>
