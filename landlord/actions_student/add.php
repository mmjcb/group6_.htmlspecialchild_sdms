<?php
global $conn;
session_start();
include '../../dbconn.php';

if (!$conn) {
    die("Database connection not established.");
}

// Sanitize and assign POST values
$student_id = trim($_POST['student_id'] ?? '');
$last_name = trim($_POST['last_name'] ?? '') ?: null;
$first_name = trim($_POST['first_name'] ?? '') ?: null;
$contact_number = trim($_POST['contact_number'] ?? '') ?: null;
$email = trim($_POST['email'] ?? '') ?: null;
$department = trim($_POST['department'] ?? '') ?: null;
$program = trim($_POST['program'] ?? '') ?: null;
$year_level = trim($_POST['year_level'] ?? '') ?: null;
$lease_startDate = trim($_POST['lease_startDate'] ?? '') ?: null;
$lease_endDate = trim($_POST['lease_endDate'] ?? '') ?: null;
$rent_amount = trim($_POST['rent_amount'] ?? '') ?: null;
$payment_schedule = trim($_POST['payment_schedule'] ?? '') ?: null;
$bed_id = trim($_POST['bed_id'] ?? '');
$room_id = trim($_POST['room_id'] ?? '');
$bed_status = 'occupied';

$brgy = $_POST['brgy'] ?? '';
$municipality = $_POST['municipality'] ?? '';
$province = $_POST['province'] ?? '';
$postal_code = $_POST['postal_code'] ?? '';
$address = trim($brgy . ', ' . $municipality . ', ' . $province . ', ' . $postal_code) ?: null;

<<<<<<< HEAD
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

    // Define any other variables you use later like $payment_amount, $bed_status, etc.
    $payment_amount = htmlspecialchars(trim($_POST['payment_amount'] ?? ''));
    $bed_status = 'occupied'; // Set default status if not coming from form

    if (!$GLOBALS['conn']) {
        die("Database connection not established.");
    }

    // Start transaction
