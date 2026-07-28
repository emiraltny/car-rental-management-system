<?php
session_start();
error_reporting(0);
include('includes/config.php');
if (strlen($_SESSION['alogin']) == 0) {
	header('location:index.php');
} else {
	if (isset($_REQUEST['eid'])) {
		$eid = intval($_GET['eid']);
		$status = "2";
		$sql = "UPDATE tblbookings SET Status=:status WHERE  id=:eid";
		$query = $dbh->prepare($sql);
		$query->bindParam(':status', $status, PDO::PARAM_STR);
		$query->bindParam(':eid', $eid, PDO::PARAM_STR);
		$query->execute();
		echo "<script>alert('Booking Successfully Cancelled');</script>";
		echo "<script type='text/javascript'> document.location = 'canceled-bookings.php'; </script>";
	}

	if (isset($_REQUEST['aeid'])) {
		$aeid = intval($_GET['aeid']);
		$status = 1;
		$sql = "UPDATE tblbookings SET Status=:status WHERE  id=:aeid";
		$query = $dbh->prepare($sql);
		$query->bindParam(':status', $status, PDO::PARAM_STR);
		$query->bindParam(':aeid', $aeid, PDO::PARAM_STR);
		$query->execute();
		echo "<script>alert('Booking Successfully Confirmed');</script>";
		echo "<script type='text/javascript'> document.location = 'confirmed-bookings.php'; </script>";
	}
?>

	<!doctype html>
	<html lang="en">

	<head>
		<meta charset="UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
		<meta name="description" content="">
		<meta name="author" content="">
		<meta name="theme-color" content="#3e454c">

		<title>RentToGo | Booking Details (Admin)</title>

		<!-- Font awesome -->
		<link rel="stylesheet" href="css/font-awesome.min.css">
		<!-- Sandstone Bootstrap CSS -->
		<link rel="stylesheet" href="css/bootstrap.min.css">
		<!-- Bootstrap Datatables -->
		<link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
		<!-- Bootstrap social button library -->
		<link rel="stylesheet" href="css/bootstrap-social.css">
		<!-- Bootstrap select -->
		<link rel="stylesheet" href="css/bootstrap-select.css">
		<!-- Bootstrap file input -->
		<link rel="stylesheet" href="css/fileinput.min.css">
		<!-- Awesome Bootstrap checkbox -->
		<link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
		<!-- Favicon -->
		<link rel="shortcut icon" href="../assets/images/favicon-icon/favicon.png">
		<!-- Admin Style -->
		<link rel="stylesheet" href="css/style.css">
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
		<?php include('includes/header.php'); ?>
		<div class="ts-main-content">
			<?php include('includes/leftbar.php'); ?>
			<div class="content-wrapper">
				<div class="container-fluid">
					<div class="row">
						<div class="col-md-12">
							<h2 class="page-title">Booking Details</h2>
							<div class="panel panel-default">
								<div class="panel-heading">Bookings Info</div>
								<div class="panel-body">
									<div id="print">
										<table border="1" class="display table table-striped table-bordered table-hover" cellspacing="0" width="100%">
											<tbody>
												<?php
												$bid = intval($_GET['bid']);
												$sql = "SELECT tblusers.*,tblbrands.BrandName,tblvehicles.VehiclesTitle,tblbookings.FromDate,tblbookings.Payment,tblbookings.DiscountRate,tblbookings.Location,tblbookings.Insurance,tblbookings.ToDate,tblbookings.status,tblbookings.VehicleId as vid,tblbookings.Status,tblbookings.PostingDate,tblbookings.id,tblbookings.BookingNumber,DATEDIFF(tblbookings.ToDate,tblbookings.FromDate) as totalnodays,tblvehicles.PricePerDay,tblbookings.LastUpdationDate 
									  			from tblbookings join tblvehicles on tblvehicles.id=tblbookings.VehicleId join tblusers on tblusers.EmailId=tblbookings.userEmail join tblbrands on tblvehicles.VehiclesBrand=tblbrands.id where tblbookings.id=:bid";
												$query = $dbh->prepare($sql);
												$query->bindParam(':bid', $bid, PDO::PARAM_STR);
												$query->execute();
												$results = $query->fetchAll(PDO::FETCH_OBJ);
												$cnt = 1;
												if ($query->rowCount() > 0) {
													foreach ($results as $result) {				?>
														<h3 style="text-align:center">#<?php echo ($result->BookingNumber); ?> Booking Details </h3><br>
														<tr>
															<th colspan="4" style="text-align:center;color:blue">User Details</th>
														</tr>
														<tr>
															<th>Booking Num</th>
															<td>#<?php echo ($result->BookingNumber); ?></td>
															<th>Name</th>
															<td><?php echo ($result->FullName); ?></td>
														</tr>
														<tr>
															<th>Email Address</th>
															<td><?php echo ($result->EmailId); ?></td>
															<th>Contact No</th>
															<td><?php echo ($result->ContactNo); ?></td>
														</tr>
														<tr>
															<th>Address</th>
															<td><?php echo ($result->Address); ?></td>
															<th>Driving License</th>
															<td><?php echo ($result->DrivingLicense); ?></td>
														</tr>

														<tr>
															<th colspan="4" style="text-align:center;color:blue">Booking Details</th>
														</tr>
														<tr>
															<th>Vehicle Name</th>
															<td><?php echo ($result->BrandName); ?> <?php echo ($result->VehiclesTitle); ?></td>
															<th>Booking Date</th>
															<td><?php echo ($result->PostingDate); ?></td>
														</tr>
														<tr>
															<th>From Date</th>
															<td><?php echo ($result->FromDate); ?></td>
															<th>To Date</th>
															<td><?php echo ($result->ToDate); ?></td>
														</tr>
														<tr>
															<th>Total Days</th>
															<td><?php echo ($tdays = $result->totalnodays); ?></td>
															<th>Rent Per Day</th>
															<td>$<?php if (!$result->DiscountRate) echo ($ppdays = $result->PricePerDay);
																	else echo ($ppdays = $result->PricePerDay - ($result->PricePerDay * $result->DiscountRate / 100)); ?></td>
														</tr>
														<tr>
															<th>Discount Applied</th>
															<td><?php echo ($result->DiscountRate); ?>%</td>
															<th>Insurance</th>
															<?php
															$insid = $result->Insurance;
															$sql = "SELECT InsuranceName, PricePerDay FROM tblinsurances WHERE id = :insid";
															$stmt = $dbh->prepare($sql);
															$stmt->bindParam(':insid', $insid, PDO::PARAM_INT);
															$stmt->execute();
															$insr = $stmt->fetch(PDO::FETCH_ASSOC);
															?>
															<td><?php echo $insr['InsuranceName'] . ' ($<span id="price">' . $insr['PricePerDay'] . '</span> Per Day)' ?></td>
														</tr>
														<tr>
															<th>Grand Total</th>
															<td colspan="3">$<?php echo ($tdays * ($ppdays + $insr['PricePerDay'])); ?></td>
														</tr>
														<tr>
															<th colspan="4" style="text-align:center;color:blue">Other Details</th>
														</tr>
														<tr>
															<th>Booking Status</th>
															<td><?php
																if ($result->Status == 0) {
																	echo ('Not Confirmed yet');
																} else if ($result->Status == 1) {
																	echo ('Confirmed');
																} else {
																	echo ('Cancelled');
																}
																?></td>
															<th>Last Updation Date</th>
															<td><?php echo ($result->LastUpdationDate); ?></td>
														</tr>
														<tr>
															<th>Payment Method</th>
															<td>
																<?php
																if ($result->Payment == 1) {
																	echo ('By Card');
																} else {
																	echo ('At Pick-Up');
																}
																?>
															</td>
															<th>Pick-Up Location</th>
															<td>
																<?php
																$brchid = $result->Location;
																$sql = "SELECT BranchLocation FROM tblbranches WHERE id = :brchid";
																$stmt = $dbh->prepare($sql);
																$stmt->bindParam(':brchid', $brchid, PDO::PARAM_INT);
																$stmt->execute();
																$row = $stmt->fetch(PDO::FETCH_ASSOC);
																echo $row['BranchLocation'];
																?>
															</td>
														</tr>

														<?php if ($result->Status == 0) { ?>
															<tr>
																<td style="text-align:center" colspan="4">
																	<br><br><a href="booking-details.php?aeid=<?php echo ($result->id); ?>" onclick="return confirm('Do you really want to Confirm this booking')"><button class="btn-success"> Confirm Booking</button></a> &nbsp;&nbsp;&nbsp;
																	<a href="booking-details.php?eid=<?php echo ($result->id); ?>" onclick="return confirm('Do you really want to Cancel this Booking')"> <button class="btn-danger">Cancel Booking</button></a><br><br>
																</td>
															</tr>
														<?php } ?>
												<?php $cnt = $cnt + 1;
													}
												} ?>
											</tbody>
										</table>
										<form method="post">
											<input type="button" class="txtbox4" value="Print" onClick="f3();" style="cursor: pointer;" />
										</form>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- scripts -->
			<script src="js/jquery.min.js"></script>
			<script src="js/bootstrap-select.min.js"></script>
			<script src="js/bootstrap.min.js"></script>
			<script src="js/jquery.dataTables.min.js"></script>
			<script src="js/dataTables.bootstrap.min.js"></script>
			<script src="js/fileinput.js"></script>
			<script src="js/main.js"></script>
			<script language="javascript" type="text/javascript">
				function f3() {
					window.print();
				}
			</script>
	</body>

	</html>
<?php } ?>