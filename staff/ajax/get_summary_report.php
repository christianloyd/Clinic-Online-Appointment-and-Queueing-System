<?php
session_start();
header("Content-Type: application/json");

include("../../config/database.php");

// optional security check
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Unauthorized access"
    ]);
    exit();
}

/*
===========================
TOTAL PATIENTS
===========================
*/
$totalPatientsQuery = mysqli_query($conn, "
    SELECT COUNT(*) AS total_patients
    FROM patients
");

$totalPatients = mysqli_fetch_assoc($totalPatientsQuery)['total_patients'] ?? 0;


/*
===========================
TOTAL APPOINTMENTS
===========================
*/
$totalAppointmentsQuery = mysqli_query($conn, "
    SELECT COUNT(*) AS total_appointments
    FROM appointments
");

$totalAppointments = mysqli_fetch_assoc($totalAppointmentsQuery)['total_appointments'] ?? 0;


/*
===========================
APPOINTMENT STATUS BREAKDOWN
===========================
*/
$statusQuery = mysqli_query($conn, "
    SELECT 
        SUM(CASE WHEN status = 'Approved' THEN 1 ELSE 0 END) AS approved,
        SUM(CASE WHEN status = 'Cancelled' THEN 1 ELSE 0 END) AS cancelled,
        SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) AS completed
    FROM appointments
");

$status = mysqli_fetch_assoc($statusQuery);


/*
===========================
TOTAL DOCTORS
===========================
*/
$totalDoctorsQuery = mysqli_query($conn, "
    SELECT COUNT(*) AS total_doctors
    FROM doctors
");

$totalDoctors = mysqli_fetch_assoc($totalDoctorsQuery)['total_doctors'] ?? 0;


/*
===========================
TODAY APPOINTMENTS
===========================
*/
$todayAppointmentsQuery = mysqli_query($conn, "
    SELECT COUNT(*) AS today_total
    FROM appointments a
    INNER JOIN doctor_schedule_dates dsd 
        ON a.schedule_date_id = dsd.id
    WHERE DATE(dsd.schedule_date) = CURDATE()
");

$todayAppointments = mysqli_fetch_assoc($todayAppointmentsQuery)['today_total'] ?? 0;


/*
===========================
FINAL RESPONSE
===========================
*/
echo json_encode([
    "status" => "success",

    "data" => [
        "patients" => (int)$totalPatients,
        "appointments" => (int)$totalAppointments,

        "approved" => (int)($status['approved'] ?? 0),
        "cancelled" => (int)($status['cancelled'] ?? 0),
        "pending" => (int)($status['pending'] ?? 0),
        "completed" => (int)($status['completed'] ?? 0),

        "doctors" => (int)$totalDoctors,
        "today_appointments" => (int)$todayAppointments
    ]
]);