<?php
session_start();
error_reporting(0);
include('includes/config.php');
if (strlen($_SESSION['login']) == 0) {
  header('location:index.php');
  exit;
}
if (!isset($_GET["VehicleId"]) || !isset($_GET["FromDate"]) || !isset($_GET["ToDate"]) || !isset($_GET["Location"]) || !isset($_GET["Insurance"])) {
  header('location:index.php');
  exit;
}

$sql = "SELECT CampaignName, DiscountRate FROM tblcampaigns WHERE IsActive = 1";
$stmt = $dbh->prepare($sql);
$stmt->execute();
$campaign = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
  $fromdate = $_GET["FromDate"];
  $todate = $_GET["ToDate"];
  $currentDate = date('Y-m-d');
  $useremail = $_SESSION['login'];
  $status = 0;
  $Payment = 1;
  if ($campaign)
    $DiscountRate = $campaign['DiscountRate'];
  else
    $DiscountRate = 0;
  $location = $_GET["Location"];
  $insurance = $_GET["Insurance"];
  $vhid = $_GET['VehicleId'];
  $bookingno = mt_rand(100000000, 999999999);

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
    echo "<script>alert('Payment successful! You are directed to bookings page.');</script>";
    echo "<script type='text/javascript'> document.location = 'my-bookings.php#bookings'; </script>";
  } else {
    echo "<script>alert('Something went wrong. Please try again later.');</script>";
    echo "<script type='text/javascript'> document.location = 'car-listing.php'; </script>";
  }
  exit;
}
?>

<!DOCTYPE HTML>
<html lang="en">

