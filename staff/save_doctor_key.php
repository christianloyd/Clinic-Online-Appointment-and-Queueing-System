<?php
session_start();
include("../config/database.php");

/* CHECK REQUEST */
if($_SERVER["REQUEST_METHOD"] !== "POST"){
    header("Location: doctor_registration_keys.php");
    exit();
}

/* GET DATA */
$doctor_name = mysqli_real_escape_string($conn, $_POST['doctor_name']);
$doctor_key  = mysqli_real_escape_string($conn, $_POST['doctor_key']);

/* VALIDATION */
if(empty($doctor_name) || empty($doctor_key)){
    $_SESSION['error'] = "Missing required fields";
    header("Location: doctor_registration_keys.php");
    exit();
}

/* CHECK DUPLICATE KEY */
$check = mysqli_query($conn, "
    SELECT * FROM doctor_keys 
    WHERE doctor_key = '$doctor_key'
");

if(mysqli_num_rows($check) > 0){

    $_SESSION['error'] = "Doctor key already exists!";
    header("Location: doctor_registration_keys.php");
    exit();
}

/* INSERT */
mysqli_query($conn, "
    INSERT INTO doctor_keys (
        doctor_name,
        doctor_key,
        status
    ) VALUES (
        '$doctor_name',
        '$doctor_key',
        'Active'
    )
");

/* SUCCESS REDIRECT */
$_SESSION['success'] = "Doctor saved successfully!";
header("Location: doctor_registration_keys.php");
exit();
?>