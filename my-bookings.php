<?php
session_start();
error_reporting(0);
include('includes/config.php');
$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
if (strlen($_SESSION['login']) == 0) {
  header('location:index.php');
} else {
  if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $rating = $_POST['rating-' . $id];
    $sql = "SELECT IsRated FROM tblbookings WHERE id = :id";
    $stmt = $dbh->prepare($sql);
    $stmt->execute([':id' => $id]);
    $isRated = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($isRated['IsRated'] == 0) {
      try {
        $dbh->beginTransaction();
        // Update selected booking's rate status
        $stmt1 = $dbh->prepare("UPDATE tblbookings SET IsRated = 1 WHERE id = :id");
        $stmt1->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt1->execute();
        // Get VehicleId from booking
        $stmt2 = $dbh->prepare("SELECT VehicleId FROM tblbookings WHERE id = :id");
        $stmt2->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt2->execute();
        $vehicleId = $stmt2->fetchColumn();
        // Apply rate counts to vehicles table
        if ($vehicleId) {
          $stmt3 = $dbh->prepare("UPDATE tblvehicles SET RatingCount = RatingCount + 1, Rating = Rating + :rating WHERE id = :vehicleId");
          $stmt3->bindParam(':rating', $rating, PDO::PARAM_INT);
          $stmt3->bindParam(':vehicleId', $vehicleId, PDO::PARAM_INT);
          $stmt3->execute();
        }
        $dbh->commit();
      } catch (PDOException $e) {
        $pdo->rollBack();
      }
    }
  }
