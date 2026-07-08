<?php
session_start();
include("../config/database.php");

$current_page = basename($_SERVER['PHP_SELF']);

/* -----------------------------
   DEFAULT FILTERS
------------------------------ */
$from = $_GET['from'] ?? date('Y-m-01');
$to   = $_GET['to'] ?? date('Y-m-d');

$age       = $_GET['age'] ?? "";
$sex       = $_GET['sex'] ?? "";
$province  = $_GET['province'] ?? "";
$search    = $_GET['search'] ?? "";

/* -----------------------------
   BUILD WHERE CLAUSE
------------------------------ */

$where = [];
$where[] = "dsd.schedule_date <= CURDATE()";
$where[] = "dsd.schedule_date BETWEEN '$from' AND '$to'";

if($sex != ""){
    $where[] = "p.sex='$sex'";
}

if($province != ""){
    $where[] = "p.province='$province'";
}

if($search != ""){
    $search = mysqli_real_escape_string($conn,$search);

    $where[] = "(
        p.full_name LIKE '%$search%'
        OR p.gmail LIKE '%$search%'
        OR p.username LIKE '%$search%'
    )";
}

/* AGE FILTER */

switch($age){

    case "0-12":
        $where[]="p.age BETWEEN 0 AND 12";
        break;

    case "13-17":
        $where[]="p.age BETWEEN 13 AND 17";
        break;

    case "18-30":
        $where[]="p.age BETWEEN 18 AND 30";
        break;

    case "31-45":
        $where[]="p.age BETWEEN 31 AND 45";
        break;

    case "46-60":
        $where[]="p.age BETWEEN 46 AND 60";
        break;

    case "61":
        $where[]="p.age>=61";
        break;

}

$whereSQL = implode(" AND ",$where);

/* -----------------------------
   PATIENT REPORT QUERY
------------------------------ */

$sql = "
SELECT

a.appointment_id,
a.appointment_code,
a.queue_number,
a.status,

p.id,
p.full_name,
p.birthdate,
p.age,
p.sex,
p.gmail,
p.username,
p.province,
p.city_municipality,
p.barangay,
p.street_number,
p.created_at,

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

WHERE $whereSQL

ORDER BY
dsd.schedule_date DESC,
p.full_name ASC
";

$result=mysqli_query($conn,$sql);

/* Province Dropdown */