$GLOBALS['conn']->beginTransaction();

    // 1) Insert into students
    $stmt1 = $GLOBALS['conn']->prepare("INSERT INTO students (student_id, last_name, first_name, address, contact_number, year_level, email, program, department) 
    VALUES (:student_id, :last_name, :first_name, :address, :contact_number, :year_level, :email, :program, :department)");
=======
try {
    // 1. Validate required fields
    if (empty($student_id)) {
        throw new Exception("Student ID is required.");
    }

    // 2. Check if student already exists
    $stmt = $conn->prepare("SELECT 1 FROM students WHERE student_id = :student_id");
    $stmt->execute([':student_id' => $student_id]);
    if ($stmt->fetch()) {
        throw new Exception("Student ID {$student_id} already exists.");
    }

    // 3. Validate room exists and has vacant beds
    $stmtRoom = $conn->prepare("SELECT room_numOfBeds, room_occupiedBeds FROM room WHERE room_id = :room_id");
    $stmtRoom->execute([':room_id' => $room_id]);
    $room = $stmtRoom->fetch();
    if (!$room) {
        throw new Exception("Room ID {$room_id} not found.");
    }
    if (($room['room_numOfBeds'] - $room['room_occupiedBeds']) <= 0) {
        throw new Exception("Room {$room_id} has no available beds.");
    }

    // 4. Validate bed exists and is not occupied
    $stmtBed = $conn->prepare("SELECT bed_status FROM bed WHERE bed_id = :bed_id AND room_id = :room_id");
    $stmtBed->execute([':bed_id' => $bed_id, ':room_id' => $room_id]);
    $bed = $stmtBed->fetch();
    if (!$bed) {
        throw new Exception("Bed ID {$bed_id} not found in Room {$room_id}.");
    }
    if ($bed['bed_status'] === 'occupied') {
        throw new Exception("Bed ID {$bed_id} is already occupied.");
    }

    // 5. Begin transaction
    $conn->beginTransaction();

    // 6. Insert into students table
    $stmtInsertStudent = $conn->prepare("
        INSERT INTO students (
            student_id, last_name, first_name, address, contact_number, year_level, email, program, department
        ) VALUES (
            :student_id, :last_name, :first_name, :address, :contact_number, :year_level, :email, :program, :department
        )
    ");
    $stmtInsertStudent->execute([
        ':student_id' => $student_id,
        ':last_name' => $last_name,
        ':first_name' => $first_name,
        ':address' => $address,
        ':contact_number' => $contact_number,
        ':year_level' => $year_level,
        ':email' => $email,
        ':program' => $program,
        ':department' => $department
    ]);
>>>>>>> 47ac0a4bfa3a33c8016826073aad0b6771c12097

    // 7. Insert into lease table
    $stmtInsertLease = $conn->prepare("
        INSERT INTO lease (
            student_id, lease_startDate, lease_endDate, rent_amount, payment_schedule
        ) VALUES (
            :student_id, :lease_startDate, :lease_endDate, :rent_amount, :payment_schedule
        )
    ");
    $stmtInsertLease->execute([
        ':student_id' => $student_id,
        ':lease_startDate' => $lease_startDate,
        ':lease_endDate' => $lease_endDate,
        ':rent_amount' => $rent_amount,
        ':payment_schedule' => $payment_schedule,
    ]);

    // 8. Update bed assignment
    $stmtUpdateBed = $conn->prepare("
        UPDATE bed SET bed_status = :status, student_id = :student_id
        WHERE bed_id = :bed_id
    ");
    $stmtUpdateBed->execute([
        ':status' => $bed_status,
        ':student_id' => $student_id,
        ':bed_id' => $bed_id,
    ]);

<<<<<<< HEAD
    // 2) Insert into lease
    $stmt2 = $GLOBALS['conn']->prepare("INSERT INTO lease (lease_id, lease_startDate, lease_endDate, rent_amount, payment_schedule, student_id) 
    VALUES (:lease_id, :lease_startDate, :lease_endDate, :rent_amount, :payment_schedule, :student_id)");

    $stmt2->bindParam(':lease_id', $lease_id);
    $stmt2->bindParam(':lease_startDate', $lease_startDate);
    $stmt2->bindParam(':lease_endDate', $lease_endDate);
    $stmt2->bindParam(':rent_amount', $rent_amount);
    $stmt2->bindParam(':payment_schedule', $payment_schedule);
    $stmt2->bindParam(':student_id', $student_id);

    $stmt2->execute();

    // 3) Insert into room (only if not exists)
    $stmt3 = $GLOBALS['conn']->prepare("INSERT IGNORE INTO room (room_id, room_numOfBeds, room_occupiedBeds, room_vacantBeds) 
    VALUES (:room_id, 0, 0, 0)");
    $stmt3->bindParam(':room_id', $room_id);
    $stmt3->execute();

    // 4) Insert into bed
    $stmt4 = $GLOBALS['conn']->prepare("INSERT INTO bed (bed_status, room_id, student_id) 
    VALUES (:bed_status, :room_id, :student_id)");
    $stmt4->bindParam(':bed_status', $bed_status);
    $stmt4->bindParam(':room_id', $room_id);
    $stmt4->bindParam(':student_id', $student_id);
    $stmt4->execute();


// 5) Insert into payment
    $stmt5 = $GLOBALS['conn']->prepare("INSERT INTO payment (payment_amount, lease_id, student_id) 
    VALUES (:payment_amount, :lease_id, :student_id)");
    $stmt5->bindParam(':payment_amount', $payment_amount);
    $stmt5->bindParam(':lease_id', $lease_id);
    $stmt5->bindParam(':student_id', $student_id);
    $stmt5->execute();

    // Commit the transaction
    $GLOBALS['conn']->commit();
=======
    // 9. Update room bed counts
    $stmtUpdateRoom = $conn->prepare("
        UPDATE room SET
            room_occupiedBeds = room_occupiedBeds + 1,
            room_vacantBeds = room_vacantBeds - 1
        WHERE room_id = :room_id
    ");
    $stmtUpdateRoom->execute([':room_id' => $room_id]);

    // 10. Commit transaction
    $conn->commit();
>>>>>>> 47ac0a4bfa3a33c8016826073aad0b6771c12097

    header("Location: ../../views/student_inventory.php");
    exit();

} catch (Exception $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    echo "Add failed: " . $e->getMessage();
}
