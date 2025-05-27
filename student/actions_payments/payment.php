<?php
include '../../dbconn.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request method");
}

if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die("Invalid CSRF token");
}

// Get payment amount safely
if (!isset($_POST['payment_amount'])) {
    die("Payment amount is required");
}

$amount = floatval($_POST['payment_amount']);

if ($amount < 700) {
    die("Payment amount must be at least ₱700.");
}

// Assuming studentId is stored in session when logged in
if (!isset($_SESSION['studentId'])) {
    die("User not logged in");
}

$studentId = $_SESSION['studentId'];

// Get lease_id from logged-in student
$leaseStmt = $conn->prepare("SELECT lease_id FROM lease WHERE student_id = ?");
$leaseStmt->execute([$studentId]);
$lease = $leaseStmt->fetch(PDO::FETCH_ASSOC);

if (!$lease) {
    die("No active lease found for the student.");
}

$leaseId = $lease['lease_id'];

try {
    $stmt = $conn->prepare("
        INSERT INTO payment (lease_id, payment_amount, payment_date, payment_method)
        VALUES (?, ?, NOW(), ?)
    ");
    $stmt->execute([$leaseId, $amount, 'Online']);
    header("Location: ../payments.php?success=1");
    exit();
} catch (Exception $e) {
    die("Error saving payment: " . $e->getMessage());
}
?>
