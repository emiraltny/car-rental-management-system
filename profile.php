<?php
session_start();
error_reporting(0);
include('includes/config.php');

if (isset($_GET["process"])) {
  $process = $_GET["process"];
  if ($process == "delete") {
    $email = $_SESSION['login'];
    $delete_member = "DELETE FROM tblusers WHERE EmailId='$email'";
    $query = $dbh->prepare($delete_member);
    $query->execute();
    $_SESSION = array();
    if (ini_get("session.use_cookies")) {
      $params = session_get_cookie_params();
      setcookie(
        session_name(),
        '',
        time() - 60 * 60,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
      );
    }
    unset($_SESSION['login']);
    session_destroy();
    header("location: index.php");
    exit;
  }
}

if (strlen($_SESSION['login']) == 0) {
  header('location:index.php');
} else {
  if (isset($_POST['updateprofile'])) {
    $name = $_POST['fullname'];
    $mobileno = $_POST['mobilenumber'];
    $dob = !empty($_POST['dob']) ? date("Y-m-d", strtotime($_POST['dob'])) : NULL;
    $adress = $_POST['address'];
    $DrivingLicense = $_POST['DrivingLicense'];
    $email = $_SESSION['login'];
    $sql = "update tblusers set FullName=:name,ContactNo=:mobileno,dob=:dob,Address=:adress,DrivingLicense=:DrivingLicense where EmailId=:email";
    $query = $dbh->prepare($sql);
    $query->bindParam(':name', $name, PDO::PARAM_STR);
    $query->bindParam(':mobileno', $mobileno, PDO::PARAM_STR);
    $query->bindParam(':dob', $dob, PDO::PARAM_STR);
    $query->bindParam(':adress', $adress, PDO::PARAM_STR);
    $query->bindParam(':DrivingLicense', $DrivingLicense, PDO::PARAM_STR);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->execute();
    $msg = " Profile Updated Successfully";
  }

?>
  <!DOCTYPE HTML>
  <html lang="en">

  <head>

    <title>RentToGo | My Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--Bootstrap -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" type="text/css">
    <!--Custome Style -->
    <link rel="stylesheet" href="assets/css/style.css" type="text/css">
    <!--OWL Carousel slider-->
    <link rel="stylesheet" href="assets/css/owl.carousel.css" type="text/css">
    <link rel="stylesheet" href="assets/css/owl.transitions.css" type="text/css">
    <!--slick-slider -->
    <link href="assets/css/slick.css" rel="stylesheet">
    <!--bootstrap-slider -->
    <link href="assets/css/bootstrap-slider.min.css" rel="stylesheet">
    <!--FontAwesome Font Style -->
    <link href="assets/css/font-awesome.min.css" rel="stylesheet">
    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/images/favicon-icon/favicon.png">
    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,900" rel="stylesheet">
    <style>
      .errorWrap {
        padding: 10px;
        margin: 0 0 20px 0;
        background: #fff;
        border-left: 4px solid #dd3d36;
        -webkit-box-shadow: 0 1px 1px 0 rgba(0, 0, 0, .1);
        box-shadow: 0 1px 1px 0 rgba(0, 0, 0, .1);
      }

      .succWrap {
        padding: 10px;
        margin: 0 0 20px 0;
        background: #fff;
        border-left: 4px solid #5cb85c;
        -webkit-box-shadow: 0 1px 1px 0 rgba(0, 0, 0, .1);
        box-shadow: 0 1px 1px 0 rgba(0, 0, 0, .1);
      }
    </style>
  </head>

  <body>
    <!--Header-->
    <?php include('includes/header.php'); ?>
    <section class="page-header profile_page">
      <div class="container">
        <div class="page-header_wrap">
          <div class="page-heading">
            <h1>Your Profile</h1>
          </div>
          <ul class="coustom-breadcrumb">
            <li><a href="index.php">Home</a></li>
            <li>Profile</li>
          </ul>
        </div>
      </div>
      <div class="dark-overlay"></div>
    </section>

    <?php
    $useremail = $_SESSION['login'];
    $sql = "SELECT * from tblusers where EmailId=:useremail";
    $query = $dbh->prepare($sql);
    $query->bindParam(':useremail', $useremail, PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    $cnt = 1;
    if ($query->rowCount() > 0) {
      foreach ($results as $result) { ?>
        <section class="user_profile inner_pages" style="padding-bottom:0px;">
          <div class="container">
            <div class="user_profile_info gray-bg padding_4x4_40">
              <div class="upload_user_logo"> <img src="assets/images/dealer-logo.jpg" alt="image">
              </div>

              <div class="dealer_info">
                <h5><?php echo ($result->FullName); ?></h5>
                <p><?php echo ($result->DrivingLicense); ?></p>
                <p><?php echo ($result->ContactNo); ?></p>
                <p><?php echo ($result->EmailId); ?></p>
              </div>
            </div>

            <div class="row" id="settings">
              <div class="col-md-3 col-sm-3">
                <?php include('includes/sidebar.php'); ?>
                <div class="col-md-6 col-sm-8">
                  <div class="profile_wrap">
                    <h5 class="uppercase underline">General Settings</h5>
                    <?php
                    if (isset($msg)) { ?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo ($msg); ?> </div><?php } ?>
                    <form action="profile.php#settings" method="post">
                      <div class="form-group">
                        <label class="control-label">Registration Date: </label>
                        <?php echo ($result->RegDate); ?>
                      </div>
                      <?php if ($result->UpdationDate != "") { ?>
                        <div class="form-group">
                          <label class="control-label">Last Update at: </label>
                          <?php echo ($result->UpdationDate); ?>
                        </div>
                      <?php } ?>
                      <div class="form-group">
                        <label class="control-label">Full Name:</label>
                        <input class="form-control white_bg" name="fullname" value="<?php echo ($result->FullName); ?>" id="fullname" type="text" required>
                      </div>
                      <div class="form-group">
                        <label class="control-label">Email Address:</label>
                        <input class="form-control white_bg" value="<?php echo ($result->EmailId); ?>" name="emailid" id="email" type="email" required readonly>
                      </div>
                      <div class="form-group">
                        <label class="control-label">Driving License Number:</label>
                        <input class="form-control white_bg" name="DrivingLicense" value="<?php echo ($result->DrivingLicense); ?>" id="DrivingLicense" type="text" required>
                      </div>
                      <div class="form-group">
                        <label class="control-label">Phone Number:</label>
                        <input class="form-control white_bg" name="mobilenumber" value="<?php echo ($result->ContactNo); ?>" id="phone-number" type="text" required>
                      </div>
                      <div class="form-group">
                        <label class="control-label">Date of Birth:</label>
                        <input class="form-control white_bg" value="<?php echo ($result->dob); ?>" name="dob" id="birth-date" type="date" placeholder="dd/mm/yyyy">
                      </div>

                      <div class="form-group">
                        <label class="control-label">Your Address:</label>
                        <textarea class="form-control white_bg" name="address" rows="4" style="resize:none;"><?php echo ($result->Address); ?></textarea>
                      </div>
                  <?php }
              } ?>
                  <br>
                  <div class="form-group">
                    <button type="submit" name="updateprofile" class="btn">Save Changes <span class="angle_arrow"><i class="fa fa-angle-right" aria-hidden="true"></i></span></button>
                  </div>
                  <br>
                  <hr>
                  <br>
                  <div class="form-group">
                    <center><a href="#" onclick="wannaDelete()"><label class="control-label-delete-profile">Delete my Account</label></a></center>
                  </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
        </section><br><br><br>

        <!--Footer -->
        <?php include('includes/footer.php'); ?>

        <!--Back to top-->
        <div id="back-top" class="back-top"> <a href="#top"><i class="fa fa-angle-up" aria-hidden="true"></i> </a> </div>

        <!--Login-Form -->
        <?php include('includes/login.php'); ?>

        <!--Register-Form -->
        <?php include('includes/registration.php'); ?>


        <!--Forgot-password-Form -->
        <?php include('includes/forgot-password.php'); ?>

        <!-- Scripts -->
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
        <script src="assets/js/interface.js"></script>
        <script src="assets/js/bootstrap-slider.min.js"></script>
        <!--Slider-JS-->
        <script src="assets/js/slick.min.js"></script>
        <script src="assets/js/owl.carousel.min.js"></script>

        <script>
          function wannaDelete() {
            var result = confirm("Are you sure you want to delete all your information and account?");
            if (result)
              window.location.href = "profile.php?process=delete";
          }
          document.getElementById('phone-number').addEventListener('input', function(e) {
            let input = e.target.value;
            input = input.replace(/\D/g, '');
            e.target.value = input;
          });
        </script>
  </body>

  </html>
<?php } ?>