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

// Get filter status
$status_filter = $_GET['status'] ?? 'All';

// Build SQL
$sql = "SELECT 
            appointments.*,
            doctors.doctor_name,
            doctors.specialization,
            doctor_schedule_dates.schedule_date,
            doctor_schedule_slots.schedule_time
        FROM appointments
        LEFT JOIN doctors ON doctors.doctor_id = appointments.doctor_id
        LEFT JOIN doctor_schedule_dates ON doctor_schedule_dates.id = appointments.schedule_date_id
        LEFT JOIN doctor_schedule_slots ON doctor_schedule_slots.id = appointments.schedule_slot_id
        WHERE appointments.patient_id='$patient_id'";

if ($status_filter != 'All') {
    $status_filter_escaped = mysqli_real_escape_string($conn, $status_filter);
    $sql .= " AND appointments.status='$status_filter_escaped'";
}

$sql .= " ORDER BY appointments.created_at DESC";
$appointments = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - Patient Portal</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .filter-container {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .filter-btn {
            padding: 8px 16px;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.15);
            background: rgba(255,255,255,0.08);
            color: #fff;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }
        .filter-btn:hover {
            background: rgba(255,255,255,0.15);
            transform: translateY(-2px);
        }
        .filter-btn.active {
            background: #8EB69B;
            color: #163832;
            border-color: #8EB69B;
        }
    </style>
</head>
<body>

<div class="container">
    <?php include("includes/sidebar.php"); ?>

    <div class="main-content">
        <div class="page-header">
            <h2>My Appointments</h2>
        </div>

        <div class="filter-container">
            <a href="appointments.php?status=All" class="filter-btn <?php echo ($status_filter == 'All') ? 'active' : ''; ?>">All</a>
            <a href="appointments.php?status=Pending" class="filter-btn <?php echo ($status_filter == 'Pending') ? 'active' : ''; ?>">Pending</a>
            <a href="appointments.php?status=Approved" class="filter-btn <?php echo ($status_filter == 'Approved') ? 'active' : ''; ?>">Approved</a>
            <a href="appointments.php?status=Completed" class="filter-btn <?php echo ($status_filter == 'Completed') ? 'active' : ''; ?>">Completed</a>
            <a href="appointments.php?status=Cancelled" class="filter-btn <?php echo ($status_filter == 'Cancelled') ? 'active' : ''; ?>">Cancelled</a>
        </div>

        <div class="action-bar">
            <a href="book_appointment_view.php" class="appointment-btn" style="text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 8px;">
                <i class="fas fa-calendar-plus"></i>
                New Appointment
            </a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Doctor Name</th>
                        <th>Specialization</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Ticket</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($appointments) > 0) { ?>
                        <?php while($row = mysqli_fetch_assoc($appointments)) { ?>
                            <tr>
                                <td><?php echo $row['doctor_name']; ?></td>
                                <td><?php echo $row['specialization']; ?></td>
                                <td><?php echo date("F d, Y", strtotime($row['schedule_date'])); ?></td>
                                <td><?php echo $row['schedule_time']; ?></td>
                                <td>
                                    <span class="status <?php echo strtolower($row['status']); ?>">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($row['status'] == 'Approved') { ?>
                                        <button class="view-ticket-btn" 
                                                data-queue="<?php echo htmlspecialchars($row['queue_number']); ?>"
                                                data-code="<?php echo htmlspecialchars($row['appointment_code']); ?>"
                                                data-doctor="<?php echo htmlspecialchars($row['doctor_name']); ?>"
                                                data-specialization="<?php echo htmlspecialchars($row['specialization']); ?>"
                                                data-date="<?php echo htmlspecialchars(date("F d, Y", strtotime($row['schedule_date']))); ?>"
                                                data-time="<?php echo htmlspecialchars($row['schedule_time']); ?>"
                                                data-patient="<?php echo htmlspecialchars($patient_name); ?>">
                                            <i class="fas fa-ticket-alt"></i> View Ticket
                                        </button>
                                    <?php } else { ?>
                                        <span class="no-ticket-placeholder">-</span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 30px; color: rgba(255,255,255,0.6);">
                                No appointments found.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include("includes/ticket_modal.php"); ?>
</body>
</html>
