<?php
session_start();
include('dbConnection.php');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
	header("Location: ambulance_home.php");
	exit();
}

$mobile = $_POST["mobile"] ?? "";
$password = $_POST["password"] ?? "";

if (!$conn) {
	die("Connection error");
}

// Prepared statement: the mobile number is data, never part of the SQL text.
$ok = false;
if (ctype_digit($mobile)) {
	$stmt = $conn->prepare("SELECT upassword FROM user_details WHERE umobile = ?");
	$stmt->bind_param("s", $mobile);
	$stmt->execute();
	$row = $stmt->get_result()->fetch_assoc();
	$stmt->close();

	if ($row) {
		$stored = $row["upassword"];
		if (password_get_info($stored)["algo"] !== null) {
			$ok = password_verify($password, $stored);
		} elseif (hash_equals($stored, $password)) {
			// Old account with a plain-text password: accept once, then store a hash.
			$ok = true;
			$hash = password_hash($password, PASSWORD_DEFAULT);
			$up = $conn->prepare("UPDATE user_details SET upassword = ? WHERE umobile = ?");
			$up->bind_param("ss", $hash, $mobile);
			$up->execute();
			$up->close();
		}
	}
}

if ($ok) {
	session_regenerate_id(true);
	$_SESSION['loggedin'] = true;
	$_SESSION['status'] = true;
	$_SESSION['mobile'] = $mobile;
	header("Location: User_BookingProcedure.php");
} else {
	header("Location: invalid.php");
}

$conn->close();
?>
