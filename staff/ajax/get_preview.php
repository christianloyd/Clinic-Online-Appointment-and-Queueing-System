<?php
session_start();
include("../../config/database.php");

if(!isset($_SESSION['user_id'])){
exit("Unauthorized Access");
}

if(!isset($_GET['id'])){
exit("Appointment not found.");
}

$appointment_id=intval($_GET['id']);

$sql="
SELECT
a.*,
p.full_name,
p.gmail,
d.doctor_name,
d.specialization,
dsd.schedule_date,
dss.schedule_time

FROM appointments a

INNER JOIN patients p
ON a.patient_id=p.id

INNER JOIN doctors d
ON a.doctor_id=d.doctor_id

INNER JOIN doctor_schedule_dates dsd
ON a.schedule_date_id=dsd.id

INNER JOIN doctor_schedule_slots dss
ON a.schedule_slot_id=dss.id

WHERE a.appointment_id='$appointment_id'
LIMIT 1
";

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==0){
exit("Appointment not found.");
}

$row=mysqli_fetch_assoc($result);

$queue=empty($row['queue_number']) ? "Not Yet Generated" : $row['queue_number'];
$appt=empty($row['appointment_code']) ? "Not Yet Generated" : $row['appointment_code'];

$title="";
$message="";
$reminder="";

if($row['status']=="Approved"){

$title="APPOINTMENT CONFIRMATION";

$message="Good news! Your appointment has been\n\nAPPROVED.";

$reminder="
✔ Arrive at least 30 minutes before your schedule.
✔ Present your Queue Number upon arrival.
✔ Bring a valid ID and any previous medical records.

We look forward to serving you.

Thank you for choosing Mindero Hospital.
";

}elseif($row['status']=="Cancelled"){

$title="APPOINTMENT CANCELLED";

$message="We regret to inform you that your appointment has been\n\nCANCELLED.";

$reminder="
If you still wish to consult,
please submit another appointment request.

Thank you for choosing Mindero Hospital.
";

}else{

$title="PATIENT APPOINTMENT";

$message="Appointment is still PENDING.";

$reminder="Waiting for hospital approval.";

}
?>

<div style="font-family:'Segoe UI',sans-serif;color:#222;line-height:1.7;">

<pre style="font-family:'Segoe UI',sans-serif;font-size:15px;white-space:pre-wrap;margin:0;">

MINDERO HOSPITAL
Kalasan, Pagadian City
Zamboanga del Sur

<?= $title ?>


Hello, <?= htmlspecialchars($row['full_name']); ?>!

<?= $message ?>


Queue Number : <?= $queue ?>

Appointment ID : <?= $appt ?>


Date : <?= date("F d, Y",strtotime($row['schedule_date'])) ?>

Time : <?= htmlspecialchars($row['schedule_time']); ?>

Doctor : <?= htmlspecialchars($row['doctor_name']); ?>

Department : <?= htmlspecialchars($row['specialization']); ?>


Reminder:
<?= $reminder ?>


Mindero Hospital
Kalasan, Pagadian City
Zamboanga del Sur
Contact No.: 0965-7435-678
Email: info@minderohospital.com

</pre>

<?php if($row['status']=="Approved" || $row['status']=="Cancelled"): ?>

<div style="margin-top:25px;display:flex;justify-content:flex-end;gap:10px;">

<button
type="button"
class="btn-cancel preview-back-btn">

Cancel

</button>

<button
type="button"
class="btn-send send-email-btn"
data-id="<?= $row['appointment_id']; ?>">

Send Email

</button>


</div>

<?php endif; ?>

</div>