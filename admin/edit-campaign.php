<?php
session_start();
error_reporting(0);
include('includes/config.php');
if (strlen($_SESSION['alogin']) == 0) {
	header('location:index.php');
} else {
	if ($_SESSION['arole'] == 1)
		header('location:dashboard.php');
	if (isset($_POST['submit'])) {
		$CampaignName = $_POST['CampaignName'];
		$DiscountRate = $_POST['DiscountRate'];
		$id = $_GET['id'];
		$sql = "UPDATE  tblcampaigns SET CampaignName=:CampaignName,DiscountRate=:DiscountRate WHERE id=:id";
		$query = $dbh->prepare($sql);
		$query->bindParam(':CampaignName', $CampaignName, PDO::PARAM_STR);
		$query->bindParam(':DiscountRate', $DiscountRate, PDO::PARAM_STR);
		$query->bindParam(':id', $id, PDO::PARAM_STR);
		$query->execute();
		$lastInsertId = $dbh->lastInsertId();

		$msg = " Campaign Updated Successfully";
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

		<title>RentToGo | Edit Campaign (Admin)</title>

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
							<h2 class="page-title">Update Campaign</h2>
							<div class="row">
								<div class="col-md-10">
									<div class="panel panel-default">
										<div class="panel-heading">Campaign</div>
										<div class="panel-body">
											<form method="post" name="chngpwd" class="form-horizontal" onSubmit="return valid();">
												<?php if (isset($error)) { ?><div class="errorWrap"><strong>ERROR</strong>:<?php echo ($error); ?> </div><?php } else if (isset($msg)) { ?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo ($msg); ?> </div><?php } ?>
												<?php
												$id = $_GET['id'];
												$ret = "select * from tblcampaigns where id=:id";
												$query = $dbh->prepare($ret);
												$query->bindParam(':id', $id, PDO::PARAM_STR);
												$query->execute();
												$results = $query->fetchAll(PDO::FETCH_OBJ);
												$cnt = 1;
												if ($query->rowCount() > 0) {
													foreach ($results as $result) {
												?>
														<div class="form-group">
															<label class="col-sm-2 control-label">Campaign Name:<span style="color:red">*</span></label>
															<div class="col-sm-4">
																<input type="text" name="CampaignName" id="CampaignName" class="form-control" value="<?php echo ($result->CampaignName); ?>" required>
															</div>
															<label class="col-sm-2 control-label">Discount Rate(%):<span style="color:red">*</span></label>
															<div class="col-sm-4">
																<input type="text" maxlength="3" name="DiscountRate" id="DiscountRate" class="form-control" value="<?php echo ($result->DiscountRate); ?>" required>
															</div>
														</div>
														<div class="hr-dashed"></div>
												<?php }
												} ?>
												<div class="form-group">
													<div class="col-sm-8 col-sm-offset-4">
														<button class="btn-primary" name="submit" type="submit">SUBMIT</button>
													</div>
												</div>
											</form>
										</div>
									</div>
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
		<script>
			document.getElementById('DiscountRate').addEventListener('input', function(e) {
				let input = e.target.value;
				input = input.replace(/\D/g, '');
				if (input > 100) input = '100';
				e.target.value = input;
			});
		</script>
	</body>

	</html>
<?php } ?>