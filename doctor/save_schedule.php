<?php
session_start();

include("../config/database.php");

if(!isset($_SESSION['user_id'])){
    exit("Unauthorized");
}

/* GET LOGGED-IN DOCTOR */

$user_id = $_SESSION['user_id'];

$getDoctor = mysqli_query(
    $conn,
    "SELECT doctor_id
     FROM doctors
     WHERE user_id = '$user_id'
     LIMIT 1"
);

$doctor = mysqli_fetch_assoc($getDoctor);

if(!$doctor){
    exit("Doctor account not found.");
}

$doctor_id = $doctor['doctor_id'];

/* GET FORM DATA */

$date = $_POST['schedule_date'];

$times = explode(
    ",",
    $_POST['schedule_time']
);

$slots = explode(
    ",",
    $_POST['slot_limit']
);

/* CHECK IF DATE ALREADY EXISTS */

$check = mysqli_query(
    $conn,
    "SELECT id
     FROM doctor_schedule_dates
     WHERE doctor_id = '$doctor_id'
     AND schedule_date = '$date'"
);

if(mysqli_num_rows($check) > 0){

    echo "date_exists";
    exit();

}

/* SAVE DATE */

mysqli_query(
    $conn,
    "INSERT INTO doctor_schedule_dates
    (
        doctor_id,
        schedule_date,
        status
    )
    VALUES
    (
        '$doctor_id',
        '$date',
        'open'
    )"
);

$date_id = mysqli_insert_id($conn);

/* SAVE ALL TIME SLOTS */

for($i = 0; $i < count($times); $i++){

    $time = trim($times[$i]);

    $slot = isset($slots[$i])
        ? $slots[$i]
        : 10;

    mysqli_query(
        $conn,
        "INSERT INTO doctor_schedule_slots
        (
            schedule_date_id,
            schedule_time,
            slot_limit
        )
        VALUES
        (
            '$date_id',
            '$time',
            '$slot'
        )"
    );

}

echo "success";
?>