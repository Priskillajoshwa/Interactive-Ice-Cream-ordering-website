<?php
require("connection.php");
$name = $_POST["name"];
$price = $_POST["price"];
$quantity = $_POST["num"];
$id = $_POST["id"];
$file = $_FILES["pic"]["name"];

if(empty($file))
{
   $res=$con->query("UPDATE product    
    SET productname='$name',    
    productprice='$price',   
    productquantity='$quantity'      
WHERE id='$id'");

    header("location:tables/viewproduct.php");
}
else
    {
 $res=$con->query("UPDATE product    
    SET productname='$name',    
    productprice='$price',   
      productquantity='$quantity',    
     productimg='$file'
    WHERE id='$id'");
    move_uploaded_file($_FILES["pic"]["tmp_name"], "customer/" .$file);
   header("location:tables/viewproduct.php");

}
?>