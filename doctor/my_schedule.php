<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: ../authentication/login.php");
    exit();
}

include("../config/database.php");

$user_id = $_SESSION['user_id'];

$getDoctor = mysqli_query(
    $conn,
    "SELECT doctor_id
     FROM doctors
     WHERE user_id = '$user_id'
     LIMIT 1"
);

$doctor = mysqli_fetch_assoc($getDoctor);

$doctor_id = $doctor['doctor_id'];

$getSchedule = mysqli_query(
    $conn,
    "SELECT *
     FROM doctor_schedule_dates
     WHERE doctor_id = '$doctor_id'
     AND schedule_date >= CURDATE()
     ORDER BY schedule_date ASC"
);

$getAllSchedules = mysqli_query(
    $conn,
    "SELECT *
     FROM doctor_schedule_dates
     WHERE doctor_id = '$doctor_id'
     ORDER BY schedule_date DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Schedule</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/my_schedule.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="main-container">
    <?php include("includes/sidebar.php"); ?>

    <div class="content">
        <div class="schedule-container-layout">
            
            <div class="schedule-column col-calendar">
                <label class="column-title">Doctor Availability Schedule</label>
                <div class="calendar-box">
                    <input type="date" id="schedule_date">
                </div>
                <button type="button" class="add-date-btn" onclick="addScheduleDate()">
                    <i class="fas fa-plus"></i> Add Date
                </button>
            </div>

            <div class="schedule-column col-hours">
                <label class="column-title">Hour Availability</label>
                <div class="checkbox-group">
                    <?php
                    $time_slots = [
                        "8:00 AM - 9:00 AM", "9:00 AM - 10:00 AM", "10:00 AM - 11:00 AM",
                        "11:00 AM - 12:00 PM", "1:00 PM - 2:00 PM", "2:00 PM - 3:00 PM", 
                        "3:00 PM - 4:00 PM"
                    ];
                    foreach($time_slots as $index => $slot) {
                        echo '
                        <div class="time-slot-row">
                            <label class="custom-checkbox">
                                <input type="checkbox" class="time-slot" value="'.$slot.'" disabled onchange="toggleSlotSelect('.$index.')">
                                <span class="slot-text">'.$slot.'</span>
                            </label>
                        </div>';
                    }
                    ?>
                </div>
                <button type="button" class="btn-confirm" onclick="confirmSchedule()">
                    <i class="fas fa-check-circle"></i> Confirm
                </button>
            </div>

            <div class="schedule-column col-slots">
                <label class="column-title">Patient Slots</label>
                <div class="slots-inputs">
                    <?php
                    for($i = 0; $i < 7; $i++) {
                        echo '
                        <div class="slot-select-wrapper">
                            <select class="slot-count" disabled>
                                '.implode('', array_map(fn($v) => "<option value='$v' ".($v==10?'selected':'').">$v</option>", range(1, 10))).'
                            </select>
                        </div>';
                    }
                    ?>
                </div>
            </div>

            <div class="schedule-column col-list">
                <label class="column-title">Schedule Availability List</label>
                <div id="scheduleContainer" class="availability-list-box">
                    <?php
                   while($row = mysqli_fetch_assoc($getSchedule)) {

    $schedule_id = $row['id'];

    $formatted_date = date(
        "F d, Y",
        strtotime($row['schedule_date'])
    );

    $slotData = mysqli_query(
        $conn,
        "SELECT schedule_time, slot_limit
         FROM doctor_schedule_slots
         WHERE schedule_date_id = '$schedule_id'"
    );

    $timeList = [];
    $slotList = [];

    while($slot = mysqli_fetch_assoc($slotData)){

        $timeList[] = $slot['schedule_time'];

        $slotList[] = $slot['slot_limit'];

    }

    echo '
    <div class="schedule-card" id="card_'.$schedule_id.'">

        <div class="card-info">

            <div class="calendar-badge">
                <i class="fas fa-calendar-day"></i>
            </div>

            <span class="card-date-text">
                '.$formatted_date.'
            </span>

        </div>

        <div class="card-actions">

            <button
            type="button"
            class="btn-eye"
            onclick="viewSchedule(
            \''.$formatted_date.'\',
            \''.implode(",", $timeList).'\',
            \''.implode(",", $slotList).'\'
            )">

                <i class="fas fa-eye"></i>

            </button>

            <button
            type="button"
            class="btn-trash"
            onclick="removeScheduleDate(
            '.$schedule_id.',
            \''.$formatted_date.'\',
            this
            )">

                <i class="fas fa-trash-alt"></i>

            </button>

        </div>

    </div>';
}
?>

<button type="button" class="btn-remove-all" onclick="removeAllSchedules()">
    <i class="fas fa-trash-alt"></i> Remove All
</button>

                </div>
            </div>

        </div>

        <!-- START HISTORY TABLE -->

        <div class="schedule-history-container">

            <div class="history-header">

                <h3>All Schedule Records</h3>

                <input
                    type="text"
                    id="searchSchedule"
                    placeholder="Search Date..."
                    onkeyup="searchScheduleTable()"
                >

            </div>

            <table class="history-table">

                <thead>
                    <tr>
                        <th>Schedule Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="scheduleTableBody">

                <?php

                mysqli_data_seek($getAllSchedules, 0);

                while($row = mysqli_fetch_assoc($getAllSchedules)){

                    $schedule_id = $row['id'];

                    $formatted_date = date(
                        "F d, Y",
                        strtotime($row['schedule_date'])
                    );

                    $slotData = mysqli_query(
                        $conn,
                        "SELECT schedule_time, slot_limit
                         FROM doctor_schedule_slots
                         WHERE schedule_date_id='$schedule_id'"
                    );

                    $timeList = [];
                    $slotList = [];

                    while($slot = mysqli_fetch_assoc($slotData)){

                        $timeList[] = $slot['schedule_time'];
                        $slotList[] = $slot['slot_limit'];

                    }

                    echo '

                    <tr>

                        <td>'.$formatted_date.'</td>

                        <td>

                            <button
                            type="button"
                            class="btn-eye"
                            onclick="viewSchedule(
                            \''.$formatted_date.'\',
                            \''.implode(",", $timeList).'\',
                            \''.implode(",", $slotList).'\'
                            )">

                                <i class="fas fa-eye"></i>

                            </button>

                        </td>

                    </tr>

                    ';

                }

                ?>

                </tbody>

            </table>

        </div>

        <!-- END HISTORY TABLE -->

    </div>
</div>

<script src="js/my_schedule.js"></script>
</body>
</html>