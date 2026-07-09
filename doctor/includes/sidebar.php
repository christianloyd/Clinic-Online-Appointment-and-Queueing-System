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