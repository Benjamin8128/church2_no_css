<?php
include('connect.php');

	$name=$_POST['name'];
    $dob=$_POST['dob'];
    $email=$_POST['email'];
	
    
    




if (isset($_POST["edit"])) {
    $name = mysqli_real_escape_string($db_con, $_POST["name"]);
    $dob = mysqli_real_escape_string($db_con, $_POST["dob"]);
    $email = mysqli_real_escape_string($db_con, $_POST["email"]);
    $id = mysqli_real_escape_string($db_con, $_POST["id"]);
    $sqlUpdate = "UPDATE staff SET name = '$name', dob = '$dob', email = '$email' WHERE id='$id'";
    if(mysqli_query($db_con,$sqlUpdate)){
        session_start();
        $_SESSION["update"] = "staff Record Updated Successfully!";
        header("Location:viewstaff.php");
    }else{
        die("Something went wrong");
    }
	}

	

?>