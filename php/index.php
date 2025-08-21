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
<!-- nav-bar -->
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
                
                  <li class="nav-item">
                    <a class="nav-link" href="../login/login.php">admin login</a>
                  </li>
                  <li class="nav-item"> 
                    <a class="nav-link" href="#">about</a>
                  </li>
                  
                </ul>
              </div>
            </div>
          </nav>
      </div>

<!-- banner -->

<div class="banner text-center">
  <h1>Better life</h1>
  <P>Join Us</P>
  
</div>

  <!-- </section>
  <div class="Search-job text-center">
    <input type="text" class="form-control" placeholder="search keyword">
    <input type="button" class="btn btn-primary" value="Find Job">

  </div> -->

  <!--top recruiters-->

  <!--Recent Jobs-->
  <section id="jobs">
    <div class="container">
      <h5> RECENT UPDATES</h5> 
      <div class="Company-details">
        <div class="job-update">
          <h4>medical technocologist </h4>
          <p>Outspan Hospital Nyeri </p>
          <!--use bootstrap icons-->
          <i class="bi bi-briefcase-fill"></i><span>0-1 years.</span><br>
          <i class="bi bi-currency-dollar"></i><span>2600 p.m </span><br>
          <i class="bi bi-geo-alt"></i><span>Nyeri</span>
          <p>job <i class="bi bi-caret-right"></i><small> full-time</p>
          <p>Description<i class="fa angle-double-right"></i> join us for work <a href="../view_results/medical_technologist_results.php" class = 'btn btn-light'>Successful Applicants</a></p>
        </div>

        
          <div class="apply-btn">
           <a href="medical_technologist.php"><button type="button" class ="btn btn-primary">Apply</button></a>
        </div>

      </div>
      <div class="Company-details">
        <div class="job-update">
          <h4>radiologic technician </h4>
          <p>Outspan Hospital Nyeri </p>
          <!--use bootstrap icons-->
          <i class="bi bi-briefcase-fill"></i><span>0-1 years.</span><br>
          <i class="bi bi-currency-dollar"></i><span>4600 p.m </span><br>
          <i class="bi bi-geo-alt"></i><span>Nyeri</span>
          <p>job <i class="bi bi-caret-right"></i><small> full-time</p>
          <p>Description<i class="fa angle-double-right"></i> join us for work <a href="../view_results/radiologic_technician_results.php" class = 'btn btn-light'>Successful Applicants</a></p>
        </div>

        
          <div class="apply-btn">
            <a href="radiologic_technician.php"><button type="button" class ="btn btn-primary">Apply</button></a>
        </div>

      </div>

      <div class="Company-details">
        <div class="job-update">
          <h4>respiratory therapist </h4>
          <p>Outspan Hospital Nyeri </p>
          <!--use bootstrap icons-->
          <i class="bi bi-briefcase-fill"></i><span>0-1 years.</span><br>
          <i class="bi bi-currency-dollar"></i><span>3600 p.m </span><br>
          <i class="bi bi-geo-alt"></i><span>Nyeri</span>
          <p>job <i class="bi bi-caret-right"></i><small> full-time</p>
          <p>Description<i class="fa angle-double-right"></i> join us for work <a href="../view_results/respiratory_therapist_result.php" class = 'btn btn-light'>Successful Applicants</a></p>
        </div>

        
          <div class="apply-btn">
            <a href="respiratory_therapist.php"><button type="button" class ="btn btn-primary">Apply</button></a>
        </div>

      </div>

      <div class="Company-details">
        <div class="job-update">
          <h4>registered nurse </h4>
          <p>Outspan Hospital Nyeri </p>
          <!--use bootstrap icons-->
          <i class="bi bi-briefcase-fill"></i><span>0-1 years.</span><br>
          <i class="bi bi-currency-dollar"></i><span>900 p.m </span><br>
          <i class="bi bi-geo-alt"></i><span>Nyeri</span>
          <p>job <i class="bi bi-caret-right"></i><small> full-time</p>
          <p>Description<i class="fa angle-double-right"></i> join us for work <a href="../view_results/registered_nurse_results.php" class = 'btn btn-light'>Successful Applicants</a></p>
        </div>

        
          <div class="apply-btn">
            <a href="registered_nurse.php"><button type="button" class ="btn btn-primary">Apply</button></a>
        </div>

      </div>

    </div>

    <ul class="page-link text-center">
        <li class="left-arrow">&#8592;</li>
        <li class="active">1</li>
        <li>2</li>
        <li>3</li>
        <li>4</li>
        <li>5</li>
        <li>6</li>
        <li class="right-arrow">&#8594;</li>
    </ul>

  </section>

  <!--SITE STATS-->
  <section id="site-stats">
    <div class="container text-center">
      <h3>SITE STATS</h3>
      <div class="row">
        <div class="col-md-6">
          <div class="stats-box">
            <i class="bi bi-person"></i><span><small>100k+</small></span>
            <p>Job Seekers</p>
          </div>  
        </div>

        <div class="col-md-6">
          <div class="stats-box">
            <i class="bi bi-house"></i><span><small>500k+</small></span>
            <p>Employers</p>
          </div>
        </div> 

        <div class="col-md-6">
          <div class="stats-box">
            <i class="bi bi-briefcase"></i><span><small>100k+</small></span>
            <p>Active Jobs</p>
          </div>  
        </div>

        <div class="col-md-6">
          <div class="stats-box">
            <i class="bi bi-building"></i><span><small>500k+</small></span>
            <p></p>
          </div>
        </div> 
      </div>
    </div>
  </section>

  <!-- app banner
  <section id="app-banner" class="text-center">
    <h1>find jobs on mobile</h1>
    <img src="amazon.jpg">

  </section> -->

  <!--footer-->

  <section id="footer" class="text-center">
    <img style ="height: 150px; width= 100px" src="../image\logos\facebook_cover_photo_1.png" class="footer-image">
    <p> this is the footer of the page</p>
    
  </section>
  


</body> 
</html>