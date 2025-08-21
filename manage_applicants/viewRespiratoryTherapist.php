<?php
include_once 'header.php';

?>
<section class= "index-intro">
<?php
if (isset($_SESSION["usersUid"])) {
echo "<p>Hello there: ".$_SESSION["usersUid"]."</p>";

 }  
  ?>
  </section> 
</div> 


<div class="container">
<h1>Respiratory Therapist Applicants</h1>

    <form action="../ma-process/respiratory.pro.php" method="POST">
    <h2>Accepted Applicants</h2>

      <table class="styled-table">
        <thead>
          <tr>
            <th>id</th>
            <th>full name</th>
            <th>Date of Birth</th>
            <th>phone number</th>
            <th>Email</th>
            <th>Address</th>
            <th>Gender</th>
            <!-- <th>CV-File</th> -->
            <th>Apply condition</th>
            <th colspan = "2">action</th>
          </tr>
        </thead>
        <tbody>
          <?php
           require_once '../include/connectdb.php';

           // read data from db
           $sql = "SELECT * FROM respiratory  ORDER BY fullName";
           
           $result = $conn ->query($sql); if (!$result) { die("Invalid query:" .
          $conn->error); } while($row = $result->fetch_assoc()){ ?>
          <tr>
            <td><?php echo $row["id"]?></td>
            <td><?php echo $row["fullName"]?></td>
            <td><?php echo $row["DOB"]?></td>
            <td><?php echo $row["phoneNo"]?></td>
            <td><?php echo $row["email"]?></td>
            <td><?php echo $row["address"]?></td>
            <td><?php echo $row["gender"]?></td>
            <!-- <td><?php echo $row["cv_files"]?></td> -->
            <td><?php echo $row["apply_condition"]?></td>
            <td>
            <a class= 'btn btn-info'  href = "../ma-process/medical.pro.php?accept=<?php echo $row["id"]?>">accept </a>

              <!-- decline -->
              <a class= 'btn btn-danger' name = "decline" value = "decline" href = "../ma-process/respiratory.pro.php?decline=<?php echo $row['id'];?>">decline </a></td>
            </td>
          </tr>
          <?php
          }
            ?>
        </tbody>
      </table>
        </div>

        <div class="container">

      <h2>Rejected Applicants</h2>

      <table class="styled-table">
        <thead>
          <tr>
            <th>id</th>
            <th>full name</th>
            <th>Date of Birth</th>
            <th>phone number</th>
            <th>Email</th>
            <th>Address</th>
            <th>Gender</th>
            <!-- <th>CV-File</th> -->
            <th>Apply condition</th>
            <th colspan = "2">action</th>
          </tr>
        </thead>
        <tbody>
          <?php

           // read data from db
           $sql = "SELECT * FROM respiratory where apply_condition = 'decline' ORDER BY fullName";
           
           $result = $conn ->query($sql); if (!$result) { die("Invalid query:" .
          $conn->error); } while($row = $result->fetch_assoc()){ ?>
          <tr>
            <td><?php echo $row["id"]?></td>
            <td><?php echo $row["fullName"]?></td>
            <td><?php echo $row["DOB"]?></td>
            <td><?php echo $row["phoneNo"]?></td>
            <td><?php echo $row["email"]?></td>
            <td><?php echo $row["address"]?></td>
            <td><?php echo $row["gender"]?></td>
            <!-- <td><?php echo $row["cv_files"]?></td> -->
            <td><?php echo $row["apply_condition"]?></td>
            <td>

              <!-- decline -->
              <a class= 'btn btn-info'  href = "../ma-process/respiratory.pro.php?accept=<?php echo $row["id"]?>">accept </a></td>
            </td>
          </tr>
          <?php
          }
            ?>
        </tbody>
      </table>
    </form>
    <a href="../login/home.php" class= "btn btn-primary">Go to Admin</a>
    </div>
  </body>
</html>


