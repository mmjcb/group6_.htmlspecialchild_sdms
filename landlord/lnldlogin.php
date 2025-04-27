<?php
// Set default values
$defaultUsername = "Landlord123";
$defaultPassword = "SecretPass";

// Escape values for output (to prevent XSS vulnerabilities)
$escapedUsername = htmlspecialchars($defaultUsername);
$escapedPassword = htmlspecialchars($defaultPassword);

// Initialize error messages
$usernameError = '';
$passwordError = '';

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $inputUsername = isset($_POST['username']) ? $_POST['username'] : '';
    $inputPassword = isset($_POST['password']) ? $_POST['password'] : '';

    // Validate credentials
    if ($inputUsername !== $defaultUsername) {
        $usernameError = "Invalid Landlord ID.";
    }

    if ($inputPassword !== $defaultPassword) {
        $passwordError = "Invalid Password.";
    }

    // If both inputs are correct, redirect to dashboard
    if (empty($usernameError) && empty($passwordError)) {
        header("Location: dashboard.php");
        exit(); // Always call exit after header redirect
    }

} else {
    // Set input values to empty strings if the form hasn't been submitted
    $inputUsername = '';
    $inputPassword = '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CTRL+Room | Landlord Log In</title>
    <link rel="stylesheet" href="css/landlordlogin.css">
    <link rel="icon" type="image/x-icon" href="/images/favicon.png">
</head>

<body>

<div class="login-container">
    <img src="/images/ctrlroom l.png" alt="CTRL+Room Logo">
    <h2>Landlord Login</h2>

    <form action="" method="post">
        <input type="text" id="username" name="username" placeholder="Landlord ID" value="<?= $inputUsername ?>"><br><br>
        <?php if ($usernameError): ?>
            <p style="color: red;"><?= htmlspecialchars($usernameError) ?></p>
        <?php endif; ?>

        <input type="password" id="password" name="password" placeholder="Password" value="<?= $inputPassword ?>"><br><br>
        <?php if ($passwordError): ?>
            <p style="color: red;"><?= htmlspecialchars($passwordError) ?></p>
        <?php endif; ?>

        <div class="options-row">
            <label><input type="checkbox" name="remember"> Remember Me</label>
            <a href="#">Forgot Password?</a>
        </div>
        <input type="submit" value="Log In">
    </form>
</div>

</body>
</html>
