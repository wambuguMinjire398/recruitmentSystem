
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>admin-site</title>
    <link rel="stylesheet" href="../css/viewApply.css" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor"
      crossorigin="anonymous"/>
  </head>
  <body>
    
  <?php
include 'header.php';
?>
 
<div class = "container">
<h1>Admin Staff</h1>
    <form action="../admin/process.php" method="POST">
      <table class="styled-table">
        <thead>
          <tr>
            <th>id</th>
            <th>Name</th>
            <th>Email</th>
            <th>Username</th>
            <th colspan = "2">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
           require_once '../include/connectdb.php';

           // read data from db
           $sql = "SELECT * FROM adminusers  ORDER BY usersName";
           
           $result = $conn ->query($sql); if (!$result) { die("Invalid query:" .
          $conn->error); } while($row = $result->fetch_assoc()){ ?>
          <tr>
            <td><?php echo $row["usersId"]?></td>
            <td><?php echo $row["usersName"]?></td>
            <td><?php echo $row["usersEmail"]?></td>
            <td><?php echo $row["usersUid"]?></td>
            <td><?php echo $row["usersEmail"]?></td>
            <td>
              <!-- decline -->
              <a class= 'btn btn-danger' name = "delete" value = "delete" href = "process.php?delete=<?php echo $row['usersId'];?>">delete </a></td>
            </td>
          </tr>
          <?php
          }
            ?>
            </div>
        </tbody>
      </table>