?>
  <!DOCTYPE HTML>
  <html lang="en">

  <head>
    <title>RentToGo | My Bookings</title>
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
    <!-- Google-Font-->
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
    <section class="page-header profile_page">
      <div class="container">
        <div class="page-header_wrap">
          <div class="page-heading">
            <h1>My Bookings</h1>
          </div>
          <ul class="coustom-breadcrumb">
            <li><a href="index.php">Home</a></li>
            <li>My Bookings</li>
          </ul>
        </div>
      </div>
      <div class="dark-overlay"></div>
    </section>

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
    $sql = "SELECT * from tblusers where EmailId=:useremail ";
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
                <div class="col-md-8 col-sm-8">
                  <div class="profile_wrap">
                    <h5 class="uppercase underline" id="bookings">My Bookings </h5>
                    <div class="my_vehicles_list">
                      <ul class="vehicle_listing">
                        <?php
                        $useremail = $_SESSION['login'];
                        $sql = "SELECT tblvehicles.Vimage1 as Vimage1,tblvehicles.VehiclesTitle,tblvehicles.id as vid,tblbookings.id,tblbrands.BrandName,tblbookings.FromDate,tblbookings.ToDate,tblbookings.Status,Payment,DiscountRate,tblbookings.Location,tblbookings.Insurance,IsRated,tblvehicles.PricePerDay,DATEDIFF(tblbookings.ToDate,tblbookings.FromDate) as totaldays,tblbookings.BookingNumber  from tblbookings join tblvehicles on tblbookings.VehicleId=tblvehicles.id join tblbrands on tblbrands.id=tblvehicles.VehiclesBrand where tblbookings.userEmail=:useremail order by tblbookings.id desc";
                        $query = $dbh->prepare($sql);
                        $query->bindParam(':useremail', $useremail, PDO::PARAM_STR);
                        $query->execute();
                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                        $cnt = 1;
                        if ($query->rowCount() > 0) {
                          foreach ($results as $result) {
                            $currentPricePerDay = $result->PricePerDay;
                            if ($result->DiscountRate != 0)
                              $currentPricePerDay = $currentPricePerDay - ($currentPricePerDay * $result->DiscountRate / 100)
                        ?>
                            <li id="<?php echo ($result->BookingNumber); ?>">
                              <h4 style="color:darkblue">Booking No #<?php echo ($result->BookingNumber); ?></h4>
                              <div class="vehicle_img"> <a href="vehicle-details.php?vhid=<?php echo ($result->vid); ?>"><img src="admin/img/vehicleimages/<?php echo ($result->Vimage1); ?>" alt="image"></a></div>
                              <div class="vehicle_title">
                                <?php
                                $brchid = $result->Location;
                                $sql = "SELECT BranchLocation FROM tblbranches WHERE id = :brchid";
                                $stmt = $dbh->prepare($sql);
                                $stmt->bindParam(':brchid', $brchid, PDO::PARAM_INT);
                                $stmt->execute();
                                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                                ?>
                                <h6><a href="vehicle-details.php?vhid=<?php echo ($result->vid); ?>"> <?php echo ($result->BrandName); ?> <?php echo ($result->VehiclesTitle); ?></a></h6>
                                <p><b>From </b> <?php echo ($result->FromDate); ?> <b>To </b> <?php echo ($result->ToDate); ?><br><b>Pick-Up Location:</b>&nbsp;&nbsp;<?php echo $row['BranchLocation']; ?></p>
                              </div>
                              <?php if ($result->Status == 1) { ?>
                                <div class="vehicle_status">
                                  <?php
                                  $lastDate = new DateTime($result->ToDate);
                                  $currentDate = new DateTime();
                                  if ($lastDate > $currentDate) {
                                    echo '<p style="color:green;">Confirmed</p>';
                                    echo '<button class="btn" name="cancelBtn" onclick="window.location.href=\'contact-us.php#contact\';">Cancel</button>';
                                  } else {
                                    if (!$result->IsRated) { ?>
                                      <form style="padding-top:7px;" action="my-bookings.php?id=<?php echo $result->id; ?>#<?php echo ($result->BookingNumber); ?>" method="POST">
                                        <b>Rate the Car:</b>
                                        <div class="stars" data-booking-id="<?php echo $result->id; ?>">
                                          <input type="radio" id="star5-<?php echo $result->id; ?>" name="rating-<?php echo $result->id; ?>" value="5">
                                          <label for="star5-<?php echo $result->id; ?>">★</label>
                                          <input type="radio" id="star4-<?php echo $result->id; ?>" name="rating-<?php echo $result->id; ?>" value="4">
                                          <label for="star4-<?php echo $result->id; ?>">★</label>
                                          <input type="radio" id="star3-<?php echo $result->id; ?>" name="rating-<?php echo $result->id; ?>" value="3">
                                          <label for="star3-<?php echo $result->id; ?>">★</label>
                                          <input type="radio" id="star2-<?php echo $result->id; ?>" name="rating-<?php echo $result->id; ?>" value="2">
                                          <label for="star2-<?php echo $result->id; ?>">★</label>
                                          <input type="radio" id="star1-<?php echo $result->id; ?>" name="rating-<?php echo $result->id; ?>" value="1">
                                          <label for="star1-<?php echo $result->id; ?>">★</label>
                                        </div>
                                        <button type="submit" class="btn" name="rateBtn" id="rateBtn-<?php echo $result->id; ?>" disabled>Rate</button>
                                      </form>
                                  <?php
                                    } else {
                                      echo '<p style="color:green;"><i class="fa fa-check" style="margin:0px;"></i> Rated</p>';
                                    }
                                  }
                                  ?>
                                  <div class="clearfix"></div>
                                </div>
                              <?php } else if ($result->Status == 2) { ?>
                                <div class="vehicle_status">
                                  <p style="color:red">Cancelled</p>
                                  <div class="clearfix"></div>
                                </div>
                              <?php } else { ?>
                                <div class="vehicle_status">
                                  <p style="color:red">Not Confirmed Yet</p>
                                  <button class="btn" name="cancelBtn" onclick="window.location.href='contact-us.php#contact';">Cancel</button>
                                  <div class="clearfix"></div>
                                </div>
                              <?php } ?>
                            </li>
                            <h5 style="color:#605ee6">Invoice</h5>
                            <table style="margin-bottom:5px;">
                              <tr>
                                <th>Car Name</th>
                                <th>From Date</th>
                                <th>To Date</th>
                                <th>Total Days</th>
                                <th>Rent Price / Day</th>
                              </tr>
                              <tr>
                                <td><?php echo ($result->BrandName); ?> <?php echo ($result->VehiclesTitle); ?></td>
                                <td><?php echo ($result->FromDate); ?></td>
                                <td><?php echo ($result->ToDate); ?></td>
                                <td><?php echo ($tds = $result->totaldays); ?></td>
                                <?php
                                $insid = $result->Insurance;
                                $sql = "SELECT InsuranceName, PricePerDay FROM tblinsurances WHERE id = :insid";
                                $stmt = $dbh->prepare($sql);
                                $stmt->bindParam(':insid', $insid, PDO::PARAM_INT);
                                $stmt->execute();
                                $insr = $stmt->fetch(PDO::FETCH_ASSOC);
                                ?>
                                <td><?php echo $currencySymbol; ?><span id="price"><?php echo ($ppd = $currentPricePerDay); ?></span> + (<?php echo $insr['InsuranceName'] . ' ' . $currencySymbol . '<span id="price">' . $insr['PricePerDay'] . '</span>' ?>)</td>
                              </tr>
                              <tr>
                                <th colspan="4" style="text-align:center;"> Grand Total:</th>
                                <th><?php echo $currencySymbol; ?><span id="price"><?php echo ($tds * ($ppd + $insr['PricePerDay'])); ?></span></th>
                              </tr>
                            </table>
                            <b>Payment Method:</b>&nbsp;
                            <?php
                            if ($result->Payment == 1)
                              echo 'By Card';
                            else
                              echo 'At Pick-Up';
                            if ($result->DiscountRate != 0)
                              echo ' (<i>' . $result->DiscountRate . '% Discount Applied</i> )';
                            ?>
                            <hr />
                          <?php }
                        } else { ?>
                          <h5 align="center" style="color:red">No booking yet</h5>
                        <?php } ?>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
        </section>
        <!--Footer-->
        <?php include('includes/footer.php'); ?>
        <!-- Scripts -->
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
        <script src="assets/js/interface.js"></script>
        <!--bootstrap-slider-JS-->
        <script src="assets/js/bootstrap-slider.min.js"></script>
        <!--Slider-JS-->
        <script src="assets/js/slick.min.js"></script>
        <script src="assets/js/owl.carousel.min.js"></script>
        <script>
          document.querySelectorAll('.stars').forEach(starGroup => {
            const bookingId = starGroup.getAttribute('data-booking-id');
            const rateBtn = document.getElementById(`rateBtn-${bookingId}`);
            starGroup.addEventListener('change', () => {
              if (starGroup.querySelector(`input[name="rating-${bookingId}"]:checked`)) {
                rateBtn.disabled = false;
                rateBtn.style.backgroundColor = "blue";
                rateBtn.style.cursor = "pointer";
              } else {
                rateBtn.disabled = true;
                rateBtn.style.backgroundColor = "gray";
                rateBtn.style.cursor = "not-allowed";
              }
            });
          });
        </script>
  </body>

  </html>
<?php } ?>