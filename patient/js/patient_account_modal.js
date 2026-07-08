console.log("JS Loaded");
document.addEventListener("DOMContentLoaded", function () {

  const openBtn = document.getElementById("openPatientModal");
  const modal = document.getElementById("patientModal");

  // OPEN MODAL
  if (openBtn && modal) {
    openBtn.addEventListener("click", function (e) {
      e.preventDefault();
      modal.style.display = "flex";
    });
  }

  // CLOSE MODAL (OUTSIDE CLICK)
  window.addEventListener("click", function (e) {
    if (e.target === modal) {
      modal.style.display = "none";
    }
  });

  // AGE CALCULATION
  const birth = document.getElementById("birthdate");
  const age = document.getElementById("age");

  if (birth) {
    birth.addEventListener("change", function () {
      let b = new Date(this.value);
      let t = new Date();
      let a = t.getFullYear() - b.getFullYear();

      if (
        t.getMonth() < b.getMonth() ||
        (t.getMonth() === b.getMonth() && t.getDate() < b.getDate())
      ) {
        a--;
      }

      age.value = a;
    });
  }

  // ADDRESS ELEMENTS
  const province = document.getElementById("province");
  const city = document.getElementById("city");
  const barangay = document.getElementById("barangay");

  // LOCATION DATA (PAGADIAN ONLY)
  const locationData = {
    "Zamboanga del Sur": {
      "Pagadian City": [
        "Balangasan",
        "Balintawak",
        "Santiago",
        "San Francisco",
        "San Pedro",
        "San Jose",
        "Santa Lucia",
        "Santa Maria",
        "Tiguma",
        "Tuburan",
        "Gatas",
        "Kagawasan",
        "San Pablo",
        "White Beach",
        "Dumagoc",
        "Muricay",
        "Banale",
        "Dao",
        "Kawit",
        "Tawagan Sur",
        "Tawagan Norte",
        "Alegria",
        "Bogo",
        "Bulatok",
        "Datagan",
        "Dumalinao",
        "El Paraiso",
        "Lapidian",
        "Lumban",
        "Lourdes",
        "Napolan",
        "Poloyagan",
        "San Isidro",
        "San Roque",
        "Tulangan",
        "Upper Sibatang",
        "Lower Sibatang",
        "Kalasan",
        "Tulawan",
        "Danlugan",
        "Sta. Cruz"
      ]
    }
  };

  // LOAD PROVINCE
  Object.keys(locationData).forEach(p => {
    let opt = document.createElement("option");
    opt.value = p;
    opt.textContent = p;
    province.appendChild(opt);
  });

  // PROVINCE CHANGE → CITY
  province.addEventListener("change", function () {

    city.innerHTML = '<option value="">Select City/Municipality</option>';
    barangay.innerHTML = '<option value="">Select Barangay</option>';

    Object.keys(locationData[this.value] || {}).forEach(c => {
      let opt = document.createElement("option");
      opt.value = c;
      opt.textContent = c;
      city.appendChild(opt);
    });

  });

  // CITY CHANGE → BARANGAY
  city.addEventListener("change", function () {

    barangay.innerHTML = '<option value="">Select Barangay</option>';

    let prov = province.value;
    let cityVal = this.value;

    const barangays = (locationData[prov]?.[cityVal] || [])
      .sort((a, b) => a.localeCompare(b));

    barangays.forEach(b => {
      let opt = document.createElement("option");
      opt.value = b;
      opt.textContent = b;
      barangay.appendChild(opt);
    });

  });

});

// ======================================
// DOCTOR LOADING
// ======================================

const doctorSelect = document.getElementById("doctor_id");
console.log(doctorSelect);
const specializationInput = document.getElementById("specialization");
const appointmentDate = document.getElementById("appointment_date");
const appointmentTime = document.getElementById("appointment_time");
const availableSlot = document.getElementById("available_slot");

// LOAD DOCTORS
const pathPrefix = window.location.pathname.includes('/authentication/') ? '../patient/' : 'patient/';

fetch(pathPrefix + "ajax/get_doctors.php")
.then(res => res.json())
.then(data => {

    data.forEach(doc => {

        let option = document.createElement("option");

        option.value = doc.doctor_id;
        option.textContent = doc.doctor_name;
        option.dataset.specialization = doc.specialization;

        doctorSelect.appendChild(option);

    });

});

// DOCTOR CHANGE
doctorSelect.addEventListener("change", function(){

    let selected =
        this.options[this.selectedIndex];

    specializationInput.value =
        selected.dataset.specialization || "";

    appointmentDate.innerHTML =
        '<option value="">Select Date</option>';

    appointmentTime.innerHTML =
        '<option value="">Select Hours</option>';

    availableSlot.value = "";

    fetch(
        pathPrefix + "ajax/get_doctor_dates.php?doctor_id="
        + this.value
    )
    .then(res => res.json())
    .then(data => {

        data.forEach(date => {

            let option =
                document.createElement("option");

            option.value = date.id;
            option.textContent = date.schedule_date;

            appointmentDate.appendChild(option);

        });

    });

});

// DATE CHANGE
appointmentDate.addEventListener("change", function(){

    appointmentTime.innerHTML =
        '<option value="">Select Hours</option>';

    availableSlot.value = "";

    fetch(
        pathPrefix + "ajax/get_schedule_slots.php?date_id="
        + this.value
    )
    .then(res => res.json())
    .then(data => {
console.log(JSON.stringify(data, null, 2)); 
        data.forEach(slot => {
            

            let option =
                document.createElement("option");

            option.value = slot.id;

option.dataset.slot = slot.available;
option.dataset.status = slot.status;

if(slot.status === "Full"){

    option.textContent =
        slot.schedule_time + " (FULL)";

    option.disabled = true;

}else{

    option.textContent =
        slot.schedule_time +
        " (" + slot.available + " Available)";

}

appointmentTime.appendChild(option);

        });

    });

});

// HOUR CHANGE
appointmentTime.addEventListener("change", function(){

    let selected =
        this.options[this.selectedIndex];

availableSlot.value = selected.dataset.slot || "";

if(selected.dataset.status === "Full"){

    availableSlot.value = "0";

}

});


// CREATE ACCOUNT

const patientForm = document.getElementById("patientForm");
console.log(patientForm);
patientForm.addEventListener("submit", function(e){

    e.preventDefault();

    let formData = new FormData(this);

    fetch(pathPrefix + "ajax/create_patient_account.php",{
    method:"POST",
    body:formData
})
.then(async res => {

    const text = await res.text();

    console.log(text);

    return JSON.parse(text);

})
.then(data => {

        if(data.status === "success"){

            Swal.fire({
                icon:"success",
                title:"Account Created!",
                text:"Patient account successfully created."
            })
            .then(()=>{

                Swal.fire({
                    icon:"success",
                    title:"Appointment Submitted!",
                    text:"Waiting for staff approval."
                })
                .then(()=>{

                    location.reload();

                });

            });

        }else{

            Swal.fire({
                icon:"error",
                title:"Error",
                text:data.message
            });

        }

    });

});