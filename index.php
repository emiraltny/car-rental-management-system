<?php
session_start();
include('includes/config.php');

$sql = "SELECT CampaignName, DiscountRate FROM tblcampaigns WHERE IsActive = 1";
$stmt = $dbh->prepare($sql);
$stmt->execute();
$campaign = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE HTML>
<html lang="en">

<head>

  <title>RentToGo | Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!--Bootstrap -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css" type="text/css">
  <link rel="stylesheet" href="assets/css/style.css" type="text/css">
  <link rel="stylesheet" href="assets/css/owl.carousel.css" type="text/css">
  <link rel="stylesheet" href="assets/css/owl.transitions.css" type="text/css">
  <link href="assets/css/slick.css" rel="stylesheet">
  <link href="assets/css/bootstrap-slider.min.css" rel="stylesheet">
  <link href="assets/css/font-awesome.min.css" rel="stylesheet">
  <!-- Favicon -->
  <link rel="shortcut icon" href="assets/images/favicon-icon/favicon.png">
  <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,900" rel="stylesheet">
</head>

<body>
  <!--Header-->
  <?php include('includes/header.php'); ?>

  <!--Currency-->
  <script>
    async function convertCurrecy() {
      try {
        const response = await fetch('https://api.exchangerate-api.com/v4/latest/USD');
        const data = await response.json();
        var selectedRate = data.rates.<?php echo $_SESSION["currency"]; ?>;

        document.querySelectorAll("span#price").forEach(span => {
          span.textContent = (parseFloat(span.textContent) * selectedRate).toFixed(0);
        });
      } catch (error) {
        console.error('Cant change currency: ', error);
      }
    }
  </script>
  <?php
  if ($_SESSION["currency"] != "USD")
    echo '<script>convertCurrecy();</script>';
  if ($_SESSION["currency"] == "USD") $currencySymbol = '&#36;';
  else if ($_SESSION["currency"] == "EUR") $currencySymbol = '&#8364;';
  else if ($_SESSION["currency"] == "TRY") $currencySymbol = '&#8378;';
  ?>

  <!-- Banners -->
  <section id="banner" class="banner-section">
    <div class="container">
      <div class="div_zindex">
        <div class="row">
          <div class="col-md-5 col-md-push-7">
            <div class="banner_content">
              <h1>&nbsp;</h1>
              <p>&nbsp; </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section-padding gray-bg">
    <div class="container">
      <div class="section-header text-center">
        <h2>Find the Best <span>Car for You</span></h2>
      </div>
      <div class="row">
        <div class="tab-content">
          <?php
          if ($campaign)
            echo '<div style="text-align:center;"><h3 style="color:#ef4e5b;">' . $campaign['DiscountRate'] . '% Discount on all vehicles special for ' . $campaign['CampaignName'] . '!</h3></div>';
          ?>
          <div role="tabpanel" class="tab-pane active" id="resentnewcar">

            <?php
            $sql = "SELECT tblvehicles.FuelType,tblvehicles.VehiclesTitle,tblbrands.BrandName,tblvehicles.PricePerDay,tblvehicles.VehiclesType,tblvehicles.ModelYear,tblvehicles.Location,tblvehicles.id,tblvehicles.SeatingCapacity,tblvehicles.VehiclesOverview,tblvehicles.Vimage1 from tblvehicles join tblbrands on tblbrands.id=tblvehicles.VehiclesBrand limit 6";
            $query = $dbh->prepare($sql);
            $query->execute();
            $results = $query->fetchAll(PDO::FETCH_OBJ);
            $cnt = 1;
            if ($query->rowCount() > 0) {
              foreach ($results as $result) {
            ?>

                <div class="col-list-3">
                  <div class="recent-car-list">
                    <div class="car-info-box"> <a href="vehicle-details.php?vhid=<?php echo ($result->id); ?>"><img src="admin/img/vehicleimages/<?php echo ($result->Vimage1); ?>" class="img-responsive" style="height:30vh; width:100%; object-fit:cover;" alt="image"></a>
                      <ul>
                        <li><i class="fa fa-car" aria-hidden="true"></i><?php echo ($result->VehiclesType); ?></li>
                        <li> <i class="fa fa-cogs" aria-hidden="true"></i><?php echo ($result->FuelType); ?></li>
                        <li><i class="fa fa-user" aria-hidden="true"></i><?php echo ($result->SeatingCapacity); ?> seats</li>
                        <?php
                        $brchid = $result->Location;
                        $sql = "SELECT BranchLocation FROM tblbranches WHERE id = :brchid";
                        $stmt = $dbh->prepare($sql);
                        $stmt->bindParam(':brchid', $brchid, PDO::PARAM_INT);
                        $stmt->execute();
                        $row = $stmt->fetch(PDO::FETCH_ASSOC);
                        ?>
                        <li><i class="fa fa-map-marker" aria-hidden="true"></i><?php if (isset($row)) echo $row['BranchLocation'];
                                                                                else echo '-'; ?></li>
                      </ul>
                    </div>
                    <div class="car-title-m">
                      <h6><a href="vehicle-details.php?vhid=<?php echo ($result->id); ?>"> <?php echo ($result->BrandName); ?> <?php echo ($result->VehiclesTitle); ?></a></h6>
                      <?php
                      if ($campaign) {
                        echo '<span class="price"><span style="font-weight:600;text-decoration:line-through;color:#848484;font-size:15px;">' . $currencySymbol . '<span id="price">' . $result->PricePerDay . '</span></span>&nbsp;&nbsp;<span class="price">' . $currencySymbol . '<span id="price">' . ($result->PricePerDay - ($result->PricePerDay * $campaign['DiscountRate'] / 100)) . '</span> /Day</span>';
                      } else {
                        echo '<span class="price">' . $currencySymbol . '<span id="price">' . $result->PricePerDay . '</span> /Day</span>';
                      }
                      ?>
                    </div>
                  </div>
                </div>
            <?php }
            } ?>
          </div>
        </div>
      </div>
      <?php
      if ($query->rowCount() == 6)
        echo '<div style="text-align:center;margin-top:20px;"><button class="btn" name="viewMore" onclick="window.location.href=\'car-listing.php#listing\';">View More</button></div>';
      ?>
  </section>

  <section class="fun-facts-section">
    <div class="container div_zindex">
      <div class="row">
        <div class="col-lg-3 col-xs-6 col-sm-3">
          <div class="fun-facts-m">
            <div class="cell">
              <h2><i class="fa fa-calendar" aria-hidden="true"></i>40+</h2>
              <p>Years In Business</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6 col-sm-3">
          <div class="fun-facts-m">
            <div class="cell">
              <h2><i class="fa fa-car" aria-hidden="true"></i>1000+</h2>
              <p>Rental Transactions</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6 col-sm-3">
          <div class="fun-facts-m">
            <div class="cell">
              <h2><i class="fa fa-user-circle-o" aria-hidden="true"></i>600+</h2>
              <p>Satisfied Customers</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6 col-sm-3">
          <div class="fun-facts-m">
            <div class="cell">
              <h2><i class="fa fa-phone" aria-hidden="true"></i>24/7</h2>
              <p>Customer Support</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!--Testimonial -->
  <section class="section-padding testimonial-section parallex-bg">
    <div class="container div_zindex">
      <div class="section-header white-text text-center">
        <h2><span>Our</span> SATISFIED <span>Customers</span></h2>
      </div>
      <div class="row">
        <div id="testimonial-slider">
          <?php
          $tid = 1;
          $sql = "SELECT tbltestimonials.Testimonial,tblusers.FullName from tbltestimonials join tblusers on tbltestimonials.UserEmail=tblusers.EmailId where tbltestimonials.status=:tid limit 4";
          $query = $dbh->prepare($sql);
          $query->bindParam(':tid', $tid, PDO::PARAM_STR);
          $query->execute();
          $results = $query->fetchAll(PDO::FETCH_OBJ);
          $cnt = 1;
          if ($query->rowCount() > 0) {
            foreach ($results as $result) {  ?>
              <div class="testimonial-m">
                <div class="testimonial-content" style="background-color: #bde1fc;">
                  <div class="testimonial-heading">
                    <h5><?php echo ($result->FullName); ?></h5>
                    <p><?php echo ($result->Testimonial); ?></p>
                  </div>
                </div>
              </div>
          <?php }
          } ?>
        </div>
      </div>
    </div>
    <div class="dark-overlay"></div>
  </section>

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
  <!--bootstrap-slider-JS-->
  <script src="assets/js/bootstrap-slider.min.js"></script>
  <!--Slider-JS-->
  <script src="assets/js/slick.min.js"></script>
  <script src="assets/js/owl.carousel.min.js"></script>

</body>

</html>