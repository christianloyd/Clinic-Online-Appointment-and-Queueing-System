<!-- PATIENT ACCOUNT MODAL -->
<?php
$patient_path_prefix = (basename(dirname($_SERVER['PHP_SELF'])) == 'authentication') ? '../patient/' : 'patient/';
?>
<link rel="stylesheet" href="<?php echo $patient_path_prefix; ?>css/patient_account_modal.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<div id="patientModal" class="modal">

    <div class="modal-content patient-modal">

        <div class="modal-header">
            <h2>Create Patient Account</h2>
            <span class="close-modal">&times;</span>
        </div>

        <form id="patientForm">

            <!-- PERSONAL INFORMATION -->
            <div class="form-section">

                <h3>Personal Information</h3>

                <div class="form-row">

                    <div class="form-group flex-2">
                        <label>Name of Patient</label>
                        <input type="text" name="full_name" required>
                    </div>

                    <div class="form-group">
                        <label>Birthdate</label>
                        <input type="date" id="birthdate" name="birthdate" required>
                    </div>

                    <div class="form-group">
                        <label>Age</label>
                        <input type="text" id="age" name="age" readonly>
                    </div>

                    <div class="form-group">
                        <label>Sex</label>
                        <select name="sex" required>
                            <option value="">Select</option>
                            <option value="Female">Female</option>
                            <option value="Male">Male</option>
                        </select>
                    </div>

                </div>

                <div class="form-row">

                    <div class="form-group flex-2">
                        <label>Gmail</label>
                        <input type="email" name="gmail" required>
                    </div>

                </div>

            </div>

            <!-- HOME ADDRESS -->
            <div class="form-section">

                <h3>Home Address (Philippines Only)</h3>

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
                        <label>Street Number</label>
                        <input type="text" name="street_number" required>
                    </div>

                </div>

            </div>

            <!-- DOCTOR APPOINTMENT INFORMATION -->
            <div class="form-section">

                <h3>Doctor Appointment Information</h3>

                <div class="form-row">

                    <div class="form-group">
                        <label>Choose Doctor</label>
                        <select id="doctor_id" name="doctor_id" required>
                            <option value="">Select Doctor</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Specialization</label>
                        <input type="text"
                               id="specialization"
                               name="specialization"
                               readonly>
                    </div>

                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label>Appointment Date</label>
                        <select id="appointment_date" name="schedule_date_id" required>
                          <option value="3">2026-07-05</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Available Hours</label>
                       <select id="appointment_time" name="schedule_slot_id" required>
                            <option value="6">8:00 AM - 9:00 AM</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Patient Slot</label>
                        <input type="text"
                               id="available_slot"
                               readonly>
                    </div>

                </div>

            </div>

            <!-- ACCOUNT INFORMATION -->
            <div class="form-section">

            <h1 style="color:black;">ACCOUNT INFORMATION TEST</h1>

                <h3>Account Information</h3>

                <div class="form-row">

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text"
                               name="username"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password"
                               name="password"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password"
                               name="confirm_password"
                               required>
                    </div>

                </div>

            </div>

            <!-- BUTTONS -->
            <div class="modal-buttons">

                <button type="submit" class="btn-create">
                    Create Account
                </button>

                <button type="button" class="btn-cancel close-modal-btn">
                    Cancel
                </button>

            </div>

        </form>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?php echo $patient_path_prefix; ?>js/patient_account_modal.js"></script>