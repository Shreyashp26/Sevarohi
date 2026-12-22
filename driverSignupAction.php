<?php

session_start();
include('dbConnection.php');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
	header("Location: driverSignUp.php");
	exit();
}

$name = $_POST["name"] ?? "";
$mobile = $_POST["mobile"] ?? "";
$password = $_POST["password"] ?? "";
$cpassword = $_POST["cpassword"] ?? "";

// The password is no longer kept in the session.
$_SESSION['dmobile'] = $mobile;

if (!$conn) {
	die("Connection error");
}

$check = $conn->prepare("SELECT 1 FROM driver_details WHERE dmobile = ?");
$check->bind_param("s", $mobile);
$check->execute();
$exists = $check->get_result()->num_rows > 0;
$check->close();
if ($exists) {
	$_SESSION["error1"] = "Mobile no. is a registered no.";
	header('Location: driverSignUp.php');
	exit();
}

if ($password === $cpassword) {
	$hash = password_hash($password, PASSWORD_DEFAULT);
	$stmt = $conn->prepare("INSERT INTO driver_details(`dname`, `dmobile`, `dpassword`, `dt`) VALUES (?, ?, ?, current_timestamp())");
	$stmt->bind_param("sss", $name, $mobile, $hash);
	$stmt->execute();
	$stmt->close();
	$_SESSION['status'] = "Try to Login!";
	header('location: driverLogin.php');
} else {
	$_SESSION["error2"] = "Passwords don't match.";
	header('Location: driverSignUp.php');
}

$conn->close();

?>
