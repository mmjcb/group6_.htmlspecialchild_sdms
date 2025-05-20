<?php
session_start();
include '../../dbconn.php';  // your PDO connection

try {
    $conn->beginTransaction(); // start transaction

    // Defensive data collection + sanitize + trim
//    $student_id = htmlspecialchars(trim($_POST['student_id'] ?? ''));
    $last_name = htmlspecialchars(trim($_POST['last_name'] ?? ''));
    $first_name = htmlspecialchars(trim($_POST['first_name'] ?? ''));

    $brgy = htmlspecialchars(trim($_POST['brgy'] ?? ''));
    $municipality = htmlspecialchars(trim($_POST['municipality'] ?? ''));
    $province = htmlspecialchars(trim($_POST['province'] ?? ''));
    $postal_code = htmlspecialchars(trim($_POST['postal_code'] ?? ''));

    // Concatenate address parts to single string
    $addressParts = array_filter([$brgy, $municipality, $province, $postal_code], fn($part) => !empty($part));
    $address = implode(', ', $addressParts);

    $contact_number = htmlspecialchars(trim($_POST['contact_number'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));

    $department = htmlspecialchars(trim($_POST['department'] ?? ''));
    $program = htmlspecialchars(trim($_POST['program'] ?? ''));
    $year_level = htmlspecialchars(trim($_POST['year_level'] ?? ''));

    $lease_id = htmlspecialchars(trim($_POST['lease_id'] ?? ''));
    $lease_startDate = htmlspecialchars(trim($_POST['lease_startDate'] ?? ''));
    $lease_endDate = htmlspecialchars(trim($_POST['lease_endDate'] ?? ''));
    $rent_amount = htmlspecialchars(trim($_POST['rent_amount'] ?? ''));
    $payment_schedule = htmlspecialchars(trim($_POST['payment_schedule'] ?? ''));

    $bed_id = htmlspecialchars(trim($_POST['bed_id'] ?? ''));
    $room_id = htmlspecialchars(trim($_POST['room_id'] ?? ''));

    $payment_amount = htmlspecialchars(trim($_POST['payment_amount'] ?? ''));
    $bed_status = 'occupied';

    $student_id = $_SESSION['student_id'] ?? null;

    if (!$student_id) {
        throw new Exception("No ID specified for update.");
    }

    // 1) Update student record with concatenated address
    $stmt1 = $conn->prepare("UPDATE students SET 
        last_name = :last_name,
        first_name = :first_name,
        address = :address,
        contact_number = :contact_number,
        year_level = :year_level,
        email = :email,
        program = :program,
        department = :department
        WHERE id = :id
    ");
//    $stmt1->bindParam(':student_id', $student_id);
    $stmt1->bindParam(':last_name', $last_name);
    $stmt1->bindParam(':first_name', $first_name);
    $stmt1->bindParam(':address', $address);
    $stmt1->bindParam(':contact_number', $contact_number);
    $stmt1->bindParam(':year_level', $year_level);
    $stmt1->bindParam(':email', $email);
    $stmt1->bindParam(':program', $program);
    $stmt1->bindParam(':department', $department);
    $stmt1->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt1->execute();

    // 2) Update lease info
    $stmt2 = $conn->prepare("UPDATE lease SET 
        lease_startDate = :lease_startDate,
        lease_endDate = :lease_endDate,
        rent_amount = :rent_amount,
        payment_schedule = :payment_schedule
        WHERE lease_id = :lease_id AND student_id = :student_id
    ");
    $stmt2->bindParam(':lease_startDate', $lease_startDate);
    $stmt2->bindParam(':lease_endDate', $lease_endDate);
    $stmt2->bindParam(':rent_amount', $rent_amount);
    $stmt2->bindParam(':payment_schedule', $payment_schedule);
    $stmt2->bindParam(':lease_id', $lease_id);
    $stmt2->bindParam(':student_id', $student_id);
    $stmt2->execute();

    // 3) Update room info if necessary (optional, depending on logic)
    // Assuming you want to insert room if doesn't exist (like your insert)
    $stmt3 = $conn->prepare("INSERT IGNORE INTO room (room_id, room_numOfBeds, room_occupiedBeds, room_vacantBeds) 
        VALUES (:room_id, 0, 0, 0)");
    $stmt3->bindParam(':room_id', $room_id);
    $stmt3->execute();

    // 4) Update bed info for this student
    $stmt4 = $conn->prepare("UPDATE bed SET 
        bed_status = :bed_status,
        room_id = :room_id
        WHERE student_id = :student_id
    ");
    $stmt4->bindParam(':bed_status', $bed_status);
    $stmt4->bindParam(':room_id', $room_id);
    $stmt4->bindParam(':student_id', $student_id);
    $stmt4->execute();

    // 5) Update payment info (assuming only one payment per lease)
    $stmt5 = $conn->prepare("UPDATE payment SET 
        payment_amount = :payment_amount
        WHERE lease_id = :lease_id AND student_id = :student_id
    ");
    $stmt5->bindParam(':payment_amount', $payment_amount);
    $stmt5->bindParam(':lease_id', $lease_id);
    $stmt5->bindParam(':student_id', $student_id);
    $stmt5->execute();

    $conn->commit();
    echo "Record updated successfully.";

} catch (Exception $e) {
    $conn->rollBack();
    echo "Failed to update record: " . $e->getMessage();
}
