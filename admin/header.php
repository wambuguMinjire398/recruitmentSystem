<?php

session_start();
?>

<!DOCTYPE html>
 <html>
<head>
    <title>
        hospital recruiting system
    </title>
    <!--to keep website responsive-->
    <meta name ="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/styles.css">
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.1.1/css/fontawesome.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.2/font/bootstrap-icons.css">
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
                  <li class="nav-item"><a class="nav-link active" aria-current="page" href="../php/index.php">All Jobs</a></li>
                  <li class="nav-item"><a class="nav-link" href="../admin/admin_staff.php">Manage Staff</a></li>
                  <?php
                    if (isset($_SESSION["usersUid"])) {
                        // echo '<li class="nav-item"> <a class="nav-link" href="profile.php">profile page</a></li>';
                        echo '<li class="nav-item"> <a class="nav-link" href="../include/logout.inc.php">Logout</a></li>';
                       
                        
                    }
                    else
                    {
                        echo '<li class="nav-item"> <a class="nav-link" href="login.php">Login</a></li>';
                        echo '<li class="nav-item"><a class="nav-link" href="signup.php">Signup</a></li>';
                    }
                  ?>

                </ul>
              </div>
            </div>
          </nav>
                </div>