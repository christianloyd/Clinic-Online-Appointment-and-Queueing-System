<!-- CREATE DOCTOR ACCOUNT MODAL -->

<div id="doctorAccountModal" class="doctor-modal">

    <div class="doctor-modal-content doctor-account-modal">

        <h3>Create Doctor Account</h3>

        <form id="doctorAccountForm"
              method="POST"
              action="../api/save_doctor_account.php"
              enctype="multipart/form-data">

            <!-- PROFILE -->

            <label>Profile Photo (Optional)</label>

            <input
            type="file"
            name="profile_photo"
            accept="image/*">

            <!-- DOCTOR NAME -->

            <label>Doctor Name</label>

            <input
            type="text"
            name="doctor_name"
            id="verified_doctor_name"
            readonly>

            <!-- SPECIALIZATION -->

            <label>Specialization</label>

            <input
            type="text"
            name="specialization"
            placeholder="Enter Specialization"
            required>

            <!-- SEX -->

            <label>Sex</label>

            <select name="sex" required>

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

            <!-- SCHEDULE -->

            <label>Availability Date</label>

            <input
            type="date"
            id="schedule_date"
            name="schedule_date"
            required>

            <label>Time Slot</label>

            <select
            name="time_slot"
            required>

                <option value="">
                    Select Time Slot
                </option>

                <option>
                    8:00 AM - 9:00 AM
                </option>

                <option>
                    9:00 AM - 10:00 AM
                </option>

                <option>
                    10:00 AM - 11:00 AM
                </option>

                <option>
                    11:00 AM - 12:00 PM
                </option>

                <option>
                    1:00 PM - 2:00 PM
                </option>

                <option>
                    2:00 PM - 3:00 PM
                </option>

                <option>
                    3:00 PM - 4:00 PM
                </option>

            </select>

            <!-- MAX SLOT -->

            <label>Maximum Patients Per Hour</label>

            <select
            name="max_slots"
            required>

                <?php
                for($i=1;$i<=10;$i++){
                    echo "<option value='$i'>$i Patients</option>";
                }
                ?>

            </select>

            <!-- USERNAME -->

            <label>Username</label>

            <input
            type="text"
            name="username"
            required>

            <!-- PASSWORD -->

            <label>Password</label>

            <input
            type="password"
            name="password"
            required>

            <!-- CONFIRM PASSWORD -->

            <label>Confirm Password</label>

            <input
            type="password"
            name="confirm_password"
            required>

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

/* OPEN MODAL */

function openDoctorAccountModal(name){

    document
    .getElementById("verified_doctor_name")
    .value = name;

    document
    .getElementById("doctorAccountModal")
    .style.display = "flex";

}

/* CLOSE MODAL */

function closeDoctorAccountModal(){

    document
    .getElementById("doctorAccountModal")
    .style.display = "none";

}

/* DISABLE WEEKENDS */

document.addEventListener("DOMContentLoaded",()=>{

    let today = new Date();

    let yyyy = today.getFullYear();
    let mm = String(today.getMonth()+1).padStart(2,'0');
    let dd = String(today.getDate()).padStart(2,'0');

    document
    .getElementById("schedule_date")
    .min =
    `${yyyy}-${mm}-${dd}`;

});

/* SAVE ACCOUNT */

function saveDoctorAccount(){

    Swal.fire({

        title:'Create Doctor Account?',

        text:'Do you want to save this account?',

        icon:'question',

        showCancelButton:true,

        confirmButtonText:'Yes Create',

        cancelButtonText:'Cancel'

    })

    .then((result)=>{

        if(result.isConfirmed){

            document
            .getElementById("doctorAccountForm")
            .submit();

        }

    });

}

</script>

<style>

.doctor-account-modal{

    width:650px;
    max-height:90vh;
    overflow-y:auto;

}

.doctor-account-modal label{

    display:block;

    margin-top:12px;

    margin-bottom:5px;

    font-weight:600;

    color:#163832;

}

.doctor-account-modal input,
.doctor-account-modal select{

    width:100%;

    padding:12px;

    border:1px solid #ccc;

    border-radius:8px;

    outline:none;

}

.doctor-account-modal input:focus,
.doctor-account-modal select:focus{

    border:1px solid #8EB69B;

}

</style>