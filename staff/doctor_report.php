<?php
session_start();
include("../config/database.php");

$current_page = basename($_SERVER['PHP_SELF']);

$from = $_GET['from'] ?? date('Y-m-01');
$to   = $_GET['to'] ?? date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Doctor Report</title>

    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/doctor_report.css">
    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<?php include("includes/sidebar.php"); ?>

<div class="report-container">

    <div class="report-box">

        <h2>
            <i class="fa-solid fa-user-doctor"></i>
            Doctor Report
        </h2>

        <!-- FILTER -->

        <form method="GET" class="filter-box no-print">

            <input
                type="date"
                name="from"
                value="<?= $from ?>"
            >

            <input
                type="date"
                name="to"
                value="<?= $to ?>"
            >

            <button class="btn btn-filter">

                <i class="fa fa-filter"></i>

                Filter

            </button>

            <button
                type="button"
                class="btn btn-print"
                onclick="window.print()"
            >

                <i class="fa fa-print"></i>

                Print

            </button>

        </form>

<?php

$sql = "

SELECT

d.doctor_id,

d.doctor_name,

d.specialization,

COUNT(a.appointment_id) AS total_appointments,

SUM(
CASE
WHEN a.status='Approved'
THEN 1
ELSE 0
END
) AS approved,

SUM(
CASE
WHEN a.status='Completed'
THEN 1
ELSE 0
END
) AS completed,

SUM(
CASE
WHEN a.status='Cancelled'
THEN 1
ELSE 0
END
) AS cancelled

FROM doctors d

LEFT JOIN appointments a
ON d.doctor_id = a.doctor_id

LEFT JOIN doctor_schedule_dates ds
ON a.schedule_date_id = ds.id

AND (
ds.schedule_date BETWEEN '$from'
AND '$to'
OR ds.schedule_date IS NULL
)

GROUP BY

d.doctor_id,
d.doctor_name,
d.specialization

ORDER BY

d.doctor_name ASC

";

$result = mysqli_query($conn,$sql);

?>

<div class="table-wrapper">

<table>

<thead>

<tr>

<th>No.</th>

<th>Doctor Name</th>

<th>Specialization</th>

<th>Total Appointments</th>

<th>Approved</th>

<th>Completed</th>

<th>Cancelled</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php

$count = 1;

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?= $count++ ?></td>

<td><?= htmlspecialchars($row['doctor_name']) ?></td>

<td><?= htmlspecialchars($row['specialization']) ?></td>

<td><?= $row['total_appointments'] ?></td>

<td><?= $row['approved'] ?></td>

<td><?= $row['completed'] ?></td>

<td><?= $row['cancelled'] ?></td>

<td>

<button

class="btn-view"

data-id="<?= $row['doctor_id'] ?>"

>

<i class="fa-solid fa-eye"></i>

</button>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

    </div>

</div>

<!-- Modal (Part 2) -->

<div id="doctorModal" class="modal">

<div class="modal-content">

<span class="close">&times;</span>

<div id="doctorDetails">

Loading...

</div>

</div>

</div>

<script src="js/doctor_report.js"></script>

</body>

</html>