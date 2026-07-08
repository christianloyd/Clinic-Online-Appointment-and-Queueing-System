document.addEventListener("DOMContentLoaded", function(){

    const modal = document.getElementById("doctorModal");
    const closeBtn = document.getElementById("closeDoctorModal");

    const doctorName = document.getElementById("doctorName");
    const doctorSpecialization = document.getElementById("doctorSpecialization");

    const monthView = document.getElementById("monthView");
    const scheduleView = document.getElementById("scheduleView");

    const monthTableBody = document.getElementById("monthTableBody");
    const scheduleContainer = document.getElementById("scheduleContainer");

    const backBtn = document.getElementById("backBtn");

    let groupedSchedules = {};

    // SEARCH
    const searchInput = document.getElementById("searchDoctor");

    if(searchInput){

        searchInput.addEventListener("keyup", function(){

            let value = this.value.toLowerCase();

            document.querySelectorAll("tbody tr").forEach(row => {

                row.style.display =
                    row.innerText.toLowerCase().includes(value)
                    ? ""
                    : "none";

            });

        });

    }

    // VIEW DOCTOR SCHEDULE
    document.addEventListener("click", function(e){

        let btn = e.target;

        while(btn && !btn.classList.contains("view-btn")){
            btn = btn.parentElement;
        }

        if(!btn) return;

        let doctorId = btn.dataset.id;

        fetch("ajax/get_doctor_schedule.php?id=" + doctorId)

        .then(res => res.json())

        .then(data => {

            doctorName.innerHTML =
                "Doctor : " + data.doctor.doctor_name;

            doctorSpecialization.innerHTML =
                "Specialization : " + data.doctor.specialization;

            groupedSchedules = data.groupedSchedules;

            let monthHtml = "";

            if(data.months.length > 0){

                data.months.forEach(month => {

                    monthHtml += `
                    <tr>
                        <td>${month}</td>
                        <td>
                            <button class="view-month-btn"
                                    data-month="${month}">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    `;

                });

            }else{

                monthHtml = `
                <tr>
                    <td colspan="2">
                        No Schedule Available
                    </td>
                </tr>
                `;

            }

            monthTableBody.innerHTML = monthHtml;

            monthView.style.display = "block";
            scheduleView.style.display = "none";

            modal.style.display = "flex";

        })

        .catch(error => {
            console.log(error);
        });

    });

    // VIEW MONTH DETAILS
    document.addEventListener("click", function(e){

        let btn = e.target;

        while(btn && !btn.classList.contains("view-month-btn")){
            btn = btn.parentElement;
        }

        if(!btn) return;

        let month = btn.dataset.month;

        let schedules = groupedSchedules[month];

        let html = `
        <table class="schedule-table">

            <thead>

                <tr>
                    <th>Date</th>
                    <th>Hours</th>
                    <th>Slot Limit</th>
                    <th>Booked</th>
                    <th>Available</th>
                    <th>Status</th>
                </tr>

            </thead>

            <tbody>
        `;

        // GROUP BY DATE
        let groupedByDate = {};

        schedules.forEach(row => {

            if(!groupedByDate[row.formatted_date]){
                groupedByDate[row.formatted_date] = [];
            }

            groupedByDate[row.formatted_date].push(row);

        });

        // BUILD TABLE
        for(let date in groupedByDate){

            html += `
            <tr style="background:#f5f5f5;">
                <td><strong>${date}</strong></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            `;

            groupedByDate[date].forEach(row => {

                let statusBadge = "";

                if(row.status === "Full"){

                    statusBadge =
                    `<span style="
                        color:#fff;
                        background:red;
                        padding:4px 10px;
                        border-radius:15px;
                        font-size:12px;
                    ">
                        Full
                    </span>`;

                }else{

                    statusBadge =
                    `<span style="
                        color:#fff;
                        background:green;
                        padding:4px 10px;
                        border-radius:15px;
                        font-size:12px;
                    ">
                        Open
                    </span>`;

                }

                html += `
                <tr>

                    <td></td>

                    <td style="padding-left:20px;">
                        ${row.schedule_time}
                    </td>

                    <td>
                        ${row.slot_limit}
                    </td>

                    <td>
                        ${row.booked}
                    </td>

                    <td>
                        ${row.available}
                    </td>

                    <td>
                        ${statusBadge}
                    </td>

                </tr>
                `;

            });

        }

        html += `
            </tbody>
        </table>
        `;

        scheduleContainer.innerHTML = html;

        monthView.style.display = "none";
        scheduleView.style.display = "block";

    });

    // BACK BUTTON
    backBtn.onclick = function(){

        scheduleView.style.display = "none";
        monthView.style.display = "block";

    };

    // CLOSE MODAL
    closeBtn.onclick = function(){

        modal.style.display = "none";

    };

    // CLICK OUTSIDE
    window.onclick = function(e){

        if(e.target === modal){

            modal.style.display = "none";

        }

    };

});