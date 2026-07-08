<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">

    <div class="sidebar-logo">
        <h2>PATIENT</h2>
        <span>Appointment System</span>
    </div>

    <ul class="sidebar-menu">

        <li class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
            <a href="dashboard.php">
                <i class="fas fa-home"></i>
                Dashboard
            </a>
        </li>

        <li class="<?php echo ($current_page == 'appointments.php') ? 'active' : ''; ?>">
            <a href="appointments.php">
                <i class="fas fa-calendar-check"></i>
                Appointments
            </a>
        </li>

        <li class="<?php echo ($current_page == 'reports.php') ? 'active' : ''; ?>">
            <a href="reports.php">
                <i class="fas fa-file-medical"></i>
                Medical Reports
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