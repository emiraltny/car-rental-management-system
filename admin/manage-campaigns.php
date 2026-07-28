<?php
session_start();
error_reporting(0);
include('includes/config.php');
if (strlen($_SESSION['alogin']) == 0) {
	header('location:index.php');
} else {
	if ($_SESSION['arole'] == 1)
		header('location:dashboard.php');
	if (isset($_GET['del'])) {
		$id = $_GET['del'];
		$sql = "delete from tblcampaigns  WHERE id=:id";
		$query = $dbh->prepare($sql);
		$query->bindParam(':id', $id, PDO::PARAM_STR);
		$query->execute();
		$msg = " Campaign Deleted Successfully";
	}
	if (isset($_GET['id']) && isset($_GET['status'])) {
		$id = $_GET['id'];
		$status = $_GET['status'];
		if ($status == 0) {
			$sql = "UPDATE tblcampaigns SET IsActive = :status WHERE id = :id";
		} else {
			$sql = "UPDATE tblcampaigns SET IsActive = CASE WHEN id = :id THEN 1 ELSE 0 END";
		}
		$query = $dbh->prepare($sql);
		$query->bindParam(':id', $id, PDO::PARAM_STR);
		if ($status == 0)
			$query->bindParam(':status', $status, PDO::PARAM_STR);
		$query->execute();
		if ($status == 0)
			$msg = " Campaign is disabled";
		else
			$msg = " Campaign is enabled";
	}

	// Get active campaign
	$sql = "SELECT CampaignName, DiscountRate FROM tblcampaigns WHERE IsActive = 1";
	$stmt = $dbh->prepare($sql);
	$stmt->execute();
	$campaign = $stmt->fetch(PDO::FETCH_ASSOC);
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

		<title>RentToGo | Manage Campaigns (Admin)</title>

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
							<h2 class="page-title">Manage Campaigns</h2>
							<?php
							if ($campaign)
								echo '<h3 style="margin-bottom:20px;">Currently active campaign: <b><span style="color:#ef4e5b;">' . $campaign['CampaignName'] . ' (' . $campaign['DiscountRate'] . '%)</span></b></h3>';
							?>
							<div class="panel panel-default">
								<div class="panel-heading">Campaigns</div>
								<div class="panel-body">
									<?php if (isset($error)) { ?><div class="errorWrap"><strong>ERROR</strong>:<?php echo ($error); ?> </div><?php } else if (isset($msg)) { ?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo ($msg); ?> </div><?php } ?>
									<table id="zctb" class="display table table-striped table-bordered table-hover" cellspacing="0" width="100%">
										<thead>
											<tr>
												<th>#</th>
												<th>Campaign Name</th>
												<th>Discount Rate</th>
												<th>Creation Date</th>
												<th>Updation Date</th>
												<th>Action</th>
											</tr>
										</thead>
										<tfoot>
											<tr>
												<th>#</th>
												<th>Campaign Name</th>
												<th>Discount Rate</th>
												<th>Creation Date</th>
												<th>Updation Date</th>
												<th>Action</th>
											</tr>
											</tr>
										</tfoot>
										<tbody>

											<?php $sql = "SELECT * from  tblcampaigns ";
											$query = $dbh->prepare($sql);
											$query->execute();
											$results = $query->fetchAll(PDO::FETCH_OBJ);
											$cnt = 1;
											if ($query->rowCount() > 0) {
												foreach ($results as $result) {				?>
													<tr <?php if ($result->IsActive) echo 'style="background-color:#bcffa7;"'; ?>>
														<td><?php echo ($cnt); ?></td>
														<td><?php echo ($result->CampaignName); ?></td>
														<td><?php echo ($result->DiscountRate); ?>%</td>
														<td><?php echo ($result->CreationDate); ?></td>
														<td><?php echo ($result->UpdationDate); ?></td>
														<td>
															<a href="manage-campaigns.php?id=<?php echo $result->id; ?>&status=<?php if ($result->IsActive) echo '0';
																																else echo '1'; ?>"><?php if ($result->IsActive) echo 'Disable';
																																														else echo 'Enable'; ?></a>&nbsp;&nbsp;
															<a href="edit-campaign.php?id=<?php echo $result->id; ?>"><i class="fa fa-edit"></i></a>&nbsp;&nbsp;
															<a href="manage-campaigns.php?del=<?php echo $result->id; ?>" onclick="return confirm('Do you want to delete');"><i class="fa fa-close"></i></a>
														</td>
													</tr>
											<?php $cnt = $cnt + 1;
												}
											} ?>
										</tbody>
									</table>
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
		<script src="js/main.js"></script>
	</body>

	</html>
<?php } ?>