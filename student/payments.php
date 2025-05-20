<?php 
// You can add PHP logic here later
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $payment_amount = $_POST['payment_amount'];
    $payment_date = $_POST['payment_date'];
    $payment_method = $_POST['payment_method'];

    echo "<h2>Payment Received</h2>";
    echo "Amount: ₱" . htmlspecialchars($payment_amount) . "<br>";
    echo "Date: " . htmlspecialchars($payment_date) . "<br>";
    echo "Method: " . htmlspecialchars($payment_method);
} 
// No else needed to echo empty string
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>CTRL+Room</title>
    <link rel="stylesheet" href="css/studentpayments.css" />
    <link rel="icon" type="image/x-icon" href="/images/favicon.png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body>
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

            <div class="header-bar">
                <form
                    action="actions_payments/search.php"
                    method="GET"
                    class="search-bar"
                    style="display: flex; gap: 8px; align-items: center;"
                >
                    <input
                        type="text"
                        name="search"
                        placeholder="Search by date..."
                        value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                        aria-label="Search payment"
                    />
                    <button type="submit">Search</button>
                </form>

                <button type="button" onclick="openModal()" class="add-btn">
                    <i class="fa-solid fa-money-check"></i> Make Payment
                </button>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Payment ID</th>
                        <th>Date of Payment</th>
                        <th>Payment Amount</th>
                        <th>Payment Method</th>
                        <th>Reference Number</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>PMT001</td>
                        <td>05/20/2025</td>
                        <td>Php 2,500.00</td>
                        <td>Cash</td>
                        <td>N/A</td>
                    </tr>
                    <!-- More rows here -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Structure -->
    <div id="paymentModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h3>Make Payment</h3>
            <form action="process_payment.php" method="POST">
                <label for="payment_amount">Amount</label>
                <input type="number" step="0.01" id="payment_amount" name="payment_amount" required />

                <label for="payment_date">Date</label>
                <input type="date" id="payment_date" name="payment_date" required />

                <label for="payment_method">Method</label>
                <select id="payment_method" name="payment_method" required>
                    <option value="">--Select--</option>
                    <option value="Cash">Cash</option>
                </select>

                <button type="submit">Send Payment</button>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById("paymentModal").style.display = "block";
        }

        function closeModal() {
            document.getElementById("paymentModal").style.display = "none";
        }

        window.onclick = function (event) {
            const modal = document.getElementById("paymentModal");
            if (event.target === modal) {
                modal.style.display = "none";
            }
        };
    </script>
</body>
</html>
