<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../authentication/login.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| COUNTS
|--------------------------------------------------------------------------
*/

$pending = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM appointments
WHERE status='Pending'
"))['total'];

$approved = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM appointments
WHERE status='Approved'
"))['total'];

$completed = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM appointments
WHERE status='Completed'
"))['total'];

$cancelled = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM appointments
WHERE status='Cancelled'
"))['total'];


/*
|--------------------------------------------------------------------------
| LOAD PENDING REQUESTS
|--------------------------------------------------------------------------
*/

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;

$limit = 10;
$offset = ($page - 1) * $limit;

$searchQuery = $_GET['search'] ?? '';
$statusFilter = $_GET['status'] ?? ''; // Default is show all or Pending? Let's default to no filter or 'Pending'. Actually, if empty, show all? Let's make default 'Pending' if not set, or show "All". The screenshot showed 'Pending' active. Let's do default 'Pending'.
if (!isset($_GET['status'])) $statusFilter = 'Pending';
if ($statusFilter === 'All') $statusFilter = '';

$searchSQL = "";
if(!empty($searchQuery)){
    $safeSearch = mysqli_real_escape_string($conn, $searchQuery);
    $searchSQL = " AND (p.full_name LIKE '%$safeSearch%' OR d.doctor_name LIKE '%$safeSearch%' OR a.appointment_code LIKE '%$safeSearch%')";
}

$statusSQL = "";
if(!empty($statusFilter)){
    $safeStatus = mysqli_real_escape_string($conn, $statusFilter);
    $statusSQL = " AND a.status = '$safeStatus'";
}

$countSql = "
SELECT COUNT(*) as total_rows
FROM appointments a
INNER JOIN patients p ON a.patient_id = p.id
INNER JOIN doctors d ON a.doctor_id = d.doctor_id
WHERE 1=1 $statusSQL $searchSQL
";
$totalResult = mysqli_query($conn, $countSql);
$totalRows = mysqli_fetch_assoc($totalResult)['total_rows'] ?? 0;
$totalPages = ceil($totalRows / $limit);

/*
|--------------------------------------------------------------------------
| LOAD REQUESTS WITH PAGINATION
|--------------------------------------------------------------------------
*/

$sql = "
SELECT
a.appointment_id,
a.appointment_code,
a.queue_number,
a.status,

p.full_name,

d.doctor_name,
d.specialization,

dsd.schedule_date,
dss.schedule_time

FROM appointments a

INNER JOIN patients p
ON a.patient_id = p.id

INNER JOIN doctors d
ON a.doctor_id = d.doctor_id

LEFT JOIN doctor_schedule_dates dsd
ON a.schedule_date_id = dsd.id

LEFT JOIN doctor_schedule_slots dss
ON a.schedule_slot_id = dss.id

WHERE 1=1 $statusSQL $searchSQL

ORDER BY
dsd.schedule_date DESC,
dss.schedule_time DESC
LIMIT $limit OFFSET $offset
";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Schedule Management</title>

<link rel="stylesheet" href="css/sidebar.css">
<link rel="stylesheet" href="css/schedule_management.css">
<link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="container">
<?php include("includes/sidebar.php"); ?>
<div class="main-content">

<!-- ========================= -->
<!-- PAGE HEADER -->
<!-- ========================= -->

<div class="page-header">
    <div>
        <h2>Schedule Management</h2>
        <p>
            Manage Patient Appointment Requests
        </p>
    </div>
</div>

<!-- ========================= -->
<!-- SUMMARY CARDS -->
<!-- ========================= -->

<div class="summary-cards">
    <div class="summary-card pending">
        <i class="fa-solid fa-hourglass-half"></i>
        <div>
            <h3><?= $pending ?></h3>
            <span>Pending</span>
        </div>
    </div>
    <div class="summary-card approved">
        <i class="fa-solid fa-circle-check"></i>
        <div>
            <h3><?= $approved ?></h3>
            <span>Approved</span>
        </div>
    </div>
    <div class="summary-card completed">
        <i class="fa-solid fa-square-check"></i>
        <div>
            <h3><?= $completed ?></h3>
            <span>Completed</span>
        </div>
    </div>
    <div class="summary-card cancelled">
        <i class="fa-solid fa-circle-xmark"></i>
        <div>
            <h3><?= $cancelled ?></h3>
            <span>Cancelled</span>
        </div>
    </div>
