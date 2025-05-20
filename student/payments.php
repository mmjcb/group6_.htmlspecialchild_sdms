<?php
    // include '../dbconn.php';
    $show_success_modal = false;

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $payment_amount = $_POST['payment_amount'];
        $payment_date = $_POST['payment_date'];
        $payment_method = $_POST['payment_method'];

        // $stmtInsert = $GLOBALS['conn']->prepare("INSERT INTO payment (payment_date, payment_amount, payment_method) VALUES (?, ?, ?)");
        // $stmtInsert->execute([$payment_date, $payment_amount, $payment_method]);

        $show_success_modal = true;
    }

    // Placeholder dummy result for demo (replace with actual DB call)
    $result = [
        ['payment_id' => 'PMT001', 'payment_date' => '2025-05-20', 'payment_amount' => '2500.00', 'payment_method' => 'Cash'],
        // Add more dummy or fetched data here
    ];
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <title>CTRL+Room</title>
        <link rel="stylesheet" href="css/studentpayments.css" />
        <link rel="icon" type="image/x-icon" href="/images/favicon.png" />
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
                    <button id="burgerBtn" aria-label="Toggle sidebar">☰</button>
                </div>


                <div class="header-bar">
                    <form action="" method="GET" class="search-bar">
                        <input
                            type="text"
                            name="search"
                            placeholder="Search by date..."
                            onkeyup="search(this.value)"
                            value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                        />
                    </form>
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
                        <?php foreach ($result as $data): ?>
                            <tr>
                                <td><?= htmlspecialchars($data['payment_id']) ?></td>
                                <td><?= htmlspecialchars($data['payment_date']) ?></td>
                                <td>₱<?= htmlspecialchars($data['payment_amount']) ?></td>
                                <td><?= htmlspecialchars($data['payment_method']) ?></td>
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
                <form action="" method="POST">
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

        <!-- Success Modal -->
        <div id="successModal" class="modal">
            <div class="modal-content" style="text-align: center;">
                <span class="close" onclick="closeSuccessModal()">&times;</span>
                <i class="fa-solid fa-circle-check" style="font-size: 90px; color: #28a745; margin-bottom: 10px;"></i>
                <h3>Payment Successful!</h3>
                <p>
                    Your payment of <strong>₱<?= htmlspecialchars($payment_amount ?? '') ?></strong><br>
                    on <strong><?= htmlspecialchars($payment_date ?? '') ?></strong><br>
                    via <strong><?= htmlspecialchars($payment_method ?? '') ?></strong> has been recorded.
                </p>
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

            function search(input) {
                var table = document.getElementById('paymentHistory');

                if (input.length === 0) {
                    document.getElementById('results').innerHTML = "";
                    table.style.display = 'table';
                    return;
                }

                table.style.display = 'none';

                var xhr = new XMLHttpRequest();
                xhr.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById('results').innerHTML = this.responseText;
                    }
                }
                xhr.open('GET', 'actions_payments/search.php?keyword=' + encodeURIComponent(input), true);
                xhr.send();
            }


            const burgerBtn = document.getElementById('burgerBtn');
            const sidebar = document.querySelector('.sidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');

            burgerBtn.addEventListener('click', () => {
                sidebar.classList.toggle('active');
                sidebarOverlay.classList.toggle('active');
            });

            sidebarOverlay.addEventListener('click', () => {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
            });

        </script>
    </body>
</html>
