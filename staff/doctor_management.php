<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../authentication/login.php");
    exit();
}

$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

$searchQuery = "";
$searchCondition = "";
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $searchQuery = mysqli_real_escape_string($conn, trim($_GET['search']));
    $searchCondition = "WHERE doctor_name LIKE '%$searchQuery%'";
}

$countSql = "SELECT COUNT(*) as totalRows FROM doctors $searchCondition";
$countResult = $conn->query($countSql);
$totalRows = ($countResult && $row = $countResult->fetch_assoc()) ? $row['totalRows'] : 0;
$totalPages = ceil($totalRows / $limit);

$sql = "SELECT * FROM doctors $searchCondition ORDER BY doctor_id DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Management - Clinic System</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/doctor_management.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
<div class="container">
    <?php include("includes/sidebar.php"); ?>
    
    <div class="main-content">
        
        <div class="page-header">
            <div class="header-titles">
                <h1>Doctor Management</h1>
                <p>Manage clinic doctors and view their schedules.</p>
            </div>
            <!-- Empty placeholder if no add button needed here -->
            <div></div> 
        </div>

        <div class="controls-section">
            <form action="" method="GET" class="search-form">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" placeholder="Search doctor by name..." value="<?= htmlspecialchars($searchQuery) ?>">
                </div>
                <button type="submit" class="btn-search">Search</button>
                <?php if(!empty($searchQuery)): ?>
                <a href="doctor_management.php" class="btn-clear">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th class="col-center">Profile Photo</th>
                            <th>Full name</th>
                            <th>Specialization</th>
                            <th>Sex</th>
                            <th class="col-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($result && $result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="col-center">
                                    <?php if(!empty($row['profile_photo'])): ?>
                                        <img src="../uploads/doctors/<?= $row['profile_photo']; ?>" class="doctor-photo">
                                    <?php else: ?>
                                        <div class="avatar-initial">
                                            <i class="fa-solid fa-user-doctor"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($row['doctor_name']); ?></td>
                                <td>
                                    <span class="spec-badge">
                                        <?= htmlspecialchars($row['specialization']); ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($row['sex'] ? $row['sex'] : 'N/A'); ?></td>
                                <td class="col-center">
                                    <button class="btn-view view-btn" data-id="<?= $row['doctor_id']; ?>" title="View Schedule">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="empty-state">
                                    <div class="empty-img">
                                        <i class="fas fa-user-md"></i>
                                    </div>
                                    <p>No doctors found.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($totalPages > 1): ?>
            <div class="pagination-bar">
                <div class="pagination-info">
                    Showing <?= $offset + 1 ?> to <?= min($offset + $limit, $totalRows) ?> of <?= $totalRows ?> entries
                </div>
                <div class="pagination-controls">
                    <?php if($page > 1): ?>
                        <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($searchQuery) ?>" class="page-btn"><i class="fas fa-chevron-left"></i></a>
                    <?php else: ?>
                        <span class="page-btn disabled"><i class="fas fa-chevron-left"></i></span>
                    <?php endif; ?>

                    <?php for($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?page=<?= $i ?>&search=<?= urlencode($searchQuery) ?>" class="page-btn <?= ($i === $page) ? 'active' : '' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php if($page < $totalPages): ?>
                        <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($searchQuery) ?>" class="page-btn"><i class="fas fa-chevron-right"></i></a>
                    <?php else: ?>
                        <span class="page-btn disabled"><i class="fas fa-chevron-right"></i></span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<!-- DOCTOR INFO/SCHEDULE MODAL -->
<div id="doctorModal" class="custom-modal">
    <div class="custom-modal-content">
        <div class="custom-modal-header">
            <h2>Doctor Schedule</h2>
            <span id="closeDoctorModal">&times;</span>
        </div>
        <div class="modal-body">
            <h3 id="doctorName" class="modal-title-main"></h3>
            <p id="doctorSpecialization" class="modal-subtitle"></p>

            <!-- MONTH LIST VIEW -->
            <div id="monthView" class="schedule-view-card">
                <table class="schedule-table">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th class="col-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="monthTableBody">
                    </tbody>
                </table>
            </div>

            <!-- SCHEDULE DETAILS VIEW -->
            <div id="scheduleView" style="display:none;" class="schedule-view-card">
                <button id="backBtn" class="btn-clear">
                    <i class="fas fa-arrow-left"></i> Back to Months
                </button>
                <div id="scheduleContainer" class="schedule-content"></div>
            </div>
        </div>
    </div>
</div>

<script src="js/doctor_management.js"></script>
</body>
</html>