<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sdms_database";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
//    $GLOBALS['conn'] = $conn;
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected successfully"; 
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

?>