</div>

<!-- ========================= -->
<!-- CONTROLS & TABS (SEARCH & TABS) -->
<!-- ========================= -->
<form method="GET" class="controls-section">
    <input type="hidden" name="status" value="<?= htmlspecialchars($statusFilter) ?>">
    <div class="table-header">
        <div class="search-box" style="position:relative; width: 350px;">
            <i class="fas fa-search" style="position:absolute; left:15px; top:50%; transform:translateY(-50%); color:#adb5bd;"></i>
            <input type="text" name="search" id="searchAppointment" value="<?= htmlspecialchars($searchQuery) ?>" placeholder="Search Patient, Doctor or Appointment ID..." style="width:100%; padding: 12px 15px 12px 40px; border: 1px solid #dee2e6; border-radius: 10px; outline: none;">
        </div>
        <button type="submit" style="background:#001C42; color:#fff; padding:12px 20px; border:none; border-radius:10px; cursor:pointer; font-weight:600; margin-left: 10px;">Search</button>
        <?php if(!empty($searchQuery)): ?>
            <a href="schedule_management.php?status=<?= urlencode($statusFilter) ?>" style="background:#f8f9fa; color:#6c757d; padding:12px 20px; border:1px solid #dee2e6; border-radius:10px; cursor:pointer; font-weight:600; text-decoration:none; margin-left: 5px;">Clear</a>
        <?php endif; ?>
    </div>
</form>

<!-- ========================= -->
<!-- STATUS FILTER TABS -->
<!-- ========================= -->

<div class="status-tabs" style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 5px;">
    <?php
    $tabs = ['All', 'Pending', 'Approved', 'Completed', 'Cancelled'];
    foreach($tabs as $tab) {
        $isActive = ($statusFilter === $tab) || ($tab === 'All' && $statusFilter === '') ? 'active' : '';
        $urlStatus = $tab === 'All' ? '' : $tab;
        echo "<a href='?status=$urlStatus&search=".urlencode($searchQuery)."' class='tab-btn $isActive' style='text-decoration:none; display:inline-block; padding:8px 20px; margin-right:5px; border-radius: 6px; font-weight:600; color:" . ($isActive ? "#fff" : "#6c757d") . "; background:" . ($isActive ? "#001C42" : "transparent") . ";'>$tab</a>";
    }
    ?>
</div>

<!-- ========================= -->
<!-- TABLE -->
<!-- ========================= -->

<div class="table-card table-container" style="background: #fff; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); overflow: hidden;">
<table>
<thead>
<tr>
<th>Queue</th>
<th>Patient</th>
<th>Doctor</th>
<th>Department</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody id="appointmentTable">

<?php if(mysqli_num_rows($result)>0): ?>

<?php while($row=mysqli_fetch_assoc($result)): ?>

<tr>

<td><?= empty($row['queue_number']) ? "-" : $row['queue_number']; ?></td>
<td><?= htmlspecialchars($row['full_name']); ?></td>
<td><?= htmlspecialchars($row['doctor_name']); ?></td>
<td><?= htmlspecialchars($row['specialization']); ?></td>
<td><?= $row['schedule_date'] ? date("F d, Y",strtotime($row['schedule_date'])) : '-'; ?></td>
<td><?= $row['schedule_time'] ?: '-'; ?></td>
<td>
<span class="status <?= strtolower($row['status']); ?>">
<?= $row['status']; ?>
</span>
</td>

<td>
<button class="view-btn" data-id="<?= $row['appointment_id']; ?>">
<i class="fas fa-eye"></i>
</button>

