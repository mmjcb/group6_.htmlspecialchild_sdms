<?php
    $defaultId = "student123";
    $defaultPassword = "student";

    $idError = '';
    $passwordError = '';
    $showErrors = false;

    $inputId = '';
    $inputPassword = '';

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id']) && isset($_POST['password'])) {
        $inputId = trim($_POST['id']);
        $inputPassword = trim($_POST['password']);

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
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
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
