<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff'){
    header("Location: ../authentication/login.php");
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);

// 1. Auto-create/seed table if not exists (self-healing)
$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'clinic_settings'");
if (mysqli_num_rows($table_check) == 0) {
    mysqli_query($conn, "
        CREATE TABLE clinic_settings (
            id INT PRIMARY KEY AUTO_INCREMENT,
            clinic_name VARCHAR(255) NOT NULL,
            contact VARCHAR(50) NOT NULL,
            address TEXT NOT NULL,
            open_time TIME NOT NULL,
            close_time TIME NOT NULL,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
    mysqli_query($conn, "
        INSERT INTO clinic_settings (id, clinic_name, contact, address, open_time, close_time)
        VALUES (1, 'St. Luke\'s Medical Clinic', '+63 912 345 6789', '123 Health Ave, Cebu City, Philippines', '08:00:00', '18:00:00')
    ");
}

$success_msg = "";
$error_msg = "";

// 2. Handle POST save settings
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clinic_name = mysqli_real_escape_string($conn, $_POST['clinic_name']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $open_time = mysqli_real_escape_string($conn, $_POST['open_time']);
    $close_time = mysqli_real_escape_string($conn, $_POST['close_time']);

    $update = mysqli_query($conn, "
        UPDATE clinic_settings
        SET clinic_name='$clinic_name',
            contact='$contact',
            address='$address',
            open_time='$open_time',
            close_time='$close_time'
        WHERE id=1
    ");

    if ($update) {
        $success_msg = "Settings updated successfully.";
    } else {
        $error_msg = "Failed to update settings: " . mysqli_error($conn);
    }
}

// 3. Load settings from database
$getSettings = mysqli_query($conn, "SELECT * FROM clinic_settings WHERE id=1 LIMIT 1");
$settings = mysqli_fetch_assoc($getSettings);
if (!$settings) {
    // Fail-safe defaults
    $settings = [
        'clinic_name' => "St. Luke's Medical Clinic",
        'contact' => "+63 912 345 6789",
        'address' => "123 Health Ave, Cebu City, Philippines",
        'open_time' => "08:00",
        'close_time' => "18:00"
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>General Settings</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/settings.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include("includes/sidebar.php"); ?>

<div class="settings-container">

    <div class="page-header">
        <h2>
            <i class="fa-solid fa-gear"></i>
            General Settings
        </h2>
        <p>Manage basic clinic information and system preferences</p>
    </div>

    <?php if (!empty($success_msg)): ?>
        <div class="alert alert-success" style="background: #e6f4ea; color: #137333; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; border: 1px solid #ceead6; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-circle-check"></i> <?php echo $success_msg; ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($error_msg)): ?>
        <div class="alert alert-danger" style="background: #fce8e6; color: #c5221f; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; border: 1px solid #fad2cf; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-circle-xmark"></i> <?php echo $error_msg; ?>
        </div>
    <?php endif; ?>

    <div class="settings-card">
        
        <form action="" method="POST" class="settings-form">
            
            <h3 class="section-title">Clinic Information</h3>
            
            <div class="form-group row">
                <div class="col">
                    <label>Clinic Name</label>
                    <input type="text" name="clinic_name" value="<?php echo htmlspecialchars($settings['clinic_name']); ?>" required>
                </div>
                <div class="col">
                    <label>Contact Number</label>
                    <input type="text" name="contact" value="<?php echo htmlspecialchars($settings['contact']); ?>" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Clinic Address</label>
                <input type="text" name="address" value="<?php echo htmlspecialchars($settings['address']); ?>" required>
            </div>

            <h3 class="section-title">Operational Hours</h3>
            
            <div class="form-group row">
                <div class="col">
                    <label>Opening Time</label>
                    <input type="time" name="open_time" value="<?php echo htmlspecialchars(date('H:i', strtotime($settings['open_time']))); ?>" required>
                </div>
                <div class="col">
                    <label>Closing Time</label>
                    <input type="time" name="close_time" value="<?php echo htmlspecialchars(date('H:i', strtotime($settings['close_time']))); ?>" required>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-save">
                    <i class="fa-regular fa-floppy-disk"></i> Save Settings
                </button>
            </div>
            
        </form>

    </div>

</div>

</body>
</html>
