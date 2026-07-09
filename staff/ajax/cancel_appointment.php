<?php
session_start();
include("../../config/database.php");

header("Content-Type: application/json");

if(!isset($_SESSION['user_id'])){
    echo json_encode([
        "status"=>"error",
        "message"=>"Unauthorized access."
    ]);
    exit();
}

if(!isset($_POST['appointment_id'])){
    echo json_encode([
        "status"=>"error",
        "message"=>"Appointment ID not found."
    ]);
    exit();
}

$appointment_id = intval($_POST['appointment_id']);

/*
|--------------------------------------------------------------------------
| CHECK APPOINTMENT
|--------------------------------------------------------------------------
*/

$check = mysqli_query($conn,"
SELECT a.*, dsd.schedule_date, dss.schedule_time, p.full_name, p.gmail, d.doctor_name
FROM appointments a
INNER JOIN patients p ON a.patient_id = p.id
INNER JOIN doctors d ON a.doctor_id = d.doctor_id
INNER JOIN doctor_schedule_dates dsd ON a.schedule_date_id = dsd.id
INNER JOIN doctor_schedule_slots dss ON a.schedule_slot_id = dss.id
WHERE a.appointment_id='$appointment_id'
LIMIT 1
");

if(mysqli_num_rows($check)==0){

    echo json_encode([
        "status"=>"error",
        "message"=>"Appointment not found."
    ]);
    exit();

}

// Save row for email details before updating status
$row = mysqli_fetch_assoc($check);

/*
|--------------------------------------------------------------------------
| UPDATE STATUS
|--------------------------------------------------------------------------
*/

$update = mysqli_query($conn,"
UPDATE appointments
SET status='Cancelled'
WHERE appointment_id='$appointment_id'
");

if($update){

    // Send email notification automatically
    if (!empty($row['gmail'])) {
        include_once("../../includes/email_helper.php");
        
        $toEmail = $row['gmail'];
        $toName = $row['full_name'];
        $doctorName = $row['doctor_name'];
        $apptDate = date("F d, Y", strtotime($row['schedule_date']));
        $scheduleTime = $row['schedule_time'];
        $appointmentCode = empty($row['appointment_code']) ? "APPT-CODE-N/A" : $row['appointment_code'];
        
        // Dynamically load clinic settings with safe fallbacks
        $clinicName = "St. Luke's Medical Clinic";
        $clinicAddress = "123 Health Ave, Cebu City, Philippines";
        $clinicContact = "+63 912 345 6789";
        $table_check = mysqli_query($conn, "SHOW TABLES LIKE 'clinic_settings'");
        if ($table_check && mysqli_num_rows($table_check) > 0) {
            $settingsQuery = mysqli_query($conn, "SELECT clinic_name, address, contact FROM clinic_settings WHERE id=1 LIMIT 1");
            if ($settingsQuery && $settings = mysqli_fetch_assoc($settingsQuery)) {
                $clinicName = $settings['clinic_name'];
                $clinicAddress = $settings['address'];
                $clinicContact = $settings['contact'];
            }
        }

        $subject = "APPOINTMENT CANCELLED - " . $clinicName;
        $bodyHtml = "
            <div style=\"font-family: Arial, sans-serif; color: #333; line-height: 1.6;\">
                <h2 style=\"color: #d33;\">" . htmlspecialchars(strtoupper($clinicName)) . "</h2>
                <p>Hello, <strong>" . htmlspecialchars($toName) . "</strong>!</p>
                <p>We regret to inform you that your appointment request has been <strong>CANCELLED</strong>.</p>
                <hr style=\"border: none; border-top: 1px solid #ddd;\" />
                <p><strong>Appointment ID:</strong> " . htmlspecialchars($appointmentCode) . "</p>
                <br>
                <p><strong>Date:</strong> " . htmlspecialchars($apptDate) . "</p>
                <p><strong>Time:</strong> " . htmlspecialchars($scheduleTime) . "</p>
                <p><strong>Doctor:</strong> " . htmlspecialchars($doctorName) . "</p>
                <hr style=\"border: none; border-top: 1px solid #ddd;\" />
                <p><strong>Important Message:</strong></p>
                <p>If you still wish to consult, please submit another appointment request.</p>
                <p>Thank you for choosing " . htmlspecialchars($clinicName) . ".</p>
                <hr style=\"border: none; border-top: 1px solid #ddd;\" />
                <p style=\"font-size: 12px; color: #666; margin-top: 20px;\">" . htmlspecialchars($clinicName) . ", " . htmlspecialchars($clinicAddress) . "<br>Contact No.: " . htmlspecialchars($clinicContact) . "</p>
            </div>
        ";
        
        send_email_notification($toEmail, $toName, $subject, $bodyHtml);
    }

    echo json_encode([
        "status"=>"success",
        "message"=>"Appointment Cancelled Successfully."
    ]);

}else{

    echo json_encode([
        "status"=>"error",
        "message"=>"Failed to cancel appointment."
    ]);

}
?>