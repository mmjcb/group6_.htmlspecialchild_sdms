<?php
$servername = "localhost:3306";
$username = "root";
$password = "";
$dbname = "sdms_database";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Optional: Uncomment to confirm connection during development
//    echo "Connected to the DB successfully.<br>";
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>