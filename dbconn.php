<?php
// port ni jelliane
//  $servername = "localhost";
//  $username = "root";
//  $password = "";
//  $dbname = "sdms_database2";

//port ni michelle kag ni frich
 $servername = "localhost";
 $username = "root";
 $password = "";
 $dbname = "sdms_database";

//port ni mj
//$servername = "localhost:3307";
//$username = "root";
//$password = "";
//$dbname = "sdms_database";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $GLOBALS['conn'] = $conn;
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
