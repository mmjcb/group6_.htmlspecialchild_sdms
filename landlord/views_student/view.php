<?php

$student = include '../actions_student/view.php';

if (!$student) {
    echo "<p>Student not found.</p>";
    exit;
}

$payments = $student['payments'] ?? [];
$start = $student['lease_start'] ?? null;
$end = $student['lease_end'] ?? null;

if (!$start || !$end) {
    echo "<p>Lease dates are missing or incomplete.</p>";
    exit;
}


?>

<!DOCTYPE html>
<html>
<head>
    <title>View Student</title>
</head>
<body>
<h2>Personal Information</h2>
<p><strong>Student ID:</strong> <?= htmlspecialchars($student['student_id']) ?></p>
<p><strong>Name:</strong> <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></p>

<h2>Address</h2>
<p><strong>Address:</strong> <?= htmlspecialchars($student['address']) ?></p>

<h2>Contact Information</h2>
<p><strong>Contact Number:</strong> <?= htmlspecialchars($student['contact_number']) ?></p>
<p><strong>Email Address:</strong> <?= htmlspecialchars($student['email']) ?></p>

<h2>Educational Details</h2>
<p><strong>Department:</strong> <?= htmlspecialchars($student['department']) ?></p>
<p><strong>Program:</strong> <?= htmlspecialchars($student['program']) ?></p>
<p><strong>Year Level:</strong> <?= htmlspecialchars($student['year_level']) ?></p>

<h2>Lease Agreement</h2>
<p><strong>Lease ID:</strong> <?= htmlspecialchars($student['lease_id']) ?></p>
<p><strong>Start Date:</strong> <?= htmlspecialchars($student['lease_startDate']) ?></p>
<p><strong>End Date:</strong> <?= htmlspecialchars($student['lease_endDate']) ?></p>

<h2>Room Assignment</h2>
<p><strong>Room Number:</strong> <?= htmlspecialchars($student['room_id']) ?></p>

<h2>Bed Assignment</h2>
<p><strong>Bed Number:</strong> <?= htmlspecialchars($student['bed_id']) ?></p>

<h2>Financial Summary</h2>
<p><strong>Total Paid:</strong> ₱<?= number_format($student['total_paid'], 2) ?></p>
<p><strong>Balance:</strong> ₱<?= number_format($student['balance'], 2) ?></p>

<h2>Payment History</h2>
<?php if (!empty($student['payments'])): ?>
    <ul>
        <?php foreach ($student['payments'] as $payment): ?>
            <li><?= htmlspecialchars($payment['payment_date']) ?> -
                ₱<?= number_format($payment['payment_amount'], 2) ?>
                via <?= htmlspecialchars($payment['payment_method']) ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>No payment records found.</p>
<?php endif; ?>

<h2>Monthly Rent Status</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>Due Date</th>
        <th>Amount Due</th>
        <th>Payment ID(s)</th>
        <th>Amount</th>
        <th>Date</th>
        <th>Status</th>
        <th>Running Balance</th>
    </tr>
    <?php
    $monthly_rent = 700;
    $running_balance = 0;
    $current = clone $start;

    // Clone payments so we can deduct from them as they’re used
    $remaining_payments = $payments;

    while ($current <= $end) {
        $due_date_str = $current->format('Y-m') . "-01";
        $amount_due = $monthly_rent;
        $paid_amount = 0;
        $paid_amounts = "";
        $paid_dates = "";
        $payment_ids = "";

        foreach ($remaining_payments as $key => $payment) {
            if ($paid_amount >= $amount_due) break;

            $available = $payment['payment_amount'];
            if ($available <= 0) continue;

            $apply = min($available, $amount_due - $paid_amount);
            $paid_amount += $apply;
            $remaining_payments[$key]['payment_amount'] -= $apply;

            $paid_amounts .= "₱" . number_format($apply, 2) . "<br>";
            $paid_dates .= $payment['payment_date'] . "<br>";
            $payment_ids .= "ID " . $payment['payment_id'] . "<br>";
        }

        // Replace blanks with "-"
        $payment_ids = !empty(trim($payment_ids)) ? $payment_ids : "-";
        $paid_amounts = !empty(trim($paid_amounts)) ? $paid_amounts : "-";
        $paid_dates = !empty(trim($paid_dates)) ? $paid_dates : "-";

        $status = ($paid_amount >= $amount_due) ? "Paid" : "Unpaid";
        $balance = $amount_due - $paid_amount;
        $running_balance += $balance;

        echo "<tr>";
        echo "<td>$due_date_str</td>";
        echo "<td>₱" . number_format($amount_due, 2) . "</td>";
        echo "<td>$payment_ids</td>";
        echo "<td>$paid_amounts</td>";
        echo "<td>$paid_dates</td>";
        echo "<td>$status</td>";
        echo "<td>₱" . number_format($running_balance, 2) . "</td>";
        echo "</tr>";

        $current->modify('+1 month');
    }
    ?>
</table>

</body>
</html>
