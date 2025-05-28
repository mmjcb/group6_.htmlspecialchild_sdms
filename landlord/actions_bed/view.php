<?php
global $conn;
require_once '../../dbconn.php';
$conn = connectToDatabase(3307); // Adjust path if needed

$room_id = $_GET['room_id'] ?? '';
if (!$room_id) {
    die('<p style="color:red;">No room_id provided.</p>');
}

$stmt = $conn->prepare("SELECT bed_id, bed_status FROM bed WHERE room_id = ?");
$stmt->execute([$room_id]);
$beds = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>