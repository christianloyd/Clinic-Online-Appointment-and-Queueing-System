<?php
session_start();
include("../../config/database.php");

header("Content-Type: application/json");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    echo json_encode([
        "status" => "error",
        "message" => "Unauthorized access."
    ]);
    exit();
}

if (!isset($_POST['appointment_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Appointment ID not found."
    ]);
    exit();
}

$appointment_id = intval($_POST['appointment_id']);
$user_id = $_SESSION['user_id'];

// Get doctor details
$docQuery = mysqli_query($conn, "SELECT doctor_id FROM doctors WHERE user_id = '$user_id' LIMIT 1");
if (mysqli_num_rows($docQuery) == 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Doctor account not found."
    ]);
    exit();
}
$doctor = mysqli_fetch_assoc($docQuery);
$doctor_id = $doctor['doctor_id'];

// Verify appointment belongs to this doctor and is Approved
$apptQuery = mysqli_query($conn, "SELECT appointment_id FROM appointments WHERE appointment_id = '$appointment_id' AND doctor_id = '$doctor_id' AND status = 'Approved' LIMIT 1");
if (mysqli_num_rows($apptQuery) == 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Appointment not found or not in Approved status."
    ]);
    exit();
}

// Transactionally set all other appointments of this doctor to is_called = 0, then set this appointment to is_called = 1
mysqli_begin_transaction($conn);

$resetQuery = mysqli_query($conn, "UPDATE appointments SET is_called = 0 WHERE doctor_id = '$doctor_id'");
$setQuery = mysqli_query($conn, "UPDATE appointments SET is_called = 1 WHERE appointment_id = '$appointment_id'");

if ($resetQuery && $setQuery) {
    mysqli_commit($conn);
    echo json_encode([
        "status" => "success",
        "message" => "Patient called successfully."
    ]);
} else {
    mysqli_rollback($conn);
    echo json_encode([
        "status" => "error",
        "message" => "Failed to update calling status: " . mysqli_error($conn)
    ]);
}
?>
