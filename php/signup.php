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
                <!-- username -->
                <div class="txt_field">
                    <input type="text" name = "uid" placeholder = "Username">
                    <span></span>
                    <label for="">Username</label>
                </div>

                <!-- email -->
                <div class="txt_field">
                    <input type="text" name = "mail" placeholder = "email">
                    <span></span>
                    <label for="">Email</label>
                </div>

                <!-- password -->
                <div class="txt_field">
                    <input type="password" name = "pwd" placeholder = "password">
                    <span></span>
                    <label for="">Password</label>
                </div>


                <!-- password repeat -->
                <div class="txt_field">
                    <input type="password" name = "pwd-repeat" placeholder = "Repeat password">
                    <span></span>
                    <label for="">Password</label>
                </div>

                <!-- signup -->
                <!-- <button class="submit" name = "signup-submit">Signup</button> -->
                <input type="submit" name="signup-submit" >

              
            
            </form>
        
    </div>
</body>
</html>