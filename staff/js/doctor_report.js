document.addEventListener("DOMContentLoaded", function () {

    const modal = document.getElementById("doctorModal");
    const closeBtn = document.querySelector(".close");
    const details = document.getElementById("doctorDetails");

    // Open Modal
    document.querySelectorAll(".btn-view").forEach(button => {

        button.addEventListener("click", function () {

            const doctorId = this.dataset.id;

            modal.style.display = "flex";

            details.innerHTML = `
                <div style="padding:40px;text-align:center;">
                    <i class="fa-solid fa-spinner fa-spin fa-2x"></i>
                    <br><br>
                    Loading doctor information...
                </div>
            `;

            fetch("ajax/get_doctor_report.php?doctor_id=" + doctorId)
                .then(response => response.text())
                .then(data => {

                    details.innerHTML = data;

                })
                .catch(() => {

                    details.innerHTML = `
                        <div style="padding:40px;text-align:center;color:red;">
                            Failed to load doctor information.
                        </div>
                    `;

                });

        });

    });

    // Close Button
    closeBtn.onclick = function () {

        modal.style.display = "none";

    };

    // Click Outside
    window.onclick = function (event) {

        if (event.target == modal) {

            modal.style.display = "none";

        }

    };

});