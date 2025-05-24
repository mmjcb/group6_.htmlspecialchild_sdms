<?php
include '../../dbconn.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        echo "<script>alert('Invalid CSRF token.'); window.history.back();</script>";
        exit();
    }

    // Sanitize inputs (same as before)
    $lease_id = filter_input(INPUT_POST, 'lease_id', FILTER_SANITIZE_NUMBER_INT);
    $payment_amount = filter_input(INPUT_POST, 'payment_amount', FILTER_VALIDATE_FLOAT);
    $payment_date = filter_input(INPUT_POST, 'payment_date', FILTER_SANITIZE_STRING);
    $payment_method = filter_input(INPUT_POST, 'payment_method', FILTER_SANITIZE_STRING);

    if ($lease_id && $payment_amount !== false && !empty($payment_date) && !empty($payment_method)) {
        try {
            $conn->beginTransaction();

            // Insert payment
            $stmt = $conn->prepare("INSERT INTO payment (lease_id, payment_date, payment_amount, payment_method) VALUES (?, ?, ?, ?)");
            $stmt->execute([$lease_id, $payment_date, $payment_amount, $payment_method]);

            // Mark due as paid
            $updateDue = $conn->prepare("UPDATE monthly_due SET status = 'paid' WHERE lease_id = ? AND due_date <= ? AND status = 'unpaid'");
            $updateDue->execute([$lease_id, $payment_date]);

            $conn->commit();

            header("Location: ../payments.php?success=1");
            exit();
        } catch (Exception $e) {
            $conn->rollBack();
            echo "<script>alert('Error recording payment: " . htmlspecialchars($e->getMessage()) . "'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Invalid input. Please check all fields.'); window.history.back();</script>";
    }
} else {
    header("Location: ../payments.php");
    exit();
}
