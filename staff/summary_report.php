<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff'){
    header("Location: ../authentication/login.php");
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);

$report_type = $_GET['type'] ?? 'daily';
$report_date = $_GET['date'] ?? date('Y-m-d');
$report_month = $_GET['month'] ?? date('Y-m');

// Filter clause
$where = "";
if ($report_type == 'daily') {
    $where = "WHERE DATE(dsd.schedule_date) = '" . mysqli_real_escape_string($conn, $report_date) . "'";
} else {
    $where = "WHERE DATE_FORMAT(dsd.schedule_date, '%Y-%m') = '" . mysqli_real_escape_string($conn, $report_month) . "'";
}

// 1. CARDS QUERY
$cardsSql = "
    SELECT 
        COUNT(a.appointment_id) as total_bookings,
        SUM(CASE WHEN a.status = 'Approved' THEN 1 ELSE 0 END) as approved_count,
        SUM(CASE WHEN a.status = 'Pending' THEN 1 ELSE 0 END) as pending_count,
        SUM(CASE WHEN a.status = 'Cancelled' THEN 1 ELSE 0 END) as cancelled_count,
        SUM(CASE WHEN a.status = 'Completed' THEN 1 ELSE 0 END) as completed_count
    FROM appointments a
    LEFT JOIN doctor_schedule_dates dsd ON a.schedule_date_id = dsd.id
    $where
";
$cardsResult = mysqli_query($conn, $cardsSql);
$counts = mysqli_fetch_assoc($cardsResult);

$doctorCountSql = "SELECT COUNT(*) as active_doctors FROM doctors";
$doctors = mysqli_fetch_assoc(mysqli_query($conn, $doctorCountSql))['active_doctors'] ?? 0;

// 2. TOP DOCTORS
$topDoctorsSql = "
    SELECT 
        d.doctor_name, 
        d.specialization, 
        COUNT(a.appointment_id) as total_patients
    FROM appointments a
    INNER JOIN doctors d ON a.doctor_id = d.doctor_id
    LEFT JOIN doctor_schedule_dates dsd ON a.schedule_date_id = dsd.id
    $where
    GROUP BY d.doctor_id
    ORDER BY total_patients DESC
    LIMIT 5
";
$topDoctorsResult = mysqli_query($conn, $topDoctorsSql);

// 3. DEPARTMENT SUMMARY
$deptSql = "
    SELECT 
        d.specialization as department, 
        COUNT(a.appointment_id) as total_bookings
    FROM appointments a
    INNER JOIN doctors d ON a.doctor_id = d.doctor_id
    LEFT JOIN doctor_schedule_dates dsd ON a.schedule_date_id = dsd.id
    $where
    GROUP BY d.specialization
    ORDER BY total_bookings DESC
";
$deptResult = mysqli_query($conn, $deptSql);

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <title>Daily / Monthly Summary Report</title>

    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/summary_report.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <script>
        function toggleFilterInputs() {
            var type = document.getElementById("typeSelect").value;
            if (type === 'daily') {
                document.getElementById("dailyInput").style.display = 'inline-block';
                document.getElementById("monthInput").style.display = 'none';
            } else {
                document.getElementById("dailyInput").style.display = 'none';
                document.getElementById("monthInput").style.display = 'inline-block';
            }
        }
    </script>
</head>

<body>

<?php include("includes/sidebar.php"); ?>

