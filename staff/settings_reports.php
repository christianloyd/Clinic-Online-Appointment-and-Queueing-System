<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff'){
    header("Location: ../authentication/login.php");
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>System Reports</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/settings.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include("includes/sidebar.php"); ?>

<div class="settings-container">

    <div class="page-header" style="display:flex; justify-content:space-between; align-items:center;">
        <div>
            <h2>
                <i class="fa-solid fa-list-check"></i>
                System Reports & Audit Log
            </h2>
            <p>View system activity logs and administrative records</p>
        </div>
        <button class="btn-save" style="margin-top:0;" onclick="alert('Exporting system logs...');">
            <i class="fa-solid fa-download"></i> Export Logs
        </button>
    </div>

    <div class="settings-card" style="max-width: 100%;">
        
        <div class="empty-state">
            <i class="fa-solid fa-folder-open"></i>
            <h3>No Audit Logs Found</h3>
            <p>System activity tracking is currently clear. Any administrative actions such as staff logins, setting changes, or manual database backups will be formally logged here.</p>
        </div>

    </div>

</div>

</body>
</html>
