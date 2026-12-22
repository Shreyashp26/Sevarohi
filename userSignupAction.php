<?php

session_start();
include('dbConnection.php');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
	header("Location: ambulance_home.php");
	exit();
}

$name = $_POST["name"] ?? "";
$mobile = $_POST["mobile"] ?? "";
$address = $_POST["address"] ?? "";
$password = $_POST["password"] ?? "";
$cpassword = $_POST["cpassword"] ?? "";

// The password is no longer kept in the session.
$_SESSION['name'] = $name;
$_SESSION['mobile'] = $mobile;
$_SESSION['address'] = $address;

if (!$conn) {
	die("Connection error");
}

if (!ctype_digit($mobile)) {
	header('Location: signupInvalid.php');
	exit();
}

$check = $conn->prepare("SELECT 1 FROM user_details WHERE umobile = ?");
$check->bind_param("s", $mobile);
$check->execute();
$exists = $check->get_result()->num_rows > 0;
$check->close();
if ($exists) {
	header('Location: userExists.php');
	exit();
}

if ($password === $cpassword) {
	$hash = password_hash($password, PASSWORD_DEFAULT);
	$stmt = $conn->prepare("INSERT INTO user_details(`uname`, `umobile`, `uaddress`, `upassword`, `time`) VALUES (?, ?, ?, ?, current_timestamp())");
	$stmt->bind_param("ssss", $name, $mobile, $address, $hash);
	$stmt->execute();
	$stmt->close();
	$_SESSION['status'] = "Try to Login!";
	header('location: ambulance_home.php');
} else {
	header('Location: samePassword.php');
}

$conn->close();

?>
