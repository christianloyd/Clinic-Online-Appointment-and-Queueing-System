<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor'){
    header("Location: ../authentication/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$getDoctor = mysqli_query(
    $conn,
    "SELECT doctor_id, doctor_name
     FROM doctors
     WHERE user_id = '$user_id'
     LIMIT 1"
);

$doctor = mysqli_fetch_assoc($getDoctor);
$doctor_id = $doctor['doctor_id'];
$doctor_name = $doctor['doctor_name'];

// Filter parameters
$from = $_GET['from'] ?? date('Y-m-01');
$to   = $_GET['to'] ?? date('Y-m-d');

$useFilter = (!empty($_GET['from']) && !empty($_GET['to']));

$where = "WHERE a.doctor_id = '$doctor_id'";
if ($useFilter) {
    $where .= " AND dsd.schedule_date BETWEEN '$from' AND '$to'";
}

// Fetch appointment records for reporting
$query = "
SELECT
    a.appointment_id,
    a.appointment_code,
    a.queue_number,
    p.full_name,
    p.birthdate,
    p.sex,
    dsd.schedule_date,
    dss.schedule_time,
    a.status
FROM appointments a
INNER JOIN patients p ON a.patient_id = p.id
INNER JOIN doctor_schedule_dates dsd ON a.schedule_date_id = dsd.id
INNER JOIN doctor_schedule_slots dss ON a.schedule_slot_id = dss.id
$where
ORDER BY dsd.schedule_date DESC, dss.schedule_time DESC
";
$result = mysqli_query($conn, $query);

// Summary stats for filtered/unfiltered range
$statsQuery = "
SELECT
    COUNT(*) as total,
    SUM(CASE WHEN a.status = 'Completed' THEN 1 ELSE 0 END) as completed,
    SUM(CASE WHEN a.status = 'Approved' THEN 1 ELSE 0 END) as approved,
    SUM(CASE WHEN a.status = 'Cancelled' THEN 1 ELSE 0 END) as cancelled
FROM appointments a
INNER JOIN doctor_schedule_dates dsd ON a.schedule_date_id = dsd.id
$where
";
$statsResult = mysqli_query($conn, $statsQuery);
$stats = mysqli_fetch_assoc($statsResult);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Reports</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .report-box {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            margin-bottom: 25px;
        }
        .filter-box {
            display: flex;
            gap: 15px;
            align-items: center;
            margin-bottom: 25px;
        }
        .filter-box input[type="date"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }
        .filter-box input[type="date"]:focus {
            border-color: #001C42;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: opacity 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn:hover {
            opacity: 0.9;
        }
        .btn-filter {
            background-color: #001C42;
            color: #fff;
        }
        .btn-print {
            background-color: #fff;
            color: #001C42;
            border: 1px solid #001C42;
        }
        .status.completed {
            background-color: #d1e7dd;
            color: #0f5132;
        }
        .status.cancelled {
            background-color: #f8d7da;
            color: #842029;
        }
        .status.pending {
            background-color: #fff3cd;
            color: #664d03;
        }
        .status.approved {
            background-color: #cff4fc;
            color: #055160;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            .sidebar {
                display: none !important;
            }
            .main-container {
                display: block !important;
            }
            .content {
                padding: 0 !important;
            }
        }
    </style>
</head>
<body>

<div class="main-container">
    <div class="no-print">
        <?php include("includes/sidebar.php"); ?>
    </div>

    <div class="content">
        <div class="top-header no-print">
            <div>
                <h1>Appointment Reports</h1>
                <p>Track history and outcomes of patient consultations</p>
            </div>
            <div class="doctor-info">
                <i class="fas fa-user-md"></i>
                <?php echo htmlspecialchars($doctor_name); ?>
            </div>
        </div>

        <div class="dashboard-cards" style="grid-template-columns: repeat(4, 1fr);">
            <div class="card">
                <i class="fas fa-list-alt"></i>
                <h2><?php echo intval($stats['total']); ?></h2>
                <p>Total Filtered</p>
            </div>
            <div class="card">
                <i class="fas fa-check-circle" style="color: #198754;"></i>
                <h2><?php echo intval($stats['completed']); ?></h2>
                <p>Completed</p>
            </div>
            <div class="card">
                <i class="fas fa-calendar-check" style="color: #0dcaf0;"></i>
                <h2><?php echo intval($stats['approved']); ?></h2>
                <p>Approved / Booked</p>
            </div>
            <div class="card">
                <i class="fas fa-times-circle" style="color: #dc3545;"></i>
                <h2><?php echo intval($stats['cancelled']); ?></h2>
                <p>Cancelled</p>
            </div>
        </div>

        <div class="report-box">
            <div class="table-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <span style="font-size: 18px; font-weight: 700;">Appointment Summary</span>
                <span class="no-print" style="font-size: 14px; color: #6c757d;">Range: <?php echo date("F d, Y", strtotime($from)); ?> - <?php echo date("F d, Y", strtotime($to)); ?></span>
            </div>

            <!-- FILTER FORM -->
            <form method="GET" class="filter-box no-print">
                <input type="date" name="from" value="<?php echo $from; ?>">
                <input type="date" name="to" value="<?php echo $to; ?>">
                <button type="submit" class="btn btn-filter">Filter</button>
                <button type="button" onclick="window.print()" class="btn btn-print">
                    <i class="fas fa-print"></i> Print Report
                </button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Queue</th>
                        <th>Code</th>
                        <th>Patient Name</th>
                        <th>Age</th>
                        <th>Sex</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0){ ?>
                        <?php while($row = mysqli_fetch_assoc($result)){ 
                            $birthdate = new DateTime($row['birthdate']);
                            $today = new DateTime();
                            $age = $today->diff($birthdate)->y;
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['queue_number'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($row['appointment_code'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                <td><?php echo $age; ?></td>
                                <td><?php echo htmlspecialchars($row['sex']); ?></td>
                                <td><?php echo date("F d, Y", strtotime($row['schedule_date'])); ?></td>
                                <td><?php echo htmlspecialchars($row['schedule_time']); ?></td>
                                <td>
                                    <span class="status <?php echo strtolower($row['status']); ?>">
                                        <?php echo htmlspecialchars($row['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="8" style="text-align: center;">No records found.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
