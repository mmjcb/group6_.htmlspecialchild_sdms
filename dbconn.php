<?php
    // kay jelliane
    // $servername = "localhost";
    // $username = "root";
    // $password = "";
    // $dbname = "sdms_database2";

    // kay mj e2
    $servername = "127.0.0.1:3307";
    $username = "root";
    $password = "";
    $dbname = "sdms_database";

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $GLOBALS['conn'] = $conn;
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
?>
