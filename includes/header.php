<?php
if (!isset($_SESSION["currency"]))
  $_SESSION["currency"] = "USD";
?>
<header>
  <div class="default-header">
    <div class="container">
      <div class="row">
        <div class="col-sm-3 col-md-2">
          <div class="logo"> <a href="index.php"><img src="assets/images/logo.png" alt="image" /></a> </div>
        </div>
        <div class="col-sm-9 col-md-10">
          <div class="header_info">
            <?php
            $sql = "SELECT EmailId,ContactNo from tblcontact";
            $query = $dbh->prepare($sql);
            $query->execute();
            $results = $query->fetchAll(PDO::FETCH_OBJ);
            foreach ($results as $result) {
              $email = $result->EmailId;
              $contactno = $result->ContactNo;
            }
            ?>
            <br>
            <div class="header_widgets">
              <a href="mailto:<?php echo ($email); ?>">
                <div class="circle_icon"> <i class="fa fa-envelope" aria-hidden="true"></i> </div>
              </a>
              <p class="uppercase_text">Support Mail: </p>
              <a href="mailto:<?php echo ($email); ?>"><?php echo ($email); ?></a>
            </div>
            <div class="header_widgets">
              <a href="tel:<?php echo ($contactno); ?>">
                <div class="circle_icon"> <i class="fa fa-phone" aria-hidden="true"></i> </div>
              </a>
              <p class="uppercase_text">Call Customer Service:</p>
              <a href="tel:<?php echo ($contactno); ?>"><?php echo ($contactno); ?></a>
            </div>
            <div class="social-follow">
            </div>
            <?php if (!isset($_SESSION['login'])) {
            ?>
              <div class="login_btn"> <a href="#loginform" class="btn btn-primary btn-xs uppercase" data-toggle="modal" data-dismiss="modal">Login / Register</a> </div>
            <?php } else {
              echo "Welcome to RentToGo";
            } ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Navigation -->
  <nav id="navigation_bar" class="navbar navbar-default">
    <div class="container">
      <div class="navbar-header">
        <button id="menu_slide" data-target="#navigation" aria-expanded="false" data-toggle="collapse" class="navbar-toggle collapsed" type="button"> <span class="sr-only">Toggle navigation</span> <span class="icon-bar"></span> <span class="icon-bar"></span> <span class="icon-bar"></span> </button>
      </div>
      <div class="header_wrap">

        <div class="user_login">
          <ul>
            <li class="dropdown">
              <a href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fa fa-money" aria-hidden="true"></i>:&nbsp;
                <img src="assets/images/flags/<?php echo $_SESSION['currency']; ?>.png" style="height:13px; width:20px; margin-bottom:2px;" alt="image">
                <i class="fa fa-angle-down" aria-hidden="true"></i>
              </a>
              <ul class="dropdown-menu">
                <li><a href="includes/currency.php?currency=USD"><img src="assets/images/flags/USD.png" style="height:13px; width:20px; margin-bottom:3px;" alt="image">&nbsp;&nbsp;USD</a></li>
                <li><a href="includes/currency.php?currency=EUR"><img src="assets/images/flags/EUR.png" style="height:13px; width:20px; margin-bottom:3px;" alt="image">&nbsp;&nbsp;EUR</a></li>
                <li><a href="includes/currency.php?currency=TRY"><img src="assets/images/flags/TRY.png" style="height:13px; width:20px; margin-bottom:3px;" alt="image">&nbsp;&nbsp;TRY</a></li>
              </ul>
            </li>
          </ul>
        </div>

        <div class="user_login" <?php if (!isset($_SESSION['login'])) echo 'style="display:none;"'; ?>>
          <ul>
            <li class="dropdown"> <a href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-user-circle" aria-hidden="true"></i>
                <?php
                $email = $_SESSION['login'];
                $sql = "SELECT FullName,DrivingLicense FROM tblusers WHERE EmailId=:email ";
                $query = $dbh->prepare($sql);
                $query->bindParam(':email', $email, PDO::PARAM_STR);
                $query->execute();
                $user = $query->fetchAll(PDO::FETCH_OBJ);
                if ($query->rowCount() > 0) {
                  foreach ($user as $result) {
                    echo ($result->FullName);
                  }
                } ?>
                <i class="fa fa-angle-down" aria-hidden="true"></i></a>
              <ul class="dropdown-menu">
                <li><a href="profile.php">Profile Settings</a></li>
                <li><a href="update-password.php">Update Password</a></li>
                <li><a href="my-bookings.php">My Bookings</a></li>
                <li><a href="post-testimonial.php">Post a Testimonial</a></li>
                <li><a href="my-testimonials.php">My Testimonials</a></li>
                <li><a href="logout.php">Sign Out</a></li>
              </ul>
            </li>
          </ul>
        </div>
        <div class="header_search">
          <div id="search_toggle"><i class="fa fa-search" aria-hidden="true"></i></div>
          <form action="search.php" method="post" id="header-search-form">
            <input type="text" placeholder="Search by brand / model" name="searchdata" class="form-control" required="true">
            <button type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
          </form>
        </div>
      </div>
      <div class="collapse navbar-collapse" id="navigation">
        <ul class="nav navbar-nav">
          <li><a href="index.php">Home</a> </li>
          <li><a href="car-listing.php">Car Listing</a>
          <li><a href="page.php?type=aboutus">About Us</a></li>
          <li><a href="contact-us.php">Contact Us</a></li>
          <li><a href="help-facility.php">Help</a></li>

        </ul>
      </div>
    </div>
  </nav>
</header>