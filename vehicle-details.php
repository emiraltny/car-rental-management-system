<?php
session_start();
include('includes/config.php');
error_reporting(0);

$sql = "SELECT CampaignName, DiscountRate FROM tblcampaigns WHERE IsActive = 1";
$stmt = $dbh->prepare($sql);
$stmt->execute();
$campaign = $stmt->fetch(PDO::FETCH_ASSOC);

if (isset($_POST['submit'])) {
  $fromdate = $_POST['fromdate'];
  $todate = $_POST['todate'];
  $currentDate = date('Y-m-d');
  $useremail = $_SESSION['login'];
  $status = 0;
  $Payment = 0;
  if ($campaign)
    $DiscountRate = $campaign['DiscountRate'];
  else
    $DiscountRate = 0;
  $location = $_POST['pickupLocation'];
  $insurance = $_POST['insurance'];
  $PaymentType = $_POST['paymentType'];
  $vhid = $_GET['vhid'];
  $bookingno = mt_rand(100000000, 999999999);

  if ($fromdate < $currentDate || $todate < $currentDate) {
    echo "<script>alert('Please select a date starting from today.');</script>";
    echo "<script type='text/javascript'> document.location = 'car-listing.php'; </script>";
    exit;
  }

  $ret = "SELECT * FROM tblbookings
        WHERE VehicleId = :vhid 
        AND ( (FromDate BETWEEN :fromdate AND :todate) 
        OR (ToDate BETWEEN :fromdate AND :todate) 
        OR (:fromdate BETWEEN FromDate AND ToDate) 
        OR (:todate BETWEEN FromDate AND ToDate) )";
  $query1 = $dbh->prepare($ret);
  $query1->bindParam(':vhid', $vhid, PDO::PARAM_STR);
  $query1->bindParam(':fromdate', $fromdate, PDO::PARAM_STR);
  $query1->bindParam(':todate', $todate, PDO::PARAM_STR);
  $query1->execute();
  $results1 = $query1->fetchAll(PDO::FETCH_OBJ);

  if ($query1->rowCount() == 0) {
    if ($PaymentType == "1") {
      header('location:payment.php?VehicleId=' . $vhid . '&FromDate=' . $fromdate . '&ToDate=' . $todate . '&Location=' . $location . '&Insurance=' . $insurance . '');
      exit;
    } else {
      $sql = "INSERT INTO  tblbookings(BookingNumber,userEmail,VehicleId,FromDate,ToDate,Status,Payment,DiscountRate,Location,Insurance) VALUES(:bookingno,:useremail,:vhid,:fromdate,:todate,:status,:Payment,:DiscountRate,:location,:insurance)";
      $query = $dbh->prepare($sql);
      $query->bindParam(':bookingno', $bookingno, PDO::PARAM_STR);
      $query->bindParam(':useremail', $useremail, PDO::PARAM_STR);
      $query->bindParam(':vhid', $vhid, PDO::PARAM_STR);
      $query->bindParam(':fromdate', $fromdate, PDO::PARAM_STR);
      $query->bindParam(':todate', $todate, PDO::PARAM_STR);
      $query->bindParam(':status', $status, PDO::PARAM_STR);
      $query->bindParam(':Payment', $Payment, PDO::PARAM_STR);
      $query->bindParam(':DiscountRate', $DiscountRate, PDO::PARAM_STR);
      $query->bindParam(':location', $location, PDO::PARAM_STR);
      $query->bindParam(':insurance', $insurance, PDO::PARAM_STR);
      $query->execute();
      $lastInsertId = $dbh->lastInsertId();
      if ($lastInsertId) {
        echo "<script>alert('Booking successful! You are directed to bookings page.');</script>";
        echo "<script type='text/javascript'> document.location = 'my-bookings.php#bookings'; </script>";
      } else {
        echo "<script>alert('Something went wrong. Please try again later.');</script>";
        echo "<script type='text/javascript'> document.location = 'car-listing.php'; </script>";
      }
    }
  } else {
    echo "<script>alert('Car already booked for these days');</script>";
    echo "<script type='text/javascript'> document.location = 'car-listing.php'; </script>";
  }
}
?>


<!DOCTYPE HTML>
<html lang="en">

