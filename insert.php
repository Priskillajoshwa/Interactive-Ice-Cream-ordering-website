<?php
require("admin/connection.php");
$name=$_REQUEST["username"];
$email=$_REQUEST["email"];
$mobile=$_REQUEST["number"];
$pswd=$_REQUEST["password"];
$confirm_pswd=$_REQUEST["confirmPassword"];
$countries=$_REQUEST["countries"];
$states=$_REQUEST["states"];
$res=$con->query("INSERT into register(username,email,number,password,confirm_password,countries,states)VALUES('$name','$email','$mobile','$pswd','$confirm_pswd','$countries','$states')");
$count=mysqli_affected_rows($con);
header("location:login.php");
?>