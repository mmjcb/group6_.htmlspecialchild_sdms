<?php

include '../dbconn.php';

$stmt = $GLOBALS['conn']->prepare("SELECT * FROM payment");
$stmt->execute();
$result = $stmt->fetchAll();

?>

<script>
    function search(input){
        var table = document.getElementById('paymentHistory');

        if(input.length === 0) {
            document.getElementById('results').innerHTML = "";
            table.style.display = 'table';
            return;
        }

        table.style.display = 'none';

        var xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function() {
            if(this.readyState==4 && this.status==200){
                document.getElementById('results').innerHTML =
                    this.responseText;
            }
        }
        xhr.open('GET','actions_payments/search.php?keyword='+input,true);
        xhr.send();
    }
</script>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CTRL+Room</title>
    <link rel="stylesheet" href="css/studentpayments.css">
    <link rel="icon" type="image/x-icon" href="/images/favicon.png">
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
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTxz7qJ9pU6Xj2EJKaRDVz-9Bd0xh2LnMklGw&s" alt="student profile" />
                <h2>Payment History</h2>
            </div>

            <div class="header-bar">
                <form action="actions_payments/search.php" method="GET" class="search-bar" style="display:flex; gap: 8px; align-items:center;">
                    <input
                            type="text"
                            name="search"
                            placeholder="Search by date..."
                            onkeyup="search(this.value)"
                            value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
<!--                            aria-label="Search payment"-->
                    <button type="submit">Search</button>
                </form>
            </div>

            <table id="paymentHistory">
                <thead>
                <tr>
                    <th>Payment ID</th>
                    <th>Date of Payment</th>
                    <th>Payment Amount</th>
                    <th>Payment Method</th>
<!--                    <th>Reference Number</th>-->
                </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>PMT001</td>
                        <td>05/20/2025</td>
                        <td>Php 2,500.00</td>
                        <td>Cash</td>
<!--                        <td>N/A</td>-->
                    </tr>

                    <?php foreach ($result as $data) { ?>
                        <tr>
                            <td><?=htmlspecialchars($data['payment_id'])?></td>
                            <td><?=htmlspecialchars($data['payment_date'])?></td>
                            <td><?=htmlspecialchars($data['payment_amount'])?></td>
                            <td><?=htmlspecialchars($data['payment_method'])?></td>
<!--                            <td>--><?php //=htmlspecialchars($data['payment_refNum'])?><!--</td>-->
                        </tr>
                    <?php } ?>

                </tbody>
            </table>
        </div>




<!--        <footer>-->
<!--            &copy; 2025 CTRL+Room. All rights reserved.-->
<!--        </footer>-->
    </div>

</body>
</html>
