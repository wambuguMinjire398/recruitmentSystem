<?php
include_once 'header.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/loginstyle.css">
</head>
<body>
    <div class="center">
        <h1>Login</h1>
        <form action="../include/login.inc.php" method="post">
            <!--username/ Email -->
            <div class="txt_field">
                    <input type="text" name = "username" placeholder= "Enter username/email">
                    <span></span>
                    <label for="">Username/Email</label>
                </div>
            
                <!-- password -->
                <div class="txt_field">
                    <input type="password" name = "pass" placeholder= "Enter password">
                    <span></span>
                    <label for="">Password</label>
                </div>

            <!-- <button class="login" name="login-submit">Login</button> -->


            <input type="submit" name = "submit" value="login">
            <!-- <button type="submit" name= "submit">Login</button> -->

            <div class="signup_link">
            <a href="signup.php" class= "header-signup">Signup</a>
            </div>
        </form>
    </div>

    <?php
        if (isset($_GET["error"])) {
            if ($_GET["error"] == "emptyinput") {
                echo "<p>Fill in all fields</p>";
            }
            elseif ($_GET["error"] == "wronglogin") {
                echo "<p>Incorrect login info</p>";   
            }
            
        }                
    ?>
</body>
</html>