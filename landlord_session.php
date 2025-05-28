<?php
include_once 'dbconn.php';

// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1.
header("Pragma: no-cache"); // HTTP 1.0.
header("Expires: 0"); // Proxies.

// Use only cookies for session
ini_set('session.use_only_cookies', 1);
// Prevent JavaScript access to session cookie
ini_set('session.cookie_httponly', 1);

session_start();
// Regenerate session ID once per session to prevent fixation
if (!isset($_SESSION['initiated'])) {
    session_regenerate_id(true);
    $_SESSION['initiated'] = true;
}

// Check if landlord is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: lnldlogin.php");
    exit();
}


// Set timeout duration in seconds (e.g., 15 minutes)
$timeout = 3600;

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout) {
    // Session expired due to inactivity
    session_unset();
    session_destroy();
    header("Location:lnldlogin.php?timeout=1");
    exit();
}

// Update last activity timestamp
$_SESSION['last_activity'] = time();

// Use this variable on pages after including this file
$landlordId = $_SESSION['user_id'];
?>
