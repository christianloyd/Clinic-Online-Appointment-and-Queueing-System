<?php
include("../config/database.php");

header("Content-Type: application/json");

$doctor_id = isset($_GET['doctor_id']) ? intval($_GET['doctor_id']) : 0;
$date = isset($_GET['date']) ? mysqli_real_escape_string($conn, $_GET['date']) : date('Y-m-d');

if ($doctor_id <= 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid Doctor ID"
    ]);
    exit();
}

// 1. Fetch Doctor details
$docQuery = mysqli_query($conn, "SELECT doctor_name, specialization, profile_photo FROM doctors WHERE doctor_id = '$doctor_id' LIMIT 1");
if (mysqli_num_rows($docQuery) == 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Doctor not found"
    ]);
    exit();
}
$doctor = mysqli_fetch_assoc($docQuery);
$doctor_name = $doctor['doctor_name'];
$specialization = $doctor['specialization'];
$profile_photo = $doctor['profile_photo'] ? "/clinic-system/uploads/doctors/" . $doctor['profile_photo'] : "";

// 2. Check if doctor is available on that date
// A doctor is available if there is an entry in doctor_schedule_dates for that date with status = 'open'
$schedQuery = mysqli_query($conn, "
    SELECT id, status 
    FROM doctor_schedule_dates 
    WHERE doctor_id = '$doctor_id' 
      AND schedule_date = '$date' 
    LIMIT 1
");

$available = false;
$schedule_date_id = 0;

if (mysqli_num_rows($schedQuery) > 0) {
    $sched = mysqli_fetch_assoc($schedQuery);
    if ($sched['status'] == 'open') {
        $available = true;
        $schedule_date_id = $sched['id'];
    }
}

if (!$available) {
    echo json_encode([
        "status" => "not_available",
        "doctor_name" => $doctor_name,
        "specialization" => $specialization,
        "profile_photo" => $profile_photo,
        "date" => $date,
        "message" => "Doctor is not available on this date."
    ]);
    exit();
}

// 3. Fetch active now serving appointment (where is_called = 1)
$nowQuery = mysqli_query($conn, "
    SELECT 
        a.appointment_id,
        a.queue_number,
        a.appointment_code,
        p.full_name,
        dss.schedule_time
    FROM appointments a
    INNER JOIN patients p ON a.patient_id = p.id
    INNER JOIN doctor_schedule_slots dss ON a.schedule_slot_id = dss.id
    WHERE a.doctor_id = '$doctor_id'
      AND a.schedule_date_id = '$schedule_date_id'
      AND a.status = 'Approved'
      AND a.is_called = 1
    LIMIT 1
");

$now_serving = null;
if (mysqli_num_rows($nowQuery) > 0) {
    $row = mysqli_fetch_assoc($nowQuery);
    $now_serving = [
        "appointment_id" => $row['appointment_id'],
        "queue_number" => $row['queue_number'],
        "appointment_code" => $row['appointment_code'],
        "patient_name" => $row['full_name'],
        "time_slot" => $row['schedule_time']
    ];
}

// 4. Fetch waiting list (where is_called = 0)
$waitQuery = mysqli_query($conn, "
    SELECT 
        a.appointment_id,
        a.queue_number,
        a.appointment_code,
        p.full_name,
        dss.schedule_time
    FROM appointments a
    INNER JOIN patients p ON a.patient_id = p.id
    INNER JOIN doctor_schedule_slots dss ON a.schedule_slot_id = dss.id
    WHERE a.doctor_id = '$doctor_id'
      AND a.schedule_date_id = '$schedule_date_id'
      AND a.status = 'Approved'
      AND a.is_called = 0
    ORDER BY STR_TO_DATE(SUBSTRING_INDEX(dss.schedule_time, ' - ', 1), '%h:%i %p') ASC, a.queue_number ASC
");

$waiting_list = [];
while ($row = mysqli_fetch_assoc($waitQuery)) {
    $waiting_list[] = [
        "appointment_id" => $row['appointment_id'],
        "queue_number" => $row['queue_number'],
        "appointment_code" => $row['appointment_code'],
        "patient_name" => $row['full_name'],
        "time_slot" => $row['schedule_time']
    ];
}

echo json_encode([
    "status" => "available",
    "doctor_name" => $doctor_name,
    "specialization" => $specialization,
    "profile_photo" => $profile_photo,
    "date" => date("F d, Y", strtotime($date)),
    "raw_date" => $date,
    "now_serving" => $now_serving,
    "waiting_list" => $waiting_list
]);
?>
