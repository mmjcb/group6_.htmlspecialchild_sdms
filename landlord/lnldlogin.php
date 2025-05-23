<?php

global $conn;
require_once '../dbconn.php';
session_start();

$idError = '';
$passwordError = '';
$showErrors = false;
$inputId = '';

// Prefill username from cookie if no POST submitted yet
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && isset($_COOKIE['remember_username'])) {
    $inputId = $_COOKIE['remember_username'];
}

// Check remember me cookie token for auto-login
if (empty($_SESSION['user_id']) && isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];

    // Fetch all users with unexpired remember tokens of type landlord
    $stmt = $conn->prepare("SELECT id, remember_token, remember_expiry FROM user WHERE remember_expiry > NOW() AND user_type = 'landlord'");
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $userId = null;
    foreach ($users as $user) {
        if (password_verify($token, $user['remember_token'])) {
            $userId = $user['id'];
            break;
        }
    }

    if ($userId) {
        $_SESSION['user_id'] = $userId;
        session_regenerate_id(true);
        header("Location: dashboard.php");
        exit();
    } else {
        setcookie('remember_token', '', [
            'expires' => time() - 3600,
            'path' => '/',
            'httponly' => true,
            'secure' => isset($_SERVER['HTTPS']),
            'samesite' => 'Strict'
        ]);
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['ajax_action']) && isset($_POST['id'], $_POST['password'])) {
        $inputId = trim($_POST['id']);
        $inputPassword = trim($_POST['password']);

        $stmt = $conn->prepare("SELECT * FROM user WHERE BINARY username = :username AND user_type = 'landlord'");
        $stmt->bindParam(':username', $inputId, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row && password_verify($inputPassword, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            session_regenerate_id(true);

            if (isset($_POST['remember'])) {
                $token = bin2hex(random_bytes(32));
                $hashed_token = password_hash($token, PASSWORD_DEFAULT);
                $expiry = date('Y-m-d H:i:s', time() + 86400 * 30);

                $stmt = $conn->prepare("UPDATE user SET remember_token = :token, remember_expiry = :expiry WHERE id = :user_id");
                $stmt->bindParam(':token', $hashed_token);
                $stmt->bindParam(':expiry', $expiry);
                $stmt->bindParam(':user_id', $row['id']);
                $stmt->execute();

                setcookie('remember_token', $token, [
                    'expires' => time() + 86400 * 30,
                    'path' => '/',
                    'httponly' => true,
                    'secure' => isset($_SERVER['HTTPS']),
                    'samesite' => 'Strict'
                ]);
            } else {
                $stmt = $conn->prepare("UPDATE user SET remember_token = NULL, remember_expiry = NULL WHERE id = :user_id");
                $stmt->bindParam(':user_id', $row['id']);
                $stmt->execute();

                setcookie('remember_token', '', [
                    'expires' => time() - 3600,
                    'path' => '/',
                    'httponly' => true,
                    'secure' => isset($_SERVER['HTTPS']),
                    'samesite' => 'Strict'
                ]);
            }

            header("Location: dashboard.php");
            exit();
        } else {
            $passwordError = $row ? "Invalid Password." : "Invalid Landlord ID.";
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
                if (!$username) {
                    $response['message'] = "Please enter your username.";
                } else {
                    $stmt = $conn->prepare("SELECT email_address FROM user WHERE BINARY username = :username AND user_type = 'landlord'");
                    $stmt->bindParam(':username', $username);
                    $stmt->execute();
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($user) {
                        $_SESSION['fp_username'] = $username;
                        $_SESSION['fp_email'] = $user['email_address'];
                        $response = ['success' => true, 'step' => 2, 'message' => "Username verified. Please enter your email."];
                    } else {
                        $response['message'] = "Username not found.";
                    }
                }
                break;

            case 'verify_email':
                if (empty($_SESSION['fp_username'])) {
                    $response['message'] = "Session expired. Please start over.";
                } else {
                    $email = trim($_POST['email'] ?? '');
                    if (!$email) {
                        $response['message'] = "Please enter your email address.";
                    } elseif ($email === $_SESSION['fp_email']) {
                        $_SESSION['fp_verified'] = true;
                        $response = ['success' => true, 'step' => 3, 'message' => "Email verified! You may now reset your password."];
                    } else {
                        $response['message'] = "Email does not match our records.";
                    }
                }
                break;

            case 'reset_password':
                if (empty($_SESSION['fp_username']) || empty($_SESSION['fp_verified'])) {
                    $response['message'] = "Unauthorized attempt. Please start over.";
                } else {
                    $new_pass = $_POST['new_password'] ?? '';
                    $confirm_pass = $_POST['confirm_password'] ?? '';
                    if (!$new_pass || !$confirm_pass) {
                        $response['message'] = "Please fill out all password fields.";
                    } elseif ($new_pass !== $confirm_pass) {
                        $response['message'] = "Passwords do not match.";
                    } else {
                        $password_hash = password_hash($new_pass, PASSWORD_DEFAULT);
                        $stmt = $conn->prepare("UPDATE user SET password = :password WHERE BINARY username = :username AND user_type = 'landlord'");
                        $stmt->bindParam(':password', $password_hash);
                        $stmt->bindParam(':username', $_SESSION['fp_username']);
                        $stmt->execute();

                        unset($_SESSION['fp_username'], $_SESSION['fp_email'], $_SESSION['fp_verified']);

                        $response = ['success' => true, 'message' => "Password reset successfully! You can now log in."];
                    }
                }
                break;

            default:
                $response['message'] = "Invalid action.";
                break;
        }

        echo json_encode($response);
        exit();
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>CTRL+Room | Landlord Log In</title>
    <link rel="stylesheet" href="css/landlordlogin.css" />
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
    </style>
</head>
<body>
<div class="login-container">
    <img src="/images/ctrlroom l.png" alt="CTRL+Room Logo" />
    <h2>Landlord Login</h2>

    <form action="" method="post" autocomplete="off" id="loginForm">
        <div class="input-group">
            <input
                    type="text"
                    id="id"
                    name="id"
                    placeholder="Landlord ID"
                    value="<?= htmlspecialchars($inputId) ?>"
                    required
            />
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
                    required
                    autocomplete="new-password"
            />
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
            <input type="text" id="fp_username" placeholder="Landlord ID" />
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
    // Modal element refs
    const modal = document.getElementById('forgotPasswordModal');
    const closeBtn = document.getElementById('modalCloseBtn');
    const forgotPasswordLink = document.getElementById('forgotPasswordLink');

    // Steps
    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const step3 = document.getElementById('step3');

    // Error/success messages
    const step1_error = document.getElementById('step1_error');
    const step2_error = document.getElementById('step2_error');
    const step3_error = document.getElementById('step3_error');
    const step3_success = document.getElementById('step3_success');

    // Show modal on clicking Forgot Password link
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
                    step1_error.textContent = data.message || 'Error checking username.';
                }
            });
    });

    // Step 2: Verify email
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
                    step2_error.textContent = data.message || 'Email verification failed.';
                }
            });
    });

    // Step 2 Back
    document.getElementById('step2_back').addEventListener('click', () => {
        showStep(1);
    });

    // Step 3 Back
    document.getElementById('step3_back').addEventListener('click', () => {
        showStep(2);
    });

    // Step 3: Reset password
    document.getElementById('step3_reset').addEventListener('click', () => {
        const newPassword = document.getElementById('fp_new_password').value;
        const confirmPassword = document.getElementById('fp_confirm_password').value;
        if (!newPassword || !confirmPassword) {
            step3_error.textContent = 'Please fill out all password fields.';
            step3_success.textContent = '';
            return;
        }
        if (newPassword !== confirmPassword) {
            step3_error.textContent = 'Passwords do not match.';
            step3_success.textContent = '';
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
                    step3_error.textContent = '';
                    step3_success.textContent = data.message || 'Password reset successful!';
                    setTimeout(() => {
                        closeModal();
                    }, 2500);
                } else {
                    step3_error.textContent = data.message || 'Failed to reset password.';
                    step3_success.textContent = '';
                }
            });
    });
</script>
</body>
</html>
