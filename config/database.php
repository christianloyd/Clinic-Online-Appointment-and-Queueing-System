<?php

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