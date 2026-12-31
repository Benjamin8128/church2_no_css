<<?php
if (isset($_GET['id'])) {
include("connect.php");
$id = $_GET['id'];
$sql = "DELETE FROM congregation WHERE id='$id'";
if(mysqli_query($db_con,$sql)){
    session_start();
    $_SESSION["delete"] = "congregation Record Deleted Successfully!";
    header("Location:viewcongregation.php");
}else{
    die("Something went wrong");
}
}else{
    echo "Record does not exist";
}
?>