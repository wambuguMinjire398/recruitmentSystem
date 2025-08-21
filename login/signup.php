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
            <h1>Signup</h1>
            <form action="../include/signup.inc.php" method="POST">
            
            <!--full name -->
            <div class="txt_field">
                    <input type="text" name = "name" placeholder= "Enter your full name">
                    <span></span>
                    <label for="">Enter your name</label>
                </div>

            <!-- email -->
             <div class="txt_field">
                    <input type="text" name = "email" placeholder= "Enter email">
                    <span></span>
                    <label for="">Enter Email</label>
            </div>
            
            <!-- username -->
                <div class="txt_field">
                    <input type="text" name = "username" placeholder= "enter username" >
                    <span></span>
                    <label for="">Enter Username</label>
                </div> 

                <!-- password -->
                <div class="txt_field">
                    <input type="password" name = "pass" placeholder= "Enter username/email">
                    <span></span>
                    <label for="">Password</label>
                </div>


                <!-- confirm password -->
                <div class="txt_field">
                    <input type="password" name = "confirmPass" placeholder= "Repeat password">
                    <span></span>
                    <label for="">Confirm Password</label>
                </div>

                <input type="submit" name="submit">

                <!-- <button type= "submit" name= "submit">Signup</button> -->
            
            </form>
    </div>

    <?php
        if (isset($_GET["error"])) {
            if ($_GET["error"] == "emptyinput") {
                echo "<p>Fill in all fields</p>";
            }
            elseif ($_GET["error"] == "invalidusername") {
                echo "<p>choose a proper username</p>";   
            }
            elseif ($_GET["error"] == "invalidemail") {
                echo "<p>choose a proper email</p>";   
            }
            elseif ($_GET["error"] == "passwordsdontmatch") {
                echo "<p>passwords don't match</p>";   
            }
            elseif ($_GET["error"] == "stmtfailed") {
                echo "<p>Something went wrong, try again</p>";   
            }
            elseif ($_GET["error"] == "usernametaken") {
                echo "<p>username already taken</p>";   
            }
            elseif ($_GET["error"] == "none") {
                echo "<p>you have signed up</p>";   
            }
            
        }                
    ?>
            
</body>
</html>