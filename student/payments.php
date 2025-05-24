<?php
include '../dbconn.php';
require_once '../student_session.php';

// Fetch payment history for logged-in student only
try {
    $stmt = $conn->prepare("
        SELECT p.payment_id, p.payment_date, p.payment_amount, p.payment_method
        FROM payment p
        JOIN lease l ON p.lease_id = l.lease_id
        WHERE l.student_id = ?
        ORDER BY p.payment_date DESC
    ");
    $stmt->execute([$studentId]);
    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("Error fetching payments: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>CTRL+Room - Payments</title>
    <link rel="stylesheet" href="css/studentpayments.css" />
    <link rel="icon" href="/images/favicon.png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" />
</head>
<body>
<div id="sidebarOverlay"></div>
<div class="layout">
    <div class="sidebar">
        <img src="/images/ctrlroom l.png" alt="logo" class="logo" />
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="payments.php">Payments</a></li>
            <li><a href="settings.php">Settings</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="div2">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTxz7qJ9pU6Xj2EJKaRDVz-9Bd0xh2LnMklGw&s" alt="student profile" />
            <h2>Payment History</h2>
        </div>

        <table id="paymentHistory">
            <thead>
            <tr>
                <th>Payment ID</th>
                <th>Date of Payment</th>
                <th>Payment Amount</th>
                <th>Payment Method</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($payments as $payment): ?>
                <tr>
                    <td><?= htmlspecialchars($payment['payment_id']) ?></td>
                    <td><?= htmlspecialchars($payment['payment_date']) ?></td>
                    <td>₱<?= htmlspecialchars(number_format($payment['payment_amount'], 2)) ?></td>
                    <td><?= htmlspecialchars($payment['payment_method']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <div id="results"></div>
    </div>
</div>

<script>
    // Sidebar toggle code
    const burgerBtn = document.getElementById('burgerBtn');
    const sidebar = document.querySelector('.sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    burgerBtn?.addEventListener('click', () => {
        sidebar.classList.toggle('active');
        sidebarOverlay.classList.toggle('active');
    });

    sidebarOverlay?.addEventListener('click', () => {
        sidebar.classList.remove('active');
        sidebarOverlay.classList.remove('active');
    });
</script>
</body>
</html>
