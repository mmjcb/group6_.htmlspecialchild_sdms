<?php
require_once '../dbconn.php';
$conn = connectToDatabase(3306);
require_once '../student_session.php';

$show_success_modal = false;
$payment_amount = null;
$payment_date = null;
$payment_method = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $payment_amount = floatval($_POST['payment_amount']);
    if ($payment_amount < 700) {
        die("Payment amount must be at least ₱700.");
    }

    $payment_method = $_POST['payment_method'] ?? 'Online';

    // Get lease_id based on logged in student (assuming $studentId is defined in student_session.php)
    $stmtLease = $conn->prepare("SELECT lease_id FROM lease WHERE student_id = ? LIMIT 1");
    $stmtLease->execute([$studentId]);
    $lease = $stmtLease->fetch(PDO::FETCH_ASSOC);
    if (!$lease) {
        die("Lease not found for student.");
    }
    $leaseId = $lease['lease_id'];

    // Insert payment
    $stmtInsert = $conn->prepare("
        INSERT INTO payment (lease_id, payment_amount, payment_date, payment_method)
        VALUES (?, ?, NOW(), ?)
    ");
    $stmtInsert->execute([$leaseId, $payment_amount, $payment_method]);

    $payment_date = date('Y-m-d H:i:s');
    $show_success_modal = true;
}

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
            <li><a href="#" id="logoutLink">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="div2">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTxz7qJ9pU6Xj2EJKaRDVz-9Bd0xh2LnMklGw&s" alt="student profile" />
            <h2>Payment History</h2>
            <button class="burger-btn" id="burgerBtn" aria-label="Menu">
                <i class="fa fa-bars"></i>
            </button>
        </div>

        <div id="overlay" class="overlay hidden"></div>

        <div class="header-bar">
            <button type="button" onclick="openModal()" class="add-btn">
                <i class="fa-solid fa-money-check"></i> Make Payment
            </button>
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
                        <td data-label="Payment ID"><?= htmlspecialchars($payment['payment_id']) ?></td>
                        <td data-label="Date of Payment"><?= date('M j, Y', strtotime($payment['payment_date'])) ?></td>
                        <td data-label="Payment Amount">₱<?= htmlspecialchars(number_format($payment['payment_amount'], 2)) ?></td>
                        <td data-label="Payment Method"><?= htmlspecialchars($payment['payment_method']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div id="results"></div>
    </div>
</div>

<!-- Payment Modal -->
<div id="paymentModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3>Make Payment</h3>
        <form method="POST" onsubmit="return validateForm()">
        <label for="payment_amount">Amount</label>
            <input
                    type="text"
                    name="payment_amount"
                    id="payment_amount"
                    oninput="validateAmount(this)"
                    required
                    placeholder="Enter amount (700 or above)"
            >
            <div id="amount-error" style="color: red; display: none; margin-bottom: 10px;"></div>

            <input type="hidden" name="payment_method" value="Online">

            <button type="submit">Send Payment</button>
        </form>
    </div>
</div>

<!-- Success Modal -->
<div id="successModal" class="modal">
    <div class="modal-content" style="text-align: center;">
        <span class="close" onclick="closeSuccessModal()">&times;</span>
        <i class="fa-solid fa-circle-check" style="font-size: 90px; color: #28a745; margin-bottom: 10px;"></i>
        <h3>Payment Successful!</h3>
        <p>
            Your payment of <strong>₱<?= htmlspecialchars($payment_amount ?? '') ?></strong><br>
            on <strong><?= !empty($payment_date) ? date('M j, Y', strtotime($payment_date)) : '' ?></strong><br>
            via <strong><?= htmlspecialchars($payment_method ?? '') ?></strong> has been recorded.
        </p>
    </div>
</div>

<!-- Logout Confirmation Modal -->
<div id="logoutModal" class="logout_modal" style="display: none;">
    <div class="modal-content" style="text-align: center;">
        <span class="close" id="closeLogoutModal">&times;</span>
        <i class="fa-solid fa-arrow-right-from-bracket" style="font-size: 90px; color: #000; margin-bottom: 30px; margin-top: 40px;"></i>
        <h2>Logout Confirmation</h2>
        <p>Are you sure you want to log out?</p>
        <div class="button-row">
            <a href="logout.php" class="logout-btn">Logout</a>
            <button class="cancel-btn" id="cancelLogoutBtn">Cancel</button>
        </div>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById("paymentModal").style.display = "block";
    }

    function closeModal() {
        document.getElementById("paymentModal").style.display = "none";
    }

    function closeSuccessModal() {
        document.getElementById("successModal").style.display = "none";
    }

    window.onclick = function (event) {
        const paymentModal = document.getElementById("paymentModal");
        const successModal = document.getElementById("successModal");
        if (event.target === paymentModal) {
            paymentModal.style.display = "none";
        }
        if (event.target === successModal) {
            successModal.style.display = "none";
        }
    };

    <?php if ($show_success_modal): ?>
    window.onload = function () {
        document.getElementById("successModal").style.display = "block";
    };
    <?php endif; ?>

    function validateAmount(input) {
        const errorDiv = document.getElementById('amount-error');
        const value = parseFloat(input.value);

        if (!isNaN(value) && value >= 700) {
            input.setCustomValidity('');
            errorDiv.style.display = 'none';
            errorDiv.textContent = '';
            return true;
        } else {
            input.setCustomValidity('Amount must be 700 or above');
            errorDiv.style.display = 'block';
            errorDiv.textContent = 'Amount must be 700 or above and can include decimals.';
            return false;
        }
    }

    function validateForm() {
        const input = document.getElementById('payment_amount');
        return validateAmount(input);
    }

    // LOGOUT MODAL
    const logoutLink = document.getElementById("logoutLink");
    const logoutModal = document.getElementById("logoutModal");
    const closeLogoutModal = document.getElementById("closeLogoutModal");
    const cancelLogoutBtn = document.getElementById("cancelLogoutBtn");

    logoutLink.addEventListener("click", function (e) {
        e.preventDefault(); // Prevent immediate navigation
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


<script src="js/payments.js"></script>
</body>
</html>