$provinceQuery=mysqli_query($conn,"
SELECT DISTINCT province
FROM patients
ORDER BY province ASC
");
?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Patient Report</title>

<link rel="stylesheet" href="css/sidebar.css">
<link rel="stylesheet" href="css/patient_report.css">
<link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<?php include("includes/sidebar.php"); ?>

<div class="report-container">

<div class="report-box">

<h2>
<i class="fa-solid fa-user"></i>
Patient Report
</h2>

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

<select name="age">

<option value="">All Ages</option>

<option value="0-12">0-12</option>

<option value="13-17">13-17</option>

<option value="18-30">18-30</option>

<option value="31-45">31-45</option>

<option value="46-60">46-60</option>

<option value="61">61+</option>

</select>

<select name="sex">

<option value="">All Sex</option>

<option value="Male">Male</option>

<option value="Female">Female</option>

</select>

<select name="province">

<option value="">All Province</option>

<?php

while($p=mysqli_fetch_assoc($provinceQuery)){

?>

<option
value="<?= $p['province']; ?>"
<?= ($province==$p['province'])?'selected':''; ?>>

<?= $p['province']; ?>

</option>

<?php } ?>

</select>

<input

type="text"

name="search"

placeholder="Search patient..."

value="<?= htmlspecialchars($search); ?>"

>

<button class="btn btn-filter">

<i class="fa fa-filter"></i>

Filter

</button>

<a href="patient_report.php" class="btn btn-reset">

Reset

</a>

<button

type="button"

onclick="window.print()"

class="btn btn-print">

<i class="fa fa-print"></i>

Print

</button>

</form>

<div class="table-container">

<table>

<thead>

<tr>

<th>No.</th>

<th>Queue</th>

<th>Patient</th>

<th>Age</th>

<th>Sex</th>

<th>Address</th>

<th>Doctor</th>

<th>Date</th>

<th>Status</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['queue_number'] ?: '-'; ?></td>

<td><?= $row['full_name']; ?></td>

<td><?= $row['age']; ?></td>

<td><?= $row['sex']; ?></td>

<td><?= $row['province']; ?></td>

<td><?= $row['doctor_name']; ?></td>

<td><?= date("F d, Y",strtotime($row['schedule_date'])); ?></td>

<td>

<span class="status <?= $row['status']; ?>">

<?= $row['status']; ?>

</span>

</td>

<td>

<button

class="btn-view"

data-id="<?= $row['appointment_id']; ?>">

<i class="fa-solid fa-eye"></i>

</button>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>
<!-- ===========================
     VIEW PATIENT MODAL
=========================== -->

<div id="viewPatientModal" class="modal">

    <div class="modal-content">

        <div class="modal-header">

            <h2>
                <i class="fa-solid fa-user"></i>
                Patient Information
            </h2>

            <span class="close-modal">&times;</span>

        </div>

        <div class="modal-body">

            <div class="info-grid">

                <div><strong>Appointment Code</strong></div>
                <div id="appointment_code"></div>

                <div><strong>Queue Number</strong></div>
                <div id="queue_number"></div>

                <div><strong>Patient Name</strong></div>
                <div id="full_name"></div>

                <div><strong>Birthdate</strong></div>
                <div id="birthdate"></div>

                <div><strong>Age</strong></div>
                <div id="age"></div>

                <div><strong>Sex</strong></div>
                <div id="sex"></div>

                <div><strong>Email</strong></div>
                <div id="gmail"></div>

                <div><strong>Username</strong></div>
                <div id="username"></div>

                <div><strong>Province</strong></div>
                <div id="province"></div>

                <div><strong>City / Municipality</strong></div>
                <div id="city"></div>

                <div><strong>Barangay</strong></div>
                <div id="barangay"></div>

                <div><strong>Street</strong></div>
                <div id="street"></div>

                <div><strong>Doctor</strong></div>
                <div id="doctor_name"></div>

                <div><strong>Department</strong></div>
                <div id="specialization"></div>

                <div><strong>Appointment Date</strong></div>
                <div id="schedule_date"></div>

                <div><strong>Appointment Time</strong></div>
                <div id="schedule_time"></div>

                <div><strong>Status</strong></div>
                <div id="status"></div>

                <div><strong>Registered Date</strong></div>
                <div id="registered_date"></div>

            </div>

        </div>

    </div>

</div>

<script>

const modal = document.getElementById("viewPatientModal");

document.querySelectorAll(".btn-view").forEach(button=>{

button.addEventListener("click",function(){

const appointment_id=this.dataset.id;

fetch("ajax/get_patient_report.php?appointment_id="+appointment_id)

.then(response=>response.json())

.then(data=>{

if(!data.success){

alert(data.message);

return;

}

document.getElementById("appointment_code").innerHTML=data.appointment_code ?? "-";

document.getElementById("queue_number").innerHTML=data.queue_number ?? "-";

document.getElementById("full_name").innerHTML=data.full_name;

document.getElementById("birthdate").innerHTML=data.birthdate;

document.getElementById("age").innerHTML=data.age;

document.getElementById("sex").innerHTML=data.sex;

document.getElementById("gmail").innerHTML=data.gmail;

document.getElementById("username").innerHTML=data.username;

document.getElementById("province").innerHTML=data.province;

document.getElementById("city").innerHTML=data.city;

document.getElementById("barangay").innerHTML=data.barangay;

document.getElementById("street").innerHTML=data.street;

document.getElementById("doctor_name").innerHTML=data.doctor_name;

document.getElementById("specialization").innerHTML=data.specialization;

document.getElementById("schedule_date").innerHTML=data.schedule_date;

document.getElementById("schedule_time").innerHTML=data.schedule_time;

document.getElementById("status").innerHTML=data.status;

document.getElementById("registered_date").innerHTML=data.registered_date;

modal.style.display="flex";

});

});

});

document.querySelector(".close-modal").onclick=function(){

modal.style.display="none";

}

window.onclick=function(event){

if(event.target==modal){

modal.style.display="none";

}

}

</script>