<div class="summary-container">

    <div class="summary-box">

        <div class="page-header">

            <h2>
                <i class="fa-solid fa-chart-pie"></i>
                Daily / Monthly Summary Report
            </h2>

        </div>

        <!-- ========================= -->
        <!-- FILTER -->
        <!-- ========================= -->

        <form method="GET" class="filter-box no-print">

            <select name="type" id="typeSelect" onchange="toggleFilterInputs()">

                <option value="daily"
                    <?= $report_type == 'daily' ? 'selected' : '' ?>>
                    Daily
                </option>

                <option value="monthly"
                    <?= $report_type == 'monthly' ? 'selected' : '' ?>>
                    Monthly
                </option>

            </select>

            <input
                type="date"
                id="dailyInput"
                name="date"
                value="<?= $report_date ?>"
                <?= $report_type == 'monthly' ? 'style="display:none;"' : '' ?>
            >

            <input
                type="month"
                id="monthInput"
                name="month"
                value="<?= $report_month ?>"
                <?= $report_type == 'daily' ? 'style="display:none;"' : '' ?>
            >

            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-filter"></i>
                Generate
            </button>

            <button
                type="button"
                onclick="window.print();"
                class="btn btn-print">

                <i class="fa-solid fa-print"></i>
                Print

            </button>

        </form>

        <!-- ========================= -->
        <!-- SUMMARY CARDS -->
        <!-- ========================= -->

        <div class="summary-cards">

            <div class="card">
                <h3>Total Bookings</h3>
                <span><?= $counts['total_bookings'] ?? 0 ?></span>
            </div>

            <div class="card approved">
                <h3>Approved</h3>
                <span><?= $counts['approved_count'] ?? 0 ?></span>
            </div>

            <div class="card pending">
                <h3>Pending</h3>
                <span><?= $counts['pending_count'] ?? 0 ?></span>
            </div>

            <div class="card cancelled">
                <h3>Cancelled</h3>
                <span><?= $counts['cancelled_count'] ?? 0 ?></span>
            </div>

            <div class="card completed">
                <h3>Completed</h3>
                <span><?= $counts['completed_count'] ?? 0 ?></span>
            </div>

            <div class="card doctors">
                <h3>Active Doctors</h3>
                <span><?= $doctors ?></span>
            </div>

        </div>

        <!-- ========================= -->
        <!-- TOP DOCTORS -->
        <!-- ========================= -->

        <div class="report-section">

            <h3>
                <i class="fa-solid fa-user-doctor"></i>
                Top Doctors
            </h3>

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>

                            <th>Doctor</th>
                            <th>Department</th>
                            <th>Total Patients</th>

                        </tr>

                    </thead>

                    <tbody>
                        <?php if(mysqli_num_rows($topDoctorsResult) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($topDoctorsResult)): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                                <td><?= htmlspecialchars($row['specialization']) ?></td>
                                <td><?= htmlspecialchars($row['total_patients']) ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="3">No records found for this period.</td></tr>
                        <?php endif; ?>
                    </tbody>

                </table>

            </div>

        </div>

        <!-- ========================= -->
        <!-- TOP DEPARTMENTS -->
        <!-- ========================= -->

        <div class="report-section">

            <h3>

                <i class="fa-solid fa-hospital-user"></i>

                Department Summary

            </h3>

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>

                            <th>Department</th>
                            <th>Total Bookings</th>

                        </tr>

                    </thead>

                    <tbody>
                        <?php if(mysqli_num_rows($deptResult) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($deptResult)): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['department']) ?></td>
                                <td><?= htmlspecialchars($row['total_bookings']) ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="2">No records found for this period.</td></tr>
                        <?php endif; ?>
                    </tbody>

                </table>

            </div>

        </div>

        <!-- ========================= -->
        <!-- STATUS SUMMARY -->
        <!-- ========================= -->

        <div class="report-section">

            <h3>

                <i class="fa-solid fa-list-check"></i>

                Appointment Status Summary

            </h3>

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>

                            <th>Status</th>
                            <th>Total</th>

                        </tr>

                    </thead>

                    <tbody>
                        <tr>
                            <td><span class="status Approved">Approved</span></td>
                            <td><?= $counts['approved_count'] ?? 0 ?></td>
                        </tr>
                        <tr>
                            <td><span class="status Pending">Pending</span></td>
                            <td><?= $counts['pending_count'] ?? 0 ?></td>
                        </tr>
                        <tr>
                            <td><span class="status Cancelled">Cancelled</span></td>
                            <td><?= $counts['cancelled_count'] ?? 0 ?></td>
                        </tr>
                        <tr>
                            <td><span class="status Completed">Completed</span></td>
                            <td><?= $counts['completed_count'] ?? 0 ?></td>
                        </tr>
                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>