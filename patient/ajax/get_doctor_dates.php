<?php

include("../../config/database.php");

$doctor_id = intval($_GET['doctor_id']);

$sql = "

SELECT
id,
schedule_date

FROM doctor_schedule_dates

WHERE doctor_id = ?

AND status = 'open'

AND schedule_date >= CURDATE()

ORDER BY schedule_date ASC

";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();

$result = $stmt->get_result();

$data = [];

while($row = $result->fetch_assoc()){

    $data[] = $row;

}

echo json_encode($data);

?>