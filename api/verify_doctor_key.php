<?php

include("../config/database.php");

header("Content-Type: application/json");

if(!isset($_POST['doctor_key'])){

    echo json_encode([
        "status" => "error",
        "message" => "No key provided"
    ]);

    exit();
}

$doctor_key =
mysqli_real_escape_string(
$conn,
$_POST['doctor_key']
);

$query = mysqli_query($conn,

"SELECT *
FROM doctor_keys
WHERE doctor_key='$doctor_key'
LIMIT 1"

);

if(mysqli_num_rows($query) > 0){

    $row = mysqli_fetch_assoc($query);

    echo json_encode([

        "status" => "success",

        "name" => $row['doctor_name'],

        "key" => $row['doctor_key']

    ]);

}else{

    echo json_encode([

        "status" => "error",

        "message" =>
        "Registration Key not found."

    ]);
}