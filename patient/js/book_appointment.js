document.addEventListener("DOMContentLoaded", function () {
    let selectedDoctorId = null;
    let selectedDateId = null;
    let selectedSlotId = null;

    let openDates = []; // Cached dates array from Server
    let currentYear = new Date().getFullYear();
    let currentMonth = new Date().getMonth(); // 0-11

    const calendarCard = document.getElementById("calendarCard");
    const slotsCard = document.getElementById("slotsCard");
    const calendarTitle = document.getElementById("calendarTitle");
    const calendarGrid = document.getElementById("calendarGrid");

    const docCards = document.querySelectorAll(".doctor-card");

    // Choosing a Doctor
    docCards.forEach(card => {
        card.addEventListener("click", function () {
            docCards.forEach(c => c.classList.remove("selected"));
            this.classList.add("selected");

            selectedDoctorId = this.dataset.doctorId;
            document.getElementById("form_doctor_id").value = selectedDoctorId;

            // Reset calendar states and slots
            selectedDateId = null;
            selectedSlotId = null;
            document.getElementById("form_date_id").value = "";
            document.getElementById("form_slot_id").value = "";
            document.getElementById("submitBtn").disabled = true;
            slotsCard.style.display = "none";

            // Load doctor schedulable dates list
            fetch("ajax/get_doctor_dates.php?doctor_id=" + selectedDoctorId)
                .then(res => res.json())
                .then(data => {
                    openDates = data; // structure: [{id: 3, schedule_date: "YYYY-MM-DD"}]
                    calendarCard.style.display = "block";
                    drawCalendar(currentYear, currentMonth);
                });
        });
    });

    // Calendar draw logic
    function drawCalendar(year, month) {
        // A cleaner way is using selector to delete elements with class calendar-cell:
        document.querySelectorAll(".calendar-cell").forEach(cell => cell.remove());

        const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
        calendarTitle.textContent = `${months[month]} ${year}`;

        const firstDayIdx = new Date(year, month, 1).getDay(); // Sun = 0
        const totalDays = new Date(year, month + 1, 0).getDate();

        // Inject empty cells before first day
        for (let i = 0; i < firstDayIdx; i++) {
            let cell = document.createElement("div");
            cell.className = "calendar-cell day-empty";
            calendarGrid.appendChild(cell);
        }

        // Draw month calendar cells
        for (let d = 1; d <= totalDays; d++) {
            let cell = document.createElement("div");
            cell.className = "calendar-cell";
            cell.textContent = d;

            // Format date YYYY-MM-DD
            let dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;

            // Check if open in schedules
            let matchedDate = openDates.find(o => o.schedule_date === dateStr);

            if (matchedDate) {
                cell.classList.add("day-available");
                cell.dataset.dateId = matchedDate.id;

                if (selectedDateId && selectedDateId == matchedDate.id) {
                    cell.classList.add("day-selected");
                }

                // Click event
                cell.addEventListener("click", function () {
                    document.querySelectorAll(".day-available").forEach(c => c.classList.remove("day-selected"));
                    this.classList.add("day-selected");

                    selectedDateId = this.dataset.dateId;
                    document.getElementById("form_date_id").value = selectedDateId;

                    // Reset slot selection
                    selectedSlotId = null;
                    document.getElementById("form_slot_id").value = "";
                    document.getElementById("submitBtn").disabled = true;

                    // Load slots for date
                    loadTimeSlots(selectedDateId);
                });
            } else {
                cell.classList.add("day-unavailable");
            }

            calendarGrid.appendChild(cell);
        }
    }

    // Monthly navigation controls
    document.getElementById("prevMonthBtn").addEventListener("click", function () {
        currentMonth--;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        }
        drawCalendar(currentYear, currentMonth);
    });

    document.getElementById("nextMonthBtn").addEventListener("click", function () {
        currentMonth++;
        if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }
        drawCalendar(currentYear, currentMonth);
    });

    // Time slots loader
    function loadTimeSlots(dateId) {
        const slotsGrid = document.getElementById("slotsGrid");
        slotsGrid.innerHTML = "";
        slotsCard.style.display = "block";

        fetch("ajax/get_schedule_slots.php?date_id=" + dateId)
            .then(res => res.json())
            .then(data => {
                if (data.length === 0) {
                    slotsGrid.innerHTML = `<div style="grid-column: 1/-1; text-align: center; color: rgba(255,255,255,0.5);">No hours slots scheduled.</div>`;
                    return;
                }

                data.forEach(slot => {
                    let tile = document.createElement("div");
                    tile.className = "slot-tile";
                    tile.dataset.slotId = slot.id;

                    let timeSpan = document.createElement("span");
                    timeSpan.className = "slot-time";
                    timeSpan.textContent = slot.schedule_time;

                    let badge = document.createElement("span");
                    badge.className = "slot-badge";

                    if (slot.status === "Full") {
                        tile.classList.add("full");
                        badge.textContent = "FULL";
                    } else {
                        badge.textContent = `${slot.available} Available`;

                        // Add click selection
                        tile.addEventListener("click", function () {
                            document.querySelectorAll(".slot-tile").forEach(t => t.classList.remove("selected"));
                            this.classList.add("selected");

                            selectedSlotId = this.dataset.slotId;
                            document.getElementById("form_slot_id").value = selectedSlotId;
                            document.getElementById("submitBtn").disabled = false;
                        });
                    }

                    tile.appendChild(timeSpan);
                    tile.appendChild(badge);
                    slotsGrid.appendChild(tile);
                });
            });
    }

    function submitBooking(formData) {
        fetch("ajax/book_appointment.php", {
            method: "POST",
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === "success") {
                    Swal.fire({
                        icon: "success",
                        title: "Appointment Booked!",
                        text: "Your appointment request has been submitted successfully."
                    }).then(() => {
                        window.location.href = "appointments.php";
                    });
                } else if (data.status === "warning") {
                    Swal.fire({
                        title: 'Duplicate Booking Warning',
                        text: data.message,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#2e7d32',
                        confirmButtonText: 'Yes, Proceed',
                        cancelButtonColor: '#6c757d',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            formData.append('confirm_duplicate', '1');
                            submitBooking(formData);
                        }
                    });
                } else if (data.status === "blocked") {
                    Swal.fire({
                        icon: "error",
                        title: "Booking Blocked",
                        text: data.message
                    });
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Booking Failed",
                        text: data.message
                    });
                }
            })
            .catch(() => {
                Swal.fire({
                    icon: "error",
                    title: "Server Error",
                    text: 'Unable to communicate with appointment booking server.'
                });
            });
    }

    // Submit appointment booking
    document.getElementById("bookingForm").addEventListener("submit", function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        Swal.fire({
            title: 'Confirm Appointment?',
            text: 'Book appointment for selected date and slot?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2e7d32',
            confirmButtonText: 'Book Now',
            cancelButtonColor: '#6c757d',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                submitBooking(formData);
            }
        });
    });
});
