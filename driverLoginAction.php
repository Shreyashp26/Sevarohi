<?php
session_start();
include('dbConnection.php');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
	header("Location: driverLogin.php");
	exit();
}

$mobile = $_POST["mobile"] ?? "";
$password = $_POST["password"] ?? "";

if (!$conn) {
	die("Connection error");
}

$ok = false;
$stmt = $conn->prepare("SELECT dpassword FROM driver_details WHERE dmobile = ?");
$stmt->bind_param("s", $mobile);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($row) {
	$stored = $row["dpassword"];
	if (password_get_info($stored)["algo"] !== null) {
		$ok = password_verify($password, $stored);
	} elseif (hash_equals($stored, $password)) {
		// Old account with a plain-text password: accept once, then store a hash.
		$ok = true;
		$hash = password_hash($password, PASSWORD_DEFAULT);
		$up = $conn->prepare("UPDATE driver_details SET dpassword = ? WHERE dmobile = ?");
		$up->bind_param("ss", $hash, $mobile);
		$up->execute();
		$up->close();
	}
}

if ($ok) {
	session_regenerate_id(true);
	$_SESSION['loggedin'] = true;
	$_SESSION['dmobile'] = $mobile;
	header("Location: driverHome.php");
} else {
	$_SESSION["error"] = "Mobile no. and password don't match. Try to login again.";
	header("Location: driverLogin.php");
}

$conn->close();
?>
