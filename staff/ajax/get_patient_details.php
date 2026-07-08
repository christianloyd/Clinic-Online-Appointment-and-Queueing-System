<?php
include("../../config/database.php");

header('Content-Type: application/json');
error_reporting(0); // IMPORTANT: stop HTML warnings
ini_set('display_errors', 0);

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo json_encode(["error" => "Missing ID"]);
    exit;
}

$id = intval($_GET['id']);

$sql = "SELECT 
            patients.id,
            patients.full_name,
            patients.birthdate,
            patients.age,
            patients.sex,
            patients.province,
            patients.city_municipality,
            patients.barangay,
            patients.street_number,
            patients.gmail,

            appointments.status AS status,

            doctors.doctor_name,
            doctors.specialization,

            doctor_schedule_dates.schedule_date,
            doctor_schedule_slots.schedule_time

        FROM patients

        LEFT JOIN appointments 
            ON appointments.patient_id = patients.id

        LEFT JOIN doctors 
            ON doctors.doctor_id = appointments.doctor_id

        LEFT JOIN doctor_schedule_dates
            ON doctor_schedule_dates.id = appointments.schedule_date_id

        LEFT JOIN doctor_schedule_slots
            ON doctor_schedule_slots.id = appointments.schedule_slot_id

        WHERE patients.id = $id
        LIMIT 1";

$result = $conn->query($sql);

if (!$result) {
    echo json_encode(["error" => $conn->error]);
    exit;
}

$data = $result->fetch_assoc();

if (!$data) {
    echo json_encode(["error" => "No record found"]);
    exit;
}

/* fallback if appointment is NULL */
$data['doctor_name'] = $data['doctor_name'] ?? 'N/A';
$data['specialization'] = $data['specialization'] ?? 'N/A';
$data['schedule_date'] = $data['schedule_date'] ?? 'N/A';
$data['schedule_time'] = $data['schedule_time'] ?? 'N/A';
$data['status'] = $data['status'] ?? 'N/A';

echo json_encode($data);
exit;
?>