<head>
  <title>RentToGo | Vehicle Details</title>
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

  <!--Listing-Image-Slider-->
  <?php
  $vhid = intval($_GET['vhid']);
  $sql = "SELECT tblvehicles.*,tblbrands.BrandName,tblbrands.id as bid  from tblvehicles join tblbrands on tblbrands.id=tblvehicles.VehiclesBrand where tblvehicles.id=:vhid";
  $query = $dbh->prepare($sql);
  $query->bindParam(':vhid', $vhid, PDO::PARAM_STR);
  $query->execute();
  $results = $query->fetchAll(PDO::FETCH_OBJ);
  $cnt = 1;
  if ($query->rowCount() > 0) {
    foreach ($results as $result) {
      $_SESSION['brndid'] = $result->bid;
      $CurrentType = $result->VehiclesType;
  ?>
      <section id="listing_img_slider">
        <div><img src="admin/img/vehicleimages/<?php echo ($result->Vimage1); ?>" alt="image" style="object-fit: fill" width="400" height="300"></div>
        <div><img src="admin/img/vehicleimages/<?php echo ($result->Vimage2); ?>" alt="image" style="object-fit: fill" width="400" height="300"></div>
        <div><img src="admin/img/vehicleimages/<?php echo ($result->Vimage3); ?>" alt="image" style="object-fit: fill" width="400" height="300"></div>
        <div><img src="admin/img/vehicleimages/<?php echo ($result->Vimage4); ?>" alt="image" style="object-fit: fill" width="400" height="300"></div>
        <div><img src="admin/img/vehicleimages/<?php echo ($result->Vimage5); ?>" alt="image" style="object-fit: fill" width="400" height="300"></div>
      </section>

      <!--Listing-detail-->
      <section class="listing-detail">
        <div class="container">
          <div class="listing_detail_head row">
            <div class="col-md-9">
              <h2 style="margin-bottom:0px;"><?php echo ($result->BrandName); ?> <?php echo ($result->VehiclesTitle); ?></h2>
              <div class="starsFix">
                <?php
                if ($result->Rating != 0)
                  $totalRating = (int)($result->Rating / $result->RatingCount);
                else
                  $totalRating = 0;
                for ($i = 1; $i < 6; $i++) {
                  if ($totalRating >= $i)
                    echo '<label style="color:#2b28fa;">★</label>';
                  else
                    echo '<label>★</label>';
                }
                ?>
              </div>
            </div>
            <div class="col-md-3">
              <div class="price_info">
                <?php
                if ($campaign) {
                  echo '<span style="color:#848484;font-size:33px;text-decoration:line-through;font-weight:500;">' . $currencySymbol . '<span id="price">' . ($result->PricePerDay) . '</span></span>';
                  echo '<p>' . $currencySymbol . '<span id="price">' . ($result->PricePerDay - ($result->PricePerDay * $campaign['DiscountRate'] / 100)) . '</span> </p>Per Day';
                } else
                  echo '<p>' . $currencySymbol . '<span id="price">' . ($result->PricePerDay - ($result->PricePerDay * $campaign['DiscountRate'] / 100)) . '</span> </p>Per Day';
                ?>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-9">
              <div class="main_features">
                <ul>
                  <li> <i class="fa fa-car" aria-hidden="true"></i>
                    <h5><?php echo ($result->VehiclesType); ?></h5>
                    <p>Car Type</p>
                  </li>
                  <li> <i class="fa fa-calendar" aria-hidden="true"></i>
                    <h5><?php echo ($result->ModelYear); ?></h5>
                    <p>Model Year</p>
                  </li>
                  <li> <i class="fa fa-cogs" aria-hidden="true"></i>
                    <h5><?php echo ($result->FuelType); ?></h5>
                    <p>Fuel Type</p>
                  </li>
                  <li> <i class="fa fa-user-plus" aria-hidden="true"></i>
                    <h5><?php echo ($result->SeatingCapacity); ?></h5>
                    <p>Seats</p>
                  </li>
                </ul>
              </div>
              <div class="listing_more_info">
                <div class="listing_detail_wrap">
                  <ul class="nav nav-tabs gray-bg" role="tablist">
                    <li role="presentation" class="active"><a href="#vehicle-overview " aria-controls="vehicle-overview" role="tab" data-toggle="tab">Vehicle Overview </a></li>
                    <li role="presentation"><a href="#accessories" aria-controls="accessories" role="tab" data-toggle="tab">Accessories</a></li>
                  </ul>
                  <div class="tab-content">
                    <div role="tabpanel" class="tab-pane active" id="vehicle-overview">
                      <p><?php echo ($result->VehiclesOverview); ?></p>
                    </div>
                    <div role="tabpanel" class="tab-pane" id="accessories">
                      <table>
                        <thead>
                          <tr>
                            <th colspan="2">Accessories</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>Air Conditioner</td>
                            <?php if ($result->AirConditioner == 1) {
                            ?>
                              <td><i class="fa fa-check" aria-hidden="true"></i></td>
                            <?php } else { ?>
                              <td><i class="fa fa-close" aria-hidden="true"></i></td>
                            <?php } ?>
                          </tr>

                          <tr>
                            <td>AntiLock Braking System</td>
                            <?php if ($result->AntiLockBrakingSystem == 1) {
                            ?>
                              <td><i class="fa fa-check" aria-hidden="true"></i></td>
                            <?php } else { ?>
                              <td><i class="fa fa-close" aria-hidden="true"></i></td>
                            <?php } ?>
                          </tr>

                          <tr>
                            <td>Power Steering</td>
                            <?php if ($result->PowerSteering == 1) {
                            ?>
                              <td><i class="fa fa-check" aria-hidden="true"></i></td>
                            <?php } else { ?>
                              <td><i class="fa fa-close" aria-hidden="true"></i></td>
                            <?php } ?>
                          </tr>
                          <tr>
                            <td>Power Windows</td>
                            <?php if ($result->PowerWindows == 1) {
                            ?>
                              <td><i class="fa fa-check" aria-hidden="true"></i></td>
                            <?php } else { ?>
                              <td><i class="fa fa-close" aria-hidden="true"></i></td>
                            <?php } ?>
                          </tr>
                          <tr>
                            <td>CD Player</td>
                            <?php if ($result->CDPlayer == 1) {
                            ?>
                              <td><i class="fa fa-check" aria-hidden="true"></i></td>
                            <?php } else { ?>
                              <td><i class="fa fa-close" aria-hidden="true"></i></td>
                            <?php } ?>
                          </tr>
                          <tr>
                            <td>Leather Seats</td>
                            <?php if ($result->LeatherSeats == 1) {
                            ?>
                              <td><i class="fa fa-check" aria-hidden="true"></i></td>
                            <?php } else { ?>
                              <td><i class="fa fa-close" aria-hidden="true"></i></td>
                            <?php } ?>
                          </tr>

                          <tr>
                            <td>Central Locking</td>
                            <?php if ($result->CentralLocking == 1) {
                            ?>
                              <td><i class="fa fa-check" aria-hidden="true"></i></td>
                            <?php } else { ?>
                              <td><i class="fa fa-close" aria-hidden="true"></i></td>
                            <?php } ?>
                          </tr>

                          <tr>
                            <td>Power Door Locks</td>
                            <?php if ($result->PowerDoorLocks == 1) {
                            ?>
                              <td><i class="fa fa-check" aria-hidden="true"></i></td>
                            <?php } else { ?>
                              <td><i class="fa fa-close" aria-hidden="true"></i></td>
                            <?php } ?>
                          </tr>
                          <tr>
                            <td>Brake Assist</td>
                            <?php if ($result->BrakeAssist == 1) {
                            ?>
                              <td><i class="fa fa-check" aria-hidden="true"></i></td>
                            <?php  } else { ?>
                              <td><i class="fa fa-close" aria-hidden="true"></i></td>
                            <?php } ?>
                          </tr>

                          <tr>
                            <td>Driver Airbag</td>
                            <?php if ($result->DriverAirbag == 1) {
                            ?>
                              <td><i class="fa fa-check" aria-hidden="true"></i></td>
                            <?php } else { ?>
                              <td><i class="fa fa-close" aria-hidden="true"></i></td>
                            <?php } ?>
                          </tr>

                          <tr>
                            <td>Passenger Airbag</td>
                            <?php if ($result->PassengerAirbag == 1) {
                            ?>
                              <td><i class="fa fa-check" aria-hidden="true"></i></td>
                            <?php } else { ?>
                              <td><i class="fa fa-close" aria-hidden="true"></i></td>
                            <?php } ?>
                          </tr>

                          <tr>
                            <td>Crash Sensor</td>
                            <?php if ($result->CrashSensor == 1) {
                            ?>
                              <td><i class="fa fa-check" aria-hidden="true"></i></td>
                            <?php } else { ?>
                              <td><i class="fa fa-close" aria-hidden="true"></i></td>
                            <?php } ?>
                          </tr>

                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>

              </div>
          <?php }
      } ?>

            </div>

            <!--Side-Bar-->
            <aside class="col-md-3">

              <div class="share_vehicle">
                <p>Share:
                  <a href="#" class="share-btn" data-platform="email"><i class="fa fa-envelope" aria-hidden="true"></i></a>
                </p>
              </div>
              <div class="sidebar_widget">
                <div class="widget_heading">
                  <h5><i class="fa fa-check-circle" aria-hidden="true"></i> Book Now</h5>
                </div>
                <form method="post" id="bookForm" onsubmit="return validateDates()">
                  <?php if (isset($_SESSION['login'])) { ?>
                    <div class="form-group">
                      <label>From (date):</label>
                      <input type="date" class="form-control" name="fromdate" id="fromdate" min="" placeholder="From Date" required>
                    </div>
                    <div class="form-group">
                      <label>To (date):</label>
                      <input type="date" class="form-control" name="todate" id="todate" min="" placeholder="To Date" required>
                    </div>
                    <div class="form-group">
                      <label>Pick-Up Location:</label>
                      <select class="form-control" name="pickupLocation" id="pickupLocation">
                        <?php
                        $sql = "SELECT id, BranchLocation FROM tblbranches";
                        $stmt = $dbh->prepare($sql);
                        $stmt->execute();
                        $branches = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        if ($branches) {
                          foreach ($branches as $branch) {
                            if ($result->Location == $branch['id'])
                              echo '<option value="' . $branch['id'] . '" selected>' . $branch['BranchLocation'] . '</option>';
                            else
                              echo '<option value="' . $branch['id'] . '" disabled>' . $branch['BranchLocation'] . '</option>';
                          }
                        }
                        ?>
                      </select>
                    </div>
                    <div class="form-group">
                      <label>Insurance:</label>
                      <select class="form-control" name="insurance" id="insurance">
                        <?php
                        $sql = "SELECT id, InsuranceName, PricePerDay FROM tblinsurances";
                        $stmt = $dbh->prepare($sql);
                        $stmt->execute();
                        $insurances = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        if ($insurances) {
                          foreach ($insurances as $insurance) {
                            echo '<option value="' . $insurance['id'] . '">' . $insurance['InsuranceName'] . ' ($' . $insurance['PricePerDay'] . ' Per Day)</option>';
                          }
                        }
                        ?>
                      </select>
                    </div>
                    <div class="form-group">
                      <label>Choose Payment:</label>
                      <select class="form-control" name="paymentType" id="paymentType" onchange="paymentSelection(this.value);">
                        <option value="0">At Pick-Up</option>
                        <option value="1">By Card</option>
                      </select>
                    </div><br>
                    <div class="form-group">
                      <?php
                      foreach ($user as $result) {
                        if ($result->DrivingLicense == null || empty($result->DrivingLicense))
                          echo '<p style="margin-bottom:5px;color:red;margin-top:-10px;">Please enter your driver license number in your profile settings!</p>';
                      }
                      ?>
                      <input type="submit" class="btn" name="submit" id="bookBtn" value="Book" <?php if ($result->DrivingLicense == null || empty($result->DrivingLicense)) echo 'disabled'; ?>>
                    </div>
                  <?php } else { ?>
                    <a href="#loginform" class="btn btn-xs uppercase" data-toggle="modal" data-dismiss="modal">Login To Book</a>
                  <?php } ?>
                </form>
              </div>
            </aside>
          </div>
          <div class="space-20"></div>
          <div class="divider"></div>

          <!--Similar-Type-Cars-->
          <div class="similar_cars">
            <h3>Similar Type Cars</h3>
            <div class="row">
              <?php
              $bid = $_SESSION['brndid'];
              $currentCarId = $_GET['vhid'];

              $sql = "SELECT tblvehicles.VehiclesTitle, tblvehicles.VehiclesType, tblbrands.BrandName, tblvehicles.PricePerDay, tblvehicles.FuelType, 
               tblvehicles.ModelYear, tblvehicles.id, tblvehicles.SeatingCapacity, tblvehicles.VehiclesOverview, 
               tblvehicles.Vimage1 
              FROM tblvehicles 
              JOIN tblbrands ON tblbrands.id = tblvehicles.VehiclesBrand 
              WHERE tblvehicles.VehiclesType = :CurrentType AND tblvehicles.id != :currentCarId 
              LIMIT 4";

              $query = $dbh->prepare($sql);
              $query->bindParam(':CurrentType', $CurrentType, PDO::PARAM_STR);
              $query->bindParam(':currentCarId', $currentCarId, PDO::PARAM_STR);
              $query->execute();
              $results = $query->fetchAll(PDO::FETCH_OBJ);

              if ($query->rowCount() > 0) {
                foreach ($results as $result) { ?>
                  <div class="col-md-3 grid_listing">
                    <div class="product-listing-m gray-bg">
                      <div class="product-listing-img">
                        <a href="vehicle-details.php?vhid=<?php echo ($result->id); ?>">
                          <img src="admin/img/vehicleimages/<?php echo ($result->Vimage1); ?>" class="img-responsive" alt="image" style="height:20vh;object-fit:cover;" />
                        </a>
                      </div>
                      <div class="product-listing-content">
                        <h5><a href="vehicle-details.php?vhid=<?php echo ($result->id); ?>">
                            <?php echo ($result->BrandName); ?> <?php echo ($result->VehiclesTitle); ?>
                          </a></h5>
                        <p class="list-price"><?php echo $currencySymbol; ?><span id="price"><?php echo ($result->PricePerDay); ?></span> /Day</p>
                      </div>
                    </div>
                  </div>
              <?php }
              } else {
                echo '<p style="margin-bottom:-30px;">&ensp;&ensp;No similar vehicle found.</p>';
              }
              ?>
            </div>
          </div>
        </div>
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

      <script src="assets/js/jquery.min.js"></script>
      <script src="assets/js/bootstrap.min.js"></script>
      <script src="assets/js/interface.js"></script>
      <script src="assets/js/bootstrap-slider.min.js"></script>
      <script src="assets/js/slick.min.js"></script>
      <script src="assets/js/owl.carousel.min.js"></script>
      <script>
        document.addEventListener('DOMContentLoaded', function() {
          const today = new Date().toISOString().split('T')[0];
          document.getElementById("fromdate").setAttribute("min", today);
          document.getElementById("todate").setAttribute("min", today);
        });

        function validateDates() {
          const fromDate = new Date(document.getElementById("fromdate").value);
          const toDate = new Date(document.getElementById("todate").value);

          if (toDate <= fromDate) {
            alert("The 'To date' must be later than the 'From date'. Please choose a valid date range.");
            return false;
          }
          return true;
        }

        const bookButton = document.getElementById('bookBtn');

        function paymentSelection(value) {
          if (value != 1) {
            bookButton.value = "Book"
          } else {
            bookButton.value = "Pay Now"
          }
        }

        document.querySelectorAll('.share-btn').forEach(button => {
          button.addEventListener('click', function(event) {
            event.preventDefault();
            const vehicleUrl = encodeURIComponent(window.location.href);
            const vehicleTitleElement = document.querySelector('.vehicle-title');
            const vehicleTitle = vehicleTitleElement ? encodeURIComponent(vehicleTitleElement.innerText) : "Check out this vehicle";
            let shareUrl;
            shareUrl = `mailto:?subject=${vehicleTitle}&body=Check out this vehicle: ${vehicleUrl}`;
            window.open(shareUrl, '_blank');
          });
        });
      </script>
</body>

</html>