<?php
include '../../dbconn.php';

if (!isset($_POST["id"])) {
    die("Invalid request.");
}

$id = $_POST["id"];

try {
    // Start transaction
    $conn->beginTransaction();

    // Delete related record in bed table first
    $stmt = $conn->prepare("DELETE FROM bed WHERE student_id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Step 2: Delete from payment
    $stmt = $conn->prepare("DELETE FROM payment WHERE student_id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Now delete from students table
    $stmt = $conn->prepare("DELETE FROM students WHERE student_id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Commit the transaction
    $conn->commit();

    header('Location: ../../landlord/student_inventory.php');
    exit();
} catch (PDOException $e) {
    $conn->rollBack();
    echo "Error: " . $e->getMessage();
}


?>