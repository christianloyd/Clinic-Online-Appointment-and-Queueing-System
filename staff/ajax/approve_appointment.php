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
| GET APPOINTMENT DETAILS
|--------------------------------------------------------------------------
*/

$sql = "
SELECT
a.*,
dsd.schedule_date
FROM appointments a
INNER JOIN doctor_schedule_dates dsd
ON a.schedule_date_id = dsd.id
WHERE a.appointment_id='$appointment_id'
LIMIT 1
";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==0){

    echo json_encode([
        "status"=>"error",
        "message"=>"Appointment not found."
    ]);
    exit();

}

$row = mysqli_fetch_assoc($result);

$status = $row['status'];

$title = "";
$message = "";
$reminder = "";

if($status == "Approved"){

    $title = "APPOINTMENT CONFIRMATION";

    $message = "
Good news!

Your appointment has been

APPROVED.
";

    $reminder = "
Please arrive at least

15-30 minutes before your

scheduled appointment.

Kindly present your

Queue Number upon arrival.

Bring one (1) valid ID.
";

}elseif($status == "Cancelled"){

    $title = "APPOINTMENT CANCELLED";

    $message = "
We regret to inform you that

your appointment has been

CANCELLED.
";

    $reminder = "
If you still wish to consult,

please submit another

appointment request.

Thank you for your understanding.
";

}else{

    $title = "PATIENT APPOINTMENT";

    $message = "
Appointment is still pending.
";

    $reminder = "";
}
/*
|--------------------------------------------------------------------------
| GENERATE APPOINTMENT CODE
|--------------------------------------------------------------------------
|
| Example:
| APPT-20260628-001
|
*/

$dateCode = date("Ymd", strtotime($row['schedule_date']));

$countQuery = mysqli_query($conn,"
SELECT COUNT(*) total
FROM appointments
WHERE schedule_date_id='".$row['schedule_date_id']."'
AND status='Approved'
");

$count = mysqli_fetch_assoc($countQuery)['total'] + 1;

$runningNumber = str_pad($count,3,"0",STR_PAD_LEFT);

$appointmentCode = "APPT-".$dateCode."-".$runningNumber;

/*
|--------------------------------------------------------------------------
| GENERATE QUEUE NUMBER PER HOUR SLOT
|--------------------------------------------------------------------------
|
| Example:
|
| 8:00 AM - 9:00 AM  -> AM8-001
| 8:00 AM - 9:00 AM  -> AM8-002
|
| 2:00 PM - 3:00 PM  -> PM2-001
| 2:00 PM - 3:00 PM  -> PM2-002
|
*/

$getSlot = mysqli_query($conn,"
SELECT schedule_time
FROM doctor_schedule_slots
WHERE id='".$row['schedule_slot_id']."'
LIMIT 1
");

$slot = mysqli_fetch_assoc($getSlot);

$scheduleTime = $slot['schedule_time'];

/*
|--------------------------------------------------------------------------
| GET PREFIX
|--------------------------------------------------------------------------
*/

preg_match('/(\d{1,2}):\d{2}\s(AM|PM)/', $scheduleTime, $match);

$hour = intval($match[1]);

$ampm = strtoupper($match[2]);

$prefix = $ampm.$hour;

/*
|--------------------------------------------------------------------------
| COUNT APPROVED APPOINTMENTS
|--------------------------------------------------------------------------
*/

$countQueue = mysqli_query($conn,"
SELECT COUNT(*) total
FROM appointments
WHERE schedule_slot_id='".$row['schedule_slot_id']."'
AND status='Approved'
");

$queueCount = mysqli_fetch_assoc($countQueue)['total'] + 1;

$queueNumber = $prefix."-".str_pad($queueCount,3,"0",STR_PAD_LEFT);

$update = mysqli_query($conn,"
UPDATE appointments
SET
appointment_code='$appointmentCode',
queue_number='$queueNumber',
status='Approved',
approved_at=NOW()
WHERE appointment_id='$appointment_id'
");

if($update){

    mysqli_commit($conn);

    // Fetch patient contact and doctor details for email
    $patient_id = $row['patient_id'];
    $doctor_id = $row['doctor_id'];
    
    $patQuery = mysqli_query($conn, "SELECT full_name, gmail FROM patients WHERE id='$patient_id' LIMIT 1");
    $patientDetails = mysqli_fetch_assoc($patQuery);
    
    $docQuery = mysqli_query($conn, "SELECT doctor_name FROM doctors WHERE doctor_id='$doctor_id' LIMIT 1");
    $doctorDetails = mysqli_fetch_assoc($docQuery);
    
    if ($patientDetails && !empty($patientDetails['gmail'])) {
        include_once("../../includes/email_helper.php");
        
        $toEmail = $patientDetails['gmail'];
        $toName = $patientDetails['full_name'];
        $doctorName = $doctorDetails ? $doctorDetails['doctor_name'] : "Hospital Staff";
        $apptDate = date("F d, Y", strtotime($row['schedule_date']));
        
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

        $subject = "APPOINTMENT CONFIRMATION - " . $clinicName;
        $bodyHtml = "
            <div style=\"font-family: Arial, sans-serif; color: #333; line-height: 1.6;\">
                <h2 style=\"color: #032B5F;\">" . htmlspecialchars(strtoupper($clinicName)) . "</h2>
                <p>Hello, <strong>" . htmlspecialchars($toName) . "</strong>!</p>
                <p>Good news! Your appointment request has been <strong>APPROVED</strong>.</p>
                <hr style=\"border: none; border-top: 1px solid #ddd;\" />
                <p><strong>Queue Number:</strong> " . htmlspecialchars($queueNumber) . "</p>
                <p><strong>Appointment ID:</strong> " . htmlspecialchars($appointmentCode) . "</p>
                <br>
                <p><strong>Date:</strong> " . htmlspecialchars($apptDate) . "</p>
                <p><strong>Time:</strong> " . htmlspecialchars($scheduleTime) . "</p>
                <p><strong>Doctor:</strong> " . htmlspecialchars($doctorName) . "</p>
                <hr style=\"border: none; border-top: 1px solid #ddd;\" />
                <p><strong>Important Reminders:</strong></p>
                <ul>
                    <li>Arrive at least 30 minutes before your scheduled time.</li>
                    <li>Present your Queue Number upon arrival.</li>
                    <li>Bring a valid ID and any previous medical records.</li>
                </ul>
                <p>We look forward to serving you.</p>
                <hr style=\"border: none; border-top: 1px solid #ddd;\" />
                <p style=\"font-size: 12px; color: #666; margin-top: 20px;\">" . htmlspecialchars($clinicName) . ", " . htmlspecialchars($clinicAddress) . "<br>Contact No.: " . htmlspecialchars($clinicContact) . "</p>
            </div>
        ";
        
        send_email_notification($toEmail, $toName, $subject, $bodyHtml);
    }

    echo json_encode([
        "status"=>"success",
        "appointment_code"=>$appointmentCode,
        "queue_number"=>$queueNumber,
        "message"=>"Appointment Approved Successfully."
    ]);

}else{

    echo json_encode([
        "status"=>"error",
        "message"=>mysqli_error($conn)
    ]);

}