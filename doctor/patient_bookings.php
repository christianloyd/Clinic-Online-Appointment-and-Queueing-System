<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor'){
    header("Location: ../authentication/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$getDoctor = mysqli_query(
    $conn,
    "SELECT doctor_id, doctor_name
     FROM doctors
     WHERE user_id = '$user_id'
     LIMIT 1"
);

$doctor = mysqli_fetch_assoc($getDoctor);
$doctor_id = $doctor['doctor_id'];
$doctor_name = $doctor['doctor_name'];

// Fetch patient bookings
$filter_date = isset($_GET['filter_date']) ? mysqli_real_escape_string($conn, $_GET['filter_date']) : date('Y-m-d');

$query = "
SELECT
    a.appointment_id,
    a.appointment_code,
    a.queue_number,
    p.full_name,
    p.birthdate,
    p.sex,
    dsd.schedule_date,
    dss.schedule_time,
    a.status,
    a.is_called
FROM appointments a
INNER JOIN patients p ON a.patient_id = p.id
INNER JOIN doctor_schedule_dates dsd ON a.schedule_date_id = dsd.id
INNER JOIN doctor_schedule_slots dss ON a.schedule_slot_id = dss.id
WHERE a.doctor_id = '$doctor_id'
  AND dsd.schedule_date = '$filter_date'
ORDER BY STR_TO_DATE(SUBSTRING_INDEX(dss.schedule_time, ' - ', 1), '%h:%i %p') ASC, a.queue_number ASC
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Bookings</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .search-container {
            margin-bottom: 20px;
            display: flex;
            justify-content: flex-end;
        }
        .search-container input {
            padding: 10px 15px;
            width: 300px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }
        .search-container input:focus {
            border-color: #001C42;
        }
        .action-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            color: #fff;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            margin-right: 5px;
            transition: opacity 0.2s;
        }
        .action-btn:hover {
            opacity: 0.9;
        }
        .btn-complete {
            background-color: #198754;
        }
        .btn-cancel {
            background-color: #dc3545;
        }
        .status.completed {
            background-color: #d1e7dd;
            color: #0f5132;
        }
        .status.cancelled {
            background-color: #f8d7da;
            color: #842029;
        }
        .status.pending {
            background-color: #fff3cd;
            color: #664d03;
        }
        .status.approved {
            background-color: #cff4fc;
            color: #055160;
        }
    </style>
</head>
<body>

