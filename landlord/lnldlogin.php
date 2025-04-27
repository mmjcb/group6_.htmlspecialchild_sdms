<?php
$defaultUsername = "Landlord123";
$defaultPassword = "SecretPass";

$escapedUsername = htmlspecialchars($defaultUsername);
$escapedPassword = htmlspecialchars($defaultPassword);

$usernameError = '';
$passwordError = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $inputUsername = isset($_POST['username']) ? $_POST['username'] : '';
    $inputPassword = isset($_POST['password']) ? $_POST['password'] : '';

    if ($inputUsername !== $defaultUsername) {
        $usernameError = "Invalid Landlord ID.";
    }

    if ($inputPassword !== $defaultPassword) {
        $passwordError = "Invalid Password.";
    }

    if (empty($usernameError) && empty($passwordError)) {
        header("Location: dashboard.php");
        exit();
    }
} else {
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
        <div class="input-group">
            <input type="text" id="username" name="username" placeholder="Landlord ID" value="<?= htmlspecialchars($inputUsername) ?>">
            <?php if ($usernameError): ?>
                <p class="error-message"><?= htmlspecialchars($usernameError) ?></p>
            <?php endif; ?>
        </div>

        <div class="input-group">
            <input type="password" id="password" name="password" placeholder="Password" value="<?= htmlspecialchars($inputPassword) ?>">
            <?php if ($passwordError): ?>
                <p class="error-message"><?= htmlspecialchars($passwordError) ?></p>
            <?php endif; ?>
        </div>

        <div class="options-row">
            <label><input type="checkbox" name="remember"> Remember Me</label>
            <a href="#">Forgot Password?</a>
        </div>

        <input type="submit" value="Log In">
    </form>
</div>

</body>
</html>
