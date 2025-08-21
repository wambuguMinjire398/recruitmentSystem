<?php

if (isset($_POST["submit"])) {
    
    $username = $_POST["username"];
    $pass = $_POST["pass"];

    require_once '../include/connectdb.php';
    require_once '../login/functions.inc.php';

    if (emptyInputLogin($username, $pass) !== false) {
       header("location: ../login/login.php?error=emptyinput");
       exit();
   }

   loginUser($conn, $username, $pass);

}
else {
    header("location: ../login/login.php");
    exit();
}