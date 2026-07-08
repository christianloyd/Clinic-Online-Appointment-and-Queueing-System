<link rel="stylesheet" href="../doctor/css/create_account.css">
<link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- CREATE DOCTOR ACCOUNT MODAL -->
<div id="doctorAccountModal" class="doctor-modal">
    <div class="doctor-modal-content doctor-account-modal">
        <div class="doctor-banner">
            <h2 id="doctorAccountTitle">
                Create Doctor Account
            </h2>
            <p>
                Configure doctor information and schedule availability
            </p>
        </div>
        <form id="doctorAccountForm"
              method="POST"
              action="../api/save_doctor_account.php"
              enctype="multipart/form-data">
          <!-- TOP ROW -->

<div class="top-fields-row">
    <div class="form-group">
        <label>Profile Photo</label>
        <input
        type="file"
        name="profile_photo"
        accept="image/*">
    </div>
    <div class="form-group">
        <label>Doctor Name</label>
        <input
        type="text"
        id="verified_doctor_name"
        name="doctor_name"
        readonly>
    </div>
    <div class="form-group">
        <label>Specialization</label>
        <input
        type="text"
        name="specialization"
        required>
    </div>
    <div class="form-group">
        <label>Sex</label>
        <select
        name="sex"
        required>
            <option value="">
                Select Sex
            </option>
            <option value="Male">
                Male
            </option>
            <option value="Female">
                Female
            </option>
        </select>
    </div>
</div>

<!-- LOGIN DETAILS -->
<div class="credentials-row">
    <div class="form-group">
        <label>Username</label>
        <input
        type="text"
        name="username"
        required>
    </div>
    <div class="form-group">
        <label>Password</label>
        <input
        type="password"
        name="password"
        required>
    </div>
    <div class="form-group">
        <label>Confirm Password</label>
        <input
        type="password"
        name="confirm_password"
        required>
    </div>
</div>

<!-- BUTTONS -->
<div class="doctor-modal-buttons">
    <button
    type="button"
    class="verify-btn"
    onclick="saveDoctorAccount()">
        Create Account
    </button>
    <button
    type="button"
    class="cancel-btn"
    onclick="closeDoctorAccountModal()">
        Cancel
    </button>
</div>
</form>
</div>
</div>

<script>

function openDoctorAccountModal(name){

    document.getElementById(
        "verified_doctor_name"
    ).value = name;

    document.getElementById(
        "doctorAccountTitle"
    ).innerHTML =
    "Create Account for Dr. " + name;

    document.getElementById(
        "doctorAccountModal"
    ).style.display = "flex";

}

function closeDoctorAccountModal(){

    document.getElementById(
        "doctorAccountModal"
    ).style.display = "none";

}


function addScheduleDate(){

    let date =
    document.getElementById(
        "schedule_date"
    ).value;

    if(date==""){

        Swal.fire({
            icon:'warning',
            title:'Select Date'
        });

        return;

    }

    if(addedDates.includes(date)){

        Swal.fire({
            icon:'warning',
            title:'Date Already Added'
        });

        return;

    }

    selectedDate = date;

    document
    .querySelectorAll(".time-slot")
    .forEach(cb=>{

        cb.disabled = false;

    });

    Swal.fire({

        icon:'success',
        title:'Date Selected',
        text:'Select available hours then click Confirm.'

    });

}

function saveDoctorAccount(){

    Swal.fire({

        title:'Create Doctor Account?',

        text:'Save doctor information and schedules?',

        icon:'question',

        showCancelButton:true,

        confirmButtonText:'Create',

        cancelButtonText:'Cancel'

    })

    .then((result)=>{

        if(result.isConfirmed){

            document
            .getElementById(
                "doctorAccountForm"
            )
            .submit();

        }

    });

}
</script>