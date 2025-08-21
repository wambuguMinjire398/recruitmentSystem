<?php

if (isset($_POST["submit"])) {

    $name = $_POST["name"];
    $email= $_POST["email"];
    $username = $_POST["username"];
    $pass = $_POST["pass"];
    $confirmpass = $_POST["confirmPass"];

    require_once '../include/connectdb.php';
    require_once '../login/functions.inc.php';

    if (emptyInputSignup($name, $email, $username, $pass, $confirmpass)
     !== false) {
        header("location: ../login/signup.php?error=emptyinput");
        exit();
    }
    // problems...
    if (invalidUsername($username) !== false) {
       header("location: ../login/signup.php?error=invalidusername");
       exit();
   }
//    check later
   if (invalidEmail( $email)!== false) {
      header("location: ../login/signup.php?error=invalidemail");
      exit();
  }
  if (passMatch($pass, $confirmpass) !== false) {
     header("location: ../login/signup.php?error=passwordsdontmatch");
     exit();
 }
 if (usernameExists($conn, $username, $email) !== false) {
    header("location: ../login/signup.php?error=usernametaken");
    exit();
}
 
  
createUser($conn, $name, $email, $username, $pass);
   

}
else {
    header("location: ../login/signup.php");
    exit();
}