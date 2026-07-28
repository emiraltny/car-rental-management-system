<div class="brand clearfix">
	<span style="float:left;">
		<a href="dashboard.php" style="font-size: 25px;">&nbsp;RentToGo | Admin Dashboard</a>
		<br>
		<span id="newBookings" style="color:white;display:none;">&nbsp;&nbsp;There are <b><span id="totalNewBookings">0</span></b> new booking! (<a href="new-bookings.php">View-All</a>)</span>
		<span id="noNewBookings" style="color:lightgray;">&nbsp;&nbsp;No new bookings.</span>
	</span>
	<span class="menu-btn"><i class="fa fa-bars"></i></span>
	<ul class="ts-profile-nav">
		<li class="ts-account">
			<a href="#"><img src="img/ts-avatar.jpg" class="ts-avatar hidden-side" alt=""> Account <i class="fa fa-angle-down hidden-side"></i></a>
			<ul>
				<li><a href="change-password.php">Change Password</a></li>
				<li><a href="logout.php">Logout</a></li>
			</ul>
		</li>
	</ul>
</div>
<script src="js/jquery.min.js"></script>
<script>
	function updateTotal() {
		$.ajax({
			url: 'newBookings.php',
			method: 'GET',
			success: function(data) {
				var response = JSON.parse(data);
				$('#totalNewBookings').text(response.total);
				if (response.total == 0) {
					newBookings.style.display = "none";
					noNewBookings.style.display = "block";
				} else {
					newBookings.style.display = "block";
					noNewBookings.style.display = "none";
				}
			},
			error: function() {
				console.log('Data Error');
			}
		});
	}
	$(document).ready(function() {
		updateTotal();
		setInterval(updateTotal, 10000);
	});
</script>