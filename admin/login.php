<?php
session_start();
require("connection.php");
$u=$_REQUEST["username"];
$pass=$_REQUEST["password"];
$res=$con->query("select * from admin where `user`='$u' AND 
`password`='$pass'");
$count=$res->num_rows;
if($count>0)
 {
   $_SESSION["username"]=$u;
    header("location:dashboard.php");
 }
else
 {
     $_SESSION['error']="invalid username or password";
    header("location: index.php");
 }
 
 ?>