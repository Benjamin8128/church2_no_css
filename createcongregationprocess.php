<?php
include('connect.php');

	$name=$_POST['name'];
    $address=$_POST['address'];
	
   
    

if (isset($_POST["create"])) {
    $name = mysqli_real_escape_string($db_con, $_POST["name"]);
    $address = mysqli_real_escape_string($db_con, $_POST["address"]);

	
    $sqlInsert = "INSERT INTO congregation(name , address) VALUES ('$name','$address')";
    if(mysqli_query($db_con,$sqlInsert)){
        session_start();
        $_SESSION["create"] = "congregation Added Successfully!";
        header("Location:viewcongregation.php");
    }else{
        die("Something went wrong");
    }
}


    


?>