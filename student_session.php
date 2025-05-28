<?php

// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1.
header("Pragma: no-cache"); // HTTP 1.0.
header("Expires: 0"); // Proxies.

// Secure session setup
ini_set('session.use_only_cookies', 1); // Use only cookies for sessions
ini_set('session.cookie_httponly', 1);  // Prevent JavaScript access to session cookie

// Enable this if using HTTPS
// ini_set('session.cookie_secure', 1);  // Send cookie only over HTTPS

session_start();

// Regenerate session ID to prevent session fixation attacks
if (!isset($_SESSION['initiated'])) {
    session_regenerate_id(true);
    $_SESSION['initiated'] = true;
}

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location:stulogin.php");
    exit();
}

// Optionally set a timeout period (e.g., 15 minutes)
$timeout = 3600;
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout) {
    // Session expired due to inactivity
    session_unset();
    session_destroy();
    header("Location:stulogin.php?timeout=1");
    exit();
}
$_SESSION['last_activity'] = time();

// Use this variable across pages
$studentId = $_SESSION['user_id'];
?>
