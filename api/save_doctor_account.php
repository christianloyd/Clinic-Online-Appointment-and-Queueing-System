<?php

session_start();
include("../config/database.php");

/* PASSWORD CHECK */

if($_POST['password'] != $_POST['confirm_password']){

?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

Swal.fire({

    icon:'error',
    title:'Password Mismatch',
    text:'Password and Confirm Password do not match.'

}).then(()=>{

    history.back();

});

</script>
<?php
exit();
}

/* USERNAME CHECK */

$username =
mysqli_real_escape_string(
$conn,
$_POST['username']
);

$checkUser =
mysqli_query(

$conn,

"SELECT *
FROM users
WHERE username='$username'"

);

if(mysqli_num_rows($checkUser)>0){

?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

Swal.fire({

    icon:'error',
    title:'Username Exists',
    text:'Username already taken.'

}).then(()=>{

    history.back();

});

</script>
<?php
exit();
}

/* PHOTO */

$photo = NULL;

if(
isset($_FILES['profile_photo']) &&
$_FILES['profile_photo']['name'] != ""
){

    if(!is_dir("../uploads/doctors")){

        mkdir(
            "../uploads/doctors",
            0777,
            true
        );

    }

    $photo =
    time()."_".
    basename(
        $_FILES['profile_photo']['name']
    );

    move_uploaded_file(

        $_FILES['profile_photo']['tmp_name'],

        "../uploads/doctors/".$photo

    );

}

/* SAVE USER */

$password =
$_POST['password'];

mysqli_query(
$conn,
"INSERT INTO users(
username,
password,
role
)

VALUES(

'$username',
'$password',
'doctor'

)"

);

$user_id = mysqli_insert_id($conn);

/* DOCTOR DETAILS */

$doctor_name =
mysqli_real_escape_string(
$conn,
$_POST['doctor_name']
);

$specialization =
mysqli_real_escape_string(
$conn,
$_POST['specialization']
);

$sex =
mysqli_real_escape_string(
$conn,
$_POST['sex']
);

/* DOCTOR KEY */

$doctor_key = "";

$keyQuery =
mysqli_query(

$conn,

"SELECT doctor_key
FROM doctor_keys
WHERE doctor_name='$doctor_name'
LIMIT 1"

);

if(mysqli_num_rows($keyQuery)>0){

    $keyData =
    mysqli_fetch_assoc($keyQuery);

    $doctor_key =
    $keyData['doctor_key'];

}

/* SAVE DOCTOR */
mysqli_query(

$conn,

"INSERT INTO doctors(

user_id,
profile_photo,
doctor_name,
specialization,
sex,
doctor_key

)

VALUES(

'$user_id',
'$photo',
'$doctor_name',
'$specialization',
'$sex',
'$doctor_key'

)"

);

$doctor_id = mysqli_insert_id($conn);

/* SAVE SCHEDULES */

if(

isset($_POST['schedule_date']) &&
isset($_POST['schedule_time'])

){

    foreach(

    $_POST['schedule_date']

    as $index => $date

    ){

        $time =
        $_POST['schedule_time'][$index];

        $slot =
        $_POST['slot_limit'][$index];

        mysqli_query(

        $conn,

        "INSERT INTO doctor_schedules(

        doctor_id,
        schedule_date,
        schedule_time,
        slot_limit

        )

        VALUES(

        '$doctor_id',
        '$date',
        '$time',
        '$slot'

        )"

        );

    }

}

?>

<!DOCTYPE html>
<html>
<head>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body>

<script>

Swal.fire({

    icon:'success',

    title:'Doctor Account Created',

    text:'Doctor account successfully saved.'

})

.then(()=>{

    window.location.href =
    '../authentication/login.php';

});

</script>

</body>
</html>