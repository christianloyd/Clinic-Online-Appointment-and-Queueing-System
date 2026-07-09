document.addEventListener("DOMContentLoaded", () => {

    console.log("JS LOADED");

    /* =========================
       VIEW PATIENT MODAL
    ========================= */

    const modal = document.getElementById("patientViewModal");
    const closeBtn = document.getElementById("closePatientModal");

    document.querySelectorAll(".view-btn").forEach(button => {

        button.addEventListener("click", function () {

            document.getElementById("v_name").textContent = this.dataset.name;
            document.getElementById("v_birthdate").textContent = this.dataset.birthdate;
            document.getElementById("v_age").textContent = this.dataset.age;
            document.getElementById("v_sex").textContent = this.dataset.sex;

            document.getElementById("v_province").textContent = this.dataset.province;
            document.getElementById("v_city").textContent = this.dataset.city;
            document.getElementById("v_barangay").textContent = this.dataset.barangay;
            document.getElementById("v_street").textContent = this.dataset.street;
            document.getElementById("v_gmail").textContent = this.dataset.gmail;

            document.getElementById("v_doctor").textContent = this.dataset.doctor;
            document.getElementById("v_specialization").textContent = this.dataset.specialization;

            document.getElementById("v_date").textContent = this.dataset.date;
            document.getElementById("v_time").textContent = this.dataset.time;
            document.getElementById("v_status").textContent = this.dataset.status;

            modal.style.display = "flex";
        });

    });

    if (closeBtn) {
        closeBtn.addEventListener("click", () => {
            modal.style.display = "none";
        });
    }

    window.addEventListener("click", (e) => {
        if (e.target === modal) {
            modal.style.display = "none";
        }
    });


    /* =========================
       APPROVE APPOINTMENT
    ========================= */

    document.querySelectorAll(".approve-btn").forEach(btn => {

        btn.addEventListener("click", function () {

            let id = this.dataset.id;

            Swal.fire({
                title: "Approve Appointment?",
                text: "This appointment will be approved.",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Approve"
            }).then((result) => {

                if (result.isConfirmed) {

                    let formData = new FormData();
                    formData.append("appointment_id", id);
                    formData.append("status", "Approved");

                    fetch("ajax/update_status.php", {
                        method: "POST",
                        body: formData
                    })
                        .then(response => response.json())
                        .then(data => {

                            if (data.status === "success") {

                                Swal.fire(
                                    "Approved!",
                                    "Appointment approved successfully.",
                                    "success"
                                ).then(() => {
                                    location.reload();
                                });

                            } else {

                                Swal.fire(
                                    "Error",
                                    data.message || "Failed to approve appointment.",
                                    "error"
                                );

                            }

                        })
                        .catch(error => {

                            console.error(error);

                            Swal.fire(
                                "Error",
                                "Server connection failed.",
                                "error"
                            );

                        });

                }

            });

        });

    });


    /* =========================
       CANCEL APPOINTMENT
    ========================= */

    document.querySelectorAll(".cancel-btn").forEach(btn => {

        btn.addEventListener("click", function () {

            let id = this.dataset.id;

            Swal.fire({
                title: "Cancel Appointment?",
                text: "This appointment will be cancelled.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Cancel Appointment"
            }).then((result) => {

                if (result.isConfirmed) {

                    let formData = new FormData();
                    formData.append("appointment_id", id);
                    formData.append("status", "Cancelled");

                    fetch("ajax/update_status.php", {
                        method: "POST",
                        body: formData
                    })
                        .then(response => response.json())
                        .then(data => {

                            if (data.status === "success") {

                                Swal.fire(
                                    "Cancelled!",
                                    "Appointment cancelled successfully.",
                                    "success"
                                ).then(() => {
                                    location.reload();
                                });

                            } else {

                                Swal.fire(
                                    "Error",
                                    data.message || "Failed to cancel appointment.",
                                    "error"
                                );

                            }

                        })
                        .catch(error => {

                            console.error(error);

                            Swal.fire(
                                "Error",
                                "Server connection failed.",
                                "error"
                            );

                        });

                }

            });

        });

    });

});

const bellBtn = document.getElementById("bellBtn");
const notificationDropdown = document.getElementById("notificationDropdown");

if (bellBtn) {
    bellBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        const isOpen = notificationDropdown.style.display === "block";
        notificationDropdown.style.display = isOpen ? "none" : "block";
    });
}

// Close dropdown when clicking outside
document.addEventListener("click", (e) => {
    if (notificationDropdown &&
        !notificationDropdown.contains(e.target) &&
        e.target !== bellBtn) {
        notificationDropdown.style.display = "none";
    }
});

// Mark all as read
const markAllBtn = document.getElementById("markAllReadBtn");
if (markAllBtn) {
    markAllBtn.addEventListener("click", () => {
        fetch("ajax/mark_notifications_read.php", { method: "POST" })
            .then(res => res.json())
            .then(data => {
                if (data.status === "success") {
                    // Remove unread styling from all items
                    document.querySelectorAll(".notif-item.notif-unread").forEach(el => {
                        el.classList.remove("notif-unread");
                    });
                    document.querySelectorAll(".notif-dot").forEach(el => el.remove());
                    // Hide count badge
                    const badge = document.querySelector(".notif-count");
                    if (badge) badge.style.display = "none";
                    const unreadPill = document.querySelector(".notif-badge-unread");
                    if (unreadPill) unreadPill.style.display = "none";
                }
            })
            .catch(() => { });
    });
}
