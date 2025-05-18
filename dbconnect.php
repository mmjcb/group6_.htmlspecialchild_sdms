<?php 

function connectToDatabase($port) {
    $host = '127.0.0.1';
    $username = "root";
    $password = "";
    $database = "sdms_databse";

    $conn = new mysqli($host, $username, $password, $database, $port);

    if ($conn->connect_error) {
        die("Connection error: " . $conn->connect_error);
    } 

    echo "Connected to port $port<br>";
    return $conn;
}

// $master_conn = connectToDatabase(3306);
// $slave_conn = connectToDatabase(3308);

?>
