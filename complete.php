<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "_dbconnect.php";
$id = $_GET['idc'];
$querydata = "Select * from task where srno = '$id'";
$rawdata = mysqli_query($conn , $querydata);
$data = mysqli_fetch_assoc($rawdata);
$query = "UPDATE task set progress = 'completed' where srno = '$id'";
mysqli_query($conn , $query);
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