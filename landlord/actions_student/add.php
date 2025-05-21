<?php
    session_start();
    include '../../dbconn.php';

    // Defensive data collection (prevents undefined warnings)
    $student_id = htmlspecialchars(trim($_POST['student_id'] ?? ''));
    $last_name = htmlspecialchars(trim($_POST['last_name'] ?? ''));
    $first_name = htmlspecialchars(trim($_POST['first_name'] ?? ''));

    $brgy = $_POST['brgy'] ?? '';
    $municipality = $_POST['municipality'] ?? '';
    $province = $_POST['province'] ?? '';
    $postal_code = $_POST['postal_code'] ?? '';

    $address = trim($brgy . ', ' . $municipality . ', ' . $province . ', ' . $postal_code);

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


    $stmt1->bindParam(':student_id', $student_id);
    $stmt1->bindParam(':last_name', $last_name);
    $stmt1->bindParam(':first_name', $first_name);
    $stmt1->bindParam(':address', $address);
    $stmt1->bindParam(':contact_number', $contact_number);
    $stmt1->bindParam(':year_level', $year_level);
    $stmt1->bindParam(':email', $email);
    $stmt1->bindParam(':program', $program);
    $stmt1->bindParam(':department', $department);
    $stmt1->execute();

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

    $_SESSION['success'] = "Saved!";
    header("Location: ../student_inventory.php");
    exit;
?>

