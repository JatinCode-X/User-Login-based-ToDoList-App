<?php
session_start();
include "_dbconnect.php";
$user = $_POST['user'];
$email = $_POST['email'];
$pass = $_POST['pass'];
$_SESSION['username'] = $user;
$_SESSION['email'] = $email;
$query = ("select * from userdata where email = '$email'");
$pull = mysqli_query($conn , $query);
if(mysqli_num_rows($pull) == 0){
    $insert = ("INSERT INTO userdata VALUES('$user' , '$email' , '$pass')");
    $check = mysqli_query($conn , $insert);
    header("Location: myday.php");
    exit();
    }
else{
    header("Location: userpresent.html");
    exit();
}
?>