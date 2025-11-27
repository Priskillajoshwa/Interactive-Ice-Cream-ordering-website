<?php
session_start();
require("admin/connection.php");
$name=$_REQUEST["username"];
$pswd=$_REQUEST["password"];
$res=$con->query("select * from register where `username`='$name' AND `password`='$pswd'");
$count=$res->num_rows;
if($count>0)
 {
   $_SESSION["username"]=$name;
    header("location:index2.php");
 }
else
 {
     $_SESSION['error']="invalid username or password";
    header("location: login.php");
 }
 ?>