<?php
session_start();
include('includes/config.php');
error_reporting(0);

$sql = "SELECT CampaignName, DiscountRate FROM tblcampaigns WHERE IsActive = 1";
$stmt = $dbh->prepare($sql);
$stmt->execute();
$campaign = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE HTML>
<html lang="en">

<head>

  <title>RentToGo | Car Listing</title>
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
  <section class="page-header listing_page">
    <div class="container">
      <div class="page-header_wrap">
        <div class="page-heading">
          <?php
          if (isset($_POST['searchdata'])) {
            echo '<h1>Search result of keyword "' . $_POST['searchdata'] . '"</h1>';
          } else {
            echo '<h1>Results of applied filters</h1>';
          }
          ?>
        </div>
        <ul class="coustom-breadcrumb">
          <li><a href="index.php">Home</a></li>
          <li>Car Listing</li>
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

  <!--Listing-->
  <section class="listing-page" id="listing">
    <div class="container">
      <div class="row">
        <div class="col-md-9 col-md-push-3">
          <?php
          if ($campaign)
            echo '<h3 style="color:#ef4e5b;">' . $campaign['DiscountRate'] . '% Discount on all vehicles special for ' . $campaign['CampaignName'] . '!</h3>';
          ?>
          <div class="result-sorting-wrapper">
            <div class="sorting-count">
              <?php
              if (isset($_POST['searchdata'])) {
                $searchdata = $_POST['searchdata'];
                $searchTerm = '%' . $searchdata . '%';

                $sql = "SELECT tblvehicles.id 
                FROM tblvehicles 
                JOIN tblbrands ON tblbrands.id = tblvehicles.VehiclesBrand 
                WHERE tblvehicles.VehiclesTitle LIKE :search 
                OR tblvehicles.FuelType LIKE :search 
                OR tblvehicles.VehiclesType LIKE :search 
                OR tblbrands.BrandName LIKE :search 
                OR tblvehicles.ModelYear LIKE :search";

                $query = $dbh->prepare($sql);
                $query->bindParam(':search', $searchTerm, PDO::PARAM_STR);
                $query->execute();
                $cnt = $query->rowCount();

                $sql = "SELECT tblvehicles.*, tblbrands.BrandName, tblbrands.id as bid 
                FROM tblvehicles 
                JOIN tblbrands ON tblbrands.id = tblvehicles.VehiclesBrand 
                WHERE tblvehicles.VehiclesTitle LIKE :search 
                OR tblvehicles.FuelType LIKE :search 
                OR tblvehicles.VehiclesType LIKE :search 
                OR tblbrands.BrandName LIKE :search 
                OR tblvehicles.ModelYear LIKE :search";

                $query = $dbh->prepare($sql);
                $query->bindParam(':search', $searchTerm, PDO::PARAM_STR);
                $query->execute();
                $results = $query->fetchAll(PDO::FETCH_OBJ);
                $cnt = $query->rowCount();
              } else {
                $cartype = isset($_POST['cartype']) ? $_POST['cartype'] : '';
                $brand = isset($_POST['brand']) ? $_POST['brand'] : '';
                $fueltype = isset($_POST['fueltype']) ? $_POST['fueltype'] : '';
                $location = isset($_POST['location']) ? $_POST['location'] : '';
                $maxBudget = isset($_POST['maxBudget']) ? $_POST['maxBudget'] : '';

                $sqlCount = "SELECT id FROM tblvehicles";
                $whereClause = [];
                if ($cartype) {
                  $whereClause[] = "tblvehicles.VehiclesType = :cartype";
                }
                if ($brand) {
                  $whereClause[] = "tblvehicles.VehiclesBrand = :brand";
                }
                if ($fueltype) {
                  $whereClause[] = "tblvehicles.FuelType = :fueltype";
                }
                if ($location) {
                  $whereClause[] = "tblvehicles.Location = :location";
                }
                if ($maxBudget) {
                  if ($campaign) {
                    $discountRate = $campaign['DiscountRate'];
                    $whereClause[] = "tblvehicles.PricePerDay - ((PricePerDay*$discountRate)/100) <= :maxBudget";
                  } else {
                    $whereClause[] = "tblvehicles.PricePerDay <= :maxBudget";
                  }
                }
                if (count($whereClause) > 0) {
                  $sqlCount .= " WHERE " . implode(" AND ", $whereClause);
                }

                $queryCount = $dbh->prepare($sqlCount);
                if ($cartype) {
                  $queryCount->bindParam(':cartype', $cartype, PDO::PARAM_STR);
                }
                if ($brand) {
                  $queryCount->bindParam(':brand', $brand, PDO::PARAM_STR);
                }
                if ($fueltype) {
                  $queryCount->bindParam(':fueltype', $fueltype, PDO::PARAM_STR);
                }
                if ($location) {
                  $queryCount->bindParam(':location', $location, PDO::PARAM_STR);
                }
                if ($maxBudget) {
                  $queryCount->bindParam(':maxBudget', $maxBudget, PDO::PARAM_INT);
                }
                $queryCount->execute();
                $cnt = $queryCount->rowCount();
              }
              ?>
              <p><span><?php echo ($cnt); ?> Listings found</span></p>
            </div>
          </div>

          <?php
          if (isset($_POST['searchdata'])) {
            $sql = "SELECT tblvehicles.*, tblbrands.BrandName, tblbrands.id as bid 
            FROM tblvehicles 
            JOIN tblbrands ON tblbrands.id = tblvehicles.VehiclesBrand 
            WHERE tblvehicles.VehiclesTitle LIKE :search 
            OR tblvehicles.FuelType LIKE :search 
            OR tblvehicles.VehiclesType LIKE :search 
            OR tblbrands.BrandName LIKE :search 
            OR tblvehicles.ModelYear LIKE :search";

            $query = $dbh->prepare($sql);
            $query->bindParam(':search', $searchTerm, PDO::PARAM_STR);
            $query->execute();
            $results = $query->fetchAll(PDO::FETCH_OBJ);
            $cnt = 1;
          } else {
            $sql = "SELECT tblvehicles.*, tblbrands.BrandName, tblbrands.id as bid 
                  FROM tblvehicles 
                  JOIN tblbrands ON tblbrands.id = tblvehicles.VehiclesBrand";
            if (count($whereClause) > 0) {
              $sql .= " WHERE " . implode(" AND ", $whereClause);
            }

            $query = $dbh->prepare($sql);
            if ($cartype) {
              $query->bindParam(':cartype', $cartype, PDO::PARAM_STR);
            }
            if ($brand) {
              $query->bindParam(':brand', $brand, PDO::PARAM_STR);
            }
            if ($fueltype) {
              $query->bindParam(':fueltype', $fueltype, PDO::PARAM_STR);
            }
            if ($location) {
              $query->bindParam(':location', $location, PDO::PARAM_STR);
            }
            if ($maxBudget) {
              $query->bindParam(':maxBudget', $maxBudget, PDO::PARAM_STR);
            }
            $query->execute();
            $results = $query->fetchAll(PDO::FETCH_OBJ);
          }
          if ($query->rowCount() > 0) {
            foreach ($results as $result) {  ?>
              <div class="product-listing-m gray-bg">
                <div class="product-listing-img"><img src="admin/img/vehicleimages/<?php echo ($result->Vimage1); ?>" class="img-responsive" alt="Image" style="height:288px;object-fit:cover;" /> </a>
                </div>
                <div class="product-listing-content">
                  <h5>
                    <a href="vehicle-details.php?vhid=<?php echo ($result->id); ?>">
                      <?php echo ($result->BrandName); ?> <?php echo ($result->VehiclesTitle); ?>
                    </a>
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
                  </h5>
                  <p class="list-price" style="line-height:22px;">
                    <?php
                    if ($campaign)
                      echo '<span style="color:#848484;font-size:15px;text-decoration:line-through;">' . $currencySymbol . '<span id="price">' . $result->PricePerDay . '</span> Per Day</span><br>';
                    ?>
                    <b><?php echo $currencySymbol; ?><span id="price"><?php if ($campaign) echo ($result->PricePerDay - ($result->PricePerDay * $campaign['DiscountRate'] / 100));
                                                                      else echo ($result->PricePerDay); ?></span></b> Per Day
                  </p>
                  <ul>
                    <li><i class="fa fa-car" aria-hidden="true"></i><?php echo ($result->VehiclesType); ?></li>
                    <li><i class="fa fa-calendar" aria-hidden="true"></i><?php echo ($result->ModelYear); ?> model</li>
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
                  <a href="vehicle-details.php?vhid=<?php echo ($result->id); ?>" class="btn">View Details <span class="angle_arrow"><i class="fa fa-angle-right" aria-hidden="true"></i></span></a>
                </div>
              </div>
          <?php }
          } ?>
        </div>

        <!--Side-Bar-->
        <aside class="col-md-3 col-md-pull-9">
          <div class="sidebar_widget">
            <div class="widget_heading">
              <h5><i class="fa fa-filter" aria-hidden="true"></i> Find Your Car </h5>
            </div>
            <div class="sidebar_filter">
              <form action="search.php#listing" method="post">
                <div class="form-group select">
                  <select class="form-control" name="cartype">
                    <option value="">Select Car Type</option>
                    <option value="Sedan">Sedan</option>
                    <option value="SUV">SUV</option>
                    <option value="Hatchback">Hatchback</option>
                    <option value="Pickup">Pickup</option>
                    <option value="Crossover">Crossover</option>
                    <option value="Luxury">Luxury</option>
                  </select>
                </div>
                <div class="form-group select">
                  <select class="form-control" name="brand">
                    <option value="">Select Brand</option>

                    <?php $sql = "SELECT * from  tblbrands ";
                    $query = $dbh->prepare($sql);
                    $query->execute();
                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                    $cnt = 1;
                    if ($query->rowCount() > 0) {
                      foreach ($results as $result) {       ?>
                        <option value="<?php echo ($result->id); ?>"><?php echo ($result->BrandName); ?></option>
                    <?php }
                    } ?>

                  </select>
                </div>
                <div class="form-group select">
                  <select class="form-control" name="fueltype">
                    <option value="">Select Fuel Type</option>
                    <?php
                    $sql = "SELECT DISTINCT FuelType FROM tblvehicles";
                    $query = $dbh->prepare($sql);
                    $query->execute();
                    $fuelResults = $query->fetchAll(PDO::FETCH_OBJ);
                    if ($query->rowCount() > 0) {
                      foreach ($fuelResults as $fuel) { ?>
                        <option value="<?php echo ($fuel->FuelType); ?>"><?php echo ($fuel->FuelType); ?></option>
                    <?php }
                    } ?>
                  </select>
                </div>
                <div class="form-group select">
                  <select class="form-control" name="location">
                    <option value="">Select Location</option>
                    <?php
                    $sql = "SELECT id, BranchLocation FROM tblbranches";
                    $stmt = $dbh->prepare($sql);
                    $stmt->execute();
                    $branches = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    if ($branches) {
                      foreach ($branches as $branch) {
                        echo '<option value="' . $branch['id'] . '">' . $branch['BranchLocation'] . '</option>';
                      }
                    }
                    ?>
                  </select>
                </div>
                <div class="form-group">
                  <input type="number" name="maxBudget" class="form-control" placeholder="Enter your Max Budget ($)" min="0" />
                </div>
                <div class="form-group">
                  <button type="submit" class="btn btn-block"><i class="fa fa-search" aria-hidden="true"></i> Search Car</button>
                </div>
              </form>
            </div>
          </div>
        </aside>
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
  <!--bootstrap-slider-JS-->
  <script src="assets/js/bootstrap-slider.min.js"></script>
  <!--Slider-JS-->
  <script src="assets/js/slick.min.js"></script>
  <script src="assets/js/owl.carousel.min.js"></script>

</body>

</html>