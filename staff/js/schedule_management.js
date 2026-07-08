document.addEventListener("DOMContentLoaded", function () {

    const table = document.getElementById("appointmentTable");
    const search = document.getElementById("searchAppointment");

    const previewModal = document.getElementById("previewModal");
    const previewBody = document.getElementById("previewBody");

    const closePreview = document.getElementById("closePreview");
    const closePreviewBtn = document.getElementById("closePreviewBtn");

    // const sendEmailBtn=document.getElementById("sendEmailBtn");

    let selectedAppointment = "";

    // =========================
    // SEARCH
    // =========================

    if (search) {

        search.addEventListener("keyup", function () {

            let value = this.value.toLowerCase();

            document.querySelectorAll("#appointmentTable tr").forEach(row => {

                row.style.display = row.innerText.toLowerCase().includes(value)
                    ? ""
                    : "none";

            });

        });

    }

    // =========================
    // STATUS FILTER
    // =========================

    document.querySelectorAll(".tab-btn").forEach(btn => {

        btn.addEventListener("click", function () {

            document.querySelectorAll(".tab-btn").forEach(tab => {
                tab.classList.remove("active");
            });

            this.classList.add("active");

            const selectedStatus = this.dataset.status.toLowerCase();

            const rows = document.querySelectorAll("#appointmentTable tr");

            rows.forEach(row => {

                const badge = row.querySelector(".status");

                if (!badge) return;

                const rowStatus = badge.textContent.trim().toLowerCase();

                if (selectedStatus === "all" || rowStatus === selectedStatus) {

                    row.style.display = "";

                } else {

                    row.style.display = "none";

                }

            });

        });

    });

    // =========================
    // VIEW PREVIEW
    // =========================

    document.addEventListener("click", function (e) {

        let btn = e.target;

        while (btn && !btn.classList.contains("view-btn")) {

            btn = btn.parentElement;

        }

        if (!btn) return;

        selectedAppointment = btn.dataset.id;

        previewBody.innerHTML = `

<div style="text-align:center;padding:60px;">

<i class="fas fa-spinner fa-spin"
style="font-size:40px;color:#032B5F;"></i>

<p style="margin-top:15px;">

Loading Appointment...

</p>

</div>

`;

        previewModal.style.display = "flex";

        // AJAX diri sunod
        fetch("ajax/get_patient_details.php?id=" + selectedAppointment)

            .then(res => res.json())

            .then(data => {

                if (data.error) {

                    previewBody.innerHTML = `
<div style="padding:30px;text-align:center;color:red;">
${data.error}
</div>
`;

                    return;

                }

                // Pending = Patient Details
                if (data.appointment_status === "Pending") {

                    previewBody.innerHTML = `
<h3>Patient Appointment Details</h3>
<hr>

<b>Patient Information</b><br><br>

<b>Name:</b> ${data.full_name}<br>
<b>Birthdate:</b> ${data.birthdate}<br>
<b>Age:</b> ${data.age}<br>
<b>Sex:</b> ${data.sex}<br>
<b>Province:</b> ${data.province}<br>
<b>City:</b> ${data.city_municipality}<br>
<b>Barangay:</b> ${data.barangay}<br>
<b>Street:</b> ${data.street_number}<br>
<b>Gmail:</b> ${data.gmail}<br><br>

<b>Doctor Schedule</b><br><br>

<b>Doctor:</b> ${data.doctor_name}<br>
<b>Specialization:</b> ${data.specialization}<br>
<b>Date:</b> ${data.schedule_date}<br>
<b>Time:</b> ${data.schedule_time}<br><br>

<b>Status:</b> ${data.appointment_status}
`;

                    return;

                }

                fetch("ajax/get_preview.php?id=" + selectedAppointment)
                    .then(res => res.text())
                    .then(html => {

                        previewBody.innerHTML = html;

                    });

                // Hide Send Email kung Pending
                if (data.appointment_status === "Pending") {

                    sendEmailBtn.style.display = "none";

                    previewBody.innerHTML = `

<h2 style="margin-bottom:20px;color:#032B5F;">
Patient Appointment Details
</h2>

<div style="line-height:2;">

<h3>Patient Information</h3>

<p><b>Name:</b> ${data.full_name}</p>

<p><b>Birthdate:</b> ${data.birthdate}</p>

<p><b>Age:</b> ${data.age}</p>

<p><b>Sex:</b> ${data.sex}</p>

<p><b>Province:</b> ${data.province}</p>

<p><b>City:</b> ${data.city_municipality}</p>

<p><b>Barangay:</b> ${data.barangay}</p>

<p><b>Street:</b> ${data.street_number}</p>

<p><b>Gmail:</b> ${data.gmail}</p>

<hr style="margin:20px 0;">

<h3>Doctor Schedule</h3>

<p><b>Doctor:</b> ${data.doctor_name}</p>

<p><b>Specialization:</b> ${data.specialization}</p>

<p><b>Date:</b> ${data.schedule_date}</p>

<p><b>Time:</b> ${data.schedule_time}</p>

<p><b>Status:</b>
<span style="color:#f39c12;font-weight:bold;">
${data.appointment_status}
</span>
</p>

</div>

`;

                }

            })
            .catch(() => {

                previewBody.innerHTML = `
<div style="padding:30px;text-align:center;color:red;">
Failed to load preview.
</div>
`;

            });
    });

    // =========================
    // CLOSE MODAL
    // =========================

    closePreview.onclick = function () {

        previewModal.style.display = "none";

    };

    // Close button inside Preview (dynamic button)
    document.addEventListener("click", function (e) {

        if (e.target.closest(".close-preview-btn")) {

            previewModal.style.display = "none";

        }

    });

    window.onclick = function (e) {

        if (e.target === previewModal) {

            previewModal.style.display = "none";

        }

    };

    // =========================
    // APPROVE BUTTON
    // =========================

    document.addEventListener("click", function (e) {

        let btn = e.target;

        while (btn && !btn.classList.contains("approve-btn")) {

            btn = btn.parentElement;

        }

        if (!btn) return;

        let id = btn.dataset.id;

        Swal.fire({

            title: "Approve Appointment?",

            text: "The patient will receive an email notification.",

            icon: "question",

            showCancelButton: true,

            confirmButtonColor: "#032B5F",

            confirmButtonText: "Continue"

        }).then((result) => {

            if (result.isConfirmed) {

                // AJAX diri sunod

                fetch("ajax/approve_appointment.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: "appointment_id=" + id
                })
                    .then(res => res.text())
                    .then(response => {

                        console.log(response);

                        let data = JSON.parse(response);

                        if (data.status === "success") {

                            Swal.fire({
                                icon: "success",
                                title: "Appointment Approved",
                                html: `
                <b>Queue Number</b><br>
                ${data.queue_number}<br><br>

                <b>Appointment Code</b><br>
                ${data.appointment_code}
            `
                            }).then(() => {
                                location.reload();
                            });

                        } else {

                            Swal.fire(
                                "Error",
                                data.message,
                                "error"
                            );

                        }

                    });

            }

        });

    });

    // =========================
    // CANCEL BUTTON
    // =========================

    document.addEventListener("click", function (e) {

        let btn = e.target;

        while (btn && !btn.classList.contains("cancel-btn")) {

            btn = btn.parentElement;

        }

        if (!btn) return;

        let id = btn.dataset.id;

        Swal.fire({

            title: "Cancel Appointment?",

            text: "This action cannot be undone.",

            icon: "warning",

            showCancelButton: true,

            confirmButtonColor: "#d33",

            confirmButtonText: "Cancel Appointment"

        }).then((result) => {

            if (result.isConfirmed) {

                // AJAX diri sunod

                fetch("ajax/cancel_appointment.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: "appointment_id=" + id
                })
                    .then(res => res.json())
                    .then(data => {

                        if (data.status === "success") {

                            Swal.fire({
                                icon: "success",
                                title: "Appointment Cancelled",
                                text: data.message
                            }).then(() => {

                                location.reload();

                            });

                        } else {

                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: data.message
                            });

                        }

                    });

            }

        });

    });

    // =========================
    // BACK TO PATIENT DETAILS
    // =========================

    document.addEventListener("click", function (e) {

        const btn = e.target.closest(".preview-back-btn");

        if (!btn) return;

        previewBody.innerHTML = `

    <div style="text-align:center;padding:60px;">

        <i class="fas fa-spinner fa-spin"
        style="font-size:40px;color:#032B5F;"></i>

        <p style="margin-top:15px;">

        Loading Patient Details...

        </p>

    </div>

    `;

        fetch("ajax/get_patient_details.php?id=" + selectedAppointment)

            .then(res => res.json())

            .then(data => {

                previewBody.innerHTML = `

        <h2 style="margin-bottom:20px;color:#032B5F;">
        Patient Appointment Details
        </h2>

        <hr><br>

        <h3>Patient Information</h3>

        <p><b>Name:</b> ${data.full_name}</p>

        <p><b>Birthdate:</b> ${data.birthdate}</p>

        <p><b>Age:</b> ${data.age}</p>

        <p><b>Sex:</b> ${data.sex}</p>

        <p><b>Province:</b> ${data.province}</p>

        <p><b>City:</b> ${data.city_municipality}</p>

        <p><b>Barangay:</b> ${data.barangay}</p>

        <p><b>Street:</b> ${data.street_number}</p>

        <p><b>Gmail:</b> ${data.gmail}</p>

        <hr><br>

        <h3>Doctor Schedule</h3>

        <p><b>Doctor:</b> ${data.doctor_name}</p>

        <p><b>Specialization:</b> ${data.specialization}</p>

        <p><b>Date:</b> ${data.schedule_date}</p>

        <p><b>Time:</b> ${data.schedule_time}</p>

        <p><b>Status:</b> ${data.appointment_status}</p>

        `;

            });

    });


    document.addEventListener("click", function (e) {
        const btn = e.target.closest(".send-email-btn");
        if (!btn) return;

        let id = btn.dataset.id;

        Swal.fire({
            title: 'Sending Email...',
            text: 'Please wait while we connect to Resend API.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        fetch("ajax/send_email_manual.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "appointment_id=" + id
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === "success") {
                    Swal.fire({
                        icon: "success",
                        title: "Email Sent!",
                        text: "The patient has been notified successfully."
                    });
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Failed to Send Email",
                        text: data.message
                    });
                }
            })
            .catch(() => {
                Swal.fire({
                    icon: "error",
                    title: "Server Error",
                    text: "Failed to communicate with mail server."
                });
            });
    });

});
document.querySelector('.tab-btn.active').click();
