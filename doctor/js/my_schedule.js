let selectedDate = "";

document.addEventListener("DOMContentLoaded", () => {

    const dateInput =
    document.getElementById("schedule_date");

    const today = new Date();

    const year = today.getFullYear();

    const month =
    String(today.getMonth() + 1)
    .padStart(2,"0");

    const day =
    String(today.getDate())
    .padStart(2,"0");

    const currentDate =
    `${year}-${month}-${day}`;

    dateInput.min = currentDate;

});

function addScheduleDate(){

    let date = document.getElementById("schedule_date").value;

    if(date === ""){

        Swal.fire({
            icon:'warning',
            title:'Select Date'
        });

        return;
    }

    selectedDate = date;

    document.querySelectorAll(".time-slot").forEach(cb => {
        cb.disabled = false;
    });

    Swal.fire({
        icon:'success',
        title:'Date Selected',
        text:'Select available hours then click Confirm.'
    });

}

function toggleSlotSelect(index){

    let checkboxes = document.querySelectorAll(".time-slot");
    let dropdowns = document.querySelectorAll(".slot-count");

    dropdowns[index].disabled =
    !checkboxes[index].checked;

}

function confirmSchedule(){

    if(selectedDate === ""){

        Swal.fire({
            icon:'warning',
            title:'Select Date First'
        });

        return;
    }

    let selectedSchedules = [];

    let checkboxes =
    document.querySelectorAll(".time-slot");

    let dropdowns =
    document.querySelectorAll(".slot-count");

    checkboxes.forEach((cb,index)=>{

        if(cb.checked){

            selectedSchedules.push({

                time: cb.value,
                slot: dropdowns[index].value

            });

        }

    });

    if(selectedSchedules.length === 0){

        Swal.fire({
            icon:'warning',
            title:'Select At Least One Hour'
        });

        return;
    }

    let selectedHours =
    selectedSchedules.map(item => item.time);

    let selectedSlots =
    selectedSchedules.map(item => item.slot);

    fetch("save_schedule.php",{

        method:"POST",

        headers:{
            "Content-Type":
            "application/x-www-form-urlencoded"
        },

        body:
        "schedule_date=" +
        encodeURIComponent(selectedDate) +

        "&schedule_time=" +
        encodeURIComponent(
            selectedHours.join(",")
        ) +

        "&slot_limit=" +
        encodeURIComponent(
            selectedSlots.join(",")
        )

    })

    .then(response => response.text())

    .then(data => {

        data = data.trim();

        if(data === "date_exists"){

            Swal.fire({
                icon:'warning',
                title:'Date Already Exists',
                text:'This date already has a schedule.'
            });

            return;
        }

        if(data === "success"){

            Swal.fire({
                icon:'success',
                title:'Schedule Saved'
            })

            .then(() => {

                location.reload();

            });

        }else{

            Swal.fire({
                icon:'error',
                title:'Save Failed',
                text:data
            });

        }

    })

    .catch(error => {

        Swal.fire({
            icon:'error',
            title:'System Error',
            text:error
        });

    });

}

function removeScheduleDate(
    id,
    dateText,
    buttonElement
){

    Swal.fire({

        title:'Remove Schedule?',

        text:
        'Are you sure you want to remove ' +
        dateText +
        ' schedule?',

        icon:'warning',

        showCancelButton:true,

        confirmButtonColor:'#ef4444',

        cancelButtonColor:'#64748b',

        confirmButtonText:'Yes, Remove!'

    })

    .then((result)=>{

        if(result.isConfirmed){

            fetch("delete_schedule.php",{

                method:"POST",

                headers:{
                    "Content-Type":
                    "application/x-www-form-urlencoded"
                },

                body:"id="+id

            })

            .then(response=>response.text())

            .then(data=>{

                if(data.trim()==="success"){

                    let card =
                    buttonElement.closest(
                        ".schedule-card"
                    );

                    if(card){

                        card.style.transition =
                        "all .4s ease";

                        card.style.opacity = "0";

                        card.style.transform =
                        "translateX(40px)";

                        setTimeout(()=>{

                            card.remove();

                        },400);

                    }

                    Swal.fire({
                        icon:'success',
                        title:'Deleted Successfully'
                    });

                }else{

                    Swal.fire({
                        icon:'error',
                        title:'Delete Failed'
                    });

                }

            })

            .catch(error=>{

                Swal.fire({
                    icon:'error',
                    title:'System Error',
                    text:error
                });

            });

        }

    });

}

function viewSchedule(
    date,
    time,
    slot
){

    let hours = time.split(",");
    let slots = slot.split(",");

    let tableRows = "";

    hours.forEach((hour,index)=>{

        if(hour.trim() !== ""){

            tableRows += `
            <tr style="border-bottom:1px solid #f1f5f9;">

                <td style="padding:12px;">
                    <i class="far fa-clock"></i>
                    ${hour}
                </td>

                <td style="padding:12px;">
                    <i class="fas fa-users"></i>
                    ${slots[index] || 0} Patient(s)
                </td>

            </tr>
            `;

        }

    });

    Swal.fire({

        title:`
        <div style="
        text-align:left;
        font-size:20px;
        font-weight:700;
        color:#1e293b;
        ">
            <i class="fas fa-calendar-day"></i>
            ${date}
        </div>
        `,

        html:`

        <table
        style="
        width:100%;
        border-collapse:collapse;
        margin-top:15px;
        ">

            <thead>

                <tr
                style="
                background:#eff6ff;
                color:#1e3a8a;
                ">

                    <th style="padding:12px;">
                        Time Availability
                    </th>

                    <th style="padding:12px;">
                        Patient Slots
                    </th>

                </tr>

            </thead>

            <tbody>

                ${tableRows}

            </tbody>

        </table>

        `,

        width:600,
        showCloseButton:true,
        showConfirmButton:false

    });

}
function removeAllSchedules(){

    Swal.fire({
        title: 'Remove All Schedules?',
        text: 'This will permanently delete all schedule records.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, Delete All'
    })

    .then((result)=>{

        if(result.isConfirmed){

            fetch("delete_all_schedule.php",{
                method:"POST"
            })

            .then(response => response.text())

            .then(data => {

                if(data.trim() === "success"){

                    Swal.fire({
                        icon:'success',
                        title:'All Schedules Deleted'
                    })

                    .then(() => {
                        location.reload();
                    });

                }else{

                    Swal.fire({
                        icon:'error',
                        title:'Delete Failed'
                    });

                }

            });

        }

    });

}

function searchScheduleTable(){

    let input =
    document.getElementById("searchSchedule");

    let filter =
    input.value.toLowerCase();

    let rows =
    document.querySelectorAll(
    "#scheduleTableBody tr"
    );

    rows.forEach(row => {

        let text =
        row.innerText.toLowerCase();

        row.style.display =
        text.includes(filter)
        ? ""
        : "none";

    });

}