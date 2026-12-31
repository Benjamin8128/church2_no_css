<?php
include('connect.php');

	$name=$_POST['name'];
    $address=$_POST['address'];
   
	
    
    




if (isset($_POST["edit"])) {
    $name = mysqli_real_escape_string($db_con, $_POST["name"]);
    $address = mysqli_real_escape_string($db_con, $_POST["address"]);
    $id = mysqli_real_escape_string($db_con, $_POST["id"]);
    $sqlUpdate = "UPDATE staff SET name = '$name', address = '$address' WHERE id='$id'";
    if(mysqli_query($db_con,$sqlUpdate)){
        session_start();
        $_SESSION["update"] = "congregation Record Updated Successfully!";
        header("Location:viewcongregation.php");
    }else{
        die("Something went wrong");
    }
	}

	

?>