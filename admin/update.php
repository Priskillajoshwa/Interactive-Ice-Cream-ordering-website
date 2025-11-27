<?php
require("connection.php");
$name=$_REQUEST["name"];
$email=$_REQUEST["email"];
$birth=$_REQUEST["dob"];
$number=$_REQUEST["num"];
$gender=$_REQUEST["gender"];
$file=$_FILES["pic"]["name"];
$id=$_REQUEST["id"];
if(empty($file))
{
   $res=$con->query("UPDATE employee    
    SET employee_name='$name',    
    employee_address='$email',   
      employee_birth='$birth',   
        employee_number='$number',   
          employee_gender='$gender'   
           WHERE employee_id='$id'");
    header("location:forms/viewemployee.php");
}
else
    {
  $res=$con->query("UPDATE employee
     SET employee_name='$name',
     employee_address='$email',
     employee_birth='$birth',
     employee_number='$number',
     employee_gender='$gender',
     employee_img='$file'
    WHERE employee_id='$id'");
    move_uploaded_file($_FILES["pic"]["tmp_name"], "customer/" .$file);
   header("location:dashboard.php");
}
?>