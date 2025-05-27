<?php
// Placeholder for database connection
global $conn;
include '../dbconn.php'; // Ensure this file connects to your database
require_once '../landlord_session.php';

// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Fetch active leases and students
$stmt = $conn->prepare("SELECT l.lease_id, s.student_id, s.first_name, s.last_name FROM lease l JOIN students s ON l.student_id = s.student_id WHERE l.status = 'active'");
$stmt->execute();
$leases = $stmt->fetchAll(PDO::FETCH_ASSOC);

$paymentStmt = $conn->prepare("
    SELECT p.payment_id, p.payment_date, p.payment_amount, p.payment_method,
           s.first_name, s.last_name
    FROM payment p
    JOIN lease l ON p.lease_id = l.lease_id
    JOIN students s ON l.student_id = s.student_id
    ORDER BY p.payment_date DESC
");
$paymentStmt->execute();
$payments = $paymentStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CTRL+Room - Payments</title>
    <link rel="stylesheet" href="css/payments.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="/images/favicon.png">
</head>

<body>
<div class="layout">
    <div class="sidebar">
        <img src="/images/ctrlroom l.png" alt="logo" class="logo">
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="student_inventory.php">Students</a></li>
            <li><a href="room_inventory.php">Room</a></li>
            <li><a href="payments.php">Payments</a></li>
            <li><a href="settings.php">Settings</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">

        <!-- Previous Payments Table (in div2, optional profile photo) -->
        <div class="div2">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTxz7qJ9pU6Xj2EJKaRDVz-9Bd0xh2LnMklGw&s" alt="landlord profile">
            <h2>Previous Payments</h2>
        </div>

        <!-- ✅ Separated Payment Form (outside div2) -->

        <button class="add-btn" id="openPaymentModal">
            Make a Payment
        </button>


        <div id="paymentModal" class="payment-section modal">

            <div class="modal-content">
                <span class="close" id="closePaymentModal">&times;</span>
                <h2>Make a Payment</h2>
                <form action="actions_payment/payment.php" method="POST" class="payment-form">
                    <label for="lease_id">Select Student:</label>
                    <select name="lease_id" id="lease_id" required>
                        <option value="">-- Select --</option>
                        <?php foreach ($leases as $row): ?>
                            <option value="<?= htmlspecialchars($row['lease_id']) ?>">
                                <?= htmlspecialchars($row['student_id'] . ' - ' . $row['first_name'] . ' ' . $row['last_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="payment_amount">Payment Amount:</label>
                    <input type="number" step="0.01" name="payment_amount" required>

                    <label for="payment_date">Payment Date:</label>
                    <input type="date" name="payment_date" required>

                    <!--                        <label for="payment_method">Payment Method:</label>-->
                    <!--                        <select name="payment_method" required>-->
                    <!--                            <option value="cash">Cash</option>-->
                    <!--                            <option value="online">Online</option>-->
                    <!--                        </select>-->

                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                    <button type="submit">Submit Payment</button>
                </form>
            </div>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert-success">Payment was successfully recorded.</div>
        <?php endif; ?>

        <table class="payments-table">
            <thead>
            <tr>
                <th>Payment ID</th>
                <th>Student</th>
                <th>Date</th>
                <th>Amount</th>
                <th>Method</th>
            </tr>
            </thead>
            <tbody>
            <?php if (count($payments) > 0): ?>
                <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td><?= htmlspecialchars($payment['payment_id']) ?></td>
                        <td><?= htmlspecialchars($payment['first_name'] . ' ' . $payment['last_name']) ?></td>
                        <td><?= date('M d, Y', strtotime($payment['payment_date'])) ?></td>
                        <td>₱<?= number_format($payment['payment_amount'], 2) ?></td>
                        <td><?= htmlspecialchars(ucfirst($payment['payment_method'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4">No payments recorded yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</div>

<script>
    const modal = document.getElementById("paymentModal");
    const openBtn = document.getElementById("openPaymentModal");
    const closeBtn = document.getElementById("closePaymentModal");

    openBtn.onclick = () => {
        modal.style.display = "block";
    };

    closeBtn.onclick = () => {
        modal.style.display = "none";
    };

    window.onclick = (event) => {
        if (event.target === modal) {
            modal.style.display = "none";
        }
    };
</script>

</body>
</html>