<?php if($row['status']=="Pending"): ?>
<button class="approve-btn" data-id="<?= $row['appointment_id']; ?>">
<i class="fas fa-check"></i>
</button>
<button class="cancel-btn" data-id="<?= $row['appointment_id']; ?>">
<i class="fas fa-times"></i>
</button>
<?php endif; ?>
</td>

</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
<td colspan="8" style="text-align: center; padding: 40px 20px; color: #adb5bd;">
    <i class="fa-solid fa-folder-open" style="font-size: 40px; margin-bottom: 10px; color: #dee2e6;"></i><br>
    No Appointment Requests
</td>
</tr>
<?php endif; ?>

</tbody>
</table>

<!-- Pagination Bar -->
<?php if($totalPages > 1): ?>
<div class="pagination-bar" style="display:flex; justify-content:space-between; align-items:center; padding:15px 25px; border-top:1px solid #f0f2f5; background:#fcfcfd;">
    <div class="pagination-info" style="font-size:13px; color:#6c757d;">
        Showing <?= $offset + 1 ?> to <?= min($offset + $limit, $totalRows) ?> of <?= $totalRows ?> entries
    </div>
    <div class="pagination-controls" style="display:flex; gap:5px;">
        <?php if($page > 1): ?>
            <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($searchQuery) ?>&status=<?= urlencode($statusFilter) ?>" style="display:inline-flex; align-items:center; justify-content:center; min-width:32px; height:32px; padding:0 5px; border-radius:6px; background:#fff; border:1px solid #dee2e6; color:#495057; text-decoration:none;"><i class="fas fa-chevron-left"></i></a>
        <?php else: ?>
            <span style="display:inline-flex; align-items:center; justify-content:center; min-width:32px; height:32px; padding:0 5px; border-radius:6px; background:#f8f9fa; border:1px solid #dee2e6; color:#adb5bd; cursor:not-allowed;"><i class="fas fa-chevron-left"></i></span>
        <?php endif; ?>

        <?php for($i = max(1, $page-2); $i <= min($totalPages, $page+2); $i++): ?>
            <a href="?page=<?= $i ?>&search=<?= urlencode($searchQuery) ?>&status=<?= urlencode($statusFilter) ?>" style="display:inline-flex; align-items:center; justify-content:center; min-width:32px; height:32px; padding:0 5px; border-radius:6px; background:<?= ($i === $page) ? '#001C42' : '#fff' ?>; border:1px solid <?= ($i === $page) ? '#001C42' : '#dee2e6' ?>; color:<?= ($i === $page) ? '#fff' : '#495057' ?>; text-decoration:none;">
                <?= $i ?>
            </a>
        <?php endfor; ?>

        <?php if($page < $totalPages): ?>
            <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($searchQuery) ?>&status=<?= urlencode($statusFilter) ?>" style="display:inline-flex; align-items:center; justify-content:center; min-width:32px; height:32px; padding:0 5px; border-radius:6px; background:#fff; border:1px solid #dee2e6; color:#495057; text-decoration:none;"><i class="fas fa-chevron-right"></i></a>
        <?php else: ?>
            <span style="display:inline-flex; align-items:center; justify-content:center; min-width:32px; height:32px; padding:0 5px; border-radius:6px; background:#f8f9fa; border:1px solid #dee2e6; color:#adb5bd; cursor:not-allowed;"><i class="fas fa-chevron-right"></i></span>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

</div>

</div>
</div>


<!-- ========================= -->
<!-- PREVIEW MODAL -->
<!-- ========================= -->

<div id="previewModal" class="preview-modal">

<div class="preview-content">

<div class="preview-header">

<h2>

Appointment Preview

</h2>

<span id="closePreview">

&times;

</span>

</div>

<div id="previewBody">

<!-- AJAX CONTENT -->

</div>

<div id="previewModal" class="preview-modal">

<div class="preview-content">

<div class="preview-header">

<h2>Appointment Preview</h2>

<span id="closePreview">&times;</span>

</div>

<div id="previewBody">

</div>

</div>

</div>

</button>
</div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="js/schedule_management.js"></script>
</body>
</html>