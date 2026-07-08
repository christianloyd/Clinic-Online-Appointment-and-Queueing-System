<?php
session_start();
include("../../config/database.php");

header('Content-Type: application/json');

if (!isset($_GET['appointment_id'])) {
    echo json_encode([
        "success" => false,
        "message" => "Appointment ID not found."
    ]);
    exit;
}

$appointment_id = (int)$_GET['appointment_id'];

$sql = "
SELECT

a.appointment_id,
a.appointment_code,
a.queue_number,
a.status,

p.id,
p.full_name,
p.birthdate,
p.age,
p.sex,
p.gmail,
p.username,
p.province,
p.city_municipality,
p.barangay,
p.street_number,
p.created_at,

d.doctor_name,
d.specialization,

dsd.schedule_date,
dss.schedule_time

FROM appointments a

INNER JOIN patients p
ON a.patient_id = p.id

INNER JOIN doctors d
ON a.doctor_id = d.doctor_id

INNER JOIN doctor_schedule_dates dsd
ON a.schedule_date_id = dsd.id

INNER JOIN doctor_schedule_slots dss
ON a.schedule_slot_id = dss.id

WHERE a.appointment_id = '$appointment_id'

LIMIT 1
";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 0){

    echo json_encode([
        "success"=>false,
        "message"=>"Patient not found."
    ]);

    exit;

}

$row = mysqli_fetch_assoc($result);

echo json_encode([

    "success" => true,

    "appointment_id" => $row['appointment_id'],
    "appointment_code" => $row['appointment_code'],
    "queue_number" => $row['queue_number'],
    "status" => $row['status'],

    "full_name" => $row['full_name'],
    "birthdate" => date("F d, Y", strtotime($row['birthdate'])),
    "age" => $row['age'],
    "sex" => $row['sex'],

    "gmail" => $row['gmail'],
    "username" => $row['username'],

    "province" => $row['province'],
    "city" => $row['city_municipality'],
    "barangay" => $row['barangay'],
    "street" => $row['street_number'],

    "doctor_name" => $row['doctor_name'],
    "specialization" => $row['specialization'],

    "schedule_date" => date("F d, Y", strtotime($row['schedule_date'])),
    "schedule_time" => $row['schedule_time'],

    "registered_date" => date("F d, Y", strtotime($row['created_at']))

]);

?>