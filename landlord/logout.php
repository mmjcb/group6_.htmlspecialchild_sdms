<?php
session_start();
require_once '../dbconn.php';
$conn = connectToDatabase(3306);

if (isset($_SESSION['user_id'])) {
    // Save username in cookie
    $stmt = $conn->prepare("SELECT username FROM user WHERE id = :id");
    $stmt->bindParam(':id', $_SESSION['user_id'], PDO::PARAM_INT);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        setcookie('last_username', $user['username'], time() + 3600 * 24 * 30, "/");
    }

    // Clear remember_token from DB
    $stmt = $conn->prepare("UPDATE user SET remember_token = NULL, remember_expiry = NULL WHERE id = :id");
    $stmt->bindParam(':id', $_SESSION['user_id'], PDO::PARAM_INT);
    $stmt->execute();
}

// Clear remember_token cookie
setcookie('remember_token', '', time() - 3600, "/", "", isset($_SERVER['HTTPS']), true);

// Destroy session and cookie
$_SESSION = [];
session_destroy();

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

header("Location: lnldlogin.php");
exit;
?>
