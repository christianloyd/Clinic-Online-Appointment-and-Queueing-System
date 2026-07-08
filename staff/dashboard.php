<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'staff'){
    header("Location: ../authentication/login.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| COUNTS
|--------------------------------------------------------------------------
*/

$totalPatients = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM patients")
);

$totalDoctors = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM doctors")
);

$pendingAppointments = mysqli_num_rows(
    mysqli_query($conn,"
        SELECT *
        FROM appointments
        WHERE status='Pending'
    ")
);

$approvedAppointments = mysqli_num_rows(
    mysqli_query($conn,"
        SELECT *
        FROM appointments
        WHERE status='Approved'
    ")
);

$notifCount = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM notifications WHERE status='Unread'"
    )
);

/*
|--------------------------------------------------------------------------
| MONTHLY APPOINTMENTS GRAPH
|--------------------------------------------------------------------------
*/

$monthlyData = [];

for($m=1;$m<=12;$m++){

    $result=mysqli_query($conn,"
        SELECT COUNT(*) AS total
        FROM appointments
        WHERE MONTH(created_at)=$m
    ");

    $row=mysqli_fetch_assoc($result);

    $monthlyData[]=(int)$row['total'];

}

$chartData=json_encode($monthlyData);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Staff Dashboard</title>

<link rel="stylesheet" href="css/staff.css">
<link rel="stylesheet" href="css/sidebar.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="container">

<?php include("includes/sidebar.php"); ?>

<div class="main-content">

<!-- ========================= -->
<!-- HEADER -->
<!-- ========================= -->

<div class="header">

    <div>

        <h1>Staff Dashboard</h1>

        <p>Welcome Administrator</p>

    </div>

    <div class="notification-bell">

        <i class="fas fa-bell"
        id="bellBtn"></i>

        <span class="notif-count">

            <?php echo $notifCount; ?>

        </span>

        <div class="notification-dropdown"
        id="notificationDropdown">

            <h4>Notifications</h4>

            <?php

            $notifications=mysqli_query($conn,"
                SELECT *
                FROM notifications
                ORDER BY created_at DESC
                LIMIT 10
            ");

            ?>

            <div class="notif-list">

            <?php
            if(mysqli_num_rows($notifications)>0){
            ?>

                <?php
                while($n=mysqli_fetch_assoc($notifications)){
                ?>

                    <div class="notif-item">

                        <?php echo $n['message']; ?>

                        <br>

                        <small>

                        <?php echo $n['created_at']; ?>

                        </small>

                    </div>

                <?php } ?>

            <?php }else{ ?>

                <p>No notifications yet</p>

            <?php } ?>

            </div>

        </div>

    </div>

</div>

<!-- ========================= -->
<!-- DASHBOARD CARDS -->
<!-- ========================= -->

<div class="cards">

    <div class="card">

        <h3>Total Patients</h3>

        <h1>

            <?php echo $totalPatients; ?>

        </h1>

        <i class="fas fa-users card-icon"></i>

    </div>

    <div class="card">

        <h3>Total Doctors</h3>

        <h1>

            <?php echo $totalDoctors; ?>

        </h1>

        <i class="fas fa-user-doctor card-icon"></i>

    </div>
        <div class="card">

        <h3>Pending Appointments</h3>

        <h1>

            <?php echo $pendingAppointments; ?>

        </h1>

        <i class="fas fa-clock card-icon"></i>

    </div>

    <div class="card">

        <h3>Approved Appointments</h3>

        <h1>

            <?php echo $approvedAppointments; ?>

        </h1>

        <i class="fas fa-circle-check card-icon"></i>

    </div>

</div>

<!-- ========================= -->
<!-- MONTHLY APPOINTMENT GRAPH -->
<!-- ========================= -->

<div class="chart-card">

    <div class="chart-header">

        <h2>Monthly Appointments</h2>

        <p>

            Appointment statistics for the current year

        </p>

    </div>

    <div style="height:420px;">

        <canvas id="appointmentChart"></canvas>

    </div>

</div>

</div>
<!-- END MAIN CONTENT -->

</div>
<!-- END CONTAINER -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx=document.getElementById("appointmentChart");

new Chart(ctx,{

    type:"bar",

    data:{

        labels:[
            "Jan",
            "Feb",
            "Mar",
            "Apr",
            "May",
            "Jun",
            "Jul",
            "Aug",
            "Sep",
            "Oct",
            "Nov",
            "Dec"
        ],

        datasets:[{

            label:"Appointments",

            data:<?= $chartData ?>,

            borderWidth:1,

            backgroundColor:[
                "#4e73df",
                "#1cc88a",
                "#36b9cc",
                "#f6c23e",
                "#e74a3b",
                "#6f42c1",
                "#fd7e14",
                "#20c997",
                "#0dcaf0",
                "#6610f2",
                "#198754",
                "#dc3545"
            ]

        }]

    },

    options:{

        responsive:true,

        maintainAspectRatio:false,

        plugins:{

            legend:{

                display:true

            }

        },

        scales:{

            y:{

                beginAtZero:true,

                ticks:{

                    precision:0

                }

            }

        }

    }

});

</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="js/dashboard.js"></script>

</body>
</html>