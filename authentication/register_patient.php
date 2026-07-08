<?php
session_start();
include("../config/database.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Registration - Clinic System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background: #14263f;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            overflow: hidden;
            font-family: 'Segoe UI', sans-serif;
        }
        .register-container {
            width: 600px;
            padding: 40px;
            background: #06244c;
            border: 4px solid #2964b0;
            backdrop-filter: blur(20px);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            color: #fff;
            max-height: 90vh;
            overflow-y: auto;
        }
        .register-container h2 {
            text-align: center;
            color: #8EB69B;
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: 700;
        }
        
        /* Stepper Styles */
        .stepper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            margin-bottom: 30px;
        }
        .stepper::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-50%);
            z-index: 1;
        }
        .stepper-progress {
            position: absolute;
            top: 50%;
            left: 0;
            width: 0%;
            height: 4px;
            background: #8EB69B;
            transform: translateY(-50%);
            z-index: 2;
            transition: width 0.4s ease;
        }
        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #06244c;
            border: 3px solid rgba(255, 255, 255, 0.2);
            color: rgba(255, 255, 255, 0.6);
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            z-index: 3;
            transition: all 0.4s ease;
        }
        .step.active {
            border-color: #8EB69B;
            color: #8EB69B;
            box-shadow: 0 0 15px rgba(142, 182, 155, 0.4);
            background: #06244c;
        }
        .step.completed {
            background: #8EB69B;
            border-color: #8EB69B;
            color: #163832;
        }
        .step-label-container {
            display: flex;
            justify-content: space-between;
            margin-top: -15px;
            margin-bottom: 30px;
            color: rgba(255, 255, 255, 0.6);
            font-size: 13px;
            font-weight: 600;
        }
        .step-label {
            width: 90px;
            text-align: center;
        }
        .step-label.active {
            color: #8EB69B;
        }

        /* Form Steps animation */
        .form-step {
            display: none;
        }
        .form-step.active {
            display: block;
            animation: fadeIn 0.5s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-section {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
            padding-bottom: 10px;
        }
        .form-section h3 {
            color: #8EB69B;
            font-size: 16px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-left: 3px solid #8EB69B;
            padding-left: 10px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 20px;
        }
        .form-row {
            display: flex;
            gap: 20px;
        }
        .form-row .form-group {
            flex: 1;
        }
        .form-group.flex-2 {
            flex: 2;
        }
        .form-group label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #ffffff;
            font-size: 14px;
        }
        .form-group input, .form-group select {
            padding: 12px 15px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            outline: none;
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            transition: all 0.3s ease;
            font-size: 15px;
        }
        .form-group input:focus, .form-group select:focus {
            border-color: #8EB69B;
            box-shadow: 0 0 10px rgba(142, 182, 155, 0.3);
            background: rgba(255, 255, 255, 0.12);
        }
        .form-group input::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }
        .form-group select option {
            background: #14263f;
            color: #fff;
        }
        .form-group input[readonly] {
            background: rgba(255, 255, 255, 0.04);
            color: rgba(255, 255, 255, 0.6);
            border-color: rgba(255, 255, 255, 0.1);
            cursor: not-allowed;
        }

        /* Sex Radio Buttons Style */
        .radio-group {
            display: flex;
            gap: 15px;
            margin-top: 5px;
        }
        .radio-input {
            display: none !important;
        }
        .radio-tile {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            padding: 12px;
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            transition: all 0.3s ease;
            user-select: none;
            color: rgba(255, 255, 255, 0.7);
            font-weight: 600;
            margin-bottom: 0 !important;
        }
        .radio-tile i {
            font-size: 16px;
        }
        .radio-input:checked + .radio-tile {
            border-color: #8EB69B;
            background: rgba(142, 182, 155, 0.15) !important;
            box-shadow: 0 0 10px rgba(142, 182, 155, 0.3);
            color: #8EB69B;
        }
        .radio-tile:hover {
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.12) !important;
        }

        /* Buttons styles */
        .btn-group {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 35px;
        }
        .btn {
            flex: 1;
            padding: 14px;
            border: none;
            border-radius: 30px;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
        }
        .btn-next, .btn-submit {
            background: #8EB69B;
            color: #163832;
        }
        .btn-next:hover, .btn-submit:hover {
            background: #ffffff;
            transform: translateY(-2px);
        }
        .btn-prev {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .btn-prev:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        .btn-cancel {
            background: #6c757d;
            color: #fff;
        }
        .btn-cancel:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="register-container">
    <h2>Patient Account Registration</h2>
    
    <!-- Step Progress bar -->
    <div class="stepper">
        <div class="stepper-progress" id="stepperProgress"></div>
        <div class="step active" id="step1Circle">1</div>
        <div class="step" id="step2Circle">2</div>
        <div class="step" id="step3Circle">3</div>
    </div>
    <div class="step-label-container">
        <div class="step-label active" id="step1Label">Personal Info</div>
        <div class="step-label" id="step2Label">Home Address</div>
        <div class="step-label" id="step3Label">Credentials</div>
    </div>

    <form id="patientForm">
        
        <!-- STEP 1: PERSONAL INFORMATION -->
        <div class="form-step active" id="step1">
            <div class="form-section">
                <h3>Personal Information</h3>
                <div class="form-group">
                    <label>Name of Patient</label>
                    <input type="text" name="full_name" id="full_name" placeholder="Enter Full Name" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Birthdate</label>
                        <input type="date" id="birthdate" name="birthdate" required>
                    </div>
                    <div class="form-group">
                        <label>Age</label>
                        <input type="text" id="age" name="age" readonly placeholder="0">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Gmail Address</label>
                        <input type="email" name="gmail" id="gmail" placeholder="example@gmail.com" required>
                    </div>
                    <div class="form-group">
                        <label>Sex</label>
                        <div class="radio-group">
                            <input type="radio" id="sex_male" name="sex" value="Male" class="radio-input" required>
                            <label for="sex_male" class="radio-tile">
                                <i class="fas fa-mars"></i>
                                <span>Male</span>
                            </label>
                            <input type="radio" id="sex_female" name="sex" value="Female" class="radio-input">
                            <label for="sex_female" class="radio-tile">
                                <i class="fas fa-venus"></i>
                                <span>Female</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="btn-group">
                <a href="../index.php" class="btn btn-cancel">Cancel</a>
                <button type="button" class="btn btn-next" onclick="goToStep2()">Next Step <i class="fas fa-arrow-right"></i></button>
            </div>
        </div>

        <!-- STEP 2: ADDRESS -->
        <div class="form-step" id="step2">
            <div class="form-section">
                <h3>Home Address</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label>Province</label>
                        <select id="province" name="province" required>
                            <option value="">Select Province</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>City / Municipality</label>
                        <select id="city" name="city_municipality" required>
                            <option value="">Select City</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Barangay</label>
                        <select id="barangay" name="barangay" required>
                            <option value="">Select Barangay</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Street Number / Details</label>
                        <input type="text" name="street_number" id="street_number" placeholder="Enter street path" required>
                    </div>
                </div>
            </div>

            <div class="btn-group">
                <button type="button" class="btn btn-prev" onclick="prevStep(1)"><i class="fas fa-arrow-left"></i> Back</button>
                <button type="button" class="btn btn-next" onclick="goToStep3()">Next Step <i class="fas fa-arrow-right"></i></button>
            </div>
        </div>

        <!-- STEP 3: LOGIN DETAILS -->
        <div class="form-step" id="step3">
            <div class="form-section">
                <h3>Account Credentials</h3>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" id="username" placeholder="Choose a username" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" id="password" placeholder="Choose a password" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm your password" required>
                </div>
            </div>
            <div class="btn-group">
                <button type="button" class="btn btn-prev" onclick="prevStep(2)"><i class="fas fa-arrow-left"></i> Back</button>
                <button type="button" class="btn btn-submit" onclick="submitAccount()">Register Account <i class="fas fa-check"></i></button>
            </div>
        </div>

    </form>
</div>

<script>
let currentStep = 1;
const totalSteps = 3;

function updateStepper() {
    const progressWidth = ((currentStep - 1) / (totalSteps - 1)) * 100;
    document.getElementById("stepperProgress").style.width = progressWidth + "%";

    for (let i = 1; i <= totalSteps; i++) {
        const circle = document.getElementById("step" + i + "Circle");
        const label = document.getElementById("step" + i + "Label");
        
        if (i < currentStep) {
            circle.className = "step completed";
            circle.innerHTML = '<i class="fas fa-check"></i>';
            label.className = "step-label";
        } else if (i === currentStep) {
            circle.className = "step active";
            circle.innerHTML = i;
            label.className = "step-label active";
        } else {
            circle.className = "step";
            circle.innerHTML = i;
            label.className = "step-label";
        }
    }
}

function nextStep(stepNum) {
    document.getElementById("step" + currentStep).classList.remove("active");
    currentStep = stepNum;
    document.getElementById("step" + currentStep).classList.add("active");
    updateStepper();
}

function prevStep(stepNum) {
    document.getElementById("step" + currentStep).classList.remove("active");
    currentStep = stepNum;
    document.getElementById("step" + currentStep).classList.add("active");
    updateStepper();
}

// Age calc
document.addEventListener("DOMContentLoaded", function () {
    const birth = document.getElementById("birthdate");
    const age = document.getElementById("age");

    if (birth) {
        birth.addEventListener("change", function () {
            let b = new Date(this.value);
            let t = new Date();
            let a = t.getFullYear() - b.getFullYear();

            if (
                t.getMonth() < b.getMonth() ||
                (t.getMonth() === b.getMonth() && t.getDate() < b.getDate())
            ) {
                a--;
            }
            age.value = a;
        });
    }

    // Address dropdown Pagadian
    const province = document.getElementById("province");
    const city = document.getElementById("city");
    const barangay = document.getElementById("barangay");

    const locationData = {
        "Zamboanga del Sur": {
            "Pagadian City": [
                "Balangasan", "Balintawak", "Santiago", "San Francisco", "San Pedro",
                "San Jose", "Santa Lucia", "Santa Maria", "Tiguma", "Tuburan",
                "Gatas", "Kagawasan", "San Pablo", "White Beach", "Dumagoc",
                "Muricay", "Banale", "Dao", "Kawit", "Tawagan Sur", "Tawagan Norte",
                "Alegria", "Bogo", "Bulatok", "Datagan", "Dumalinao", "El Paraiso",
                "Lapidian", "Lumban", "Lourdes", "Napolan", "Poloyagan",
                "San Isidro", "San Roque", "Tulangan", "Upper Sibatang",
                "Lower Sibatang", "Kalasan", "Tulawan", "Danlugan", "Sta. Cruz"
            ]
        }
    };

    Object.keys(locationData).forEach(p => {
        let opt = document.createElement("option");
        opt.value = p;
        opt.textContent = p;
        province.appendChild(opt);
    });

    province.addEventListener("change", function () {
        city.innerHTML = '<option value="">Select City/Municipality</option>';
        barangay.innerHTML = '<option value="">Select Barangay</option>';
        Object.keys(locationData[this.value] || {}).forEach(c => {
            let opt = document.createElement("option");
            opt.value = c;
            opt.textContent = c;
            city.appendChild(opt);
        });
    });

    city.addEventListener("change", function () {
        barangay.innerHTML = '<option value="">Select Barangay</option>';
        let prov = province.value;
        let cityVal = this.value;
        const barangays = (locationData[prov]?.[cityVal] || []).sort((a, b) => a.localeCompare(b));
        barangays.forEach(b => {
            let opt = document.createElement("option");
            opt.value = b;
            opt.textContent = b;
            barangay.appendChild(opt);
        });
    });
});

// Step validators
function goToStep2() {
    const fullName = document.getElementById("full_name").value.trim();
    const birthdate = document.getElementById("birthdate").value;
    const gmail = document.getElementById("gmail").value.trim();
    const sexChecked = document.querySelector('input[name="sex"]:checked');

    if (fullName === "" || birthdate === "" || gmail === "") {
        Swal.fire({
            icon: 'warning',
            title: 'Empty Fields',
            text: 'Please fill in all personal information fields.',
            confirmButtonColor: '#001C42'
        });
        return;
    }

    if (!sexChecked) {
        Swal.fire({
            icon: 'warning',
            title: 'Empty Choice',
            text: 'Please select your sex.',
            confirmButtonColor: '#001C42'
        });
        return;
    }

    nextStep(2);
}

function goToStep3() {
    const province = document.getElementById("province").value;
    const city = document.getElementById("city").value;
    const barangay = document.getElementById("barangay").value;
    const street = document.getElementById("street_number").value.trim();

    if (province === "" || city === "" || barangay === "" || street === "") {
        Swal.fire({
            icon: 'warning',
            title: 'Empty Address Fields',
            text: 'Please fill in your address completely.',
            confirmButtonColor: '#001C42'
        });
        return;
    }

    nextStep(3);
}

function submitAccount() {
    const username = document.getElementById("username").value.trim();
    const pass = document.getElementById("password").value.trim();
    const confirmPass = document.getElementById("confirm_password").value.trim();

    if (username === "" || pass === "") {
        Swal.fire({
            icon: 'warning',
            title: 'Empty Credentials',
            text: 'Please enter username and password.',
            confirmButtonColor: '#001C42'
        });
        return;
    }

    if (pass !== confirmPass) {
        Swal.fire({
            icon: 'error',
            title: 'Password Mismatch',
            text: 'Passwords do not match.',
            confirmButtonColor: '#001C42'
        });
        return;
    }

    let formEl = document.getElementById("patientForm");
    let formData = new FormData(formEl);

    Swal.fire({
        title: 'Submit Registration?',
        text: 'Save details and create patient account?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#8EB69B',
        confirmButtonText: 'Register Now',
        cancelButtonColor: '#6c757d',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch("../patient/ajax/create_patient_account.php", {
                method: "POST",
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if(data.status === "success"){
                    Swal.fire({
                        icon: "success",
                        title: "Account Created!",
                        text: "Patient account successfully created. You can now login to make appointments."
                    })
                    .then(()=>{
                        window.location.href = "../index.php";
                    });
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: data.message
                    });
                }
            })
            .catch(() => {
                Swal.fire({
                    icon: "error",
                    title: "Server Error",
                    text: 'Unable to communicate with patient registration server.'
                });
            });
        }
    });
}
</script>
</body>
</html>