<head>
  <title>RentToGo | Payment</title>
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
    th {
      background-color: #f4f4f4;
      font-weight: bold;
    }
  </style>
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
      <section class="user_profile inner_pages" style="padding-top:20px;padding-bottom:0px;">
        <div class="row">
          <div class="col-md-3 col-sm-3">
          </div>
          <div class="col-md-6 col-sm-8">
            <div class="profile_wrap">
              <h5 class="uppercase"><u>Payment for This Booking:</u></h5>
              <?php
              if ($campaign)
                echo '<h3 style="color:#ef4e5b;">' . $campaign['DiscountRate'] . '% Discount on all vehicles special for ' . $campaign['CampaignName'] . '!</h3>';
              ?>
              <h5 style="color:#605ee6">Invoice</h5>
              <?php
              $FromDate = new DateTime($_GET["FromDate"]);
              $ToDate = new DateTime($_GET["ToDate"]);
              $totalDay = $FromDate->diff($ToDate);
              $vehicleId = $_GET["VehicleId"];
              $sql = "SELECT b.BrandName AS bName, v.VehiclesTitle AS vTitle, v.PricePerDay AS vPrice FROM tblvehicles v JOIN tblbrands b ON v.VehiclesBrand = b.id WHERE v.id = :vehicleId";
              $stmt = $dbh->prepare($sql);
              $stmt->bindParam(':vehicleId', $vehicleId, PDO::PARAM_INT);
              $stmt->execute();
              $result = $stmt->fetch(PDO::FETCH_ASSOC);

              $currentPricePerDay = $result['vPrice'];
              if ($campaign)
                $currentPricePerDay = $currentPricePerDay - ($currentPricePerDay * $campaign['DiscountRate'] / 100);
              ?>
              <table style="margin-bottom:5px;">
                <tr>
                  <th>Car Name</th>
                  <th>From Date</th>
                  <th>To Date</th>
                  <th>Total Days</th>
                  <th>Rent Price / Day</th>
                </tr>
                <tr>
                  <td><?php echo $result['bName'] . ' ' . $result['vTitle'] ?></td>
                  <td><?php echo $_GET["FromDate"]; ?></td>
                  <td><?php echo $_GET["ToDate"]; ?></td>
                  <td><?php echo $totalDay->days; ?></td>
                  <?php
                  $insid = $_GET["Insurance"];
                  $sql = "SELECT InsuranceName, PricePerDay FROM tblinsurances WHERE id = :insid";
                  $stmt = $dbh->prepare($sql);
                  $stmt->bindParam(':insid', $insid, PDO::PARAM_INT);
                  $stmt->execute();
                  $insr = $stmt->fetch(PDO::FETCH_ASSOC);
                  ?>
                  <td><?php echo $currencySymbol; ?><span id="price"><?php echo $currentPricePerDay ?></span> + (<?php echo $insr['InsuranceName'] . ' ' . $currencySymbol . '<span id="price">' . $insr['PricePerDay'] . '</span>' ?>)</td>
                </tr>
                <tr>
                  <th colspan="4" style="text-align:center;">Total Payment Amount:</th>
                  <th><?php echo $currencySymbol; ?><span id="price"><?php echo (($currentPricePerDay + $insr['PricePerDay']) * $totalDay->days); ?></span></th>
                </tr>
              </table>
              <?php
              $brchid = $_GET["Location"];
              $sql = "SELECT BranchLocation FROM tblbranches WHERE id = :brchid";
              $stmt = $dbh->prepare($sql);
              $stmt->bindParam(':brchid', $brchid, PDO::PARAM_INT);
              $stmt->execute();
              $row = $stmt->fetch(PDO::FETCH_ASSOC);
              ?>
              <span><b>Pick-Up Location:</b>&nbsp;&nbsp;<?php echo $row['BranchLocation']; ?></span><br>
              <hr>
              <form method="post">
                <div style="background:#ededed;padding-top:20px;padding-bottom:10px;border-radius:15px;">
                  <div class="form-group">
                    <label class="control-label">Cardholder Name, Surname:</label>
                    <input class="form-control white_bg" name="fullname" id="fullname" type="text" required>
                  </div>
                  <div class="form-group">
                    <label class="control-label">Card Number:</label>
                    <input class="form-control white_bg" name="cardnumber" id="cardnumber" type="text" placeholder="XXXX XXXX XXXX XXXX" maxlength="19" required>
                  </div>
                  <div class="form-group">
                    <label class="control-label">Expiration Date:</label>
                    <div style="display:flex;">
                      <input class="form-control white_bg" name="month" id="month" type="text" style="width:90px;" placeholder="Month" maxlength="2" required>
                      <span style="padding-top:10px;font-size:20px;">&nbsp;/&nbsp;</span>
                      <input class="form-control white_bg" name="year" id="year" type="text" style="width:90px;" placeholder="Year" maxlength="4" required>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="control-label">CVV/CVV2:</label>
                    <input class="form-control white_bg" name="cvv" id="cvv" type="text" style="width:90px;" maxlength="3" required>
                  </div>
              <?php }
          } ?>
              <div class="form-group">
                <center><button type="submit" name="paymentBtn" class="btn">Pay Now<span class="angle_arrow"><i class="fa fa-angle-right" aria-hidden="true"></i></span></button></center>
              </div>
              <center><img src="assets/images/cards.png" class="img-responsive" alt="image" style="padding-top:5px;" /></center>
                </div>
                <br>
              </form>
            </div>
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

      <!-- Scripts -->
      <script src="assets/js/jquery.min.js"></script>
      <script src="assets/js/bootstrap.min.js"></script>
      <script src="assets/js/interface.js"></script>
      <script src="assets/js/bootstrap-slider.min.js"></script>
      <!--Slider-JS-->
      <script src="assets/js/slick.min.js"></script>
      <script src="assets/js/owl.carousel.min.js"></script>
      <script>
        document.getElementById('cardnumber').addEventListener('input', function(e) {
          let input = e.target.value;
          input = input.replace(/\s+/g, '');
          input = input.replace(/\D/g, '');
          const formattedInput = input.match(/.{1,4}/g)?.join(' ') || '';
          e.target.value = formattedInput;
        });

        document.getElementById('month').addEventListener('input', function(e) {
          let input = e.target.value;
          input = input.replace(/\D/g, '');
          if (input > 12) input = '12';
          e.target.value = input;
        });

        document.getElementById('year').addEventListener('input', function(e) {
          let input = e.target.value;
          input = input.replace(/\D/g, '');
          if (input.length > 4) input = input.slice(0, 4);
          e.target.value = input;
        });

        document.getElementById('cvv').addEventListener('input', function(e) {
          let input = e.target.value;
          input = input.replace(/\D/g, '');
          e.target.value = input;
        });
      </script>
</body>

</html>