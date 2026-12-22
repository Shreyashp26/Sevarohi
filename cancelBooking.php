<?php
session_start();
include('dbConnection.php');

// getting values with the help of session
$pat_mobile = $_SESSION['mobile'];
//check connection
if(!$conn){
    die("Connection error"); 
}
else{	
	$stmt = $conn->prepare("UPDATE `user_booking` SET `status`='cancelled' WHERE umobile = ?");
	$stmt->bind_param("s", $pat_mobile);
	$result = $stmt->execute();
	//add a new data 
	if($result){
		//echo "Deleted from requests table";
		header("location:delRequest.php");
	}
	else{
        echo "error";
	}		
}
$conn->close();
?>
	
		