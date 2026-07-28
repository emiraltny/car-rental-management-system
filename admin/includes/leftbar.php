	<nav class="ts-sidebar">
		<ul class="ts-sidebar-menu">
			<li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Dashboard</a></li>
			<li <?php if ($_SESSION['arole'] == 1) echo 'style="display:none;"'; ?>><a href="#"><i class="fa fa-wrench"></i>Administrative Accounts</a>
				<ul>
					<li><a href="create-mng-account.php">Create Account</a></li>
					<li><a href="administrative-accounts.php">Manage Accounts</a></li>
				</ul>
			</li>
			<li <?php if ($_SESSION['arole'] == 1) echo 'style="display:none;"'; ?>><a href="#"><i class="fa fa-trophy"></i>Campaigns</a>
				<ul>
					<li><a href="create-campaign.php">Create Campaign</a></li>
					<li><a href="manage-campaigns.php">Manage Campaigns</a></li>
				</ul>
			</li>
			<li <?php if ($_SESSION['arole'] == 1) echo 'style="display:none;"'; ?>><a href="#"><i class="fa fa-building"></i>Branches</a>
				<ul>
					<li><a href="create-branch.php">Create Branch</a></li>
					<li><a href="manage-branches.php">Manage Branches</a></li>
				</ul>
			</li>
			<li <?php if ($_SESSION['arole'] == 1) echo 'style="display:none;"'; ?>><a href="#"><i class="fa fa-table"></i>Brands</a>
				<ul>
					<li><a href="create-brand.php">Create Brand</a></li>
					<li><a href="manage-brands.php">Manage Brands</a></li>
				</ul>
			</li>
			<li><a href="#"><i class="fa fa-car"></i>Vehicles</a>
				<ul>
					<li <?php if ($_SESSION['arole'] == 1) echo 'style="display:none;"'; ?>><a href="post-vehicle.php">Post a Vehicle</a></li>
					<li><a href="manage-vehicles.php">Manage Vehicles</a></li>
				</ul>
			</li>
			<li <?php if ($_SESSION['arole'] == 1) echo 'style="display:none;"'; ?>><a href="#"><i class="fa fa-medkit"></i>Insurances</a>
				<ul>
					<li><a href="create-insurance.php">Create Insurance</a></li>
					<li><a href="manage-insurances.php">Manage Insurances</a></li>
				</ul>
			</li>
			<li><a href="#"><i class="fa fa-shopping-cart"></i>Bookings</a>
				<ul>
					<li><a href="new-bookings.php">New</a></li>
					<li><a href="confirmed-bookings.php">Confirmed</a></li>
					<li><a href="canceled-bookings.php">Cancelled</a></li>
				</ul>
			</li>
			<li <?php if ($_SESSION['arole'] == 1) echo 'style="display:none;"'; ?>><a href="registered-users.php"><i class="fa fa-users"></i>Registered Users</a></li>
			<li <?php if ($_SESSION['arole'] == 1) echo 'style="display:none;"'; ?>><a href="manage-subscribers.php"><i class="fa fa-envelope"></i>Subscribers</a></li>
			<li <?php if ($_SESSION['arole'] == 1) echo 'style="display:none;"'; ?>><a href="testimonials.php"><i class="fa fa-comments"></i>Testimonials</a></li>
			<li <?php if ($_SESSION['arole'] == 1) echo 'style="display:none;"'; ?>><a href="manage-queries.php"><i class="fa fa-question-circle"></i>Queries</a></li>
			<li <?php if ($_SESSION['arole'] == 1) echo 'style="display:none;"'; ?>><a href="manage-pages.php"><i class="fa fa-files-o"></i>Pages</a></li>
			<li <?php if ($_SESSION['arole'] == 1) echo 'style="display:none;"'; ?>><a href="update-contact.php"><i class="fa fa-phone-square"></i>Contact Info</a></li>
		</ul>
	</nav>