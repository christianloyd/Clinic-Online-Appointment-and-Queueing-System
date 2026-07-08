document.addEventListener("DOMContentLoaded", function () {

    const modal = document.getElementById("patientModal");
    const openBtn = document.getElementById("openPatientModal");

    const closeBtns = document.querySelectorAll(".close-modal");

    // OPEN
    openBtn.onclick = () => {
        modal.style.display = "flex";
    };

    // CLOSE
    closeBtns.forEach(btn => {
        btn.onclick = () => {
            modal.style.display = "none";
        };
    });

    // CLICK OUTSIDE
    window.onclick = function (e) {
        if (e.target == modal) {
            modal.style.display = "none";
        }
    };

});