<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width= device-width, initial-scale=1.0" />

    <title>MEDICAL TECHNOLOGIST</title>
    <link rel="stylesheet" href="../css/appstyle.css" />
  </head>
  <body>
    <div class="container">
      <div class="title">MEDICAL TECHNOLOGIST</div>

      <form
        action="../include/medicalApply.php"
        method="POST"
        enctype="multipart/form-data"
      >
        <div class="user-details">
          <div class="input-box">
            <span class="details">full name</span>
            <input
              type="text"
              name="fullName"
              placeholder="Enter your name"
              required
            />
          </div>

          <div class="input-box">
            <span class="details">Date of Birth</span>
            <input
              type="date"
              name="DOB"
              placeholder="Enter your DOB"
              required
            />
          </div>

          <div class="input-box">
            <span class="details">phone number</span>
            <input
              type="text"
              name="phoneNo"
              placeholder="Enter your phone no."
              required
            />
          </div>

          <div class="input-box">
            <span class="details">email</span>
            <input
              type="text"
              name="email"
              placeholder="Enter your email"
              required
            />
          </div>

          <div class="input-box">
            <span class="details">address</span>
            <input
              type="text"
              name="address"
              placeholder="Enter your current address"
              required
            />
          </div>
        </div>
        <div class="gender-details">
          <input type="radio" name="gender" id="dot-1" value="m" />
          <input type="radio" name="gender" id="dot-2" value="f" />
          <input type="radio" name="gender" id="dot-3" value="n" />

          <span class="gender-title">Gender</span>
          <div class="category">
            <label for="dot-1">
              <span class="dot one"></span>
              <span class="gender">male</span>
            </label>

            <label for="dot-2">
              <span class="dot two"></span>
              <span class="gender">female</span>
            </label>

            <label for="dot-3">
              <span class="dot three"></span>
              <span class="gender">prefer not to say</span>
            </label>
          </div>
        </div>

        <!-- upload file -->
        <div></div>
        <label for="file">choose copy of ID(txt, pdf, png, jpeg,jpg)</label><br>
        <input type="file" name="file" />

        <!--apply button-->
        <div class="button">
          <input type="submit" name="submit" value="apply" />
        </div>
      </form>
    </div>
  </body>
</html>
