<?php
include("../config/database.php");

$id = $_POST['id'];

$sql = "DELETE FROM doctor_schedules WHERE id='$id'";

if(mysqli_query($conn, $sql)){
    echo "success";
}else{
    echo "error";
}
?>