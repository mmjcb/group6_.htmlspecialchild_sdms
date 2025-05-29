<?php
require_once '../student_session.php';
require_once '../dbconn.php';
$conn = connectToDatabase(3306);

$show_success_modal = false;

// Check if the success notification is set in the URL
if (basename($_SERVER['PHP_SELF']) === 'settings.php' && isset($_GET['notif_success']) && $_GET['notif_success'] == 1) {
    $show_success_modal = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>CTRL+Room</title>
    <link rel="stylesheet" href="css/settings.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="icon" type="image/x-icon" href="/images/favicon.png" />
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
            <h2><i class="fa-solid fa-gear"></i> Settings</h2>
            <button class="burger-btn" id="burgerBtn" aria-label="Menu">
                <i class="fa fa-bars"></i>
            </button>
        </div>

        <div id="sidebarOverlay" class="overlay hidden"></div>

        <div class="div3">

            <!-- Password -->
            <div class="settings-card-item">
                <i class="fa-solid fa-shield-halved"></i><strong>Security</strong>
                <div class="settings-buttons">
                    <button id="openPasswordModalBtn" class="open-password-modal-btn">Change Password</button>
                </div>
            </div>

            <!-- Notifications -->
<!--            <div class="settings-card-item">-->
<!--                <i class="fa-solid fa-bell"></i><strong>Notifications</strong>-->
<!--                <form id="notificationForm" method="POST" action="save_notifications.php">-->
<!--                    <div class="notification-option">-->
<!--                        <label for="email">Email Notifications</label>-->
<!--                        <input type="checkbox" id="email" name="email" />-->
<!--                    </div>-->
<!---->
<!--                    <div class="notification-option">-->
<!--                        <label for="sms">SMS Notifications</label>-->
<!--                        <input type="checkbox" id="sms" name="sms" />-->
<!--                    </div>-->
<!---->
<!--                    <div class="notification-option">-->
<!--                        <label for="app">In-App Notifications</label>-->
<!--                        <input type="checkbox" id="inapp" name="app" />-->
<!--                    </div>-->
<!---->
<!--                    <div class="button-wrapper">-->
<!--                        <button class="save-btn" type="submit">-->
<!--                            Save Preferences-->
<!--                        </button>-->
<!--                    </div>-->
<!--                </form>-->
<!--            </div>-->

            <!-- Payment Settings -->
            <div class="settings-card-item">
                <i class="fa-solid fa-credit-card"></i><strong>Payment Settings</strong>

                <div style="margin-top:30px; margin-left: 35px;">
                    <button id="openSetupModalBtn" class="setup-btn" type="button">
                        Setup Payment Account
                    </button>
                </div>

                <div id="setupAccountModal" class="modal" style="display:none;">
                    <div class="modal-content">
                        <span class="close" id="closeSetupModal">&times;</span>
                        <h3>Setup Payment Account</h3>

                        <form id="setupAccountForm" method="POST" action="save_payment_account.php">
                            <div class="modal-option" style="flex-direction: column; align-items: flex-start; gap: 8px;">
                                <label for="modalPaymentMethod" style="font-weight: 600; text-align: center;">Payment Method</label>
                                <select id="modalPaymentMethod" name="payment_method" required
                                        style="padding: 8px; width: 100%; max-width: 300px; border-radius: 4px; border: 1px solid #ccc;">
                                    <option value="" disabled selected>Select payment method</option>
                                    <option value="credit_card">Credit Card</option>
                                    <option value="debit_card">Debit Card</option>
                                    <option value="paypal">PayPal</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="gcash">GCash</option>
                                </select>
                            </div>

                            <div id="modalCardFields" style="display: none; flex-direction: column; gap: 10px; max-width: 300px; margin-left: 20px;">
                                <label for="modalCardNumber" style="font-weight: 600;">Card Number</label>
                                <input type="text" id="modalCardNumber" name="card_number" placeholder="Enter card number" style="padding: 8px; border-radius: 4px; border: 1px solid #ccc;" />

                                <label for="modalExpiryDate" style="font-weight: 600;">Expiry Date</label>
                                <input type="month" id="modalExpiryDate" name="expiry_date" style="padding: 8px; border-radius: 4px; border: 1px solid #ccc;" />

                                <label for="modalCvv" style="font-weight: 600;">CVV</label>
                                <input type="password" id="modalCvv" name="cvv" placeholder="CVV" maxlength="4" style="padding: 8px; border-radius: 4px; border: 1px solid #ccc;" />
                            </div>

                            <div id="modalPaypalFields" style="display: none; flex-direction: column; gap: 10px; max-width: 300px; margin-left: 20px;">
                                <label for="modalPaypalEmail" style="font-weight: 600;">PayPal Email</label>
                                <input type="email" id="modalPaypalEmail" name="paypal_email" placeholder="Enter your PayPal email" style="padding: 8px; border-radius: 4px; border: 1px solid #ccc;" />
                            </div>

                            <div id="modalBankTransferFields" style="display: none; flex-direction: column; gap: 10px; max-width: 300px; margin-left: 20px;">
                                <label for="modalBankName" style="font-weight: 600;">Bank Name</label>
                                <input type="text" id="modalBankName" name="bank_name" placeholder="Enter bank name" style="padding: 8px; border-radius: 4px; border: 1px solid #ccc;" />

                                <label for="modalAccountNumber" style="font-weight: 600;">Account Number</label>
                                <input type="text" id="modalAccountNumber" name="account_number" placeholder="Enter account number" style="padding: 8px; border-radius: 4px; border: 1px solid #ccc;" />
                            </div>

                            <div id="modalGcashFields" style="display: none; flex-direction: column; gap: 10px; max-width: 300px; margin-left: 20px;">
                                <label for="modalGcashAccount" style="font-weight: 600;">GCash Account Number</label>
                                <input type="text" id="modalGcashAccount" name="gcash_account" placeholder="Enter your GCash number" style="padding: 8px; border-radius: 4px; border: 1px solid #ccc;" />
                            </div>

                            <div class="button-row" style="font-style: normal; margin-top: 10px">
                                <button type="submit" class="save-btn">
                                    Save Account
                                </button>
                                <button type="button" id="closeSetupBtn" class="save-btn">
                                    Cancel
                                </button>

                            </div>
                        </form>
                    </div>

                </div>

                <form id="paymentSettingsForm" method="POST" action="save_payment_settings.php" style="margin-top: 15px;">
                    <div class="notification-option" style="justify-content: flex-start; gap: 10px;">
                        <input type="checkbox" id="autoPay" name="auto_pay" style="width: auto; height: auto;" />
                        <label for="autoPay" style="font-weight: 600; margin: 0;">Enable Auto Payment</label>
                    </div>
                </form>
            </div>

            <!-- Language Settings -->
            <div class="settings-card-item">
                <i class="fa-solid fa-language"></i><strong> Language Preference</strong>
                <form id="languageForm">
                    <div class="notification-option">
                        <label for="languageSelect">Choose Language:</label>
                        <select id="languageSelect" name="language">
                            <!-- Will be dynamically populated -->
                        </select>
                    </div>
                    <div class="button-wrapper">
                        <button class="save-btn" type="submit">
                            Save Language
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- PASSWORD MODAL -->
<div id="passwordModal" class="modal">
    <div class="modal-content">
        <span class="close" id="closePasswordModal">&times;</span>
        <h3>Change Password</h3>

        <input type="password" id="currentPassword" placeholder="Enter current password" required>
        <input type="password" id="newPassword" placeholder="Enter new password" required>
        <input type="password" id="confirmPassword" placeholder="Re-enter new password" required>

        <div id="passwordError" style="color: #dc3545; font-size: 14px; margin-top: -10px;"></div>
        <div id="passwordSuccess" style="color: #28a745; font-size: 14px; margin-top: 5px;"></div>

        <div class="button-row">
            <button id="changePassword">Change Password</button>
            <button id="cancelPasswordChange">Cancel</button>
        </div>
    </div>
</div>


<!-- Success Modal -->
<div id="successModal" class="modal" style="display: none;">
    <div class="modal-content" style="text-align: center;">
        <span class="close" onclick="closeSuccessModal()">&times;</span>
        <i
                class="fa-solid fa-circle-check"
                style="font-size: 90px; color: #28a745; margin-bottom: 10px;"
        ></i>
        <h3>Preferences Saved!</h3>
        <p>Your notification preferences have been successfully updated.</p>
    </div>
</div>

<!-- Error Modal -->
<div id="errorModal" class="modal" style="display: none;">
    <div class="modal-content" style="text-align: center;">
        <span class="close" onclick="closeErrorModal()">&times;</span>
        <i
                class="fa-solid fa-exclamation-triangle"
                style="font-size: 90px; color: #dc3545; margin-bottom: 10px;"
        ></i>
        <h3>Error!</h3>
        <p>You must select at least one notification option.</p>
    </div>
</div>

<!-- Payment Success Modal -->
<div id="paymentSuccessModal" class="modal" style="display: none;">
    <div class="modal-content" style="text-align: center;">
        <span class="close" onclick="closePaymentSuccessModal()">&times;</span>
        <i class="fa-solid fa-circle-check" style="font-size: 90px; color: #28a745; margin-bottom: 10px;"></i>
        <h3>Payment Settings Saved!</h3>
        <p>Your payment preferences have been successfully updated.</p>
    </div>
</div>

<!-- Language Success Modal -->
<div id="languageSuccessModal" class="modal" style="display: none;">
    <div class="modal-content" style="text-align: center;">
        <span class="close" onclick="closeLanguageSuccessModal()">&times;</span>
        <i class="fa-solid fa-circle-check" style="font-size: 90px; color: #28a745; margin-bottom: 10px;"></i>
        <h3>Language Preference Saved!</h3>
        <p>Your preferred language has been saved successfully.</p>
    </div>
</div>

<!-- Logout Confirmation Modal -->
<div id="logoutModal" class="modal" style="display: none;">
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
    // PASSWORD MODAL
    const passwordModal = document.getElementById("passwordModal");
    const openPasswordModalBtn = document.getElementById("openPasswordModalBtn");
    const closePasswordModalBtn = document.getElementById("closePasswordModal");
    const cancelPasswordChange = document.getElementById("cancelPasswordChange");

    openPasswordModalBtn.addEventListener("click", () => {
        passwordModal.style.display = "block";
    });

    closePasswordModalBtn.addEventListener("click", () => {
        passwordModal.style.display = "none";
    });

    cancelPasswordChange.addEventListener("click", () => {
        passwordModal.style.display = "none";
    });

    window.addEventListener("click", (event) => {
        if (event.target === passwordModal) {
            passwordModal.style.display = "none";
        }
    });

    document.getElementById("changePassword").addEventListener("click", () => {
        const currentPassword = document.getElementById("currentPassword").value;
        const newPassword = document.getElementById("newPassword").value;
        const confirmPassword = document.getElementById("confirmPassword").value;
        const errorDiv = document.getElementById("passwordError");
        const successDiv = document.getElementById("passwordSuccess");

        errorDiv.textContent = "";
        successDiv.textContent = "";

        if (newPassword !== confirmPassword) {
            errorDiv.textContent = "New passwords do not match.";
            return;
        }

        fetch("change_password.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `current_password=${encodeURIComponent(currentPassword)}&new_password=${encodeURIComponent(newPassword)}`
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    successDiv.textContent = data.message;
                    setTimeout(() => {
                        passwordModal.style.display = "none";
                    }, 1500);
                } else {
                    errorDiv.textContent = data.message;
                }
            })
            .catch(() => {
                errorDiv.textContent = "An error occurred. Please try again.";
            });
    });


    const burgerBtn = document.getElementById("burgerBtn");
    const sidebar = document.querySelector(".sidebar");
    const sidebarOverlay = document.getElementById("sidebarOverlay");

    burgerBtn.addEventListener("click", () => {
        sidebar.classList.add("active");
        sidebarOverlay.classList.add("active");
    });

    sidebarOverlay.addEventListener("click", () => {
        sidebar.classList.remove("active");
        sidebarOverlay.classList.remove("active");
    });

    function closeSuccessModal() {
        document.getElementById("successModal").style.display = "none";
    }

    function closeErrorModal() {
        document.getElementById("errorModal").style.display = "none";
    }

    window.onclick = function (event) {
        const successModal = document.getElementById("successModal");
        const errorModal = document.getElementById("errorModal");
        if (event.target === successModal) {
            successModal.style.display = "none";
        }
        if (event.target === errorModal) {
            errorModal.style.display = "none";
        }
    };

    <?php if ($show_success_modal): ?>
    window.onload = function () {
        document.getElementById("successModal").style.display = "block";
    };
    <?php endif; ?>

    if (window.location.search.includes('notif_success=1')) {
        window.history.replaceState(null, null, window.location.pathname);
    }

    document.getElementById('notificationForm').addEventListener('submit', function(event) {
        const emailCheckbox = document.getElementById('email').checked;
        const smsCheckbox = document.getElementById('sms').checked;
        const appCheckbox = document.getElementById('inapp').checked;

        if (!emailCheckbox && !smsCheckbox && !appCheckbox) {
            event.preventDefault(); // Prevent form submission
            document.getElementById("errorModal").style.display = "block"; // Show error modal
        }
    });

    // PAYMENT SETTINGS
    const openSetupModalBtn = document.getElementById('openSetupModalBtn');
    const setupAccountModal = document.getElementById('setupAccountModal');
    const closeSetupModalSpan = document.getElementById('closeSetupModal');
    const closeSetupBtn = document.getElementById('closeSetupBtn');

    const paymentMethodSelect = document.getElementById('modalPaymentMethod');

    const cardFields = document.getElementById('modalCardFields');
    const paypalFields = document.getElementById('modalPaypalFields');
    const bankFields = document.getElementById('modalBankTransferFields');
    const gcashFields = document.getElementById('modalGcashFields');

    function hideAllPaymentFields() {
        cardFields.style.display = 'none';
        paypalFields.style.display = 'none';
        bankFields.style.display = 'none';
        gcashFields.style.display = 'none';
    }

    function showFieldsForMethod(method) {
        hideAllPaymentFields();
        switch (method) {
            case 'credit_card':
            case 'debit_card':
                cardFields.style.display = 'flex';
                break;
            case 'paypal':
                paypalFields.style.display = 'flex';
                break;
            case 'bank_transfer':
                bankFields.style.display = 'flex';
                break;
            case 'gcash':
                gcashFields.style.display = 'flex';
                break;
            default:
                // no fields shown
                break;
        }
    }

    openSetupModalBtn.addEventListener('click', () => {
        setupAccountModal.style.display = 'block';
    });

    closeSetupModalSpan.addEventListener('click', () => {
        setupAccountModal.style.display = 'none';
        paymentMethodSelect.value = '';
        hideAllPaymentFields();
    });

    closeSetupBtn.addEventListener('click', () => {
        setupAccountModal.style.display = 'none';
        paymentMethodSelect.value = '';
        hideAllPaymentFields();
    });

    paymentMethodSelect.addEventListener('change', () => {
        showFieldsForMethod(paymentMethodSelect.value);
    });

    //LANGUAGE SETTINGS
    fetch("https://libretranslate.com/languages")
    .then(response => response.json())
    .then(data => {
    const select = document.getElementById("languageSelect");
    data.forEach(lang => {
    const option = document.createElement("option");
    option.value = lang.code;
    option.textContent = lang.name;
    select.appendChild(option);
    });

    // Optionally preselect saved language from session/localStorage
    const savedLang = localStorage.getItem('preferredLanguage');
    if (savedLang) {
    select.value = savedLang;
    }
    });

    // Save selected language
    document.getElementById("languageForm").addEventListener("submit", function(e) {
    e.preventDefault();
    const selectedLang = document.getElementById("languageSelect").value;

    // Save to localStorage or send to backend
    localStorage.setItem('preferredLanguage', selectedLang);

    // Show a success message or modal
    alert("Language preference saved!");
    });

    fetch("https://libretranslate.com/translate", {
        method: "POST",
        body: JSON.stringify({
            q: "Hello world",
            source: "en",
            target: "es", // or user-selected
            format: "text"
        }),
        headers: { "Content-Type": "application/json" }
    })
        .then(res => res.json())
        .then(data => console.log(data.translatedText));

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


</body>
</html>
