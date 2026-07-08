# 🏥 Clinic Online Appointment and Queueing System

A full-featured web-based clinic management system built with **PHP** and **MySQL**, supporting patient appointment booking, doctor schedule management, staff administration, a live queue monitor, and a real-time Text-to-Speech (TTS) queue announcement system.

---

## 📋 Features

### 👤 Patient Portal
- Self-registration and login
- Browse available doctors and their specializations
- Book appointments via an interactive calendar and time-slot selector
- View and track appointment status (Pending, Approved, Cancelled)
- Receive email confirmations on booking approval/cancellation

### 🩺 Doctor Portal
- View daily patient bookings filtered by date
- **Call Patient** — mark a patient as "Now Serving" from the bookings table
- Manage personal schedule and availability

### 🧑‍💼 Staff / Admin Portal
- Manage doctor accounts, schedules, and available time slots
- Approve or cancel patient appointments
- Assign queue numbers upon appointment approval
- Add and manage patient records
- Generate appointment reports

### 📺 Queue Monitor (`queue_monitor.php`)
- Doctor-specific queue display screen
- Shows **Now Serving** patient with large queue number and name
- Lists the **waiting queue** for the day
- **TTS Voice Announcements** — auto-announces the called patient via the Web Speech API
- Customizable TTS settings (voice, pitch, rate, template) saved to `localStorage`

### 🖥️ Lobby Queue Board (`queue_lobby.php`)
- Central lobby display showing all doctors' queues in one screen
- Real-time updates via AJAX polling (5-second intervals)
- TTS announcements for each doctor's called patient
- Customizable per-display settings via TTS Settings Modal

---

## 🏗️ Tech Stack

| Layer       | Technology                          |
|-------------|-------------------------------------|
| Backend     | PHP 8.x (procedural)                |
| Database    | MySQL via MySQLi                    |
| Frontend    | HTML5, CSS3, Vanilla JavaScript     |
| Icons       | Font Awesome 6                      |
| Fonts       | Google Fonts (Inter)                |
| Email       | Resend API (via PHP helper)         |
| TTS         | Web Speech API (browser-native)     |
| Alerts      | SweetAlert2                         |
| Environment | XAMPP (Apache + MySQL)              |

---

## 📁 Project Structure

```
clinic-system/
│
├── api/                        # AJAX API endpoints
│   ├── get_live_queue.php      # Queue data for a specific doctor
│   └── get_lobby_queues.php    # Aggregated queues for all doctors
│
├── assets/
│   └── css/
│       ├── queue_monitor.css   # Styles for queue monitor screen
│       └── queue_lobby.css     # Styles for lobby board screen
│
├── authentication/             # Login / registration pages
│
├── config/
│   ├── database.php            # DB connection
│   └── email.php               # Resend email config
│
├── doctor/                     # Doctor portal
│   ├── ajax/
│   │   └── call_patient.php    # Toggle "Now Serving" patient
│   ├── patient_bookings.php    # Doctor's daily patient list + Call button
│   └── includes/sidebar.php
│
├── patient/                    # Patient portal
│   ├── css/                    # Patient-specific stylesheets
│   ├── js/                     # Patient-specific scripts
│   ├── ajax/                   # Patient AJAX endpoints
│   ├── book_appointment_view.php
│   ├── appointments.php
│   └── dashboard.php
│
├── staff/                      # Staff/Admin portal
│
├── queue_monitor.php           # Per-doctor queue display screen
├── queue_lobby.php             # Central lobby queue board
└── index.php                   # Login/home page
```

---

## ⚙️ Installation

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (PHP 8+ and MySQL)
- A web browser (Chrome/Edge recommended for TTS support)

### Steps

1. **Clone the repository** into your XAMPP `htdocs` folder:
   ```bash
   git clone https://github.com/christianloyd/Clinic-Online-Appointment-and-Queueing-System.git clinic-system
   ```

2. **Import the database:**
   - Open [phpMyAdmin](http://localhost/phpmyadmin)
   - Create a new database named `clinic_db`
   - Import `backup/clinic_db.sql`

3. **Configure the database connection:**
   - Open `config/database.php`
   - Update the credentials if necessary (default: `root` / no password)

4. **Configure email (optional):**
   - Open `config/email.php`
   - Add your [Resend](https://resend.com) API key to enable email notifications

5. **Start XAMPP** and visit:
   ```
   http://localhost/clinic-system/
   ```

---

## 🔑 Default Accounts

| Role    | Username  | Password  |
|---------|-----------|-----------|
| Staff   | `admin`   | `admin`   |
| Doctor  | *(set via staff portal)* | — |
| Patient | *(self-register)* | — |

---

## 📢 TTS Queue Announcements

The queue monitor and lobby screens support voice announcements using the browser's built-in **Web Speech API** — no external service required.

- Click the **🔊 speaker icon** on the monitor screen to open TTS Settings
- Customize: **Voice**, **Pitch**, **Rate**, and **Announcement Template**
- Use placeholders in the template:
  - `{queue_number}` — Patient's queue number
  - `{patient_name}` — Patient's full name
  - `{doctor_name}` — Doctor's name
- Settings are saved per-device via `localStorage`

> **Note:** TTS works best in **Google Chrome** or **Microsoft Edge**.

---

## 📸 Screenshots

> *Add screenshots of the queue monitor, lobby board, and patient booking pages here.*

---

## 🤝 Contributing

Pull requests are welcome. For major changes, please open an issue first to discuss what you'd like to change.

---

## 📄 License

This project is for academic and personal use. No formal license applied.
