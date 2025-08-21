<?php
  $servername = "localhost";
  $userName = "root";
  $password = "";
  $dbname = "hospitaldb";

    $conn = mysqli_connect($servername, $userName, $password, $dbname);

    if(!$conn) {
        die("connection failed:". mysqli_connection_error());
    }