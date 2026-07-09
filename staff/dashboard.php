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

        <i class="fas fa-bell" id="bellBtn"></i>

        <?php if($notifCount > 0): ?>
        <span class="notif-count"><?php echo $notifCount; ?></span>
        <?php endif; ?>

        <div class="notification-dropdown" id="notificationDropdown">

            <!-- Dropdown Header -->
            <div class="notif-header">
                <div class="notif-header-left">
                    <i class="fas fa-bell"></i>
                    <span>Notifications</span>
                </div>
                <?php if($notifCount > 0): ?>
                <span class="notif-badge-unread"><?php echo $notifCount; ?> new</span>
                <?php endif; ?>
            </div>

            <!-- Notification List -->
            <div class="notif-list">

            <?php
            $notifications = mysqli_query($conn,"
                SELECT * FROM notifications
                ORDER BY created_at DESC
                LIMIT 10
            ");

            if(mysqli_num_rows($notifications) > 0):
                while($n = mysqli_fetch_assoc($notifications)):

                    // Pick icon and color by message keyword
                    $msg = strtolower($n['message']);
                    if(str_contains($msg, 'cancel')) {
                        $iconClass = 'fa-circle-xmark';
                        $typeClass = 'notif-type-cancelled';
                        $typeLabel = 'Cancelled';
                    } elseif(str_contains($msg, 'complet')) {
                        $iconClass = 'fa-circle-check';
                        $typeClass = 'notif-type-completed';
                        $typeLabel = 'Completed';
                    } elseif(str_contains($msg, 'approv')) {
                        $iconClass = 'fa-calendar-check';
                        $typeClass = 'notif-type-approved';
                        $typeLabel = 'Approved';
                    } elseif(str_contains($msg, 'book') || str_contains($msg, 'new')) {
                        $iconClass = 'fa-calendar-plus';
                        $typeClass = 'notif-type-new';
                        $typeLabel = 'New';
                    } else {
                        $iconClass = 'fa-circle-info';
                        $typeClass = 'notif-type-info';
                        $typeLabel = 'Info';
                    }

                    $isUnread = (isset($n['status']) && $n['status'] === 'Unread');
            ?>

                <div class="notif-item <?php echo $isUnread ? 'notif-unread' : ''; ?>">
                    <div class="notif-icon-wrap <?php echo $typeClass; ?>">
                        <i class="fas <?php echo $iconClass; ?>"></i>
                    </div>
                    <div class="notif-content">
                        <p class="notif-message"><?php echo htmlspecialchars($n['message']); ?></p>
                        <div class="notif-meta">
                            <span class="notif-type-chip <?php echo $typeClass; ?>"><?php echo $typeLabel; ?></span>
                            <span class="notif-time">
                                <i class="far fa-clock"></i>
                                <?php
                                    $ts = strtotime($n['created_at']);
                                    $diff = time() - $ts;
                                    if($diff < 60) echo 'Just now';
                                    elseif($diff < 3600) echo floor($diff/60) . 'm ago';
                                    elseif($diff < 86400) echo floor($diff/3600) . 'h ago';
                                    else echo date('M d, Y', $ts);
                                ?>
                            </span>
                        </div>
                    </div>
                    <?php if($isUnread): ?>
                    <span class="notif-dot"></span>
                    <?php endif; ?>
                </div>

            <?php
                endwhile;
            else:
            ?>
                <div class="notif-empty">
                    <i class="fas fa-bell-slash"></i>
                    <p>You're all caught up!</p>
                    <small>No notifications yet.</small>
                </div>
            <?php endif; ?>

            </div>

            <!-- Dropdown Footer -->
            <div class="notif-footer">
                <a href="javascript:void(0)" id="markAllReadBtn">
                    <i class="fas fa-check-double"></i> Mark all as read
                </a>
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