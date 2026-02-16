<?php
include "_dbconnect.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['task'])) {
	$task = mysqli_real_escape_string($conn, trim($_POST['task']));
	if (isset($_SESSION['email']) && !empty($_SESSION['email'])) {
		$email = mysqli_real_escape_string($conn, $_SESSION['email']);
		$query = "INSERT INTO task (email, todo,cat) VALUES ('$email', '$task','myday')";
		if (mysqli_query($conn, $query)) {
			header('Location: myday.php');
			exit;
		} else {
			echo 'Database error: ' . mysqli_error($conn);
		}
	} else {
		header('Location: login.html');
		exit;
	}
} else {
	header('Location: myday.php');
	exit;
}

?>