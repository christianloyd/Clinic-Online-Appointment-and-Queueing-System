<?php

include("../../config/database.php");

if(!isset($_GET['id'])){
    echo json_encode([]);
    exit();
}

$doctor_id = intval($_GET['id']);

// =======================
// GET DOCTOR
// =======================
$doctorSql = "SELECT * FROM doctors WHERE doctor_id = ?";

$stmt = $conn->prepare($doctorSql);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$doctor = $stmt->get_result()->fetch_assoc();


// =======================
// GET SCHEDULES
// =======================
$scheduleSql = "

SELECT

dsd.id AS schedule_date_id,

dsd.schedule_date,

DATE_FORMAT(dsd.schedule_date,'%M %Y') AS month_year,

DATE_FORMAT(dsd.schedule_date,'%M %e, %Y') AS formatted_date,

dss.id AS slot_id,

dss.schedule_time,

dss.slot_limit

FROM doctor_schedule_dates dsd

INNER JOIN doctor_schedule_slots dss
ON dsd.id = dss.schedule_date_id

WHERE dsd.doctor_id = ?

ORDER BY dsd.schedule_date ASC,
dss.id ASC

";

$stmt2 = $conn->prepare($scheduleSql);
$stmt2->bind_param("i",$doctor_id);
$stmt2->execute();

$result = $stmt2->get_result();

$groupedSchedules = [];
$months = [];

while($row = $result->fetch_assoc()){

    // ===========================
    // COUNT BOOKED APPOINTMENTS
    // ===========================

    $bookedSql = "

    SELECT COUNT(*) AS total

    FROM appointments

    WHERE schedule_slot_id = ?

    AND status <> 'Cancelled'

    ";

    $stmtBooked = $conn->prepare($bookedSql);
    $stmtBooked->bind_param("i",$row['slot_id']);
    $stmtBooked->execute();

    $booked = $stmtBooked->get_result()->fetch_assoc()['total'];

    $available = $row['slot_limit'] - $booked;

    if($available < 0){
        $available = 0;
    }

    $status = ($available <= 0) ? "Full" : "Open";

    $row['booked'] = $booked;
    $row['available'] = $available;
    $row['status'] = $status;

    $month = $row['month_year'];

    if(!in_array($month,$months)){
        $months[] = $month;
    }

    $groupedSchedules[$month][] = $row;

}

echo json_encode([

    "doctor"=>$doctor,

    "months"=>$months,

    "groupedSchedules"=>$groupedSchedules

]);

?>