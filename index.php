<?php
session_start();
include("config/database.php");

if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn,
        "SELECT * FROM users
         WHERE username='$username'
         AND password='$password'
         LIMIT 1"
    );

    if(mysqli_num_rows($query) > 0){
        $row = mysqli_fetch_assoc($query);

        $_SESSION['user_id'] = $row['id'];
        $_SESSION['role'] = $row['role'];

        if($row['role'] == "staff"){
            header("Location: staff/dashboard.php");
            exit();
        }
        if($row['role'] == "doctor"){
            header("Location: doctor/dashboard.php");
            exit();
        }
        if($row['role'] == "patient"){
            header("Location: patient/dashboard.php");
            exit();
        }
    } else {
        $error = "Invalid Login Credentials";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic System - Welcome</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="main-container">
    <div class="left-section">
        <h1>
            ONLINE APPOINTMENT &<br>
            QUEUING MANAGEMENT<br>
            SYSTEM FOR CLINIC
        </h1>
        <p>
            Manage appointments, monitor queues,
            streamline clinic operations and improve
            patient experience through a modern
            web-based system.
        </p>
    </div>

    <div class="right-section">
        <div class="login-container">
            <h2>LOGIN</h2>

            <?php
            if(isset($error)){
                echo "<div class='error'>$error</div>";
            }
            ?>

            <form method="POST">
                <label>Username</label>
                <input type="text" name="username" required placeholder="Enter your username">

                <label>Password</label>
                <input type="password" name="password" required placeholder="Enter your password">

                <div class="btn-area">
                    <button type="submit" name="login">
                        LOGIN
                    </button>
                </div>
            </form>

            <div class="register-links">
                <a href="authentication/register_patient.php">
                    Create Patient Account
                </a>
                <span>/</span>
                <a href="authentication/register_doctor.php">
                    Create Doctor Account
                </a>
            </div>
        </div>
    </div>
</div>


</body>
</html>