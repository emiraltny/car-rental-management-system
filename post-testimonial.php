<?php
session_start();
error_reporting(0);
include('includes/config.php');
if (strlen($_SESSION['login']) == 0) {
  header('location:index.php');
} else {
  if (isset($_POST['submit'])) {
    $testimonial = $_POST['testimonial'];
    $email = $_SESSION['login'];
    $sql = "INSERT INTO  tbltestimonials(UserEmail,Testimonial) VALUES(:email,:testimonial)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':testimonial', $testimonial, PDO::PARAM_STR);
    $query->bindParam(':email', $email, PDO::PARAM_STR);

    $query->execute();
    $lastInsertId = $dbh->lastInsertId();
    if ($lastInsertId) {
      $msg = " Testimonial Submitted Successfully";
    } else {
      $error = " Something went wrong. Please try again";
    }
  }
?>
  <!DOCTYPE HTML>
  <html lang="en">

  <head>

    <title>RentToGo | Post Testimonial</title>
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
            <h1>Post Testimonial</h1>
          </div>
          <ul class="coustom-breadcrumb">
            <li><a href="index.php">Home</a></li>
            <li>Post Testimonial</li>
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
        <section class="user_profile inner_pages">
          <div class="container">
            <div class="user_profile_info gray-bg padding_4x4_40">
              <div class="upload_user_logo"> <img src="assets/images/dealer-logo.jpg" alt="image">
              </div>

              <div class="dealer_info">
                <h5><?php echo ($result->FullName); ?></h5>
                <p><?php echo ($result->DrivingLicense); ?></p>
                <p><?php echo ($result->ContactNo); ?></p>
                <p><?php echo ($result->EmailId); ?></p>
            <?php
          }
        } ?></p>
              </div>
            </div>

            <div class="row">
              <div class="col-md-3 col-sm-3">
                <?php include('includes/sidebar.php'); ?>
                <div class="col-md-6 col-sm-8">
                  <div class="profile_wrap">
                    <h5 class="uppercase underline">Post a Testimonial</h5>
                    <?php if (isset($error)) { ?><div class="errorWrap"><strong>ERROR</strong>:<?php echo ($error); ?> </div><?php } else if (isset($msg)) { ?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo ($msg); ?> </div><?php } ?>
                    <form method="post">

                      <div class="form-group">
                        <label class="control-label">Testimonial:</label>
                        <textarea class="form-control white_bg" name="testimonial" rows="4" required="" style="resize:none;"></textarea>
                      </div>

                      <div class="form-group">
                        <button type="submit" name="submit" class="btn">Save <span class="angle_arrow"><i class="fa fa-angle-right" aria-hidden="true"></i></span></button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
        </section>

        <<!--Footer -->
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
          <!--bootstrap-slider-JS-->
          <script src="assets/js/bootstrap-slider.min.js"></script>
          <!--Slider-JS-->
          <script src="assets/js/slick.min.js"></script>
          <script src="assets/js/owl.carousel.min.js"></script>

  </body>

  </html>
<?php } ?>