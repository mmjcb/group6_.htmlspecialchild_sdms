<?php
session_start();
include '../../dbconn.php';

function sanitize($v){ return htmlspecialchars(trim($v)); }

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $data = [];
    $fields = [
        // student
        'student_id', 'last_name', 'first_name',
        'brgy', 'municipality', 'province', 'country', 'postal_code', 'contact_number', 'email', 'course', 'year_level',

        // lease
        'leaseId', 'startDate', 'endDate', 'rentAmount', 'paymentSchedule',

        // assignment
        'room_id', 'bed_status',

        // payment
        'payment_amount'
    ];
    foreach ($fields as $f) {
        $data[$f] = sanitize($_POST[$f] ?? '');
        if ($data[$f] === '') {
            throw new Exception("$f is required");
        }
    }

    // combine address
    $data['address'] = "{$data['brgy']}, {$data['municipality']}, {$data['province']}, {$data['country']} {$data['postalCode']}";

    // begin transaction
    $conn->beginTransaction();

    // 1) students
    $conn->prepare("
    INSERT INTO students 
      (student_id,last_name,first_name,middle_name,gender,address,
       birth_date,contact_number,guardian_name,guardian_contact,course,year_level)
    VALUES
      (:student_id,:last_name,:first_name,:middle_name,:gender,:address,
       :birth_date,:contact_number,:guardian_name,:guardian_contact,:course,:year_level)
  ")->execute($data);

    // 2) lease
    $conn->prepare("
    INSERT INTO lease
      (lease_id,lease_startDate,lease_endDate,rent_amount,payment_schedule,student_id)
    VALUES
      (:leaseId,:startDate,:endDate,:rentAmount,:paymentSchedule,:student_id)
  ")->execute($data);

    // 3) room (if necessary, you can skip if rooms are pre‑seeded)
    $conn->prepare("INSERT IGNORE INTO room (room_id,room_numOfBeds,room_occupiedBeds,room_vacantBeds)
                  VALUES (:room_id,0,0,0)")
        ->execute([':room_id'=>$data['room_id']]);

    // 4) bed
    $conn->prepare("
    INSERT INTO bed
      (bed_status,room_id,student_id)
    VALUES
      (:bed_status,:room_id,:student_id)
  ")->execute($data);

    $conn->prepare("
  INSERT INTO payment
    (payment_amount, lease_id, student_id)
  VALUES
    (:payment_amount, :lease_id, :student_id)
")->execute($data);


    $conn->commit();
    $_SESSION['success']="Saved!";
    header("Location:../../student_inventory.php");
    exit;
}
