<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>CTRL+Room</title>
        <link rel="stylesheet" href="css/dashboard.css">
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
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTxz7qJ9pU6Xj2EJKaRDVz-9Bd0xh2LnMklGw&s" alt="landlord profile">
                <h2>Welcome, Pareng Student!</h2>
                <button id="burger-btn" class="burger-btn">&#9776;</button>
            </div>
            
            <!-- Sidebar Overlay -->
            <div id="sidebar-overlay" class="sidebar-overlay"></div>

                <div class="div3">
                    <div class="card-header">
                        <h4>Total Payment</h4>
                    </div>
                    <div class="card-body">
                        <h1>Php 12,000</h1>
                    </div>
                    <div class="card-footer">
                        <a href="payments.php">View History</a>
                    </div>
                </div>

                <div class="div4">
                    <div class="card-header">
                        <h4>Balance</h4>
                    </div>
                    <div class="card-body">
                        <h1>Php 2,500</h1>
                    </div>
                    <div class="card-footer">
                        <a href="#">View</a>
                    </div>
                </div>

                <div class="div5">
                    <div class="card-header">
                        <h4>Payments</h4>
                        <p>As of April 28, 2025</p>
                    </div>
                    <div class="card-body">
                        <h1>Php 33,500.00</h1>
                    </div>
                    <div class="card-footer">
                        <a href="#">View List</a>
                    </div>
                </div>

                <div class="div6">
                    <h4>Notifications</h4>

                    <div class="notification-card">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTxz7qJ9pU6Xj2EJKaRDVz-9Bd0xh2LnMklGw&s" alt="landlord profile">
                        <div class="notification-text">
                            <h5>Payment Due Date Approaching!</h5>
                            <p>Payment is due on Monday, May 19,  2025.</p>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </body>
    <script>
        const burgerBtn = document.getElementById('burger-btn');
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        burgerBtn.addEventListener('click', () => {
            sidebar.classList.add('show');
            overlay.classList.add('show');
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    </script>

</html>
