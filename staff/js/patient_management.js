document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.getElementById("searchPatient");
    const patientModal = document.getElementById("patientModal");
    const closeModal = document.getElementById("closeModal");

    /* =========================
       SEARCH
    ========================= */
    if (searchInput) {

        searchInput.addEventListener("keyup", function () {

            let value = this.value.toLowerCase();
            let rows = document.querySelectorAll("tbody tr");

            rows.forEach(row => {

                row.style.display =
                    row.innerText.toLowerCase().includes(value)
                        ? ""
                        : "none";

            });

        });

    }

    /* =========================
       VIEW PATIENT
    ========================= */
    document.addEventListener("click", function (e) {

        let btn = e.target;

        while (btn && !btn.classList.contains("view-btn")) {
            btn = btn.parentElement;
        }

        if (!btn) return;

        let id = btn.getAttribute("data-id");

        fetch("ajax/get_patient_details.php?id=" + id)

            .then(response => response.json())

            .then(data => {

                document.getElementById("m_name").innerText =
                    data.full_name || "";

                document.getElementById("m_birthdate").innerText =
                    data.birthdate || "";

                document.getElementById("m_age").innerText =
                    data.age || "";

                document.getElementById("m_sex").innerText =
                    data.sex || "";

                document.getElementById("m_province").innerText =
                    data.province || "";

                document.getElementById("m_city").innerText =
                    data.city_municipality || "";

                document.getElementById("m_barangay").innerText =
                    data.barangay || "";

                document.getElementById("m_street").innerText =
                    data.street_number || "";

                document.getElementById("m_gmail").innerText =
                    data.gmail || "";

                document.getElementById("m_doctor").innerText =
                    data.doctor_name || "";

                document.getElementById("m_specialization").innerText =
                    data.specialization || "";

                document.getElementById("m_date").innerText =
                    data.schedule_date || "";

                document.getElementById("m_time").innerText =
                    data.schedule_time || "";

                document.getElementById("m_status").innerText =
                    data.status || "";

                patientModal.style.display = "flex";

            })

            .catch(error => {

                console.error("AJAX ERROR:", error);

            });

    });

    /* =========================
       CLOSE PATIENT MODAL
    ========================= */
    if (closeModal) {

        closeModal.addEventListener("click", function () {

            patientModal.style.display = "none";

        });

    }

   /* =========================
   ADD PATIENT MODAL
========================= */
const openAddPatient =
    document.getElementById("openAddPatient");

const addPatientModal =
    document.getElementById("addPatientModal");

const addPatientContent =
    document.getElementById("addPatientContent");

if (openAddPatient) {

    openAddPatient.addEventListener("click", function () {

        fetch("../forms/add_patient.php")

            .then(response => response.text())

            .then(html => {

                console.log(html);

                addPatientContent.innerHTML = html;

                addPatientModal.style.display = "flex";

            })

            .catch(error => {

                console.error("FETCH ERROR:", error);

            });

    });

}

    /* =========================
       OUTSIDE CLICK CLOSE
    ========================= */
    window.addEventListener("click", function (e) {

        if (e.target === patientModal) {
            patientModal.style.display = "none";
        }

        if (e.target === addPatientModal) {
            addPatientModal.style.display = "none";
        }

    });

});

