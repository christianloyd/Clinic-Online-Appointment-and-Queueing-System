<?php
$current_page = basename($_SERVER['PHP_SELF']);

$report_pages = [
    'appointment_report.php',
    'patient_report.php',
    'doctor_report.php',
    'schedule_report.php',
    'summary_report.php'
];
?>

<div class="sidebar">

    <div class="logo">
        <h2>
            <i class="fa-solid fa-hospital"></i>
            Clinic System
        </h2>
    </div>

    <ul>

        <li class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
            <a href="dashboard.php">
                <i class="fa-solid fa-gauge-high"></i>
                <span>Dashboard</span>
            </a>
        </li>


        <li class="<?= ($current_page == 'doctor_management.php') ? 'active' : '' ?>">
            <a href="doctor_management.php">
                <i class="fa-solid fa-user-doctor"></i>
                <span>Doctor Management</span>
            </a>
        </li>

        <li class="<?= ($current_page == 'doctor_registration_keys.php') ? 'active' : '' ?>">
            <a href="doctor_registration_keys.php">
                <i class="fa-solid fa-key"></i>
                <span>Doctor Registration Keys</span>
            </a>
        </li>

          <li class="<?= ($current_page == 'patient_management.php') ? 'active' : '' ?>">
            <a href="patient_management.php">
                <i class="fa-solid fa-user-group"></i>
                <span>Patient Management</span>
            </a>
        </li>

        <li class="<?= ($current_page == 'schedule_management.php') ? 'active' : '' ?>">
            <a href="schedule_management.php">
                <i class="fa-solid fa-calendar-check"></i>
                <span>Schedule Management</span>
            </a>
        </li>

        <!-- REPORTS -->
        <li class="has-submenu <?= in_array($current_page, $report_pages) ? 'active open' : '' ?>">

            <a href="javascript:void(0);" class="submenu-toggle">

                <div class="menu-left">
                    <i class="fa-solid fa-chart-column"></i>
                    <span>Reports</span>
                </div>

                <i class="fa-solid fa-chevron-down arrow"></i>

            </a>

            <ul class="submenu">

             <li class="<?= ($current_page == 'appointment_report.php') ? 'active' : '' ?>">
    <a href="appointment_report.php">
        <i class="fa-solid fa-calendar-check"></i>
        Appointment Report
    </a>
</li>

                <li class="<?= ($current_page == 'patient_report.php') ? 'active' : '' ?>">
                    <a href="patient_report.php">
                        <i class="fa-solid fa-user"></i>
                        Patient Report
                    </a>
                </li>

                <li class="<?= ($current_page == 'doctor_report.php') ? 'active' : '' ?>">
                    <a href="doctor_report.php">
                        <i class="fa-solid fa-user-doctor"></i>
                        Doctor Report
                    </a>
                </li>

                <li class="<?= ($current_page == 'schedule_report.php') ? 'active' : '' ?>">
                    <a href="schedule_report.php">
                        <i class="fa-solid fa-calendar-days"></i>
                        Schedule Report
                    </a>
                </li>

                <li class="<?= ($current_page == 'summary_report.php') ? 'active' : '' ?>">
                    <a href="summary_report.php">
                        <i class="fa-solid fa-chart-pie"></i>
                        Summary Reports
                    </a>
                </li>

            </ul>

        </li>

       <li class="dropdown <?= (strpos($current_page, 'settings') !== false) ? 'active' : '' ?>">

    <a href="javascript:void(0)" class="dropdown-toggle">
        <i class="fa-solid fa-gear"></i>
        <span>Settings</span>
        <i class="fa-solid fa-chevron-down arrow"></i>
    </a>

    <ul class="dropdown-menu">

        <li>
            <a href="settings.php" class="<?= ($current_page == 'settings.php') ? 'active' : '' ?>">
                General Settings
            </a>
        </li>

        <li>
            <a href="settings_reports.php" class="<?= ($current_page == 'settings_reports.php') ? 'active' : '' ?>">
                System Reports
            </a>
        </li>

        <li>
            <a href="user_settings.php" class="<?= ($current_page == 'user_settings.php') ? 'active' : '' ?>">
                User Settings
            </a>
        </li>

    </ul>

</li>

    </ul>

    <div class="logout-section">

        <a href="#" class="logout-btn" onclick="staffLogout()">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Logout</span>
        </a>

    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const reportMenu = document.querySelector(".has-submenu");
    const reportToggle = document.querySelector(".submenu-toggle");

    if (!reportMenu || !reportToggle) return;

    // Kung naa sa report page, automatic open
    if (reportMenu.classList.contains("open")) {
        reportMenu.querySelector(".submenu").style.display = "block";
    }

    reportToggle.addEventListener("click", function (e) {

        e.preventDefault();

        const submenu = reportMenu.querySelector(".submenu");

        if (reportMenu.classList.contains("open")) {

            reportMenu.classList.remove("open");
            submenu.style.display = "none";

        } else {

            reportMenu.classList.add("open");
            submenu.style.display = "block";

        }

    });

});

document.querySelectorAll(".has-submenu > a").forEach(item => {
    item.addEventListener("click", function (e) {
        e.preventDefault();

        let parent = this.parentElement;

        // close all
        document.querySelectorAll(".has-submenu").forEach(menu => {
            if (menu !== parent) {
                menu.classList.remove("open");
            }
        });

        // toggle current
        parent.classList.toggle("open");
    });
});

// close dropdown when clicking normal menu
document.querySelectorAll(".sidebar ul li:not(.has-submenu) a").forEach(link => {
    link.addEventListener("click", function () {
        document.querySelectorAll(".has-submenu").forEach(menu => {
            menu.classList.remove("open");
        });
    });
});

function staffLogout() {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Confirm Logout',
            text: 'Are you sure you want to log out?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#001C42',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, logout'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '../authentication/staff_logout.php';
            }
        });
    } else {
        if (confirm("Are you sure you want to log out?")) {
            window.location.href = '../authentication/staff_logout.php';
        }
    }
}

</script>