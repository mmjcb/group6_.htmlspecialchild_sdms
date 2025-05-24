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
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>CTRL+Room</title>
    <link rel="stylesheet" href="../css/view.css" />
    <link rel="icon" type="image/x-icon" href="/images/favicon.png" />
</head>
<body>
    <div class="layout">
        <!-- Sidebar -->
        <div class="sidebar">
            <img src="/images/ctrlroom l.png" alt="logo" class="logo" />
            <ul>
                <li><a href="../dashboard.php">Dashboard</a></li>
                <li><a href="../student_inventory.php">Students</a></li>
                <li><a href="../room_inventory.php">Room</a></li>
                <li><a href="../payments.php">Payments</a></li>
                <li><a href="../settings.php">Settings</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header Bar -->
            <div class="div2">
                <h2><?= htmlspecialchars($student['first_name']) ?>'s Information</h2>
                <button id="burger-btn" class="burger-btn">&#9776;</button>
            </div>

            <!-- Overlay -->
            <div id="overlay" class="overlay"></div>

        <div class="content">

            <h3>Personal Details</h3>

            <div class="field">
            <label>Student ID</label>
            <div class="value"><?= htmlspecialchars($student['student_id']) ?></div>
            </div>

            <div class="field">
            <label>Student Name</label>
            <div class="value"><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></div>
            </div>

            <div class="field">
            <label>Address</label>
            <div class="value"><?= htmlspecialchars($student['address']) ?></div>
            </div>

            <div class="field">
            <label>Contact Number</label>
            <div class="value"><?= htmlspecialchars($student['contact_number']) ?></div>
            </div>

            <div class="field">
            <label>Email Address</label>
            <div class="value"><?= htmlspecialchars($student['email']) ?></div>
            </div>

            <h3>Educational Details</h3>

            <div class="field">
            <label>Department</label>
            <div class="value"><?= htmlspecialchars($student['department']) ?></div>
            </div>

            <div class="field">
            <label>Program</label>
            <div class="value"><?= htmlspecialchars($student['program']) ?></div>
            </div>

            <div class="field">
            <label>Year Level</label>
            <div class="value"><?= htmlspecialchars($student['year_level']) ?></div>
            </div>

            <h3>Lease Agreement</h3>

            <div class="field">
            <label>Lease ID</label>
            <div class="value"><?= htmlspecialchars($student['lease_id']) ?></div>
            </div>

            <div class="field">
            <label>Start Date</label>
            <div class="value"><?= htmlspecialchars($student['lease_startDate']) ?></div>
            </div>

            <div class="field">
            <label>End Date</label>
            <div class="value"><?= htmlspecialchars($student['lease_endDate']) ?></div>
            </div>

            <h3>Room & Bed</h3>

            <div class="field">
            <label>Room Number</label>
            <div class="value"><?= htmlspecialchars($student['room_id']) ?></div>
            </div>

            <div class="field">
            <label>Bed Number</label>
            <div class="value"><?= htmlspecialchars($student['bed_id']) ?></div>
            </div>

            <h3>Financial Summary</h3>

            <div class="field">
            <label>Total Paid</label>
            <div class="value">₱<?= number_format($student['total_paid'], 2) ?></div>
            </div>

            <div class="field">
            <label>Balance</label>
            <div class="value">₱<?= number_format($student['balance'], 2) ?></div>
            </div>

            <h3>Payment History</h3>

            <?php if (!empty($student['payments'])): ?>
                <ul class="payment-history">
                    <?php foreach ($student['payments'] as $payment): ?>
                        <li>
                            <?= htmlspecialchars($payment['payment_date']) ?> - 
                            ₱<?= number_format($payment['payment_amount'], 2) ?> 
                            via <?= htmlspecialchars($payment['payment_method']) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>No payment records found.</p>
            <?php endif; ?>

            <h3>Monthly Rent Status</h3>

            <table>
                <thead>
                    <tr>
                        <th>Due Date</th>
                        <th>Amount Due</th>
                        <th>Payment ID(s)</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Running Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $monthly_rent = 700;
                    $running_balance = 0;
                    $current = clone $start;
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

                        $payment_ids = trim($payment_ids) ?: "-";
                        $paid_amounts = trim($paid_amounts) ?: "-";
                        $paid_dates = trim($paid_dates) ?: "-";

                        $status = ($paid_amount >= $amount_due) ? "Paid" : "Unpaid";
                        $balance = $amount_due - $paid_amount;
                        $running_balance += $balance;

                        echo "<tr>";
                        echo "<td data-label='Due Date'>$due_date_str</td>";
                        echo "<td data-label='Amount Due'>₱" . number_format($amount_due, 2) . "</td>";
                        echo "<td data-label='Payment ID(s)'>$payment_ids</td>";
                        echo "<td data-label='Amount'>$paid_amounts</td>";
                        echo "<td data-label='Date'>$paid_dates</td>";
                        echo "<td data-label='Status'>$status</td>";
                        echo "<td data-label='Running Balance'>₱" . number_format($running_balance, 2) . "</td>";
                        echo "</tr>";

                        $current->modify('+1 month');
                    }
                    ?>
                </tbody>
            </table>
        </div>

            </div>

    </div>

    <script>
// Sidebar toggle
        const burgerBtn = document.getElementById('burger-btn');
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.querySelector('.overlay');

        burgerBtn.addEventListener('click', () => {
            sidebar.classList.add('active');
            overlay.classList.add('active');
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        });
    </script>
</body>
</html>
