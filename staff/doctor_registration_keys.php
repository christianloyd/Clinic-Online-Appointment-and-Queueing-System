<?php
session_start();

if(isset($_SESSION['success'])){
    echo "<script>
        window.onload = function(){
            Swal.fire({
                icon: 'success',
                title: '" . $_SESSION['success'] . "',
                showConfirmButton: false,
                timer: 2000
            });
        }
    </script>";
    unset($_SESSION['success']);
}

include("../config/database.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'staff'){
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
    $searchCondition = "WHERE doctor_name LIKE '%$searchQuery%' OR doctor_key LIKE '%$searchQuery%'";
}

// Get total rows for pagination
$countSql = "SELECT COUNT(*) as totalRows FROM doctor_keys $searchCondition";
$countResult = $conn->query($countSql);
$totalRows = ($countResult && $row = $countResult->fetch_assoc()) ? $row['totalRows'] : 0;
$totalPages = ceil($totalRows / $limit);

// Get paginated data
$sql = "SELECT * FROM doctor_keys $searchCondition ORDER BY key_id DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Registration Keys - Clinic System</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/registration_keys.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="container">
    <?php include("includes/sidebar.php"); ?>

    <div class="main-content">
        
        <div class="page-header">
            <div class="header-titles">
                <h1>Registration Keys</h1>
                <p>Generate and manage access keys for new clinic doctors.</p>
            </div>
            <button class="btn-add" onclick="openModal()">
                <i class="fas fa-plus"></i> Add Doctor Key
            </button>
        </div>

        <div class="controls-section">
            <form action="" method="GET" class="search-form">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" placeholder="Search by name or key..." value="<?= htmlspecialchars($searchQuery) ?>">
                </div>
                <button type="submit" class="btn-search">Search</button>
                <?php if(!empty($searchQuery)): ?>
                <a href="doctor_registration_keys.php" class="btn-clear">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th class="col-center">Profile</th>
                            <th>Doctor Name</th>
                            <th>Status / Key</th>
                            <th class="col-center">View</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($result && $result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="col-center">
                                    <div class="avatar-initial">
                                        <i class="fa-solid fa-user-doctor"></i>
                                    </div>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($row['doctor_name']); ?></strong>
                                </td>
                                <td>
                                    <span class="status-badge status-<?= strtolower(str_replace(' ', '-', $row['status'])) ?>">
                                        <?= htmlspecialchars($row['status']); ?>
                                    </span>
                                </td>
                                <td class="col-center">
                                    <button class="btn-view view-btn" title="View Key details"
                                        onclick="viewDoctor(
                                        '<?= htmlspecialchars(addslashes($row['doctor_name'])); ?>',
                                        '<?= htmlspecialchars(addslashes($row['doctor_key'])); ?>',
                                        '<?= htmlspecialchars(addslashes($row['status'])); ?>'
                                        )">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="empty-state">
                                    <div class="empty-img">
                                        <i class="fas fa-key"></i>
                                    </div>
                                    <p>No registration keys found.</p>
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

<!-- ================= MODAL ================= -->
<div id="doctorModal" class="modal">

    <div class="modal-content">

        <h2 class="modal-title">Add Doctor</h2>

        <form method="POST" action="save_doctor_key.php" id="doctorForm">

            <!-- DOCTOR NAME (AUTO PREFIX Dr.) -->
            <label class="label-bold">Doctor Name:</label>

            <div class="doctor-name-group">

                <input type="text" value="Dr." readonly class="prefix-box">

                <input type="text" name="doctor_name" id="doctor_name" placeholder="Kim Tae" required>

            </div>

            <!-- REGISTRATION KEY -->
            <label class="label-bold">Registration Key:</label>

            <input type="text" name="doctor_key" id="doctor_key" readonly required>

            <!-- GENERATE BUTTON CENTER -->
            <div class="generate-area">

                <button type="button" class="generate-btn" onclick="generateKey()">
                    Generate
                </button>

            </div>

            <!-- ACTION BUTTONS BOTTOM -->
            <div class="modal-actions">

                <button type="button" class="save-btn" onclick="confirmSave()">Save</button>

                <button type="button" class="cancel-btn" onclick="closeModal()">
                    Cancel
                </button>

            </div>

        </form>

    </div>

</div>

<script>

/* OPEN MODAL */
function openModal(){
    document.getElementById('doctorModal').style.display='flex';
}

/* CLOSE MODAL */
function closeModal(){
    document.getElementById('doctorModal').style.display='none';
}

/* GENERATE KEY */
function generateKey(){

    let letters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    let randomLetters = "";

    for(let i=0;i<5;i++){
        randomLetters += letters.charAt(
            Math.floor(Math.random()*letters.length)
        );
    }

    let numbers = Math.floor(10000 + Math.random()*90000);

    document.getElementById('doctor_key').value =
    numbers + randomLetters;
}

/* VIEW */
function viewDoctor(name, key, status){

    Swal.fire({
        title: name,
        html:
        '<b>Registration Key:</b> ' + key +
        '<br><br><b>Status:</b> ' + status,
        icon: 'info'
    });

}

/* VALIDATION */
function confirmSave(){

    let name = document.getElementById('doctor_name').value;
    let key = document.getElementById('doctor_key').value;

    if(name === "" || key === ""){

        Swal.fire({
            icon: 'warning',
            title: 'Incomplete Data',
            text: 'Please fill all fields and generate key first.'
        });

        return;
    }

    Swal.fire({
        title: 'Save Doctor?',
        text: `Are you sure you want to save Dr. ${name}?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, save it',
        cancelButtonText: 'Cancel'
    }).then((result) => {

        if(result.isConfirmed){

            // IMPORTANT: submit ONLY
            document.getElementById('doctorForm').submit();

        }

    });

}
</script>

</body>

</html>