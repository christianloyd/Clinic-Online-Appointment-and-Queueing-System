<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient'){
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$userQuery = mysqli_query($conn, "SELECT username FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($userQuery);
$username = $user['username'];

$patientQuery = mysqli_query($conn, "SELECT * FROM patients WHERE username='$username'");
$patient = mysqli_fetch_assoc($patientQuery);

if(!$patient){
    die("Patient account not found.");
}

$patient_id = $patient['id'];
$patient_name = $patient['full_name'];

// Medical history consists of Completed appointments
$sql = "SELECT 
            appointments.*,
            doctors.doctor_name,
            doctors.specialization,
            doctor_schedule_dates.schedule_date,
            doctor_schedule_slots.schedule_time
        FROM appointments
        INNER JOIN doctors ON doctors.doctor_id = appointments.doctor_id
        INNER JOIN doctor_schedule_dates ON doctor_schedule_dates.id = appointments.schedule_date_id
        INNER JOIN doctor_schedule_slots ON doctor_schedule_slots.id = appointments.schedule_slot_id
        WHERE appointments.patient_id='$patient_id' AND appointments.status='Completed'
        ORDER BY doctor_schedule_dates.schedule_date DESC";

$records = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Records & Checkup History - Patient Portal</title>
    <link rel="stylesheet" href="/clinic-system/patient/css/sidebar.css">
    <link rel="stylesheet" href="/clinic-system/patient/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .print-btn-container {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }
        .print-btn {
            background: #032B5F;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 30px;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .print-btn:hover {
            background: #163832;
            transform: translateY(-2px);
        }
        .record-card {
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.08);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            color: #333;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease;
        }
        .record-card:hover {
            transform: translateY(-2px);
        }
        .record-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .record-header h3 {
            margin: 0;
            color: #032B5F;
            font-size: 18px;
        }
        .record-date {
            color: #666;
            font-size: 14px;
        }
        .record-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .info-item {
            display: flex;
            flex-direction: column;
        }
        .info-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        .info-value {
            font-size: 15px;
            font-weight: 500;
            color: #111;
        }
        
        @media print {
            .sidebar, .print-btn-container, .page-header {
                display: none !important;
            }
            .main-content {
                width: 100% !important;
                margin-left: 0 !important;
                padding: 0 !important;
            }
            .record-card {
                background: none !important;
                color: #000 !important;
                border: 1px solid #ccc !important;
                page-break-inside: avoid;
            }
            .record-header h3 {
                color: #000 !important;
            }
            .record-date, .info-label {
                color: #555 !important;
            }
            .info-value {
                color: #000 !important;
            }
            body {
                background: #fff !important;
                color: #000 !important;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <?php include("includes/sidebar.php"); ?>

    <div class="main-content">
        <div class="page-header">
            <h2>Medical Records & Checkup History</h2>
        </div>

        <?php if (mysqli_num_rows($records) > 0) { ?>
            <div class="print-btn-container">
                <button class="print-btn" onclick="window.print()">
                    <i class="fas fa-print"></i> Print Medical History
                </button>
            </div>

            <?php while($row = mysqli_fetch_assoc($records)) { ?>
                <div class="record-card">
                    <div class="record-header">
                        <h3>Checkup Record</h3>
                        <span class="record-date">
                            <i class="far fa-calendar-alt"></i>
                            <?php echo date("F d, Y", strtotime($row['schedule_date'])); ?>
                        </span>
                    </div>
                    <div class="record-info">
                        <div class="info-item">
                            <span class="info-label">Doctor Name</span>
                            <span class="info-value"><?php echo $row['doctor_name']; ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Specialization / Department</span>
                            <span class="info-value"><?php echo $row['specialization']; ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Time Slot</span>
                            <span class="info-value"><?php echo $row['schedule_time']; ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Status</span>
                            <span class="info-value" style="color: #2e7d32; font-weight: bold;">
                                <i class="fas fa-check-circle"></i> Completed
                            </span>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div style="background: #ffffff; border: 1px dashed rgba(0, 0, 0, 0.15); border-radius: 12px; padding: 50px; text-align: center; color: #555555; margin-top: 20px;">
                <i class="fas fa-notes-medical" style="font-size: 48px; color: #032B5F; margin-bottom: 15px;"></i>
                <h3>No Medical Records Found</h3>
                <p style="margin: 5px 0 0 0; font-size: 14px; color: #666666;">Once your appointments are completed by the doctor, your record history will appear here.</p>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>
