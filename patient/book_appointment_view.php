<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient'){
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$userQuery = mysqli_query($conn, "SELECT username FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($userQuery);
$username = $user['username'];

$patientQuery = mysqli_query($conn, "SELECT * FROM patients WHERE username='$username'");
$patient = mysqli_fetch_assoc($patientQuery);

if(!$patient){
    die("Patient account not found.");
}

$patient_id = $patient['id'];
$patient_name = $patient['full_name'];

// Fetch all doctors
$doctors_res = mysqli_query($conn, "SELECT * FROM doctors ORDER BY doctor_name ASC");
$doctors = [];
while($row = mysqli_fetch_assoc($doctors_res)){
    $doctors[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - Patient Portal</title>
    <link rel="stylesheet" href="/clinic-system/patient/css/sidebar.css">
    <link rel="stylesheet" href="/clinic-system/patient/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/clinic-system/patient/css/book_appointment.css">

</head>
<body>

<div class="container">
    <?php include("includes/sidebar.php"); ?>

    <div class="main-content">
        <div class="page-header">
            <h2>Book New Appointment</h2>
        </div>

        <div class="booking-layout">
            
            <!-- LEFT COLUMN: SELECT DOCTOR -->
            <div>
                <h3 style="color: #032B5F; margin-bottom: 20px;">1. Choose a Doctor</h3>
                <div class="doctors-grid">
                    <?php foreach($doctors as $doc) { 
                        // Generate a beautiful description since it doesn't exist in the DB
                        $docName = $doc['doctor_name'];
                        $gender = $doc['sex'];
                        $title = ($gender == 'Male') ? 'Dr.' : 'Dr.';
                        $specialty = $doc['specialization'];
                        
                        // Pick static mock descriptions to look professional
                        $bio = "{$title} {$docName} is a dedicated {$specialty} committed to patient care. Passionate about diagnosing, treating, and delivering excellent wellness guidance.";
                    ?>
                        <div class="doctor-card" data-doctor-id="<?php echo $doc['doctor_id']; ?>" data-specialization="<?php echo htmlspecialchars($specialty); ?>">
                            <div class="doctor-avatar">
                                <?php if (!empty($doc['profile_photo']) && file_exists("../uploads/doctors/".$doc['profile_photo'])) { ?>
                                    <img src="../uploads/doctors/<?php echo $doc['profile_photo']; ?>" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                                <?php } else { ?>
                                    <i class="fas fa-user-md"></i>
                                <?php } ?>
                            </div>
                            <h3><?php echo $doc['doctor_name']; ?></h3>
                            <div class="spec"><?php echo htmlspecialchars($specialty); ?></div>
                            <div class="bio"><?php echo $bio; ?></div>
                            <div class="avail-status"><i class="fas fa-info-circle"></i> Clinic Schedules Open</div>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <!-- RIGHT COLUMN: CALENDAR OR SLOTS DETAILS -->
            <div>
                <!-- CALENDAR SCHEDULER BOARD -->
                <div class="calendar-card" id="calendarCard">
                    <h3>2. Select Appointment Date</h3>
                    
                    <div class="calendar-header">
                        <button class="calendar-arrow" id="prevMonthBtn"><i class="fas fa-chevron-left"></i></button>
                        <div class="calendar-title" id="calendarTitle">Month YYYY</div>
                        <button class="calendar-arrow" id="nextMonthBtn"><i class="fas fa-chevron-right"></i></button>
                    </div>

                    <div class="calendar-grid" id="calendarGrid">
                        <!-- Day Labels -->
                        <div class="calendar-day-label">Sun</div>
                        <div class="calendar-day-label">Mon</div>
                        <div class="calendar-day-label">Tue</div>
                        <div class="calendar-day-label">Wed</div>
                        <div class="calendar-day-label">Thu</div>
                        <div class="calendar-day-label">Fri</div>
                        <div class="calendar-day-label">Sat</div>
                        <!-- Cells inject here dynamically -->
                    </div>

                    <div class="calendar-legend">
                        <div class="legend-item">
                            <span class="legend-dot available"></span>
                            <span>Available Date</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-dot unavailable"></span>
                            <span>Not Scheduled / Holiday</span>
                        </div>
                    </div>
                </div>

                <!-- AVAILABLE TIMESLOTS -->
                <div class="slots-card" id="slotsCard">
                    <h3>3. Available Time Slots</h3>
                    <div class="slots-grid" id="slotsGrid">
                        <!-- Time slots tiles here -->
                    </div>

                    <div class="submit-container">
                        <form id="bookingForm">
                            <input type="hidden" name="doctor_id" id="form_doctor_id">
                            <input type="hidden" name="schedule_date_id" id="form_date_id">
                            <input type="hidden" name="schedule_slot_id" id="form_slot_id">
                            <button type="submit" class="book-btn" id="submitBtn" disabled>
                                <i class="fas fa-calendar-check"></i> Book Appointment
                            </button>
                        </form>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="/clinic-system/patient/js/book_appointment.js"></script>
</body>
