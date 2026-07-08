<?php

include("../../config/database.php");

$sql = "SELECT doctor_id, doctor_name, specialization
        FROM doctors
        ORDER BY doctor_name ASC";

$result = mysqli_query($conn,$sql);

$data = [];

while($row = mysqli_fetch_assoc($result)){
    $data[] = $row;
}

echo json_encode($data);