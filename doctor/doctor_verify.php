```html
<!-- DOCTOR VERIFY MODAL -->

<div id="doctorVerifyModal" class="doctor-modal">

    <div class="doctor-modal-content">

        <h3>Doctor Account Verification</h3>

        <input
        type="text"
        id="doctor_key"
        placeholder="Enter Registration Key">

        <div class="doctor-modal-buttons">

            <button
            class="verify-btn"
            onclick="verifyKey()">

                Verify

            </button>

            <button
            class="cancel-btn"
            onclick="closeDoctorModal()">

                Cancel

            </button>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

function openDoctorModal(){

    document.getElementById("doctorVerifyModal").style.display = "flex";

}

function closeDoctorModal(){

    document.getElementById("doctorVerifyModal").style.display = "none";

}

function verifyKey(){

    let key =
    document.getElementById("doctor_key").value.trim();

    if(key === ""){

        Swal.fire({
            icon:'warning',
            title:'Empty Field',
            text:'Please enter registration key.'
        });

        return;
    }

    fetch("../api/verify_doctor_key.php",{

        method:'POST',

        headers:{
            'Content-Type':'application/x-www-form-urlencoded'
        },

        body:'doctor_key=' + encodeURIComponent(key)

    })

    .then(response => response.json())

    .then(data => {

        if(data.status === "success"){

            Swal.fire({

                icon:'success',

                title:'Welcome Dr. ' + data.name,

                text:'Proceed to create account.',

                confirmButtonText:'Continue'

            })

            .then((result) => {

    if(result.isConfirmed){

        closeDoctorModal();

        openDoctorAccountModal(data.name);

    }

});

        }else{

            Swal.fire({

                icon:'error',

                title:'Invalid Key',

                text:'Registration Key not found.'

            });

        }

    })

    .catch(() => {

        Swal.fire({

            icon:'error',

            title:'Server Error',

            text:'Unable to verify key.'

        });

    });

}

</script>

<style>

.doctor-modal{

    display:none;
    position:fixed;

    top:0;
    left:0;

    width:100%;
    height:100%;

    background:rgba(0,0,0,.5);

    justify-content:center;
    align-items:center;

    z-index:9999;

}

.doctor-modal-content{

    background:white;

    width:400px;

    padding:25px;

    border-radius:12px;

    box-shadow:0 5px 20px rgba(0,0,0,.3);

}

.doctor-modal-content h3{

    text-align:center;
    margin-bottom:20px;
    color:#163832;

}

```css
.doctor-modal-content input{

    width:100%;
    padding:12px 15px;

    border:1px solid #cfd4da;
    border-radius:8px;

    outline:none;

    background:#ffffff;
    color:#212529;

    font-size:16px;
    font-weight:500;

    transition:.3s;

}

.doctor-modal-content input::placeholder{

    color:#6c757d;

}

.doctor-modal-content input:focus{

    border-color:#163832;

    box-shadow:0 0 0 3px rgba(22,56,50,.15);

    background:#ffffff;
    color:#212529;

}

.doctor-modal-buttons{

    display:flex;

    justify-content:center;

    gap:10px;

    margin-top:20px;

}

.verify-btn{

    background:#163832;

    color:white;

    border:none;

    padding:10px 20px;

    border-radius:8px;

    cursor:pointer;

}

.verify-btn:hover{

    background:#24544b;

}

.cancel-btn{

    background:#6c757d;

    color:white;

    border:none;

    padding:10px 20px;

    border-radius:8px;

    cursor:pointer;

}

.cancel-btn:hover{

    background:#5a6268;

}

/* IMPORTANT FIX */

.swal2-container{

    z-index:99999 !important;

}

</style>
```
