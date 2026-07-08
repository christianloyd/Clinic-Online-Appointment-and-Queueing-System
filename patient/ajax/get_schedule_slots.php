<?php

include("../../config/database.php");

$date_id = intval($_GET['date_id']);

$sql = "

SELECT
    id,
    schedule_time,
    slot_limit
FROM doctor_schedule_slots
WHERE schedule_date_id = ?
ORDER BY id ASC

";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $date_id);
$stmt->execute();

$result = $stmt->get_result();

$data = [];

while($row = $result->fetch_assoc()){

    // COUNT APPOINTMENTS
    $bookedSql = "

    SELECT COUNT(*) AS total

    FROM appointments

    WHERE schedule_slot_id = ?

    AND status <> 'Cancelled'

    ";

    $stmtBooked = $conn->prepare($bookedSql);
    $stmtBooked->bind_param("i",$row['id']);
    $stmtBooked->execute();

    $booked =
        $stmtBooked
        ->get_result()
        ->fetch_assoc()['total'];

    $available =
        $row['slot_limit'] - $booked;

    if($available < 0){
        $available = 0;
    }

    $status =
        ($available <= 0)
        ? "Full"
        : "Open";

    $row['booked'] = $booked;
    $row['available'] = $available;
    $row['status'] = $status;

    $data[] = $row;
}

echo json_encode($data);

?>