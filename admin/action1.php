 <?php
  require("connection.php");
  $file=$_FILES["pic"]["name"];
  $name=$_REQUEST["name"];
$price=$_REQUEST["price"];
$quantity=$_REQUEST["num"];
  $res=$con->query("insert into product(productname,productprice,productquantity,productimg)values('$name','$price','$quantity','$file')");
  move_uploaded_file($_FILES["pic"]["tmp_name"], "customer/" .$file);
  
  header("location:dashboard.php");
  ?>