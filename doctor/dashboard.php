<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor'){
    header("Location: ../authentication/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "
SELECT *
FROM doctors
WHERE user_id = '$user_id'
LIMIT 1
";

$result = mysqli_query($conn,$sql);

$doctor = mysqli_fetch_assoc($result);

$doctor_id = $doctor['doctor_id'];
$doctor_name = $doctor['doctor_name'];

/* ===========================
   DASHBOARD CARDS
=========================== */

// Today's Patients (Approved + Completed)
$result = mysqli_query($conn,"
SELECT COUNT(DISTINCT patient_id) AS total
FROM appointments
WHERE doctor_id='$doctor_id'
AND DATE(created_at)=CURDATE()
AND status IN('Approved','Completed')
");
$row = mysqli_fetch_assoc($result);
$totalPatients = $row['total'];

// Bookings Today
$result = mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM appointments
WHERE doctor_id='$doctor_id'
AND DATE(created_at)=CURDATE()
");
$row = mysqli_fetch_assoc($result);
$totalBookings = $row['total'];

// Available Slots
$result = mysqli_query($conn,"
SELECT SUM(slot_limit - booked_count) AS total
FROM doctor_schedule_slots s
INNER JOIN doctor_schedule_dates d
ON s.schedule_date_id = d.id
WHERE d.doctor_id = '$doctor_id'
AND d.schedule_date >= CURDATE()
");
$row = mysqli_fetch_assoc($result);
$totalAvailable = $row['total'] ?? 0;

// Completed Patients
$result = mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM appointments
WHERE doctor_id='$doctor_id'
AND status='Completed'
");
$row = mysqli_fetch_assoc($result);
$totalCompleted = $row['total'];


/* ===========================
   TODAY'S APPOINTMENTS
=========================== */

$appointmentSql = "

SELECT
    p.full_name,
    dss.schedule_time,
    a.status

FROM appointments a

INNER JOIN patients p
ON a.patient_id = p.id

INNER JOIN doctor_schedule_slots dss
ON a.schedule_slot_id = dss.id

WHERE a.doctor_id = '$doctor_id'

ORDER BY a.created_at DESC

";

$appointmentResult = mysqli_query($conn,$appointmentSql);
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>
Doctor Dashboard
</title>

<link rel="stylesheet" href="css/sidebar.css">
<link rel="stylesheet" href="css/dashboard.css">
<link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="main-container">

    <?php include 'includes/sidebar.php'; ?>

    <div class="content">

        <div class="top-header">

            <div>

                <h1>
                    Doctor Dashboard
                </h1>

                <p>
                    Welcome Back Doctor
                </p>

            </div>

            <div class="doctor-info">

                <i class="fas fa-user-md"></i>

                <?php echo $doctor_name; ?>

            </div>

        </div>

        <div class="dashboard-cards">

            <div class="card">

                <i class="fas fa-user-injured"></i>

               <h2><?= $totalPatients ?></h2>

                <p>Today's Patients</p>

            </div>

            <div class="card">

                <i class="fas fa-calendar-check"></i>

                <h2><?= $totalBookings ?></h2>

                <p>Bookings Today</p>

            </div>

            <div class="card">

                <i class="fas fa-clock"></i>

                <h2><?= $totalAvailable ?></h2>

                <p>Available Slots</p>

            </div>

            <div class="card">

                <i class="fas fa-hourglass-half"></i>

            <h2><?= $totalCompleted ?></h2>

                <p>Complete Patients</p>

            </div>

        </div>

        <div class="table-container">

            <div class="table-header">

                Today's Appointments

            </div>

            <table>

                <thead>

                    <tr>

                        <th>Patient Name</th>
                        <th>Time</th>
                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>
<tbody>

<?php while($row = mysqli_fetch_assoc($appointmentResult)){ ?>

<tr>

    <td>
        <?php echo $row['full_name']; ?>
    </td>

    <td>
        <?php echo $row['schedule_time']; ?>
    </td>

    <td>

        <span class="status booked">
            <?php echo $row['status']; ?>
        </span>

    </td>

</tr>

<?php } ?>

</tbody>

            </table>

        </div>

    </div>

</div>

</body>

</html>