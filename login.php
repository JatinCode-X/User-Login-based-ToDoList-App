<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "_dbconnect.php";

session_start();
$logemail = $_POST['email'];
$logpass = $_POST['pass'];
$fetchquery = "select Username , Email from userdata where email = '$logemail'";
$data = mysqli_query($conn, $fetchquery);
$myrow = mysqli_fetch_assoc($data);
$_SESSION['username'] = $myrow['Username'];
$_SESSION['email'] = $myrow['Email'];
$query = "SELECT * FROM userdata WHERE EMAIL = '$logemail'";
$result = mysqli_query($conn , $query);
if(mysqli_num_rows($result) == 1){
    $row = mysqli_fetch_assoc($result);
    if($row['pass'] == $logpass){
        header("Location: myday.php");
        exit;
    }
    else{
        header("Location: wrongpass.html");
        exit;
    }
}
else{
    header("Location: usernotfound.html");
    exit;
}

?>