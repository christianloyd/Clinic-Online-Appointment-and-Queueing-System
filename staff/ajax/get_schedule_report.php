<?php
session_start();
header("Content-Type: application/json");

include("../../config/database.php");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error"]);
    exit();
}

/*
========================
FILTERS
========================
*/
$from = $_GET['from'] ?? null;
$to   = $_GET['to'] ?? null;

$dateFilter = "";

if ($from && $to) {
    $dateFilter = "WHERE dsd.schedule_date BETWEEN '$from' AND '$to'";
}

/*
========================
MAIN QUERY
========================
*/
$sql = "
SELECT
    d.doctor_name,
    dsd.schedule_date,
    dss.schedule_time,
    dss.slot_limit,

    COUNT(a.appointment_id) AS booked,

    (dss.slot_limit - COUNT(a.appointment_id)) AS available

FROM doctor_schedule_slots dss

INNER JOIN doctors d
ON dss.doctor_id = d.doctor_id

INNER JOIN doctor_schedule_dates dsd
ON dss.schedule_date_id = dsd.id

LEFT JOIN appointments a
ON a.schedule_slot_id = dss.id

$dateFilter

GROUP BY dss.id
";

$result = mysqli_query($conn, $sql);

$data = [];
$total = 0;
$active = 0;
$full = 0;
$availableTotal = 0;

while ($row = mysqli_fetch_assoc($result)) {

    $available = (int)$row['available'];

    $status = "Available";

    if ($available <= 0) {
        $status = "Full";
        $full++;
    } else {
        $active++;
    }

    $availableTotal += $available;
    $total++;

    $data[] = [
        "doctor" => $row['doctor_name'],
        "date" => $row['schedule_date'],
        "time" => $row['schedule_time'],
        "slot_limit" => (int)$row['slot_limit'],
        "booked" => (int)$row['booked'],
        "available" => $available,
        "status" => $status
    ];
}

echo json_encode([
    "status" => "success",
    "data" => $data,
    "summary" => [
        "total" => $total,
        "active" => $active,
        "full" => $full,
        "available" => $availableTotal
    ]
]);