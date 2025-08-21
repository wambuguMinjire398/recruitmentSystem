<?php

session_start();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>managing applicants</title>
    <link rel="stylesheet" href="../css/viewApply.css" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor"
      crossorigin="anonymous"/>
  </head>
  <body>
    
    <!--header-->
  <section id="header">
<div class="menu-bar">
        <nav class="navbar navbar-expand-lg navbar-light">
          
            <div class="container-fluid">
              <a class="navbar-brand" href="#">Better Life</a>
              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
              </button>
              <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                
                <ul class="navbar-nav">

                  <li class="nav-item"><a class="nav-link active" aria-current="page" href="../login/home.php">Home</a></li>
                  <li class="nav-item"><a class="nav-link" href="../admin/admin_staff.php">Manage Staff</a></li>
                  <li class="nav-item"><a class="nav-link active" aria-current="page" href="../php/index.php">All Jobs</a></li>

                  <?php
                    if (isset($_SESSION["usersUid"])) {
                        // echo '<li class="nav-item"> <a class="nav-link" href="profile.php">profile page</a></li>';
                        echo '<li class="nav-item"> <a class="nav-link" href="../include/logout.inc.php">Logout</a></li>';
                       
                        
                    }
                    else
                    {
                        echo '<li class="nav-item"> <a class="nav-link" href="../login/login.php">Login</a></li>';
                        echo '<li class="nav-item"><a class="nav-link" href="../login/signup.php">Signup</a></li>';
                    }
                  ?>

                </ul>
              </div>
            </div>
          </nav>
                