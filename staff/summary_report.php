<?php
session_start();
include("../config/database.php");

$current_page = basename($_SERVER['PHP_SELF']);

$report_type = $_GET['type'] ?? 'daily';
$report_date = $_GET['date'] ?? date('Y-m-d');
$report_month = $_GET['month'] ?? date('Y-m');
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

        <form method="GET" class="filter-box">

            <select name="type" id="typeSelect">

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

            <button class="btn btn-primary">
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
                <span id="totalBookings">0</span>
            </div>

            <div class="card approved">
                <h3>Approved</h3>
                <span id="approvedCount">0</span>
            </div>

            <div class="card pending">
                <h3>Pending</h3>
                <span id="pendingCount">0</span>
            </div>

            <div class="card cancelled">
                <h3>Cancelled</h3>
                <span id="cancelledCount">0</span>
            </div>

            <div class="card completed">
                <h3>Completed</h3>
                <span id="completedCount">0</span>
            </div>

            <div class="card doctors">
                <h3>Active Doctors</h3>
                <span id="doctorCount">0</span>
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

                    <tbody id="doctorTable">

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

                    <tbody id="departmentTable">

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

                    <tbody id="statusTable">

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>
<script src="js/summary_report.js"></script>

</body>
</html>