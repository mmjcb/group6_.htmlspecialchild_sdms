<?php
global $conn;
session_start();
require_once '../../dbconn.php';
$conn = connectToDatabase(3306);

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

$brgy = $_POST['brgy'] ?? '';
$municipality = $_POST['municipality'] ?? '';
$province = $_POST['province'] ?? '';
$postal_code = $_POST['postal_code'] ?? '';
$address = trim($brgy . ', ' . $municipality . ', ' . $province . ', ' . $postal_code) ?: null;

try {
    if (empty($student_id)) {
        throw new Exception("Student ID is missing.");
    }

    // Update only the students table
    $stmtUpdateStudent = $conn->prepare("
        UPDATE students SET
            last_name = :last_name,
            first_name = :first_name,
            address = :address,
            contact_number = :contact_number,
            year_level = :year_level,
            email = :email,
            program = :program,
            department = :department
        WHERE student_id = :student_id
    ");
    $stmtUpdateStudent->execute([
        ':last_name' => $last_name,
        ':first_name' => $first_name,
        ':address' => $address,
        ':contact_number' => $contact_number,
        ':year_level' => $year_level,
        ':email' => $email,
        ':program' => $program,
        ':department' => $department,
        ':student_id' => $student_id
    ]);

    header("Location: ../../views/student_inventory.php");
    exit();

} catch (Exception $e) {
    echo "Edit failed: " . $e->getMessage();
}
