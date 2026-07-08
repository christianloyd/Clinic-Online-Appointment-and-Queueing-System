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

if(!isset($_SESSION['role']) ||
$_SESSION['role'] != 'staff'){

    header("Location: ../authentication/login.php");
    exit();

}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Doctor Registration Keys</title>

<link rel="stylesheet" href="css/sidebar.css">
<link rel="stylesheet" href="css/staff.css">
<link rel="stylesheet" href="css/registration_keys.css">
<link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body>

<div class="container">
<?php include("includes/sidebar.php"); ?>

<div class="main-content">

    <!-- TOP BAR -->
    <div class="page-header">

        <button class="add-btn" onclick="openModal()">
            <i class="fa-solid fa-plus"></i>
            Add Doctor
        </button>

        <input type="text" id="searchDoctor" placeholder="Search Doctor">

    </div>

    <!-- TABLE -->
    <div class="table-box">

        <h2>Doctor Registration Keys</h2>

        <table>

            <thead>
                <tr>
                    <th>Profile</th>
                    <th>Doctor Name</th>
                    <th>Status</th>
                    <th>View</th>
                </tr>
            </thead>

            <tbody>

            <?php

            $query = mysqli_query($conn,
            "SELECT * FROM doctor_keys ORDER BY key_id DESC");

            while($row = mysqli_fetch_assoc($query)){

            ?>

                <tr>

                    <td>
                        <i class="fa-solid fa-user-doctor"></i>
                    </td>

                    <td>
                        <?php echo $row['doctor_name']; ?>
                    </td>

                    <td>
                        <?php echo $row['status']; ?>
                    </td>

                    <td>

                        <button class="view-btn"
                        onclick="viewDoctor(
                        '<?php echo $row['doctor_name']; ?>',
                        '<?php echo $row['doctor_key']; ?>',
                        '<?php echo $row['status']; ?>'
                        )">
                        View
                        </button>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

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