<?php
session_start();
include("../config/database.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../authentication/login.php");
    exit();
}

// Pagination setup
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Search filtering
$searchQuery = "";
$searchCondition = "";
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $searchQuery = mysqli_real_escape_string($conn, trim($_GET['search']));
    $searchCondition = "AND p.full_name LIKE '%$searchQuery%'";
}

// Get total rows for pagination
$countSql = "
    SELECT COUNT(DISTINCT p.id) as totalRows
    FROM patients p
    INNER JOIN appointments a ON p.id = a.patient_id
    WHERE a.status IN ('Approved', 'Completed', 'Cancelled')
    $searchCondition
";
$countResult = $conn->query($countSql);
$totalRows = ($countResult && $row = $countResult->fetch_assoc()) ? $row['totalRows'] : 0;
$totalPages = ceil($totalRows / $limit);

// Get paginated data
$sql = "
    SELECT DISTINCT
        p.id, p.full_name, p.age, p.sex, a.status
    FROM patients p
    INNER JOIN appointments a ON p.id = a.patient_id
    WHERE a.status IN ('Approved', 'Completed', 'Cancelled')
    $searchCondition
    ORDER BY p.id DESC
    LIMIT $limit OFFSET $offset
";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Management - Clinic System</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/patient_management.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="container">
    <?php include("includes/sidebar.php"); ?>

    <div class="main-content">
        
        <!-- Header Section -->
        <div class="page-header">
            <div class="header-titles">
                <h1>Patient Management</h1>
                <p>Manage registered patients and view their histories.</p>
            </div>
            <button class="btn-add" id="openAddPatient">
                <i class="fas fa-plus"></i> Add New Patient
            </button>
        </div>

        <!-- Controls Section (Search) -->
        <div class="controls-section">
            <form action="" method="GET" class="search-form">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" placeholder="Search by patient name..." value="<?= htmlspecialchars($searchQuery) ?>">
                </div>
                <button type="submit" class="btn-search">Search</button>
                <?php if(!empty($searchQuery)): ?>
                <a href="patient_management.php" class="btn-clear">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Table Section -->
        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Patient Name</th>
                            <th>Age</th>
                            <th>Sex</th>
                            <th>Latest Status</th>
                            <th class="col-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($result && $result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div class="patient-name">
                                        <div class="avatar-initial"><?= strtoupper(substr($row['full_name'], 0, 1)) ?></div>
                                        <span><?= htmlspecialchars($row['full_name']) ?></span>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($row['age']) ?> yrs</td>
                                <td><?= htmlspecialchars($row['sex']) ?></td>
                                <td>
                                    <span class="status-badge status-<?= strtolower($row['status']) ?>">
                                        <?= htmlspecialchars($row['status']) ?>
                                    </span>
                                </td>
                                <td class="col-center">
                                    <button class="btn-view view-btn" data-id="<?= $row['id'] ?>" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="empty-state">
                                    <div class="empty-img">
                                        <i class="fas fa-user-slash"></i>
                                    </div>
                                    <p>No patients found.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination Bar -->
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

<!-- Add Patient Modal -->
<div id="addPatientModal" class="custom-modal">
    <div class="custom-modal-content" id="addPatientContent">
        <!-- AJAX loaded -->
    </div>
</div>

<!-- Patient Info Modal -->
<div id="patientModal" class="custom-modal">
    <div class="custom-modal-content">
        <div class="custom-modal-header">
            <h2>Patient Information</h2>
            <span id="closeModal">&times;</span>
        </div>
        <div class="modal-body">
            <div class="modal-grid">
                <div class="modal-section info-card">
                    <div class="info-icon"><i class="fas fa-user"></i></div>
                    <h3>Personal Info</h3>
                    <p><span>Name:</span> <span id="m_name"></span></p>
                    <p><span>Birthdate:</span> <span id="m_birthdate"></span></p>
                    <p><span>Age:</span> <span id="m_age"></span></p>
                    <p><span>Sex:</span> <span id="m_sex"></span></p>
                </div>

                <div class="modal-section info-card">
                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <h3>Contact & Address</h3>
                    <p><span>Email:</span> <span id="m_gmail"></span></p>
                    <p><span>Province:</span> <span id="m_province"></span></p>
                    <p><span>City/Mun:</span> <span id="m_city"></span></p>
                    <p><span>Barangay:</span> <span id="m_barangay"></span></p>
                    <p><span>Street:</span> <span id="m_street"></span></p>
                </div>
            </div>

            <div class="modal-section info-card full-width">
                <div class="info-icon"><i class="fas fa-calendar-check"></i></div>
                <h3>Latest Appointment details</h3>
                <div class="sched-grid">
                    <p><span>Doctor:</span> <span id="m_doctor"></span></p>
                    <p><span>Specialization:</span> <span id="m_specialization"></span></p>
                    <p><span>Date:</span> <span id="m_date"></span></p>
                    <p><span>Time:</span> <span id="m_time"></span></p>
                    <p><span>Status:</span> <span id="m_status"></span></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="js/patient_management.js"></script>
</body>
</html>