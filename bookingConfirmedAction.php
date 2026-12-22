<?php
session_start();
include('dbConnection.php');

// getting values with the help of session
$pat_mobile = $_SESSION['mobile'];
$pat_pick = $_SESSION['pickup'];
$pat_drop = $_SESSION['dropoff'];
//check connection
if(!$conn){
    die("Connection error"); 
}
else{	
	// INSERTING INTO requests table	
	$stmt = $conn->prepare("INSERT INTO requests(`pat_mobile`, `pat_pick`, `pat_drop`, `dt`) VALUES (?, ?, ?, current_timestamp())");
	$stmt->bind_param("sss", $pat_mobile, $pat_pick, $pat_drop);
	$result = $stmt->execute();
	//add a new data 
	if($result){
		//echo "Recorded into requests table";
		header("location:bookingConfirmed.php");
	}
	else{
        echo "error";
	}		
}
$conn->close();
?>