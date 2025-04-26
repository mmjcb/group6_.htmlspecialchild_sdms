<?php 
// You can add PHP logic here later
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
            <img src="/images/ctrlroom l.png" alt="">
            <h2>Student Login</h2>
            <form action="" method="post">
                <input type="text" id="username" name="username" placeholder="Student ID"><br><br>
                <input type="password" id="password" name="password" placeholder="Passwword"><br><br>
                
                <div class="options-row">
                    <label><input type="checkbox" name="remember"> Remember Me</label>
                    <a href="#">Forgot Password?</a>
                </div>
                <input type="submit" value="Log In">
            </form>
        </div>

    </body>
</html>
