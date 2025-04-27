<?php
$defaultId = " ";
$defaultPassword = " ";

$idError = '';
$passwordError = '';
$showErrors = false;

$inputId = '';
$inputPassword = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $inputId = isset($_POST['id']) ? trim($_POST['id']) : '';
    $inputPassword = isset($_POST['password']) ? trim($_POST['password']) : '';

    if ($inputId === $defaultId && $inputPassword === $defaultPassword) {
        header("Location: dashboard.php");
        exit();
    } else {
        $showErrors = true;

        if ($inputId !== $defaultId) {
            $idError = "Invalid Student ID.";
        }

        if ($inputPassword !== $defaultPassword) {
            $passwordError = "Invalid Password.";
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $inputId = '';
    $inputPassword = '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CTRL+Room | Student Log In</title>
    <link rel="stylesheet" href="css/studentlogin.css">
    <link rel="icon" type="image/x-icon" href="/images/favicon.png">
</head>

<body>

<div class="login-container">
    <img src="/images/ctrlroom l.png" alt="CTRL+Room Logo">
    <h2>Student Login</h2>

    <form action="" method="post">
        <div class="input-group">
            <input type="text" id="id" name="id" placeholder="Student ID" value="<?= htmlspecialchars($inputId) ?>">
            <?php if ($showErrors && $idError): ?>
                <p class="error-message"><?= htmlspecialchars($idError) ?></p>
            <?php endif; ?>
        </div>

        <div class="input-group">
            <input type="password" id="password" name="password" placeholder="Password">
            <?php if ($showErrors && $passwordError): ?>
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
