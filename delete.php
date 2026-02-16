<?php
session_start();
include "_dbconnect.php";

if (!isset($_GET['id'])) {
    die("Invalid request");
}

$id = $_GET['id'];

$querydata = "Select * from task where srno = '$id'";
$rawdata = mysqli_query($conn , $querydata);
$data = mysqli_fetch_assoc($rawdata);
// Delete only that task
$query = "DELETE FROM task WHERE srno = '$id'";
mysqli_query($conn, $query);




if($data['cat'] == 'myday'){
    header("Location: myday.php");
}
else if($data['cat'] == 'important'){
    header("Location: important.php");
}
else if($data['cat'] == 'college'){
    header("Location: college.php");
}
else if($data['cat'] == 'personal'){
    header("Location: personal.php");
}
else{
    header("Location: myday.php");
    exit();
}
?>
