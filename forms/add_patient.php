<!-- =========================
     ADD PATIENT MODAL
========================= -->
<link rel="stylesheet" href="css/add_patient.css">

    <div class="patient-modal">

        <!-- HEADER -->
        <div class="modal-header">
            <h2>Create Patient Account</h2>
            <span class="close-add-modal">&times;</span>
        </div>

        <!-- FORM -->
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
                        <input type="date" name="birthdate" id="birthdate" required>
                    </div>

                    <div class="form-group">
                        <label>Age</label>
                        <input type="text" name="age" id="age" readonly>
                    </div>

                    <div class="form-group">
                        <label>Sex</label>
                        <select name="sex" required>
                            <option value="">Select Sex</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>

                </div>

                <div class="form-row">

                    <div class="form-group flex-2">
                        <label>Email Address</label>
                        <input type="email" name="gmail" required>
                    </div>

                </div>

            </div>

            <!-- ADDRESS -->
            <div class="form-section">

                <h3>Address Information</h3>

                <div class="form-row">

                    <div class="form-group">
                        <label>Province</label>
                        <input type="text" name="province">
                    </div>

                    <div class="form-group">
                        <label>City / Municipality</label>
                        <input type="text" name="city_municipality">
                    </div>

                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label>Barangay</label>
                        <input type="text" name="barangay">
                    </div>

                    <div class="form-group">
                        <label>Street Number</label>
                        <input type="text" name="street_number">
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
            <input
                type="text"
                id="specialization"
                name="specialization"
                readonly>
        </div>

    </div>

    <div class="form-row">

        <div class="form-group">
            <label>Appointment Date</label>
            <select
                id="appointment_date"
                name="appointment_date"
                required>

                <option value="">
                    Select Date
                </option>

            </select>
        </div>

        <div class="form-group">
            <label>Available Hours</label>
            <select
                id="appointment_time"
                name="appointment_time"
                required>

                <option value="">
                    Select Hours
                </option>

            </select>
        </div>

        <div class="form-group">
            <label>Available Slot</label>
            <input
                type="text"
                id="available_slot"
                readonly>
        </div>

    </div>

</div>
            <!-- ACCOUNT -->
            <div class="form-section">

                <h3>Account Information</h3>

                <div class="form-row">

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>

                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" required>
                    </div>
                </div>
            </div>

            <!-- BUTTONS -->
            <div class="modal-buttons">

                <button type="submit" class="btn-create">
                    Create Account
                </button>

                <button type="button" class="btn-cancel close-add-modal">
                    Cancel
                </button>
            </div>
        </form>
    </div>
