<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../../config/database.php");

$id = $_POST['appointment_id'];
$status = $_POST['status'];

mysqli_query($conn,"
UPDATE appointments
SET status='$status'
WHERE appointment_id='$id'
");

/* UPDATE PATIENT STATUS POD */

$get = mysqli_query($conn,"
SELECT patient_id
FROM appointments
WHERE appointment_id='$id'
");

$row = mysqli_fetch_assoc($get);

$patient_id = $row['patient_id'];

mysqli_query($conn,"
UPDATE patients
SET status='$status'
WHERE id='$patient_id'
");

/* GET PATIENT NAME */

$getPatient = mysqli_query($conn,"
SELECT patients.full_name
FROM appointments

LEFT JOIN patients
ON patients.id = appointments.patient_id

WHERE appointments.appointment_id='$id'
");
$patient = mysqli_fetch_assoc($getPatient);

if($status == "Approved"){

    $message = "Appointment of ".$patient['full_name']." has been Approved.";

}else{

    $message = "Appointment of ".$patient['full_name']." has been Cancelled.";

}

/* SAVE NOTIFICATION */

mysqli_query($conn,"
INSERT INTO notifications(
message
)
VALUES(
'$message'
)
");

echo json_encode([
    "status" => "success"
]);