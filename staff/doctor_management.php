<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../authentication/login.php");
    exit();
}

$sql = "SELECT * FROM doctors ORDER BY doctor_id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Doctor Management</title>

<link rel="stylesheet" href="css/sidebar.css">
<link rel="stylesheet" href="css/doctor_management.css">
<link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>
<div class="container">
<?php include("includes/sidebar.php"); ?>
<div class="main-content">
<div class="doctor-header">
<h2>Doctor Management</h2>
<input type="text" id="searchDoctor" placeholder="Search Doctor...">

</div>
<div class="doctor-table-container">
<table>
<thead>
<tr>
<th>Profile Photo</th>
<th>Full name</th>
<th>Specialization</th>
<th>Sex</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php if($result && $result->num_rows > 0): ?>
<?php while($row = $result->fetch_assoc()): ?>

<tr>

<td>
<?php if(!empty($row['profile_photo'])): ?>
    
    <img src="../uploads/doctors/<?= $row['profile_photo']; ?>"
         class="doctor-photo">

<?php else: ?>

    <div class="doctor-icon">
        <i class="fa-solid fa-user-doctor"></i>
    </div>

<?php endif; ?>

</td>
<td><?= $row['doctor_name']; ?></td>
<td><?= $row['specialization']; ?></td>
<td><?= $row['sex']; ?></td>
<td>

<button class="view-btn"
        data-id="<?= $row['doctor_id']; ?>">

<i class="fas fa-eye"></i>

</button>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="5">

No Doctors Found

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</div>

<!-- MODAL -->

<div id="doctorModal" class="custom-modal">
<div class="custom-modal-content">
<div class="custom-modal-header">

<h2>Doctor Schedule</h2>
<span id="closeDoctorModal">&times;</span>
</div>
<div class="modal-body">
<h3 id="doctorName"></h3>
<p id="doctorSpecialization"></p>

<!-- MONTH LIST VIEW -->

<div id="monthView">

<table class="schedule-table">

<thead>
<tr>
<th>Month</th>
<th>Action</th>
</tr>
</thead>
<tbody id="monthTableBody">
</tbody>
</table>
</div>

<!-- SCHEDULE DETAILS VIEW -->
<div id="scheduleView" style="display:none;">
<button id="backBtn" class="back-btn">
&larr; Back
</button>

<div id="scheduleContainer"></div>
</div>
</div>
</div>
<script src="js/doctor_management.js"></script>

</body>
</html>