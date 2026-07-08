<?php

$current_page = basename($_SERVER['PHP_SELF']);

$user_id = $_SESSION['user_id'];

$sidebar_result = mysqli_query($conn,"
SELECT
    profile_photo,
    doctor_name
FROM doctors
WHERE user_id = '$user_id'
LIMIT 1
");

$doctor = mysqli_fetch_assoc($sidebar_result);
$profile_photo = $doctor['profile_photo'] ?? '';
$doctor_name = $doctor['doctor_name'] ?? 'Doctor';

?>

<div class="sidebar">

    <div class="sidebar-logo">

        <?php if(!empty($profile_photo) && file_exists("../uploads/doctors/".$profile_photo)){ ?>
            <img src="../uploads/doctors/<?php echo $profile_photo; ?>" class="doctor-profile" alt="Profile">
        <?php }else{ ?>
            <div class="doctor-default">
                <i class="fas fa-user-md"></i>
            </div>
        <?php } ?>

        <h3>
            <?php echo htmlspecialchars($doctor_name); ?>
        </h3>

        <span>Doctor Portal</span>

    </div>

    <ul class="sidebar-menu">

        <li class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
            <a href="dashboard.php">
                <i class="fas fa-home"></i>
                Dashboard
            </a>
        </li>

        <li class="<?= ($current_page == 'my_schedule.php') ? 'active' : '' ?>">
            <a href="my_schedule.php">
                <i class="fas fa-calendar-alt"></i>
                My Schedule
            </a>
        </li>

        <li class="<?= ($current_page == 'patient_bookings.php') ? 'active' : '' ?>">
            <a href="patient_bookings.php">
                <i class="fas fa-user-injured"></i>
                Patient Bookings
            </a>
        </li>

        <li class="<?= ($current_page == 'reports.php') ? 'active' : '' ?>">
            <a href="reports.php">
                <i class="fas fa-file-medical"></i>
                Reports
            </a>
        </li>

        <li class="<?= ($current_page == 'profile.php') ? 'active' : '' ?>">
            <a href="profile.php">
                <i class="fas fa-user-md"></i>
                Profile
            </a>
        </li>

    </ul>

    <div class="logout-section">
        <a href="logout.php">
            <i class="fas fa-sign-out-alt"></i>
            Logout
        </a>
    </div>

</div>