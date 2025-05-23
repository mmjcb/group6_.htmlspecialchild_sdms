<?php
include '../../dbconn.php';

// Debugging: Show GET data if 'id' is not set or empty
if (!isset($_POST["id"]) || empty($_POST["id"])) {
    echo "Invalid request. GET data received: ";
    var_dump($_POST);
    exit;
}

$id = $_POST["id"];

try {
    // Start transaction
    $conn->beginTransaction();

    // Fetch the room_id before updating the bed
    $stmt = $conn->prepare("SELECT room_id FROM bed WHERE student_id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $room_id = $stmt->fetchColumn();

    // Free the bed assigned to this student
    $stmt = $conn->prepare("UPDATE bed SET student_id = NULL, bed_status = 'available' WHERE student_id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    if ($room_id) {
        // Get current occupied and vacant beds
        $stmt = $conn->prepare("SELECT room_occupiedBeds, room_vacantBeds, room_numOfBeds FROM room WHERE room_id = :room_id");
        $stmt->bindParam(':room_id', $room_id);
        $stmt->execute();
        $room = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($room && $room['room_occupiedBeds'] > 0) {
            $newOccupied = $room['room_occupiedBeds'] - 1;
            $newVacant = $room['room_vacantBeds'] + 1;

            // Ensure we do not exceed room_numOfBeds
            if ($newVacant <= $room['room_numOfBeds']) {
                $stmt = $conn->prepare("
                    UPDATE room 
                    SET 
                        room_occupiedBeds = :occupied, 
                        room_vacantBeds = :vacant 
                    WHERE room_id = :room_id
                ");
                $stmt->bindParam(':occupied', $newOccupied);
                $stmt->bindParam(':vacant', $newVacant);
                $stmt->bindParam(':room_id', $room_id);
                $stmt->execute();
            }
        }
    }

    // Delete from payment
    $stmt = $conn->prepare("DELETE FROM payment WHERE student_id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Archive user instead of deleting
    $stmt = $conn->prepare("UPDATE user SET user_status = 'archived' WHERE username = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Mark student as archived
    $stmt = $conn->prepare("UPDATE students SET status = 'archived' WHERE student_id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Update lease status to archived
    $stmt = $conn->prepare("UPDATE lease SET status = 'archived' WHERE student_id = :id");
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
