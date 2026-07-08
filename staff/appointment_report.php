<?php
session_start();
include("../config/database.php");

$current_page = basename($_SERVER['PHP_SELF']);

// FILTER (safe + optional)
$from = $_GET['from'] ?? date('Y-m-01');
$to   = $_GET['to'] ?? date('Y-m-d');

// OPTIONAL: if walay filter, show ALL data instead of cutting future dates
$useFilter = (!empty($_GET['from']) && !empty($_GET['to']));

$where = "";
if ($useFilter) {
    $where = "WHERE dsd.schedule_date BETWEEN '$from' AND '$to'";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Appointment Report</title>

    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/reports.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<?php include("includes/sidebar.php"); ?>

<div class="report-container">

    <div class="report-box">

        <h2>Appointment Report</h2>

        <!-- FILTER -->
        <form method="GET" class="filter-box no-print">
            <input type="date" name="from" value="<?= $from ?>">
            <input type="date" name="to" value="<?= $to ?>">

            <button class="btn btn-print">Filter</button>

            <button type="button" onclick="window.print()" class="btn btn-print">
                <i class="fa fa-print"></i> Print
            </button>
        </form>

        <?php
        $sql = "
        SELECT
            a.appointment_code,
            a.queue_number,
            p.full_name,
            d.doctor_name,
            d.specialization,
            dsd.schedule_date,
            dss.schedule_time,
            a.status
        FROM appointments a
        INNER JOIN patients p ON a.patient_id = p.id
        INNER JOIN doctors d ON a.doctor_id = d.doctor_id
        INNER JOIN doctor_schedule_dates dsd ON a.schedule_date_id = dsd.id
        INNER JOIN doctor_schedule_slots dss ON a.schedule_slot_id = dss.id
        $where
        ORDER BY dsd.schedule_date DESC, dss.schedule_time DESC
        ";

        $result = mysqli_query($conn, $sql);
        ?>

        <table>
            <thead>
                <tr>
                    <th>Queue</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Specialization</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if(mysqli_num_rows($result) > 0){ ?>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?= $row['queue_number'] ?? '-' ?></td>
                            <td><?= $row['full_name'] ?? '-' ?></td>
                            <td><?= $row['doctor_name'] ?? '-' ?></td>
                            <td><?= $row['specialization'] ?? '-' ?></td>
                            <td><?= $row['schedule_date'] ?? '-' ?></td>
                            <td><?= $row['schedule_time'] ?? '-' ?></td>
                            <td>
    <span class="status <?= $row['status'] ?>">
        <?= $row['status'] ?>
    </span>
</td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="7" style="text-align:center;">No records found</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>