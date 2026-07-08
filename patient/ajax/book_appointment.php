<?php
session_start();
include("../../config/database.php");

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient') {
    echo json_encode([
        "status" => "error",
        "message" => "Unauthorized access"
    ]);
    exit;
}

$user_id = $_SESSION['user_id'];
$userQuery = mysqli_query($conn, "SELECT username FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($userQuery);
$username = $user['username'];

$patientQuery = mysqli_query($conn, "SELECT id FROM patients WHERE username='$username'");
$patient = mysqli_fetch_assoc($patientQuery);

if (!$patient) {
    echo json_encode([
        "status" => "error",
        "message" => "Patient record not found"
    ]);
    exit;
}
$patient_id = $patient['id'];

$doctor_id = $_POST['doctor_id'] ?? null;
$schedule_date_id = $_POST['schedule_date_id'] ?? null;
$schedule_slot_id = $_POST['schedule_slot_id'] ?? null;

if (!$doctor_id || !$schedule_date_id || !$schedule_slot_id) {
    echo json_encode([
        "status" => "error",
        "message" => "Please fill in all appointment details"
    ]);
    exit;
}

// 1. Check for exact same date and time slot duplicate
$exactDup = mysqli_query($conn, "SELECT appointment_id FROM appointments WHERE patient_id='$patient_id' AND schedule_date_id='$schedule_date_id' AND schedule_slot_id='$schedule_slot_id' AND status != 'Cancelled'");
if (mysqli_num_rows($exactDup) > 0) {
    echo json_encode([
        "status" => "blocked",
        "message" => "You already have an appointment booked for this exact date and time!"
    ]);
    exit;
}

// 2. Check for same day duplicate but different slot
$dayDup = mysqli_query($conn, "
    SELECT a.appointment_id, s.schedule_time 
    FROM appointments a 
    JOIN doctor_schedule_slots s ON s.id = a.schedule_slot_id 
    WHERE a.patient_id='$patient_id' 
      AND a.schedule_date_id='$schedule_date_id' 
      AND a.status != 'Cancelled'
");
if (mysqli_num_rows($dayDup) > 0) {
    $existing = mysqli_fetch_assoc($dayDup);
    $existing_time = $existing['schedule_time'];
    
    $confirm_duplicate = $_POST['confirm_duplicate'] ?? '0';
    if ($confirm_duplicate !== '1') {
        echo json_encode([
            "status" => "warning",
            "message" => "You already have an appointment booked for this day at " . $existing_time . ". Do you still want to proceed?"
        ]);
        exit;
    }
}

$result = mysqli_query($conn, "
    INSERT INTO appointments(patient_id, doctor_id, schedule_date_id, schedule_slot_id, status)
    VALUES('$patient_id', '$doctor_id', '$schedule_date_id', '$schedule_slot_id', 'Pending')
");

if ($result) {
    echo json_encode([
        "status" => "success",
        "message" => "Appointment booked successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($conn)
    ]);
}
?>
