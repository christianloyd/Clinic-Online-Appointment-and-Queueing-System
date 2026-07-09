<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff'){
    header("Location: ../authentication/login.php");
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);

// Simulate fetching user details
$username = $_SESSION['username'] ?? "StaffAdmin";
$email = "admin@clinic.com"; // Example placeholder
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Settings</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/settings.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include("includes/sidebar.php"); ?>

<div class="user-settings-container">

    <div class="page-header">
        <h2>
            <i class="fa-solid fa-user-gear"></i>
            User Settings
        </h2>
        <p>Manage your account settings and password preferences</p>
    </div>

    <div class="settings-card">
        
        <form action="#" method="POST" class="settings-form">
            
            <h3 class="section-title">Profile Information</h3>

            <div class="profile-photo-wrapper">
                <div class="profile-avatar">
                    <?= strtoupper(substr($username, 0, 1)) ?>
                </div>
                <div class="profile-actions">
                    <button type="button" class="btn-upload">Change Avatar</button>
                    <button type="button" class="btn-upload" style="background:#fff; color:#dc3545; border-color:#dc3545;">Remove</button>
                </div>
            </div>
            
            <div class="form-group row">
                <div class="col">
                    <label>Username</label>
                    <input type="text" name="username" value="<?= htmlspecialchars($username) ?>" required>
                </div>
                <div class="col">
                    <label>Email Address</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
                </div>
            </div>

            <h3 class="section-title">Change Password</h3>
            
            <div class="form-group">
                <label>Current Password</label>
                <input type="password" name="current_password" placeholder="Enter current password">
            </div>

            <div class="form-group row">
                <div class="col">
                    <label>New Password</label>
                    <input type="password" name="new_password" placeholder="Enter new password">
                </div>
                <div class="col">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" placeholder="Confirm new password">
                </div>
            </div>

            <div class="form-actions">
                <button type="button" class="btn-save" onclick="alert('Settings saved successfully (Placeholder)');">
                    <i class="fa-regular fa-floppy-disk"></i> Update Profile
                </button>
            </div>
            
        </form>

    </div>

</div>

</body>
</html>
