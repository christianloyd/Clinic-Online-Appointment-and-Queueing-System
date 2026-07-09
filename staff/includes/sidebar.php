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

    // Initialize all dropdowns/submenus that are supposed to be active on page load
    document.querySelectorAll(".has-submenu.open .submenu, .dropdown.open .dropdown-menu").forEach(menu => {
        menu.style.display = "block";
    });

    // Universal Dropdown Toggle Handler for both .has-submenu and .dropdown
    document.querySelectorAll(".has-submenu > a, .dropdown > a").forEach(item => {
        item.addEventListener("click", function (e) {
            e.preventDefault();

            let parent = this.parentElement;
            let submenu = parent.querySelector(".submenu, .dropdown-menu");

            // Close all sibling menus before opening this one
            document.querySelectorAll(".has-submenu, .dropdown").forEach(menu => {
                if (menu !== parent) {
                    menu.classList.remove("open");
                    let siblingSubmenu = menu.querySelector(".submenu, .dropdown-menu");
                    if (siblingSubmenu) siblingSubmenu.style.display = "none";
                }
            });

            // Toggle current menu
            if (parent.classList.contains("open")) {
                parent.classList.remove("open");
                if (submenu) submenu.style.display = "none";
            } else {
                parent.classList.add("open");
                if (submenu) submenu.style.display = "block";
            }
        });
    });

    // Close dropdowns when clicking a normal menu link
    document.querySelectorAll(".sidebar ul li:not(.has-submenu):not(.dropdown) a").forEach(link => {
        link.addEventListener("click", function () {
            document.querySelectorAll(".has-submenu, .dropdown").forEach(menu => {
                menu.classList.remove("open");
                let submenu = menu.querySelector(".submenu, .dropdown-menu");
                if (submenu) submenu.style.display = "none";
            });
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

<?php if (!defined('SYSTEM_ACTIVATED') || !SYSTEM_ACTIVATED): ?>
<!-- License Activation / Payment Reminder Alert Overlay -->
<div id="license-overlay" style="position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0, 28, 66, 0.95); z-index: 9999999; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(8px); transition: opacity 0.5s ease; padding: 20px; box-sizing: border-box;">
    <div style="background: #ffffff; width: 90%; max-width: 480px; border-radius: 16px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3); padding: 30px; text-align: center; font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; border: 2px solid #ffc107; box-sizing: border-box;">
        <div id="license-status-icon" style="width: 70px; height: 70px; background: #fffdf5; border: 2px solid #ffc107; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
            <i class="fas fa-lock" style="font-size: 32px; color: #ffc107;"></i>
        </div>
        <h3 id="license-title" style="margin: 0 0 10px 0; color: #001C42; font-size: 20px; font-weight: 700; text-transform: uppercase;">Staging License Grace Period</h3>
        
        <!-- Live Countdown Timer Row -->
        <div id="license-countdown-box" style="margin: 0 0 20px 0; font-size: 16px; font-weight: 700; color: #dc3545; background: #fff5f5; padding: 10px; border-radius: 8px; border: 1px solid #ffc9c9; display: inline-block; min-width: 250px;">
            Remaining: <span id="license-live-timer">Calculating...</span>
        </div>
        
        <p id="license-message" style="margin: 0 0 25px 0; font-size: 13px; color: #555; line-height: 1.6; text-align: left; background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 4px solid #001C42;">
            Our records indicate that the final payment milestone for this clinic management application is outstanding. Settle the balance to get the fully program system and unlock lifetime activation.
        </p>
        <div style="font-size: 12px; color: #666; margin-bottom: 25px;">
            Support: <a href="mailto:loydworkspace@gmail.com" style="color: #0b5edd; text-decoration: none; font-weight: 600;">loydworkspace@gmail.com</a>
        </div>
        <button id="license-close-btn" disabled style="width: 100%; padding: 14px 20px; border: none; border-radius: 8px; background: #6c757d; color: #ffffff; font-size: 15px; font-weight: 600; cursor: not-allowed; transition: all 0.3s ease;">
            Please wait (<span id="license-close-counter">3</span>s)
        </button>
    </div>
</div>
<script>
(function() {
    const expireTime = new Date('<?php echo LICENSE_EXPIRE_DATE; ?>').getTime();
    const liveTimerEl = document.getElementById('license-live-timer');
    const closeBtn = document.getElementById('license-close-btn');
    const closeCounterEl = document.getElementById('license-close-counter');
    const overlay = document.getElementById('license-overlay');
    const titleEl = document.getElementById('license-title');
    const countdownBox = document.getElementById('license-countdown-box');
    const messageEl = document.getElementById('license-message');
    const iconBox = document.getElementById('license-status-icon');

    let secondsToDismiss = 3;
    let isExpired = false;

    // 1. Live Countdown Timer
    function updateCountdown() {
        const now = new Date().getTime();
        const diff = expireTime - now;

        if (diff <= 0) {
            isExpired = true;
            liveTimerEl.textContent = "Expired";
            titleEl.textContent = "License Expired";
            titleEl.style.color = "#dc3545";
            iconBox.style.background = "#fff5f5";
            iconBox.style.borderColor = "#dc3545";
            iconBox.innerHTML = '<i class="fas fa-ban" style="font-size: 32px; color: #dc3545;"></i>';
            countdownBox.style.background = "#dc3545";
            countdownBox.style.color = "#ffffff";
            countdownBox.style.borderColor = "#dc3545";
            messageEl.innerHTML = "<strong>⚠️ Access Suspended:</strong> Staging grace period has ended. The system is locked until the remaining balance is paid to secure the fully program system.";
            messageEl.style.borderLeftColor = "#dc3545";
            
            closeBtn.disabled = true;
            closeBtn.style.background = '#dc3545';
            closeBtn.style.cursor = 'not-allowed';
            closeBtn.textContent = 'Access Blocked - Settle Payment';
            return;
        }

        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
        const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);

        liveTimerEl.textContent = `${days}d ${hours}h ${minutes}m ${seconds}s`;
    }

    updateCountdown();
    const timerInterval = setInterval(updateCountdown, 1000);

    // 2. Dismiss Button Countdown Panel
    const dismissInterval = setInterval(function() {
        if (isExpired) {
            clearInterval(dismissInterval);
            return;
        }

        secondsToDismiss--;
        if (secondsToDismiss > 0) {
            closeCounterEl.textContent = secondsToDismiss;
        } else {
            clearInterval(dismissInterval);
            if (!isExpired) {
                closeBtn.disabled = false;
                closeBtn.style.background = '#001C42';
                closeBtn.style.cursor = 'pointer';
                closeBtn.textContent = 'Continue to System';
            }
        }
    }, 1000);

    closeBtn.addEventListener('click', function() {
        if (isExpired) return;
        overlay.style.opacity = '0';
        setTimeout(function() {
            overlay.style.display = 'none';
        }, 500);
    });
})();
</script>
<?php endif; ?>