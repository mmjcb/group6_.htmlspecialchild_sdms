<?php
// Database connection and session
global $conn;
require_once '../dbconn.php';
$conn = connectToDatabase(3307);
require_once '../landlord_session.php';

// CSRF protection
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Sort option from URL or default
$sort = $_GET['sort'] ?? 'name_asc';

// Valid sorting options
$validSorts = [
    'name_asc' => 's.first_name ASC, s.last_name ASC',
    'name_desc' => 's.first_name DESC, s.last_name DESC',
    'payment_id_asc' => 'p.payment_id ASC',
    'payment_id_desc' => 'p.payment_id DESC',
    'date_newest' => 'p.payment_date DESC',
    'date_oldest' => 'p.payment_date ASC',
];

$orderBy = $validSorts[$sort] ?? $validSorts['name_asc'];

try {
    // Get all payments with sorting
    $paymentStmt = $conn->prepare("
        SELECT 
            p.payment_id, 
            p.payment_date, 
            p.payment_amount, 
            p.payment_method,
            s.first_name, 
            s.last_name
        FROM payment p
        JOIN lease l ON p.lease_id = l.lease_id
        JOIN students s ON l.student_id = s.student_id
        ORDER BY $orderBy
    ");
    $paymentStmt->execute();
    $payments = $paymentStmt->fetchAll(PDO::FETCH_ASSOC);

    // For dropdown
    $leaseStmt = $conn->prepare("
        SELECT 
            l.lease_id, s.student_id, s.first_name, s.last_name 
        FROM lease l
        JOIN students s ON l.student_id = s.student_id
    ");
    $leaseStmt->execute();
    $leases = $leaseStmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
    exit;
}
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
    <script src="js/payment.js"></script>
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
            <li><a href="#" onclick="openLogoutModal()">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="div2">
            <h2>Payment Transactions</h2>
            <button class="burger-btn" id="burgerBtn" aria-label="Menu">
                <i class="fa fa-bars"></i>
            </button>
        </div>

        <div id="overlay" class="overlay hidden"></div>

        <div class="header-bar">
            <div class="search-sort-group">
                <div class="search-bar">
                    <input type="text" id="search-input" placeholder="Search Student..." aria-label="Search student" />
                </div>
                 <form class="sort-form" id="sortForm" method="get">
                    <select id="sortSelect" name="sort" onchange="document.getElementById('sortForm').submit();">
                        <option disabled selected>Sort by</option>
                        <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Name (A-Z)</option>
                        <option value="name_desc" <?= $sort === 'name_desc' ? 'selected' : '' ?>>Name (Z-A)</option>
                        <option value="payment_id_asc" <?= $sort === 'payment_id_asc' ? 'selected' : '' ?>>Payment ID (Low to High)</option>
                        <option value="payment_id_desc" <?= $sort === 'payment_id_desc' ? 'selected' : '' ?>>Payment ID (High to Low)</option>
                        <option value="date_newest" <?= $sort === 'date_newest' ? 'selected' : '' ?>>Date (Newest First)</option>
                        <option value="date_oldest" <?= $sort === 'date_oldest' ? 'selected' : '' ?>>Date (Oldest First)</option>
                    </select>
                </form>
            </div>
            <button class="add-btn" id="openPaymentModal"><i class="fa-solid fa-file-invoice"></i>  Make a Payment</button>
        </div>

        <!-- Payment Modal -->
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
            <tbody id="student-table-body">
                <?php if (!empty($payments)): ?>
                    <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td data-label="Payment ID"><?= htmlspecialchars($payment['payment_id']) ?></td>
                            <td data-label="Student"><?= htmlspecialchars($payment['first_name'] . ' ' . $payment['last_name']) ?></td>
                            <td data-label="Date"><?= date('M d, Y', strtotime($payment['payment_date'])) ?></td>
                            <td data-label="Amount">₱<?= number_format($payment['payment_amount'], 2) ?></td>
                            <td data-label="Method"><?= htmlspecialchars(ucfirst($payment['payment_method'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5">No payments recorded yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>
</div>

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

<script>
    const modal = document.getElementById("paymentModal");
    const openBtn = document.getElementById("openPaymentModal");
    const closeBtn = document.getElementById("closePaymentModal");

    openBtn.onclick = () => modal.style.display = "block";
    closeBtn.onclick = () => modal.style.display = "none";
    window.onclick = (e) => {
        if (e.target === modal) modal.style.display = "none";
    };
</script>
</body>
</html>
