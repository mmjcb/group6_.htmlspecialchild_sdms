<?php
//// port ni jelliane
//  $servername = "localhost";
//  $username = "root";
//  $password = "";
//  $dbname = "sdms_database";

// port ni michelle kag ni frich
//  $servername = "localhost";
//  $username = "root";
//  $password = "";
//  $dbname = "sdms_database";

// //port ni mj
$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "sdms_database";


// function connectToDatabase($port = 3306) {
//     $host = "localhost";
//     $username = "root";
//     $password = "";
//     $dbname = "sdms_database"; // use the correct DB

//     try {
//         $conn = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $username, $password);
//         $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//         return $conn;
//     } catch (PDOException $e) {
//         die("Connection failed: " . $e->getMessage());
//     }
// }

function connectToDatabase($port = 3307) {
    $host = "localhost:3307";
    $username = "root";
    $password = "";
    $dbname = "sdms_database"; // use the correct DB

    try {
        $conn = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}

?>





