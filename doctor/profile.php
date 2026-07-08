<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor'){
    header("Location: ../authentication/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get current doctor and user credentials
$getDoctor = mysqli_query(
    $conn,
    "SELECT d.*, u.username 
     FROM doctors d 
     INNER JOIN users u ON d.user_id = u.id 
     WHERE d.user_id = '$user_id' 
     LIMIT 1"
);

$doctor = mysqli_fetch_assoc($getDoctor);
$doctor_id = $doctor['doctor_id'];
$doctor_name = $doctor['doctor_name'];
$profile_photo = $doctor['profile_photo'];
$specialization = $doctor['specialization'];
$sex = $doctor['sex'];
$username = $doctor['username'];

$success_msg = "";
$error_msg = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $new_specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    $new_sex = mysqli_real_escape_string($conn, $_POST['sex']);
    $new_username = mysqli_real_escape_string($conn, $_POST['username']);
    $new_password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate username (cannot be empty and must be unique if changed)
    if(empty($new_username)){
        $error_msg = "Username cannot be empty.";
    } else {
        $username_check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$new_username' AND id != '$user_id'");
        if(mysqli_num_rows($username_check) > 0){
            $error_msg = "Username is already taken.";
        }
    }

    // Validate password if entered
    if(empty($error_msg) && !empty($new_password)){
        if($new_password !== $confirm_password){
            $error_msg = "Passwords do not match.";
        }
    }

    if(empty($error_msg)){
        // Handle file upload
        $photo_updated = false;
        $db_photo = $profile_photo;

        if(isset($_FILES['profile_photo']) && $_FILES['profile_photo']['name'] != ""){
            $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
            $file_type = $_FILES['profile_photo']['type'];

            if(in_array($file_type, $allowed_types)){
                if(!is_dir("../uploads/doctors")){
                    mkdir("../uploads/doctors", 0777, true);
                }

                // Delete old photo if it exists
                if(!empty($profile_photo) && file_exists("../uploads/doctors/".$profile_photo)){
                    unlink("../uploads/doctors/".$profile_photo);
                }

                $db_photo = time() . "_" . basename($_FILES['profile_photo']['name']);
                move_uploaded_file($_FILES['profile_photo']['tmp_name'], "../uploads/doctors/".$db_photo);
                $photo_updated = true;
            } else {
                $error_msg = "Invalid file type. Only JPG, PNG, GIF are allowed.";
            }
        }

        if(empty($error_msg)){
            // Update users table username
            mysqli_query($conn, "UPDATE users SET username = '$new_username' WHERE id = '$user_id'");

            // Update users table password if provided
            if(!empty($new_password)){
                mysqli_query($conn, "UPDATE users SET password = '$new_password' WHERE id = '$user_id'");
            }

            // Update doctors table details
            $update_doctor_query = "
                UPDATE doctors 
                SET specialization = '$new_specialization', 
                    sex = '$new_sex', 
                    profile_photo = '$db_photo' 
                WHERE user_id = '$user_id'
            ";
            mysqli_query($conn, $update_doctor_query);

            $success_msg = "Profile updated successfully!";

            // Refresh local variable state
            $specialization = $new_specialization;
            $sex = $new_sex;
            $username = $new_username;
            $profile_photo = $db_photo;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Profile Settings</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .profile-container {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            max-width: 800px;
            margin: 0 auto;
        }
        .profile-header {
            display: flex;
            align-items: center;
            gap: 25px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e9ecef;
        }
        .profile-header-photo {
            position: relative;
        }
        .profile-header-photo img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #001C42;
        }
        .profile-header-photo .default-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: #001C42;
            border: 3px solid #001C42;
        }
        .profile-header-details h2 {
            margin: 0;
            color: #222;
        }
        .profile-header-details p {
            margin: 5px 0 0;
            color: #6c757d;
        }
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
        }
        .form-group.full-width {
            grid-column: span 2;
        }
        .form-group label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #222;
        }
        .form-group input, .form-group select {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }
        .form-group input:focus, .form-group select:focus {
            border-color: #001C42;
        }
        .form-group input[readonly] {
            background-color: #f8f9fa;
            color: #6c757d;
        }
        .profile-actions {
            margin-top: 30px;
            display: flex;
            justify-content: flex-end;
        }
        .btn-save {
            background-color: #001C42;
            color: #fff;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .btn-save:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

<div class="main-container">
    <?php include("includes/sidebar.php"); ?>

    <div class="content">
        <div class="top-header">
            <div>
                <h1>Profile Settings</h1>
                <p>Manage your account settings and credentials</p>
            </div>
            <div class="doctor-info">
                <i class="fas fa-user-md"></i>
                <?php echo htmlspecialchars($doctor_name); ?>
            </div>
        </div>

        <div class="profile-container">
            <div class="profile-header">
                <div class="profile-header-photo">
                    <?php if(!empty($profile_photo) && file_exists("../uploads/doctors/".$profile_photo)){ ?>
                        <img src="../uploads/doctors/<?php echo $profile_photo; ?>" alt="Profile Photo">
                    <?php } else { ?>
                        <div class="default-avatar">
                            <i class="fas fa-user-md"></i>
                        </div>
                    <?php } ?>
                </div>
                <div class="profile-header-details">
                    <h2><?php echo htmlspecialchars($doctor_name); ?></h2>
                    <p><?php echo htmlspecialchars($specialization); ?> &bull; <?php echo htmlspecialchars($sex); ?></p>
                </div>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Doctor Name (Read-Only)</label>
                        <input type="text" value="<?php echo htmlspecialchars($doctor_name); ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label>Change Profile Photo</label>
                        <input type="file" name="profile_photo" accept="image/*">
                    </div>

                    <div class="form-group">
                        <label>Specialization</label>
                        <input type="text" name="specialization" value="<?php echo htmlspecialchars($specialization); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Sex</label>
                        <select name="sex" required>
                            <option value="Male" <?php echo $sex == 'Male' ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo $sex == 'Female' ? 'selected' : ''; ?>>Female</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
                    </div>

                    <div class="form-group">
                        <!-- Spacer to balance grid -->
                    </div>

                    <div class="form-group">
                        <label>New Password (Leave blank to keep current)</label>
                        <input type="password" name="password" placeholder="Enter new password">
                    </div>

                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <input type="password" name="confirm_password" placeholder="Confirm new password">
                    </div>
                </div>

                <div class="profile-actions">
                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if(!empty($success_msg)){ ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '<?php echo $success_msg; ?>',
            confirmButtonColor: '#001C42'
        });
    </script>
<?php } ?>

<?php if(!empty($error_msg)){ ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '<?php echo $error_msg; ?>',
            confirmButtonColor: '#001C42'
        });
    </script>
<?php } ?>

</body>
</html>
