<?php
include('includes/config.php');
$sql = "SELECT id FROM tblbookings WHERE Status = 0";
$stmt = $dbh->prepare($sql);
$stmt->execute();

$totalNewBookings = 0;
while ($stmt->fetch(PDO::FETCH_ASSOC)) {
    $totalNewBookings += 1;
}

echo json_encode(["total" => $totalNewBookings]);