<div class="main-container">
    <?php include("includes/sidebar.php"); ?>

    <div class="content">
        <div class="top-header">
            <div>
                <h1>Patient Bookings</h1>
                <p>Manage and track patient appointments</p>
            </div>
            <div class="doctor-info">
                <i class="fas fa-user-md"></i>
                <?php echo htmlspecialchars($doctor_name); ?>
            </div>
        </div>

        <div class="table-container">
            <div class="table-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                <span>Patient Appointments</span>
                <div style="display: flex; align-items: center; gap: 15px;">
                    <form method="GET" style="display: flex; align-items: center; gap: 8px; margin: 0;">
                        <label for="filter_date" style="font-size: 13px; font-weight: 600; color: #555;">Filter Date:</label>
                        <input type="date" name="filter_date" id="filter_date" value="<?php echo htmlspecialchars($filter_date); ?>" onchange="this.form.submit()" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 8px; font-size: 14px; outline: none; font-family: inherit;">
                    </form>
                    <div class="search-container" style="margin-bottom: 0;">
                        <input type="text" id="searchPatient" placeholder="Search Patient Name or Status..." onkeyup="searchTable()">
                    </div>
                </div>
            </div>

            <table id="bookingsTable">
                <thead>
                    <tr>
                        <th>Queue</th>
                        <th>Code</th>
                        <th>Patient Name</th>
                        <th>Age</th>
                        <th>Sex</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0){ ?>
                        <?php while($row = mysqli_fetch_assoc($result)){ 
                            // Calculate Age
                            $birthdate = new DateTime($row['birthdate']);
                            $today = new DateTime();
                            $age = $today->diff($birthdate)->y;
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['queue_number'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($row['appointment_code'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                <td><?php echo $age; ?></td>
                                <td><?php echo htmlspecialchars($row['sex']); ?></td>
                                <td><?php echo date("F d, Y", strtotime($row['schedule_date'])); ?></td>
                                <td><?php echo htmlspecialchars($row['schedule_time']); ?></td>
                                <td>
                                    <span class="status <?php echo strtolower($row['status']); ?>">
                                        <?php echo htmlspecialchars($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($row['status'] == 'Approved'){ ?>
                                        <?php if($row['is_called'] == 1){ ?>
                                            <button class="action-btn" style="background-color: #10b981; pointer-events: none;" disabled>
                                                <i class="fas fa-volume-up"></i> Calling...
                                            </button>
                                        <?php } else { ?>
                                            <button class="action-btn" style="background-color: #0d6efd;" onclick="callPatient(<?php echo $row['appointment_id']; ?>)">
                                                <i class="fas fa-bullhorn"></i> Call
                                            </button>
                                        <?php } ?>
                                        <button class="action-btn btn-complete" onclick="updateStatus(<?php echo $row['appointment_id']; ?>, 'Completed')">
                                            <i class="fas fa-check"></i> Complete
                                        </button>
                                        <button class="action-btn btn-cancel" onclick="updateStatus(<?php echo $row['appointment_id']; ?>, 'Cancelled')">
                                            <i class="fas fa-times"></i> Cancel
                                        </button>
                                    <?php } else { ?>
                                        <span style="color: #6c757d; font-size: 13px;">No actions available</span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="9" style="text-align: center;">No appointments found.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function searchTable() {
    let input = document.getElementById("searchPatient");
    let filter = input.value.toLowerCase();
    let table = document.getElementById("bookingsTable");
    let tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) {
        let nameTd = tr[i].getElementsByTagName("td")[2];
        let statusTd = tr[i].getElementsByTagName("td")[7];
        if (nameTd || statusTd) {
            let nameVal = nameTd.textContent || nameTd.innerText;
            let statusVal = statusTd.textContent || statusTd.innerText;
            if (nameVal.toLowerCase().indexOf(filter) > -1 || statusVal.toLowerCase().indexOf(filter) > -1) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}

function updateStatus(appointmentId, status) {
    let text = status === 'Completed' ? 'Are you sure you want to mark this appointment as Completed?' : 'Are you sure you want to Cancel this appointment?';
    let confirmBtnText = status === 'Completed' ? 'Yes, Complete it!' : 'Yes, Cancel it!';
    
    Swal.fire({
        title: 'Confirm Action',
        text: text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: status === 'Completed' ? '#198754' : '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: confirmBtnText
    }).then((result) => {
        if (result.isConfirmed) {
            let formData = new FormData();
            formData.append('appointment_id', appointmentId);
            formData.append('status', status);

            fetch('ajax/update_status.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire(
                        'Updated!',
                        'Appointment has been successfully updated.',
                        'success'
                    ).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire(
                        'Error!',
                        data.message || 'An error occurred while updating status.',
                        'error'
                    );
                }
            })
            .catch(error => {
                Swal.fire(
                    'Error!',
                    'Request failed.',
                    'error'
                );
            });
        }
    });
}

function callPatient(appointmentId) {
    let formData = new FormData();
    formData.append('appointment_id', appointmentId);

    fetch('ajax/call_patient.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            Swal.fire({
                title: 'Calling Patient!',
                text: 'The queue monitor has been updated.',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                window.location.reload();
            });
        } else {
            Swal.fire('Error!', data.message || 'An error occurred.', 'error');
        }
    })
    .catch(error => {
        Swal.fire('Error!', 'Request failed.', 'error');
    });
}
</script>
</body>
</html>
