<?php
require("connection.php");

$id = $_REQUEST["del"];

// Execute DELETE query
$res = $con->query("DELETE FROM employee WHERE employee_id = '$id'");

// Check if any rows were affected
$count = $con->affected_rows;


// Redirect only if deletion was successful
if ($count > 0) {
    header("Location: forms/viewemployee.php");
    
}
?>
