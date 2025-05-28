<?php

$student = include '../actions_student/view.php';

if (!$student) {
    echo "<p>Student not found.</p>";
    exit;
}

$payments = $student['payments'] ?? [];
$start = $student['lease_start'] ?? null;
$end = $student['lease_end'] ?? null;

// Make sure $start and $end are DateTime objects for comparisons and modify
if (!$start || !$end) {
    echo "<p>Lease dates are missing or incomplete.</p>";
    exit;
}

if (!$start instanceof DateTime) {
    $start = new DateTime($start);
}
if (!$end instanceof DateTime) {
    $end = new DateTime($end);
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
            <li><a href="#" onclick="openLogoutModal()">Logout</a></li>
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

        <!-- Student Details -->
        <div class="content">

            <div class="card">
                <h3>Personal Details</h3>
                <p>Student ID</p>
                <h2><?= htmlspecialchars($student['student_id']) ?></h2>

                <p>Student Name</p>
                <h2><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></h2>

                <p>Address</p>
                <h2><?= htmlspecialchars($student['address']) ?></h2>

                <p>Contact Number</p>
                <h2><?= htmlspecialchars($student['contact_number']) ?></h2>

                <p>Email Address</p>
                <h2><?= htmlspecialchars($student['email']) ?></h2>

                <h3>Educational Details</h3>
                <p>Department</p>
                <h2><?= htmlspecialchars($student['department']) ?></h2>

                <p>Program</p>
                <h2><?= htmlspecialchars($student['program']) ?></h2>

                <p>Year Level</p>
                <h2><?= htmlspecialchars($student['year_level']) ?></h2>
            </div>

            <div class="card-row">
                <div class="card">
                    <h3>Lease Agreement</h3>
                    <p>Lease ID</p>
                    <h2><?= htmlspecialchars($student['lease_id']) ?></h2>

                    <p>Start Date</p>
                    <h2><?= (new DateTime($student['lease_startDate']))->format('M d, Y') ?></h2>

                    <p>End Date</p>
                    <h2><?= (new DateTime($student['lease_endDate']))->format('M d, Y') ?></h2>

                    <h3>Room & Bed</h3>
                    <p>Room Number</p>
                    <h2><?= htmlspecialchars($student['room_id']) ?></h2>

                    <p>Bed Number</p>
                    <h2><?= htmlspecialchars($student['bed_id']) ?></h2>
                </div>


                <div class="card">
                    <h3>Financial Summary</h3>
                    <p>Total Paid</p>
                    <h2>₱<?= number_format($student['total_paid'], 2) ?></h2>

                    <p>Balance</p>
                    <h2>₱<?= number_format($student['balance'], 2) ?></h2>

                    <h3>Payment History</h3>
                    <?php if (!empty($payments)): ?>
                        <ul class="payment-history">
                            <?php foreach ($payments as $payment): ?>
                                <li>
                                    <?= (new DateTime($payment['payment_date']))->format('M d, Y') ?>-
                                    ₱<?= number_format($payment['payment_amount'], 2) ?>
                                    via <?= htmlspecialchars($payment['payment_method']) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>No payment records found.</p>
                    <?php endif; ?>
                </div>
            </div>

            <h3>Monthly Rent Status</h3>
            <table>
                <thead>
                <tr>
                    <th>Due Date</th>
                    <th>Amount Due</th>
                    <th>Payment ID</th>
                    <th>Amount</th>
                    <th>Date of Payment</th>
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
                    $due_day = (int)$start->format('d');
                    $due_date = (clone $current)->setDate((int)$current->format('Y'), (int)$current->format('m'), $due_day);
                    $due_date_str = $due_date->format('M d, Y');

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
                        $paid_dates .= (new DateTime($payment['payment_date']))->format('M d, Y') . "<br>";
                        $payment_ids .= "ID " . htmlspecialchars($payment['payment_id']) . "<br>";
                    }

                    $payment_ids = trim($payment_ids) ?: "-";
                    $paid_amounts = trim($paid_amounts) ?: "-";
                    $paid_dates = trim($paid_dates) ?: "-";

                    $status = ($paid_amount >= $amount_due) ? "Paid" : "Unpaid";
                    $balance = $amount_due - $paid_amount;
                    $running_balance += $balance;

                    echo "<tr>";
                    echo "<td data-label='Due Date'>{$due_date_str}</td>";
                    echo "<td data-label='Amount Due'>₱" . number_format($amount_due, 2) . "</td>";
                    echo "<td data-label='Payment ID(s)'>{$payment_ids}</td>";
                    echo "<td data-label='Amount'>{$paid_amounts}</td>";
                    echo "<td data-label='Date'>{$paid_dates}</td>";
                    echo "<td data-label='Status'>{$status}</td>";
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
    const burger = document.querySelector('.burger-btn');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.querySelector('.overlay');

    burger.addEventListener('click', () => {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('active');
    });

    overlay.addEventListener('click', () => {
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
    });
</script>

<!-- Logout Modal -->
<div id="logout-modal-overlay" class="logout-modal-overlay">
  <div class="logout-modal-content">
    <i class="fa-solid fa-right-from-bracket logout-modal-icon"></i>
    <h2>Log Out Confirmation</h2>
    <p>Are you sure you want to end your session?</p>
    <form action="logout.php" method="POST" class="logout-modal-actions">
      <button type="submit" class="logout-btn-danger">Log Out</button>
      <button type="button" onclick="closeLogoutModal()" class="logout-btn-cancel">Cancel</button>
    </form>
  </div>
</div>

<!-- Modal Styles -->
<style>
.logout-modal-overlay {
  display: none;
  position: fixed;
  top: 0; left: 0;
  width: 100vw; height: 100vh;
  background: rgba(0, 0, 0, 0.5);
  backdrop-filter: blur(2px);
  z-index: 9999;
}

.logout-modal-content {
  position: absolute;
  top: 50%; left: 50%;
  transform: translate(-50%, -50%);
  background: #ffffff;
  padding: 2rem 2.5rem;
  border-radius: 10px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
  width: 90%;
  max-width: 350px;
  text-align: center;
  font-family: Poppins, sans-serif;
}

.logout-modal-content h2 {
  margin-top: 1rem;
  font-size: 1.5rem;
  color: black;
}

.logout-modal-content p {
  color: black;
  margin: 0.5rem 0 1.5rem;
}

.logout-modal-icon {
  font-size: 5rem;
  color: rgb(0, 0, 0);
}

.logout-modal-actions {
  display: flex;
  justify-content: center;
  gap: 1rem;
}

.logout-btn-danger {
  padding: 0.6rem 1.2rem;
  border: none;
  border-radius: 4px;
  font-size: 1rem;
  cursor: pointer;
  transition: background 0.2s ease;
  background: rgb(0, 0, 0);
  color: white;
}

.logout-btn-cancel {
  padding: 0.6rem 1.2rem;
  border-radius: 4px;
  font-size: 1rem;
  cursor: pointer;
  transition: background 0.2s ease;
  background: rgb(255, 255, 255);
  color: black;
  border: 1px solid #000000;
}
</style>

<!-- Script to Open/Close Modal -->
<script>
function openLogoutModal() {
  document.getElementById('logout-modal-overlay').style.display = 'block';
}
function closeLogoutModal() {
  document.getElementById('logout-modal-overlay').style.display = 'none';
}
</script>

</body>
</html>
