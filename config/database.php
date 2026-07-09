<?php
include_once(__DIR__ . "/license.php");

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "clinic_db"
);

if(!$conn){
    die("Connection Failed");
}

?>