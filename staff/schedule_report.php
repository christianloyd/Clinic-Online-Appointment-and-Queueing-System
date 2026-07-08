<?php
session_start();
include("../config/database.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);

$from = $_GET['from'] ?? date('Y-m-01');
$to   = $_GET['to'] ?? date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Schedule Report</title>

    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/schedule_report.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<?php include("includes/sidebar.php"); ?>

<div class="summary-container">

    <div class="summary-box">

        <h2>
            <i class="fa-solid fa-calendar-days"></i>
            Schedule Report
        </h2>

        <!-- FILTER -->
        <form method="GET" class="filter-box no-print">

            <input type="date" name="from" value="<?= $from ?>">
            <input type="date" name="to" value="<?= $to ?>">

            <button class="btn btn-filter">
                <i class="fa fa-filter"></i>
                Filter
            </button>

            <button type="button" class="btn btn-print" onclick="window.print()">
                <i class="fa fa-print"></i>
                Print
            </button>

        </form>

<?php

$sql = "

SELECT
    d.doctor_name,
    ds.schedule_date,
    dss.schedule_time,
    dss.slot_limit,

    COUNT(a.appointment_id) AS booked,

    (dss.slot_limit - COUNT(a.appointment_id)) AS available

FROM doctor_schedule_slots dss

INNER JOIN doctor_schedule_dates ds
    ON ds.id = dss.schedule_date_id

INNER JOIN doctors d
    ON d.doctor_id = ds.doctor_id

LEFT JOIN appointments a
    ON a.schedule_slot_id = dss.id

WHERE ds.schedule_date BETWEEN '$from' AND '$to'

GROUP BY dss.id

ORDER BY ds.schedule_date ASC, d.doctor_name ASC

";

$result = mysqli_query($conn, $sql);

?>

<div class="table-wrapper">

<table>

<thead>
<tr>
    <th>No.</th>
    <th>Doctor</th>
    <th>Date</th>
    <th>Time</th>
    <th>Slot Limit</th>
    <th>Booked</th>
    <th>Available</th>
    <th>Status</th>
</tr>
</thead>

<tbody>

<?php
$count = 1;

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

        $available = (int)$row['available'];

        if ($available <= 0) {
            $status = "Full";
            $status_class = "status-full";
        } else {
            $status = "Available";
            $status_class = "status-available";
        }

?>

<tr>
    <td><?= $count++ ?></td>
    <td><?= htmlspecialchars($row['doctor_name']) ?></td>
    <td><?= $row['schedule_date'] ?></td>
    <td><?= $row['schedule_time'] ?></td>
    <td><?= $row['slot_limit'] ?></td>
    <td><?= $row['booked'] ?></td>
    <td><?= $available ?></td>
    <td class="<?= $status_class ?>">
        <?= $status ?>
    </td>
</tr>

<?php
    }

} else {
    echo "<tr><td colspan='8'>No schedule data found</td></tr>";
}
?>

</tbody>

</table>

</div>

    </div>
</div>

</body>
</html>