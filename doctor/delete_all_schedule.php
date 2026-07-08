<?php
session_start();
include("../config/database.php");

$doctor_id = $_SESSION['user_id'];

$sql1 = "DELETE FROM doctor_schedule_slots
         WHERE schedule_date_id IN (
             SELECT id
             FROM doctor_schedule_dates
             WHERE doctor_id='$doctor_id'
         )";

mysqli_query($conn, $sql1);

$sql2 = "DELETE FROM doctor_schedule_dates
         WHERE doctor_id='$doctor_id'";

if(mysqli_query($conn, $sql2)){
    echo "success";
}else{
    echo "error";
}
?>