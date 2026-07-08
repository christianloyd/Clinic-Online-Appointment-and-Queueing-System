<?php
session_start();
include("../../config/database.php");

header("Content-Type: application/json");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor'){
    echo json_encode([
        "status" => "error",
        "message" => "Unauthorized access."
    ]);
    exit();
}

$user_id = $_SESSION['user_id'];
$getDoctor = mysqli_query($conn, "SELECT doctor_id FROM doctors WHERE user_id = '$user_id' LIMIT 1");
$doctor = mysqli_fetch_assoc($getDoctor);
$doctor_id = $doctor['doctor_id'];

if(!isset($_POST['appointment_id']) || !isset($_POST['status'])){
    echo json_encode([
        "status" => "error",
        "message" => "Missing parameters."
    ]);
    exit();
}

$id = intval($_POST['appointment_id']);
$status = mysqli_real_escape_string($conn, $_POST['status']);

if(!in_array($status, ['Completed', 'Cancelled'])){
    echo json_encode([
        "status" => "error",
        "message" => "Invalid status."
    ]);
    exit();
}

// Verify doctor owns the appointment
$check = mysqli_query($conn, "SELECT doctor_id, patient_id FROM appointments WHERE appointment_id = '$id' LIMIT 1");
if(mysqli_num_rows($check) == 0){
    echo json_encode([
        "status" => "error",
        "message" => "Appointment not found."
    ]);
    exit();
}

$row = mysqli_fetch_assoc($check);
if($row['doctor_id'] != $doctor_id){
    echo json_encode([
        "status" => "error",
        "message" => "Permission denied."
    ]);
    exit();
}

$patient_id = $row['patient_id'];

// Update appointment
$updateAppt = mysqli_query($conn, "
    UPDATE appointments
    SET status='$status'
    WHERE appointment_id='$id'
");

// Update patient status as well
$updatePatient = mysqli_query($conn, "
    UPDATE patients
    SET status='$status'
    WHERE id='$patient_id'
");

if($updateAppt && $updatePatient){
    // Get patient details for notification
    $getPatient = mysqli_query($conn, "SELECT full_name FROM patients WHERE id='$patient_id' LIMIT 1");
    $patient = mysqli_fetch_assoc($getPatient);
    $patient_name = $patient['full_name'];

    $notify_message = "Appointment of " . $patient_name . " has been " . $status . " by the doctor.";

    mysqli_query($conn, "
        INSERT INTO notifications (message, status)
        VALUES ('$notify_message', 'Unread')
    ");

    echo json_encode([
        "status" => "success",
        "message" => "Status updated successfully."
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($conn)
    ]);
}
?>
