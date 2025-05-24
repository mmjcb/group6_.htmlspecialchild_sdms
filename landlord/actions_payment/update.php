<?php
include '../../dbconn.php'; // your PDO connection

function updateMonthlyDuesAndNotify() {
    global $conn;

    // 1. Mark overdue dues
    $updateOverdue = $conn->prepare("
        UPDATE monthly_due 
        SET status = 'overdue' 
        WHERE due_date < CURDATE() 
          AND status = 'unpaid'
    ");
    $updateOverdue->execute();

    // 2. Notify students with overdue payments
    $overdueDues = $conn->query("
        SELECT student_id, due_date 
        FROM monthly_due 
        WHERE status = 'overdue'
    ")->fetchAll(PDO::FETCH_ASSOC);

    foreach ($overdueDues as $due) {
        $message = "Your payment due on {$due['due_date']} is overdue. Please make the payment immediately.";
        insertNotification($due['student_id'], $message);
    }

    // 3. Notify students if due date is approaching (e.g. within 3 days)
    $approachingDues = $conn->prepare("
        SELECT student_id, due_date 
        FROM monthly_due 
        WHERE status = 'unpaid' 
          AND due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 3 DAY)
    ");
    $approachingDues->execute();
    $dues = $approachingDues->fetchAll(PDO::FETCH_ASSOC);

    foreach ($dues as $due) {
        $message = "Reminder: Your payment due date is approaching on {$due['due_date']}. Please be ready to pay.";
        insertNotification($due['student_id'], $message);
    }
}

function insertNotification($studentId, $message) {
    global $conn;

    // Check if the same notification already exists (optional to avoid duplicates)
    $check = $conn->prepare("SELECT COUNT(*) FROM notifications WHERE student_id = ? AND message = ? AND is_read = 0");
    $check->execute([$studentId, $message]);
    if ($check->fetchColumn() == 0) {
        $insert = $conn->prepare("INSERT INTO notifications (student_id, message) VALUES (?, ?)");
        $insert->execute([$studentId, $message]);
    }
}

// Call this function periodically (e.g., daily or every time admin logs in)
updateMonthlyDuesAndNotify();
?>
