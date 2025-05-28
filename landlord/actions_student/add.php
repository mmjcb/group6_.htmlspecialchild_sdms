<?php
session_start();
require_once '../../dbconn.php';
$conn = connectToDatabase(3306);

if (!$conn) {
    die("Database connection not established.");
}

// Handle AJAX requests
if (isset($_POST['action'])) {
    if ($_POST['action'] === 'getRooms') {
        $stmt = $conn->query("SELECT room_id FROM room WHERE room_vacantBeds != 0");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }

    if ($_POST['action'] === 'getBeds') {
        $room_id = $_POST['room_id'] ?? '';
        if (!$room_id) {
            echo json_encode([]);
            exit;
        }

        $stmt = $conn->prepare("SELECT bed_id FROM bed WHERE room_id = :room_id AND bed_status = 'available'");
        $stmt->execute([':room_id' => $room_id]);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }
}

// Sanitize and assign POST values
$student_id     = trim($_POST['student_id'] ?? '');
$last_name      = trim($_POST['last_name'] ?? '') ?: null;
$first_name     = trim($_POST['first_name'] ?? '') ?: null;
$contact_number = htmlspecialchars(trim($_POST['contact_number'] ?? '')) ?: null;
$email          = htmlspecialchars(trim($_POST['email'] ?? '')) ?: null;
$department     = htmlspecialchars(trim($_POST['department'] ?? '')) ?: null;
$program        = htmlspecialchars(trim($_POST['program'] ?? '')) ?: null;
$year_level     = htmlspecialchars(trim($_POST['year_level'] ?? '')) ?: null;

$lease_startDate = htmlspecialchars(trim($_POST['lease_startDate'] ?? '')) ?: null;
$lease_endDate   = htmlspecialchars(trim($_POST['lease_endDate'] ?? '')) ?: null;

$bed_id  = htmlspecialchars(trim($_POST['bed_id'] ?? ''));
$room_id = htmlspecialchars(trim($_POST['room_id'] ?? ''));
$bed_status = 'occupied';

$brgy         = $_POST['brgy'] ?? '';
$municipality = $_POST['municipality'] ?? '';
$province     = $_POST['province'] ?? '';
$postal_code  = $_POST['postal_code'] ?? '';
$address      = trim($brgy . ', ' . $municipality . ', ' . $province . ', ' . $postal_code) ?: null;

$payment_amount = 0.00; // Optional: change if using dynamic rent

try {
    if (empty($student_id)) {
        throw new Exception("Student ID is required.");
    }

    // Check if student already exists
    $stmt = $conn->prepare("SELECT 1 FROM students WHERE student_id = :student_id");
    $stmt->execute([':student_id' => $student_id]);
    if ($stmt->fetch()) {
        throw new Exception("Student ID {$student_id} already exists.");
    }

    // Validate room
    $stmtRoom = $conn->prepare("SELECT room_numOfBeds, room_occupiedBeds FROM room WHERE room_id = :room_id");
    $stmtRoom->execute([':room_id' => $room_id]);
    $room = $stmtRoom->fetch();

    if (!$room) {
        throw new Exception("Room ID {$room_id} not found.");
    }
    if (($room['room_numOfBeds'] - $room['room_occupiedBeds']) <= 0) {
        throw new Exception("Room {$room_id} has no available beds.");
    }

    // Validate bed
    $stmtBed = $conn->prepare("SELECT bed_status FROM bed WHERE bed_id = :bed_id AND room_id = :room_id");
    $stmtBed->execute([':bed_id' => $bed_id, ':room_id' => $room_id]);
    $bed = $stmtBed->fetch();

    if (!$bed) {
        throw new Exception("Bed ID {$bed_id} not found in Room {$room_id}.");
    }
    if ($bed['bed_status'] === 'occupied') {
        throw new Exception("Bed ID {$bed_id} is already occupied.");
    }

    // Begin transaction
    $conn->beginTransaction();

    // Insert student
    $stmtInsertStudent = $conn->prepare("
        INSERT INTO students (student_id, last_name, first_name, address, contact_number, year_level, email, program, department)
        VALUES (:student_id, :last_name, :first_name, :address, :contact_number, :year_level, :email, :program, :department)
    ");
    $stmtInsertStudent->execute([
        ':student_id'     => $student_id,
        ':last_name'      => $last_name,
        ':first_name'     => $first_name,
        ':address'        => $address,
        ':contact_number' => $contact_number,
        ':year_level'     => $year_level,
        ':email'          => $email,
        ':program'        => $program,
        ':department'     => $department
    ]);

    // Insert user
    $default_password = 'wvsu_dorm';
    $hashed_password = password_hash($default_password, PASSWORD_DEFAULT);

    $stmtInsertUser = $conn->prepare("
        INSERT INTO user (username, email_address, password, user_type)
        VALUES (:username, :email_address, :password, :user_type)
    ");
    $stmtInsertUser->execute([
        ':username'      => $student_id,
        ':email_address' => $email,
        ':password'      => $hashed_password,
        ':user_type'     => 'student'
    ]);

    // Insert lease
    $stmtInsertLease = $conn->prepare("
        INSERT INTO lease (student_id, lease_startDate, lease_endDate)
        VALUES (:student_id, :lease_startDate, :lease_endDate)
    ");
    $stmtInsertLease->execute([
        ':student_id'      => $student_id,
        ':lease_startDate' => $lease_startDate,
        ':lease_endDate'   => $lease_endDate
    ]);

    // Update bed
    $stmtUpdateBed = $conn->prepare("
        UPDATE bed SET bed_status = :status, student_id = :student_id
        WHERE bed_id = :bed_id
    ");
    $stmtUpdateBed->execute([
        ':status'     => $bed_status,
        ':student_id' => $student_id,
        ':bed_id'     => $bed_id
    ]);

    // Update room
    $stmtUpdateRoom = $conn->prepare("
        UPDATE room SET room_occupiedBeds = room_occupiedBeds + 1, room_vacantBeds = room_vacantBeds - 1
        WHERE room_id = :room_id
    ");
    $stmtUpdateRoom->execute([':room_id' => $room_id]);

    // Commit transaction
    $conn->commit();

    header("Location: ../student_inventory.php");
    exit();

} catch (Exception $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    echo "Add failed: " . $e->getMessage();
}
