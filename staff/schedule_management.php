<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../authentication/login.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| COUNTS
|--------------------------------------------------------------------------
*/

$pending = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM appointments
WHERE status='Pending'
"))['total'];

$approved = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM appointments
WHERE status='Approved'
"))['total'];

$completed = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM appointments
WHERE status='Completed'
"))['total'];

$cancelled = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM appointments
WHERE status='Cancelled'
"))['total'];


/*
|--------------------------------------------------------------------------
| LOAD PENDING REQUESTS
|--------------------------------------------------------------------------
*/

$sql = "
SELECT
a.appointment_id,
a.appointment_code,
a.queue_number,
a.status,

p.full_name,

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

ORDER BY
dsd.schedule_date DESC,
dss.schedule_time DESC
";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Schedule Management</title>

<link rel="stylesheet" href="css/sidebar.css">
<link rel="stylesheet" href="css/schedule_management.css">
<link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="container">
<?php include("includes/sidebar.php"); ?>
<div class="main-content">

<!-- ========================= -->
<!-- PAGE HEADER -->
<!-- ========================= -->

<div class="page-header">
    <div>
        <h2>Schedule Management</h2>
        <p>
            Manage Patient Appointment Requests
        </p>
    </div>
</div>

<!-- ========================= -->
<!-- SUMMARY CARDS -->
<!-- ========================= -->

<div class="summary-cards">
    <div class="summary-card pending">
        <i class="fa-solid fa-hourglass-half"></i>
        <div>
            <h3><?= $pending ?></h3>
            <span>Pending</span>
        </div>
    </div>
    <div class="summary-card approved">
        <i class="fa-solid fa-circle-check"></i>
        <div>
            <h3><?= $approved ?></h3>
            <span>Approved</span>
        </div>
    </div>
    <div class="summary-card completed">
        <i class="fa-solid fa-square-check"></i>
        <div>
            <h3><?= $completed ?></h3>
            <span>Completed</span>
        </div>
    </div>
    <div class="summary-card cancelled">
        <i class="fa-solid fa-circle-xmark"></i>
        <div>
            <h3><?= $cancelled ?></h3>
            <span>Cancelled</span>
        </div>
    </div>
</div>

<!-- ========================= -->
<!-- SEARCH -->
<!-- ========================= -->

<div class="table-header">
<input
type="text"id="searchAppointment"placeholder="Search Patient, Doctor or Appointment ID...">
</div>

<!-- ========================= -->
<!-- STATUS FILTER -->
<!-- ========================= -->

<div class="status-tabs">
<button class="tab-btn active" data-status="Pending">Pending
</button>
<button class="tab-btn" data-status="Approved">Approved
</button>
<button class="tab-btn" data-status="Completed">Completed
</button>
<button class="tab-btn" data-status="Cancelled">Cancelled
</button>
</div>

<!-- ========================= -->
<!-- TABLE -->
<!-- ========================= -->

<div class="table-container">
<table>
<thead>
<tr>

<th>Queue</th>
<th>Patient</th>
<th>Doctor</th>
<th>Department</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody id="appointmentTable">

<?php if(mysqli_num_rows($result)>0): ?>

<?php while($row=mysqli_fetch_assoc($result)): ?>

<tr>


<td><?= empty($row['queue_number']) ? "-" : $row['queue_number']; ?></td>

<td><?= $row['full_name']; ?></td>

<td><?= $row['doctor_name']; ?></td>

<td><?= $row['specialization']; ?></td>

<td><?= date("F d, Y",strtotime($row['schedule_date'])); ?></td>

<td><?= $row['schedule_time']; ?></td>

<td>
<span class="status <?= strtolower($row['status']); ?>">
<?= $row['status']; ?>
</span>
</td>

<td>

<button
class="view-btn"
data-id="<?= $row['appointment_id']; ?>">
<i class="fas fa-eye"></i>
</button>

<?php if($row['status']=="Pending"): ?>

<button
class="approve-btn"
data-id="<?= $row['appointment_id']; ?>">
<i class="fas fa-check"></i>
</button>

<button
class="cancel-btn"
data-id="<?= $row['appointment_id']; ?>">
<i class="fas fa-times"></i>
</button>

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="9">

No Appointment Requests

</td>

</tr>

<?php endif; ?>

</tbody>
</table>

</div>

</div>

</div>


<!-- ========================= -->
<!-- PREVIEW MODAL -->
<!-- ========================= -->

<div id="previewModal" class="preview-modal">

<div class="preview-content">

<div class="preview-header">

<h2>

Appointment Preview

</h2>

<span id="closePreview">

&times;

</span>

</div>

<div id="previewBody">

<!-- AJAX CONTENT -->

</div>

<div id="previewModal" class="preview-modal">

<div class="preview-content">

<div class="preview-header">

<h2>Appointment Preview</h2>

<span id="closePreview">&times;</span>

</div>

<div id="previewBody">

</div>

</div>

</div>

</button>
</div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="js/schedule_management.js"></script>
</body>
</html>