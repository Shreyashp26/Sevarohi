<?php
session_start();

include('dbConnection.php');

// Same session values that acceptRequest.php reads (set while the driver views the request list).
$dmobile = $_SESSION['dmobile'];
$pat_mobile = $_SESSION['mobile'];
$pick = $_SESSION['pick'] ?? "";
$drop = $_SESSION['drop'] ?? "";

if (!$conn) {
    die("Connection error");
}
else{
	$stmt = $conn->prepare("DELETE FROM `requests` WHERE pat_mobile = ?");
	$stmt->bind_param("s", $pat_mobile);
	$result = $stmt->execute();
	if($result){ // REACHED HOSPITAL
		// (the old code used $pmobile, $pick and $drop, which were never defined, so history rows were empty)
		$stmt2 = $conn->prepare("INSERT INTO `driver_booking_history` (`dmobile`, `pat_mobile`, `dpickup`, `ddropoff`, `dt`) VALUES (?, ?, ?, ?, current_timestamp())");
		$stmt2->bind_param("ssss", $dmobile, $pat_mobile, $pick, $drop);
		$stmt2->execute();
		header('location:driverHistoryDB.php');
	}
	else{
        echo "error";
	}
}
$conn->close();
?>
