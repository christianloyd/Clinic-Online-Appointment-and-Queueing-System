<?php

session_start();
include("../../config/database.php");

header('Content-Type: application/json');

if($_SERVER['REQUEST_METHOD'] != 'POST'){
    echo json_encode([
        "status" => "error",
        "message" => "Invalid Request"
    ]);
    exit;
}

/* GET FORM DATA */

$full_name          = trim($_POST['full_name']);
$birthdate          = $_POST['birthdate'];
$age                = $_POST['age'];
$sex                = $_POST['sex'];
$gmail              = trim($_POST['gmail']);

$province           = $_POST['province'];
$city_municipality  = $_POST['city_municipality'];
$barangay           = $_POST['barangay'];
$street_number      = $_POST['street_number'];



$username           = trim($_POST['username']);
$password           = $_POST['password'];
$confirm_password   = $_POST['confirm_password'];

/* PASSWORD CHECK */

if($password !== $confirm_password){

    echo json_encode([
        "status" => "error",
        "message" => "Password does not match."
    ]);
    exit;
}

/* CHECK USERNAME */

$check = mysqli_query(
    $conn,
    "SELECT id FROM users WHERE username='$username'"
);

if(mysqli_num_rows($check) > 0){

    echo json_encode([
        "status" => "error",
        "message" => "Username already exists."
    ]);
    exit;
}

/* SAVE PATIENT */

$result = mysqli_query($conn,"
INSERT INTO patients(
    full_name,
    birthdate,
    age,
    sex,
    province,
    city_municipality,
    barangay,
    street_number,
    gmail,
    username,
    password
)
VALUES(
    '$full_name',
    '$birthdate',
    '$age',
    '$sex',
    '$province',
    '$city_municipality',
    '$barangay',
    '$street_number',
    '$gmail',
    '$username',
    '$password'
)
");

if(!$result){

    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($conn)
    ]);
    exit;
}

/* GET NEW PATIENT ID */

$patient_id = mysqli_insert_id($conn);

/* SAVE USER LOGIN */

$result = mysqli_query($conn,"
INSERT INTO users(
    role,
    username,
    password
)
VALUES(
    'patient',
    '$username',
    '$password'
)
");

if(!$result){

    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($conn)
    ]);
    exit;
}



/* SUCCESS */

echo json_encode([
    "status" => "success",
    "message" => "Account Created Successfully"
]);

?>