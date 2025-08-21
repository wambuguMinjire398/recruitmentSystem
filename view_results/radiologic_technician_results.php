<?php
include_once 'header.php';

?>

    <div class="container-sm">
      <h1>Radiologic Technician</h1>
    <h2>Accepted Applicants</h2>
    <form action="search_page.php" method="POST">

      <table class="styled-table">
        <thead>
          <tr>
            <th>id</th>
            <th>full name</th>
            <th>Apply condition</th>
          </tr>
        </thead>
        <tbody>
          <?php
           require_once '../include/connectdb.php';

           // read data from db
           $sql = "SELECT * FROM radiologic  where apply_condition = 'accept' ORDER BY fullName";
           
           $result = $conn ->query($sql); if (!$result) { die("Invalid query:" .
          $conn->error); } while($row = $result->fetch_assoc()){ ?>
          <tr>
            <td><?php echo $row["id"]?></td>
            <td><?php echo $row["fullName"]?></td>
            
            <td><?php echo $row["apply_condition"]?></td>
          </tr>
          <?php
          }
            ?>
        </tbody>
      </table>
      </div>
      
    </form>

    <a href="../php/index.php" class= "btn btn-primary">Home page</a>
    </div>
  </body>
</html>

