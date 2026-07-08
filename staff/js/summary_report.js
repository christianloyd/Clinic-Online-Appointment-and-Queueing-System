document.addEventListener("DOMContentLoaded", function () {

    loadSummaryReport();

    // manual refresh button
    document.getElementById("refreshReport").addEventListener("click", function () {
        loadSummaryReport();
    });

});

let statusChartInstance = null;

/*
=====================================
LOAD SUMMARY REPORT (AJAX)
=====================================
*/
function loadSummaryReport() {

    fetch("staff/ajax/get_summary_report.php")
        .then(response => response.json())
        .then(data => {

            if (data.status !== "success") {
                console.error("Failed to load report");
                return;
            }

            let d = data.data;

            // =========================
            // UPDATE CARDS
            // =========================
            document.getElementById("totalPatients").innerText = d.patients;
            document.getElementById("totalAppointments").innerText = d.appointments;
            document.getElementById("approvedAppointments").innerText = d.approved;
            document.getElementById("cancelledAppointments").innerText = d.cancelled;
            document.getElementById("pendingAppointments").innerText = d.pending;
            document.getElementById("completedAppointments").innerText = d.completed;
            document.getElementById("totalDoctors").innerText = d.doctors;
            document.getElementById("todayAppointments").innerText = d.today_appointments;

            // =========================
            // LOAD CHART
            // =========================
            loadStatusChart(d);

        })
        .catch(error => {
            console.error("AJAX Error:", error);
        });
}


/*
=====================================
CHART (STATUS BREAKDOWN)
=====================================
*/
function loadStatusChart(d) {

    let ctx = document.getElementById("statusChart").getContext("2d");

    let chartData = {
        labels: ["Approved", "Cancelled", "Pending", "Completed"],
        datasets: [{
            label: "Appointments Status",
            data: [
                d.approved,
                d.cancelled,
                d.pending,
                d.completed
            ],
            borderWidth: 1
        }]
    };

    // destroy previous chart if exists (avoid overlap)
    if (statusChartInstance !== null) {
        statusChartInstance.destroy();
    }

    statusChartInstance = new Chart(ctx, {
        type: "bar",
        data: chartData,
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                },
                title: {
                    display: true,
                    text: "Appointment Status Overview"
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}