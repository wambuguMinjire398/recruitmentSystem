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
<!-- banner -->

<div class="banner text-center">
  <!-- <h1>Better life</h1>
  <P>Join Us</P> -->
  
</div>

  <!--SITE STATS-->
  <section id="site-stats">
    <div class="container text-center">
      <h3>VIEW APPLICANTS</h3>
      <div class="row">
        <div class="col-md-6">
          <div class="stats-box">
            <a href="../manage_applicants/viewMedical.php"><i class="bi bi-people-fill"></i><span><small></small></span></a>
            <p>Medical Technologist</p>
          </div>  
        </div>

        <div class="col-md-6">
          <div class="stats-box">
            <a href="../manage_applicants/viewRadiologicTechnician.php"><i class="bi bi-people-fill"></i><span><small></small></span></a>
            <p>Radiologic Technician</p>
          </div>  
        </div>

        <div class="col-md-6">
          <div class="stats-box">
            <a href="../manage_applicants/viewRespiratoryTherapist.php"><i class="bi bi-people-fill"></i><span><small></small></span></a>
            <p>Respiratory Therapist</p>
          </div>  
        </div>

        <div class="col-md-6">
          <div class="stats-box">
            <a href="../manage_applicants/viewNurse.php"><i class="bi bi-people-fill"></i><span><small></small></span></a>
            <p>Registered Nurse</p>
          </div> 
        </div>
        </div> 
      </div>
    </div>
  </section>



</body>
</html>