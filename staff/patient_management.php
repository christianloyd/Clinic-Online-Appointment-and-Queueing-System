<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../authentication/login.php");
    exit();
}

$sql = "
SELECT DISTINCT

p.id,
p.full_name,
p.age,
p.sex,
a.status

FROM patients p

INNER JOIN appointments a
ON p.id = a.patient_id

WHERE a.status IN
(
'Approved',
'Completed',
'Cancelled'
)

ORDER BY p.id DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Patient Management</title>

<link rel="stylesheet" href="css/patient_management.css">
<link rel="stylesheet" href="css/sidebar.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="container">

<?php include("includes/sidebar.php"); ?>

<div class="main-content">

<!-- HEADER -->
<div class="patient-header">
    <button class="btn-add" id="openAddPatient">
    + Add Patient
</button>

    <div class="right">
        <input type="text" id="searchPatient" placeholder="Search Patient...">
    </div>
</div>

<!-- TABLE -->
<div class="patient-table-container">

<table>
<thead>
<tr>
    <th>Name</th>
    <th>Age</th>
    <th>Sex</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

<?php if($result && $result->num_rows > 0): ?>
<?php while($row = $result->fetch_assoc()): ?>

<tr>
    <td><?= $row['full_name'] ?></td>
    <td><?= $row['age'] ?></td>
    <td><?= $row['sex'] ?></td>

    <td>
        <span class="status <?= strtolower($row['status']) ?>">
            <?= $row['status'] ?>
        </span>
    </td>

    <td>
        <button class="btn-view view-btn" data-id="<?= $row['id'] ?>">
            <i class="fas fa-eye"></i>
        </button>
    </td>
</tr>

<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="5">No Patients Found</td></tr>
<?php endif; ?>

</div>

</tbody>
</table>

</div>

</div>
</div>

<!-- =========================
     ADD PATIENT MODAL
========================= -->
<div id="addPatientModal" class="custom-modal">
    <div class="custom-modal-content" id="addPatientContent">
        <!-- AJAX LOAD HERE -->
    </div>
</div>

<!-- =========================
     PATIENT INFORMATION MODAL
========================= -->
<div id="patientModal" class="custom-modal">

    <div class="custom-modal-content">

        <div class="custom-modal-header">
            <h2>Patient Information</h2>
            <span id="closeModal">&times;</span>
        </div>

        <div class="modal-body">

            <div class="modal-section">
                <h3>Patient Info</h3>
                <p>Name: <span id="m_name"></span></p>
                <p>Birthdate: <span id="m_birthdate"></span></p>
                <p>Age: <span id="m_age"></span></p>
                <p>Sex: <span id="m_sex"></span></p>
            </div>

            <div class="modal-section">
                <h3>Address</h3>
                <p>Province: <span id="m_province"></span></p>
                <p>City: <span id="m_city"></span></p>
                <p>Barangay: <span id="m_barangay"></span></p>
                <p>Street: <span id="m_street"></span></p>
                <p>Email: <span id="m_gmail"></span></p>
            </div>

            <div class="modal-section">
                <h3>Doctor Schedule</h3>
                <p>Doctor: <span id="m_doctor"></span></p>
                <p>Specialization: <span id="m_specialization"></span></p>
                <p>Date: <span id="m_date"></span></p>
                <p>Time: <span id="m_time"></span></p>
                <p>Status: <span id="m_status"></span></p>
            </div>

        </div>

    </div>

</div>
<script src="js/patient_management.js"></script>

</body>
</html>