<?php
require_once '../student_session.php';
include '../dbconn.php'; // Include dbconn first
include 'actions_payments/view.php';
// Then include the logic
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CTRL+Room - Student Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="icon" type="image/x-icon" href="/images/favicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
<div class="layout">
    <div class="sidebar">
        <img src="/images/ctrlroom l.png" alt="logo" class="logo">
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="payments.php">Payments</a></li>
            <li><a href="settings.php">Settings</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="div2">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTxz7qJ9pU6Xj2EJKaRDVz-9Bd0xh2LnMklGw&s" alt="student profile">
            <h2>Welcome, <?= htmlspecialchars($studentName) ?>!</h2>
            <button id="burger-btn" class="burger-btn">&#9776;</button>
        </div>

        <div class="div3">
            <div class="card-header">
                <h4>Assigned Room and Bed</h4>
            </div>
            <div class="card-body">
                <p>Room: <?= htmlspecialchars($roomNumber) ?></p>
                <p>Bed: <?= htmlspecialchars($bedNumber) ?></p>
            </div>
<!--            <div class="card-footer">-->
<!--                <a href="">View History</a>-->
<!--            </div>-->
        </div>

        <div class="div4">
            <div class="card-header">
                <h4>Financial Summary</h4>
            </div>
            <div class="card-body">
                <p>Total Paid: Php <?= number_format($total_paid, 2) ?></p>
                <p>Balance: Php <?= number_format($balance, 2) ?></p>
            </div>
<!--            <div class="card-footer">-->
<!--                <a href="payments.php">View History</a>-->
<!--            </div>-->
        </div>

        <div class="div5">
            <div class="card-header">
                <h4>Recent Payments</h4>
            </div>
            <div class="card-body">
                <?php
                if (!empty($payments)) {
                    $recent = $payments[0]; // Most recent payment (already sorted DESC)
                    echo htmlspecialchars($recent['payment_date']) . " - ₱" . number_format($recent['payment_amount'], 2) . " via " . htmlspecialchars($recent['payment_method']);
                } else {
                    echo "No payments made yet.";
                }
                ?>
            </div>
            <div class="card-footer">
                <a href="payments.php">View History</a>
            </div>
        </div>

        <div class="div6">
            <h2>Monthly Rent Status</h2>
            <table border="1" cellpadding="8" cellspacing="0">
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
        </div>

        </div>
    </div>
</div>

<script>
    const burgerBtn = document.getElementById('burger-btn');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.createElement('div');
    overlay.id = 'sidebar-overlay';
    overlay.className = 'sidebar-overlay';
    document.body.appendChild(overlay);

    burgerBtn.addEventListener('click', () => {
        sidebar.classList.add('show');
        overlay.classList.add('show');
    });

    overlay.addEventListener('click', () => {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    });
</script>
</body>
</html>
