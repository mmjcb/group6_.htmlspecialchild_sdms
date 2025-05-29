<?php
require_once '../student_session.php';
require '../dbconn.php';
$conn = connectToDatabase(3306);
include 'actions_payments/view.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>CTRL+Room - Student Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css" />
    <link rel="icon" type="image/x-icon" href="/images/favicon.png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
</head>

<body>
    <div class="layout">
        <div class="sidebar">
            <img src="/images/ctrlroom l.png" alt="logo" class="logo" />
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="payments.php">Payments</a></li>
                <li><a href="settings.php">Settings</a></li>
                <li><a href="#" id="logoutLink">Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="div2">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTxz7qJ9pU6Xj2EJKaRDVz-9Bd0xh2LnMklGw&s" alt="student profile" />
                <h2>Welcome, <?= htmlspecialchars($student['first_name']) ?>!</h2>
                <button id="burger-btn" class="burger-btn">&#9776;</button>
            </div>

            <div class="div3">
                <div class="card-header">
                    <h4>Assigned Room and Bed</h4>
                </div>
                <div class="card-body">
                    <h2>Room: <?= htmlspecialchars($roomNumber) ?></h>
                    <h2>Bed: <?= htmlspecialchars($bedNumber) ?></h2>
                </div>
                <div class="card-footer">
                    <a href="view.php">View Info</a>
                </div>
            </div>

            <div class="div4">
                <div class="card-header">
                    <h4>Financial Summary</h4>
                </div>
                <div class="card-body">
                    <h2>Total Paid: Php <?= number_format($total_paid, 2) ?></h2>
                    <h2>Balance: Php <?= number_format($balance, 2) ?></h2>
                </div>
                <div class="card-footer">
                    <a href="payments.php">View History</a>
                </div>
            </div>

            <div class="div5">
                <div class="card-header">
                    <h4>Recent Payments</h4>
                </div>
                <div class="card-body">
                    <h2><?php
                    if (!empty($payments)) {
                        $recent = $payments[0];
                        echo (new DateTime($recent['payment_date']))->format('M d, Y') ." <br>" . " - ₱" . number_format($recent['payment_amount'], 2) . " via " . htmlspecialchars($recent['payment_method']);
                    } else {
                        echo "No payments made yet.";
                    }
                    ?></h2>
                    
                </div>
                <div class="card-footer">
                    <a href="payments.php">View History</a>
                </div>
            </div>

            <div class="div6">
                <h2>Monthly Rent Status</h2>
                <table border="1" cellpadding="8" cellspacing="0">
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
                        $running_balance = 0;
                        $current = clone $start;
                        $remaining_payments = $payments;

                        while ($current <= $end) {
                            $due_day = $start->format('d'); // lease start day
                            $due_date = DateTime::createFromFormat('Y-m-d', $current->format("Y-m") . "-$due_day");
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
                                $payment_ids .= "ID " . $payment['payment_id'] . "<br>";
                            }

                            $payment_ids = !empty(trim($payment_ids)) ? $payment_ids : "-";
                            $paid_amounts = !empty(trim($paid_amounts)) ? $paid_amounts : "-";
                            $paid_dates = !empty(trim($paid_dates)) ? $paid_dates : "-";

                            $status = ($paid_amount >= $amount_due) ? "Paid" : "Unpaid";
                            $balance = $amount_due - $paid_amount;
                            $running_balance += $balance;

                            echo "<tr>";
                            echo "<td data-label='Due Date'>$due_date_str</td>";
                            echo "<td data-label='Amount Due'>₱" . number_format($amount_due, 2) . "</td>";
                            echo "<td data-label='Payment ID'>$payment_ids</td>";
                            echo "<td data-label='Amount'>$paid_amounts</td>";
                            echo "<td data-label='Date of Payment'>$paid_dates</td>";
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

<<<<<<< HEAD
    <!-- Logout Confirmation Modal -->
    <div id="logoutModal" class="modal" style="display: none;">
        <div class="modal-content" style="text-align: center;">
            <span class="close" id="closeLogoutModal">&times;</span>
            <i class="fa-solid fa-arrow-right-from-bracket" style="font-size: 90px; color: #000; margin-bottom: 30px; margin-top: 40px;"></i>
            <h2>Logout Confirmation</h2>
            <p>Are you sure you want to log out?</p>
            <div class="button-row">
                <a href="logout.php" class="save-btn logout-btn">Logout</a>
                <button class="cancel-btn" id="cancelLogoutBtn">Cancel</button>
            </div>
        </div>
    </div>
=======
<script src="js/dashboard.js"></script>
<script>
    const logoutLink = document.getElementById("logoutLink");
    const logoutModal = document.getElementById("logoutModal");
    const closeLogoutModal = document.getElementById("closeLogoutModal");
    const cancelLogoutBtn = document.getElementById("cancelLogoutBtn");
>>>>>>> 099b8ed419c7cacde6aa6fe0f9b0bc73bad6dfbe

    <script src="js/dashboard.js"></script>
    <script>
        // LOGOUT MODAL
        const logoutLink = document.getElementById("logoutLink");
        const logoutModal = document.getElementById("logoutModal");
        const closeLogoutModal = document.getElementById("closeLogoutModal");
        const cancelLogoutBtn = document.getElementById("cancelLogoutBtn");

        logoutLink.addEventListener("click", function (e) {
            e.preventDefault();
            logoutModal.style.display = "block";
        });

        closeLogoutModal.addEventListener("click", function () {
            logoutModal.style.display = "none";
        });

        cancelLogoutBtn.addEventListener("click", function () {
            logoutModal.style.display = "none";
        });

        window.addEventListener("click", function (event) {
            if (event.target === logoutModal) {
                logoutModal.style.display = "none";
            }
        });
    </script>
</body>
</html>
