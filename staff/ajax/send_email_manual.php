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

$sql = "
SELECT
a.*,
p.full_name,
p.gmail,
d.doctor_name,
d.specialization,
dsd.schedule_date,
dss.schedule_time

FROM appointments a

INNER JOIN patients p
ON a.patient_id=p.id

INNER JOIN doctors d
ON a.doctor_id=d.doctor_id

INNER JOIN doctor_schedule_dates dsd
ON a.schedule_date_id=dsd.id

INNER JOIN doctor_schedule_slots dss
ON a.schedule_slot_id=dss.id

WHERE a.appointment_id='$appointment_id'
LIMIT 1
";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result)==0){
    echo json_encode([
        "status"=>"error",
        "message"=>"Appointment not found."
    ]);
    exit();
}

$row = mysqli_fetch_assoc($result);

if (empty($row['gmail'])) {
    echo json_encode([
        "status"=>"error",
        "message"=>"Patient does not have a registered Gmail address."
    ]);
    exit();
}

$queue = empty($row['queue_number']) ? "Not Yet Generated" : $row['queue_number'];
$appt = empty($row['appointment_code']) ? "Not Yet Generated" : $row['appointment_code'];

$title = "";
$message = "";
$reminder = "";

if($row['status']=="Approved"){
    $title = "APPOINTMENT CONFIRMATION";
    $message = "Good news! Your appointment has been APPROVED.";
    $reminder = "
        ✔ Arrive at least 30 minutes before your schedule.<br>
        ✔ Present your Queue Number upon arrival.<br>
        ✔ Bring a valid ID and any previous medical records.<br>
        <br>
        We look forward to serving you.<br>
        <br>
        Thank you for choosing Mindero Hospital.
    ";
}elseif($row['status']=="Cancelled"){
    $title = "APPOINTMENT CANCELLED";
    $message = "We regret to inform you that your appointment has been CANCELLED.";
    $reminder = "
        If you still wish to consult,<br>
        please submit another appointment request.<br>
        <br>
        Thank you for choosing Mindero Hospital.
    ";
}else{
    $title = "PATIENT APPOINTMENT";
    $message = "Appointment is still PENDING.";
    $reminder = "Waiting for hospital approval.";
}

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

$subject = "$title - " . $clinicName;
$apptDate = date("F d, Y", strtotime($row['schedule_date']));

$bodyHtml = "
<div style=\"font-family: Arial, sans-serif; color: #333; line-height: 1.6;\">
    <h2 style=\"color: #032B5F;\">" . htmlspecialchars(strtoupper($clinicName)) . "</h2>
    <p style=\"font-size: 12px; color: #666;\">" . htmlspecialchars($clinicAddress) . "</p>
    <hr style=\"border: none; border-top: 1px solid #ddd;\" />
    
    <p>Hello, <strong>" . htmlspecialchars($row['full_name']) . "</strong>!</p>
    <p>$message</p>
    
    <hr style=\"border: none; border-top: 1px solid #ddd;\" />
    <table style=\"width: 100%; border-collapse: collapse;\">
        <tr>
            <td style=\"padding: 5px 0; font-weight: bold; width: 150px;\">Queue Number:</td>
            <td style=\"padding: 5px 0;\">" . htmlspecialchars($queue) . "</td>
        </tr>
        <tr>
            <td style=\"padding: 5px 0; font-weight: bold;\">Appointment ID:</td>
            <td style=\"padding: 5px 0;\">" . htmlspecialchars($appt) . "</td>
        </tr>
        <tr>
            <td style=\"padding: 5px 0; font-weight: bold;\">Date:</td>
            <td style=\"padding: 5px 0;\">" . htmlspecialchars($apptDate) . "</td>
        </tr>
        <tr>
            <td style=\"padding: 5px 0; font-weight: bold;\">Time:</td>
            <td style=\"padding: 5px 0;\">" . htmlspecialchars($row['schedule_time']) . "</td>
        </tr>
        <tr>
            <td style=\"padding: 5px 0; font-weight: bold;\">Doctor:</td>
            <td style=\"padding: 5px 0;\">" . htmlspecialchars($row['doctor_name']) . "</td>
        </tr>
        <tr>
            <td style=\"padding: 5px 0; font-weight: bold;\">Department:</td>
            <td style=\"padding: 5px 0;\">" . htmlspecialchars($row['specialization']) . "</td>
        </tr>
    </table>
    
    <hr style=\"border: none; border-top: 1px solid #ddd;\" />
    <p><strong>Reminder:</strong></p>
    <div>$reminder</div>
    
    <hr style=\"border: none; border-top: 1px solid #ddd;\" />
    <p style=\"font-size: 12px; color: #666;\">
        " . htmlspecialchars($clinicName) . "<br>
        " . htmlspecialchars($clinicAddress) . "<br>
        Contact No.: " . htmlspecialchars($clinicContact) . "
    </p>
</div>
";

include_once("../../includes/email_helper.php");
$mailResult = send_email_notification($row['gmail'], $row['full_name'], $subject, $bodyHtml);

echo json_encode($mailResult);
?>
