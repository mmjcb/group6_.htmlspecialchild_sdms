<?php
    session_start();

    $_SESSION = array();
    session_destroy();

    header("Location: lnldlogin.php");
    exit;
?>
