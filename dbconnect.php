<?php 

function connectToDatabase($port = 3306) {
    $host = '127.0.0.1';
    $username = "root";
    $password = "";
    $database = "sdms_database";

    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";

    try {
        $pdo = new PDO($dsn, $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // Optional: comment out echo for cleaner includes
        // echo "Connected to port $port<br>";
        return $pdo;
    } catch (PDOException $e) {
        die("Connection error: " . $e->getMessage());
    }
}

// $master_conn = connectToDatabase(3306);
// $slave_conn = connectToDatabase(3307);

?>
