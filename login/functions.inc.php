<?php

// empty fields
function emptyInputSignup($name,  $email, $username, $pass, $confirmpass)
{
    $result;
    if (empty($name) || empty($email) || empty($username) || empty($pass) || empty($confirmpass)) {
        $result = true;
    }
    else
    {
        $result = false;
    }
    return $result;
}

// invalid username
function invalidUsername($username) 
{
    if (!preg_match("/^[a-zA-Z0-9]*$/", $username)) {
        $result = true;
    }
    else {
        $result = false;
    }
    return $result;
}

// invalid email
function invalidEmail( $email)
{
    $result;
if (!filter_var($email, FILTER_VALIDATE_EMAIL))
{
    $result = true;
    }
    else
    {
        $result = false;
    }
    return $result;
}

// MATCH PASSWORDS
function passMatch($pass, $confirmpass)
{
if ($pass !== $confirmpass)
{
    $result = true;
    }
    else
    {
        $result = false;
    }
    return $result;
}

// checking for existing username
function usernameExists($conn, $username, $email)
{
    $sql = "SELECT * FROM adminusers WHERE usersUid = ? OR usersEmail = ?;";
    $stmt = mysqli_stmt_init($conn);
    
    if (!mysqli_stmt_prepare($stmt, $sql)) 
    {
        header("location: ../login/signup.php?error=stmtfailed");
        exit();
    }

    mysqli_stmt_bind_param($stmt, "ss", $username, $email);
    mysqli_stmt_execute($stmt);

    $resultData = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($resultData)) {
        return $row;
    }
    else {
        $result = false;
        return $result;
    }

    mysqli_stmt_close($stmt);
}

// INSERT DATA TO DB
function createUser($conn, $name, $email, $username, $pass)

{
    $sql = "INSERT INTO adminusers (usersName, usersEmail, usersUid, usersPass) 
    VALUES (?, ?, ?, ?);";

    $stmt = mysqli_stmt_init($conn);
    
    if (!mysqli_stmt_prepare($stmt, $sql)) 
    {
        header("location: ../login/signup.php?error=stmtfailed");
        exit();
    }

    $hashedpass = password_hash($pass, PASSWORD_DEFAULT);

    mysqli_stmt_bind_param($stmt, "ssss", $username, $email,  $username, $hashedpass);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("location: ../login/signup.php?error=none");
    exit();
}

// login
// empty fields
function emptyInputLogin($username, $pass)
{
    $result;
    if (empty($username) || empty($pass) ) {
        $result = true;
    }
    else
    {
        $result = false;
    }
    return $result;
}

function loginUser($conn, $username, $pass)
{
    $usernameExists = usernameExists($conn, $username, $username);

// error handler
    if ($usernameExists === false ) {
        header("Location: ../login/login.php?error=wronglogin");
        exit();
    }
// check if error
    $passhashed = $usernameExists["usersPass"];
    $checkPass = password_verify($pass, $passhashed);

    if ($checkPass === false) {
        header("Location: ../login/login.php?error=wronglogin");
        exit();
 
    }
    elseif ($checkPass === true) {
        session_start();
        // check later
        $_SESSION["usersId"] = $usernameExists["usersId"];
        $_SESSION["usersUid"] = $usernameExists["usersUid"];


        // return to dashboard page
        header("Location: ../login/home.php");
        exit();

    }

}

