<?php
include('connect.php');

	$name=$_POST['name'];
    $dob=$_POST['dob'];
    $email=$_POST['email'];
	
   
    

if (isset($_POST["create"])) {
    $name = mysqli_real_escape_string($db_con, $_POST["name"]);
    $dob = mysqli_real_escape_string($db_con, $_POST["dob"]);
    $email = mysqli_real_escape_string($db_con, $_POST["email"]);

	
    $sqlInsert = "INSERT INTO staff(name , dob , email) VALUES ('$name','$dob','$email')";
    if(mysqli_query($db_con,$sqlInsert)){
        session_start();
        $_SESSION["create"] = "staff Added Successfully!";
        header("Location:viewstaff.php");
    }else{
        die("Something went wrong");
    }
}


    


?>