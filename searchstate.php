<?php
require("admin/connection.php");

if (isset($_POST['countries'])) {
    $country_id = $_POST['countries'];

    $query = "SELECT * FROM states WHERE country_id = '$country_id'";
    $res = $con->query($query);

    if ($res->num_rows > 0) {
        echo '<option value="">Select State</option>';
        while ($row = $res->fetch_assoc()) {
            echo '<option value="'.$row['stat_id'].'">'.$row['sname'].'</option>';
        }
    } else {
        echo '<option value="">No states available</option>';
    }
}
?>
