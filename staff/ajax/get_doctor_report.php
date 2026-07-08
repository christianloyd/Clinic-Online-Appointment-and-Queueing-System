<?php
session_start();
include("../../config/database.php");

if (!isset($_GET['doctor_id'])) {
    exit("Invalid Request");
}

$doctor_id = intval($_GET['doctor_id']);

/* ==========================================
   DOCTOR INFORMATION + SUMMARY
========================================== */

$sqlDoctor = "
SELECT
    d.doctor_id,
    d.doctor_name,
    d.specialization,
    d.sex,
    d.profile_photo,

    COUNT(a.appointment_id) AS total_appointments,

    SUM(CASE WHEN a.status='Approved' THEN 1 ELSE 0 END) AS approved,

    SUM(CASE WHEN a.status='Completed' THEN 1 ELSE 0 END) AS completed,

    SUM(CASE WHEN a.status='Cancelled' THEN 1 ELSE 0 END) AS cancelled

FROM doctors d

LEFT JOIN appointments a
ON d.doctor_id = a.doctor_id

WHERE d.doctor_id='$doctor_id'

GROUP BY d.doctor_id
";

$resultDoctor = mysqli_query($conn, $sqlDoctor);
$doctor = mysqli_fetch_assoc($resultDoctor);

?>

<div class="doctor-profile">

    <div class="doctor-header">

        <?php if(!empty($doctor['profile_photo'])) { ?>
        
<img
src="../uploads/doctors/<?= htmlspecialchars($doctor['profile_photo']) ?>"
class="doctor-photo">

        <?php } else { ?>

            <img
                src="../assets/default-user.png"
                class="doctor-photo">

        <?php } ?>

        <div>

            <h2><?= htmlspecialchars($doctor['doctor_name']) ?></h2>

            <p><?= htmlspecialchars($doctor['specialization']) ?></p>

            <p><?= htmlspecialchars($doctor['sex']) ?></p>

        </div>

    </div>

</div>

<hr>

<div class="summary-cards">

    <div class="summary-card">
        <h3>Total Appointments</h3>
        <span><?= $doctor['total_appointments'] ?></span>
    </div>

    <div class="summary-card approved">
        <h3>Approved</h3>
        <span><?= $doctor['approved'] ?></span>
    </div>

    <div class="summary-card completed">
        <h3>Completed</h3>
        <span><?= $doctor['completed'] ?></span>
    </div>

    <div class="summary-card cancelled">
        <h3>Cancelled</h3>
        <span><?= $doctor['cancelled'] ?></span>
    </div>

</div>

<br>

<h3>Appointment History</h3>

<table class="details-table">

<thead>

<tr>

    <th>Appointment Code</th>
    <th>Queue</th>
    <th>Patient</th>
    <th>Date</th>
    <th>Time</th>
    <th>Status</th>

</tr>

</thead>

<tbody>

<?php

$sqlHistory = "

SELECT

a.appointment_code,

a.queue_number,

p.full_name,

ds.schedule_date,

sl.schedule_time,

a.status

FROM appointments a

INNER JOIN patients p
ON a.patient_id=p.id

INNER JOIN doctor_schedule_dates ds
ON a.schedule_date_id=ds.id

INNER JOIN doctor_schedule_slots sl
ON a.schedule_slot_id=sl.id

WHERE a.doctor_id='$doctor_id'

ORDER BY ds.schedule_date DESC

";

$resultHistory = mysqli_query($conn,$sqlHistory);

if(mysqli_num_rows($resultHistory)>0){

while($row=mysqli_fetch_assoc($resultHistory)){

?>

<tr>

<td><?= $row['appointment_code'] ?></td>

<td><?= $row['queue_number'] ?></td>

<td><?= htmlspecialchars($row['full_name']) ?></td>

<td><?= date("F d, Y",strtotime($row['schedule_date'])) ?></td>

<td><?= $row['schedule_time'] ?></td>

<td><?= $row['status'] ?></td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="6" style="text-align:center">

No appointment history found.

</td>

</tr>

<?php

}

?>

</tbody>

</table>