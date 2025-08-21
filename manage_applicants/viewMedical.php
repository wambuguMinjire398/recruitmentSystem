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

    <div class="container-sm">
    <h1>Medical Technologist Applicants</h1>
    <form action="../ma-process/medical.pro.php" method="POST">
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
           $sql = "SELECT * FROM medical ORDER BY fullName";
           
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
            <!-- open cv file -->
           <!-- <td>
              <?php echo $row["cv_files"]?>
              <a class= "btn btn-info" name="view" value="view" href="..uploads/<?php echo $row['cv_files']; ?>" target= "_blank">view</a>
           </td> -->

            <td><?php echo $row["apply_condition"]?></td>
            <td>
              <!-- decline -->
              <a class= 'btn btn-info'  href = "../ma-process/medical.pro.php?accept=<?php echo $row["id"]?>">accept </a>

              <a class= 'btn btn-danger' name = "decline" value = "decline" href = "../ma-process/medical.pro.php?decline=<?php echo $row['id'];?>">decline </a></td>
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
           $sql = "SELECT * FROM medical where apply_condition = 'decline' ORDER BY fullName";
           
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
              <!-- accept -->
              <a class= 'btn btn-info'  href = "../ma-process/medical.pro.php?accept=<?php echo $row["id"]?>">accept </a></td>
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

