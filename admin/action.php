 <?php
  require("connection.php");
  $file=$_FILES["pic"]["name"];
  $name=$_REQUEST["name"];
  $email=$_REQUEST["email"];
  $birth=$_REQUEST["dob"];
  $number=$_REQUEST["num"];
  $gender=$_REQUEST["gender"];
  $res=$con->query("insert into employee(employee_name,employee_address,employee_birth,employee_number,employee_gender,employee_img)values('$name','$email','$birth','$number','$gender','$file')");
  move_uploaded_file($_FILES["pic"]["tmp_name"], "customer/" .$file);
  header("location:dashboard.php");
  ?>