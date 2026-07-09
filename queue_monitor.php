<?php
include("config/database.php");

// Get doctor_id and date from query parameters
$doctor_id = isset($_GET['doctor_id']) ? intval($_GET['doctor_id']) : 0;
$date = isset($_GET['date']) ? mysqli_real_escape_string($conn, $_GET['date']) : date('Y-m-d');

// Fetch dynamic clinic settings
$settings_query = mysqli_query($conn, "SELECT clinic_name FROM clinic_settings ORDER BY id DESC LIMIT 1");
$clinic_name = "Mindero Clinic";
if ($settings_query && mysqli_num_rows($settings_query) > 0) {
    $settings = mysqli_fetch_assoc($settings_query);
    $clinic_name = $settings['clinic_name'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($clinic_name); ?> - Live Queue Monitor</title>
    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/queue_monitor.css">
</head>
<body>

    <!-- Header containing logo and dynamic clock -->
    <header>
        <a href="queue_monitor.php" class="header-logo">
            <i class="fas fa-microscope"></i>
            <h1><?php echo htmlspecialchars($clinic_name); ?></h1>
        </a>
        <div class="header-right">
            <button class="btn-settings" onclick="openTTSModal()" title="Voice Announcer Settings">
                <i class="fas fa-volume-up"></i>
            </button>
            <div class="header-time">
                <div id="clock">00:00:00 AM</div>
                <div id="dateStr">Wednesday, July 08, 2026</div>
            </div>
        </div>
    </header>

    <?php if ($doctor_id == 0): 
        // ----------------- DOCTOR SELECTION VIEW -----------------
        $sqlDoctors = mysqli_query($conn, "SELECT doctor_id, doctor_name, specialization, profile_photo FROM doctors ORDER BY doctor_name ASC");
    ?>
        <div class="selection-container">
            <div class="selection-title">
                <h2>Live Queue Monitors</h2>
                <p>Select a doctor's examination room monitor to view current live patient slots.</p>
            </div>

            <div class="date-filter-box">
                <label for="monDate">Monitoring Date:</label>
                <input type="date" id="monDate" value="<?php echo htmlspecialchars($date); ?>">
                <button onclick="applyDate()">Change Date</button>
            </div>

            <div class="doctor-grid">
                <?php while($doc = mysqli_fetch_assoc($sqlDoctors)): 
                    $photo_path = $doc['profile_photo'];
                    $full_photo_uri = !empty($photo_path) && file_exists("uploads/doctors/".$photo_path) ? "uploads/doctors/".$photo_path : "";
                ?>
                    <a href="queue_monitor.php?doctor_id=<?php echo $doc['doctor_id']; ?>&date=<?php echo htmlspecialchars($date); ?>" class="doctor-card">
                        <div class="doc-avatar">
                            <?php if(!empty($full_photo_uri)): ?>
                                <img src="<?php echo $full_photo_uri; ?>" alt="<?php echo htmlspecialchars($doc['doctor_name']); ?>" style="width:100%; height:100%; border-radius:50%; object-fit:cover;">
                            <?php else: ?>
                                <i class="fas fa-user-md"></i>
                            <?php endif; ?>
                        </div>
                        <h4 class="doc-name">Dr. <?php echo htmlspecialchars($doc['doctor_name']); ?></h4>
                        <span class="doc-spec"><?php echo htmlspecialchars($doc['specialization']); ?></span>
                        <div class="btn-view-monitor">
                            View Room Monitor
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>
        
        <script>
            function applyDate() {
                let dateVal = document.getElementById("monDate").value;
                window.location.href = "queue_monitor.php?date=" + dateVal;
            }
        </script>

    <?php else: 
        // ----------------- ROOM QUEUE MONITOR VIEW -----------------
    ?>
        <div class="monitor-container">
            <div class="monitor-back-bar">
                <a href="queue_monitor.php?date=<?php echo htmlspecialchars($date); ?>" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Change Doctor / Room
                </a>
                <div class="refresh-status">
                    <div class="dot-indicator"></div>
                    <span>Live Queue Syncing</span>
                </div>
            </div>

            <!-- This wrapper is populated dynamically by JS on page load & interval -->
            <div id="liveMonitorArea" style="flex: 1; display:flex;">
                <div style="margin: auto; text-align:center; color: var(--text-muted);">
                    <i class="fas fa-spinner fa-spin" style="font-size: 40px; margin-bottom: 10px;"></i>
                    <p>Connecting to database & loading queue data...</p>
                </div>
            </div>
        </div>

        <!-- TTS SETTINGS MODAL -->
        <div id="ttsModal" class="modal-overlay">
            <div class="modal-content">
                <div class="modal-header">
                    <h3><i class="fas fa-bullhorn"></i> Voice Announcer Settings</h3>
                    <button class="btn-close-modal" onclick="closeTTSModal()"><i class="fas fa-times"></i></button>
                </div>
                
                <div class="form-group">
                    <label>Enable Voice Announcements</label>
                    <select id="ttsEnable" class="form-control">
                        <option value="true">Enabled</option>
                        <option value="false">Disabled</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Voice Selection</label>
                    <select id="ttsVoice" class="form-control"></select>
                </div>

                <div class="form-group" style="display:flex; gap:15px;">
                    <div style="flex: 1;">
                        <label>Rate / Speed (<span id="rateVal">1.0</span>)</label>
                        <input type="range" id="ttsRate" min="0.5" max="2" step="0.1" value="1.0" oninput="document.getElementById('rateVal').innerText = this.value">
                    </div>
                    <div style="flex: 1;">
                        <label>Pitch (<span id="pitchVal">1.0</span>)</label>
                        <input type="range" id="ttsPitch" min="0" max="2" step="0.1" value="1.0" oninput="document.getElementById('pitchVal').innerText = this.value">
                    </div>
                </div>

                <div class="form-group">
                    <label>Announcement Template</label>
                    <textarea id="ttsTemplate" class="form-control" rows="3">Queue number {queue_number}, please proceed to Doctor {doctor_name}</textarea>
                    <small style="color:var(--text-muted); font-size:11px;">Available tags: {queue_number}, {patient_name}, {doctor_name}</small>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" onclick="testTTSVoice()"><i class="fas fa-play"></i> Test Voice</button>
                    <div style="flex:1;"></div>
                    <button class="btn btn-primary" onclick="saveTTSConfig()">Save Defaults</button>
                </div>
            </div>
        </div>

        <script>
            // Store Query parameters
            const doctorId = <?php echo $doctor_id; ?>;
            const checkDate = "<?php echo $date; ?>";
            
            // TTS State variables
            let lastServedId = null;
            let availableVoices = [];

            // Fetch function to call get_live_queue.php
            function updateQueueMonitor() {
                fetch(`api/get_live_queue.php?doctor_id=${doctorId}&date=${checkDate}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        const area = document.getElementById("liveMonitorArea");
                        
                        if (data.status === "error") {
                            area.innerHTML = `
                                <div class="not-available-card">
                                    <i class="fas fa-calendar-times"></i>
                                    <h2>Error Occurred</h2>
                                    <p>${data.message}</p>
                                    <a href="queue_monitor.php?date=${checkDate}" class="btn-large">
                                        <i class="fas fa-chevron-left"></i> Go Back
                                    </a>
                                </div>
                            `;
                            return;
                        }

                        if (data.status === "not_available") {
                            // Show Not Available
                            area.innerHTML = `
                                <div class="not-available-card">
                                    <i class="fas fa-calendar-times"></i>
                                    <h2>Dr. ${escapeHtml(data.doctor_name)}</h2>
                                    <p class="doc-spec" style="margin-top:-10px; margin-bottom: 20px;">${escapeHtml(data.specialization)}</p>
                                    <p>The Doctor is <strong>NOT AVAILABLE</strong> on this date (${escapeHtml(data.date)}).</p>
                                    <p style="font-size: 13px; margin-top:-15px;">Please check other dates or coordinate with the front desk receptionist for rescheduling.</p>
                                    <a href="queue_monitor.php?date=${checkDate}" class="btn-large">
                                        <i class="fas fa-chevron-left"></i> Back to Doctors
                                    </a>
                                </div>
                            `;
                            return;
                        }

                        // We have available data! Render Layout
                        let nowServingHtml = "";
                        if (data.now_serving) {
                            nowServingHtml = `
                                <div class="serving-label">Now Serving</div>
                                <div class="serving-number">${escapeHtml(data.now_serving.queue_number)}</div>
                                <div class="serving-patient">${escapeHtml(data.now_serving.patient_name)}</div>
                                <div class="serving-time">
                                    <i class="far fa-clock"></i> Scheduled: ${escapeHtml(data.now_serving.time_slot)}
                                </div>
                            `;
                        } else {
                            nowServingHtml = `
                                <div class="serving-label">Now Serving</div>
                                <div class="serving-number" style="font-size: 60px; color: var(--text-muted); margin: 30px 0; text-shadow:none;">-- --</div>
                                <div class="serving-patient" style="color: var(--text-muted);">No Patients in Queue</div>
                                <div style="height: 38px;"></div>
                            `;
                        }

                        let waitingListHtml = "";
                        if (data.waiting_list && data.waiting_list.length > 0) {
                            data.waiting_list.forEach((patient, index) => {
                                waitingListHtml += `
                                    <div class="queue-row">
                                        <div class="queue-row-left">
                                            <div class="queue-badge">${escapeHtml(patient.queue_number)}</div>
                                            <div>
                                                <div class="queue-patient-name">${escapeHtml(patient.patient_name)}</div>
                                            </div>
                                        </div>
                                        <div class="queue-time">
                                            <i class="far fa-clock"></i> ${escapeHtml(patient.time_slot)}
                                        </div>
                                    </div>
                                `;
                            });
                        } else {
                            waitingListHtml = `
                                <div class="queue-empty-state">
                                    <i class="far fa-smile"></i>
                                    <p>No upcoming patients remaining in the queue for this doctor today.</p>
                                </div>
                            `;
                        }

                        // Determine Doctor Photo
                        let avatarHtml = `<i class="fas fa-user-md"></i>`;
                        if (data.profile_photo) {
                            avatarHtml = `<img src="${data.profile_photo}" alt="Dr. ${escapeHtml(data.doctor_name)}" style="width:100%; height:100%; border-radius:50%; object-fit:cover;">`;
                        }

                        area.innerHTML = `
                            <div class="monitor-layout">
                                <!-- NOW SERVING CARD -->
                                <div class="serving-card">
                                    <div class="serving-doctor-info">
                                        <div class="doc-avatar">
                                            ${avatarHtml}
                                        </div>
                                        <div class="serving-doctor-text">
                                            <h3>Dr. ${escapeHtml(data.doctor_name)}</h3>
                                            <p>${escapeHtml(data.specialization)}</p>
                                        </div>
                                    </div>
                                    ${nowServingHtml}
                                </div>

                                <!-- WAITING QUEUE LIST -->
                                <div class="waiting-card">
                                    <div class="waiting-header">
                                        <h3><i class="fas fa-list-ol"></i> Waiting Queue</h3>
                                        <span>Total: ${data.waiting_list ? data.waiting_list.length : 0} Patient(s)</span>
                                    </div>
                                    <div class="waiting-list-container">
                                        ${waitingListHtml}
                                    </div>
                                </div>
                            </div>
                        `;

                        // TTS Trigger Logic
                        if (data.now_serving) {
                            let currServedId = data.now_serving.appointment_id;
                            if (lastServedId !== null && lastServedId !== currServedId) {
                                // A new patient was called!
                                triggerTTSAnnouncement(
                                    data.now_serving.queue_number, 
                                    data.now_serving.patient_name, 
                                    data.doctor_name
                                );
                            }
                            // Save state
                            lastServedId = currServedId;
                        } else {
                            // Empty queue room resets the trigger ID
                            lastServedId = null;
                        }

                    })
                    .catch(error => {
                        console.error('Error fetching live queue:', error);
                        const area = document.getElementById("liveMonitorArea");
                        area.innerHTML = `
                            <div class="not-available-card">
                                <i class="fas fa-exclamation-triangle" style="font-size:80px; color: var(--warning); margin-bottom: 25px;"></i>
                                <h2 style="color:var(--warning);">Connection Lost</h2>
                                <p>Failed to sync live queue from clinic server. Please check network connectivity.</p>
                                <button onclick="updateQueueMonitor()" class="btn-large" style="border:none; cursor:pointer;">
                                    <i class="fas fa-sync"></i> Retry Connection
                                </button>
                            </div>
                        `;
                    });
            }

            // Simple HTML escape function to prevent XSS
            function escapeHtml(str) {
                if(!str) return '';
                return str
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;")
                    .replace(/"/g, "&quot;")
                    .replace(/'/g, "&#039;");
            }

            // Run updates
            updateQueueMonitor();
            setInterval(updateQueueMonitor, 5000); // Polling every 5 seconds

            // ----------------------------------------------------
            // TEXT-TO-SPEECH (TTS) CONFIG & SYNTHESIS LOGIC
            // ----------------------------------------------------
            let synth = window.speechSynthesis;

            function populateVoiceList() {
                availableVoices = synth.getVoices();
                let voiceSelect = document.getElementById("ttsVoice");
                voiceSelect.innerHTML = '';
                
                availableVoices.forEach((voice, i) => {
                    let option = document.createElement("option");
                    option.textContent = `${voice.name} (${voice.lang})`;
                    if (voice.default) option.textContent += " -- DEFAULT";
                    option.setAttribute("data-lang", voice.lang);
                    option.setAttribute("data-name", voice.name);
                    voiceSelect.appendChild(option);
                });

                // Auto-select saved voice if any
                let savedVoice = localStorage.getItem("ttsVoiceName");
                if (savedVoice) {
                    for(let i=0; i < voiceSelect.options.length; i++) {
                        if (voiceSelect.options[i].getAttribute("data-name") === savedVoice) {
                            voiceSelect.selectedIndex = i;
                            break;
                        }
                    }
                }
            }

            if (speechSynthesis.onvoiceschanged !== undefined) {
                speechSynthesis.onvoiceschanged = populateVoiceList;
            }

            function loadTTSConfig() {
                if (localStorage.getItem("ttsEnable") !== null) {
                    document.getElementById("ttsEnable").value = localStorage.getItem("ttsEnable");
                }
                if (localStorage.getItem("ttsRate")) {
                    document.getElementById("ttsRate").value = localStorage.getItem("ttsRate");
                    document.getElementById("rateVal").innerText = localStorage.getItem("ttsRate");
                }
                if (localStorage.getItem("ttsPitch")) {
                    document.getElementById("ttsPitch").value = localStorage.getItem("ttsPitch");
                    document.getElementById("pitchVal").innerText = localStorage.getItem("ttsPitch");
                }
                if (localStorage.getItem("ttsTemplate")) {
                    document.getElementById("ttsTemplate").value = localStorage.getItem("ttsTemplate");
                }
            }

            function saveTTSConfig() {
                localStorage.setItem("ttsEnable", document.getElementById("ttsEnable").value);
                localStorage.setItem("ttsRate", document.getElementById("ttsRate").value);
                localStorage.setItem("ttsPitch", document.getElementById("ttsPitch").value);
                localStorage.setItem("ttsTemplate", document.getElementById("ttsTemplate").value);
                
                let voiceSelect = document.getElementById("ttsVoice");
                let selectedOption = voiceSelect.options[voiceSelect.selectedIndex];
                if (selectedOption) {
                    localStorage.setItem("ttsVoiceName", selectedOption.getAttribute("data-name"));
                }
                closeTTSModal();
            }

            function openTTSModal() {
                populateVoiceList();
                loadTTSConfig();
                document.getElementById("ttsModal").classList.add("active");
            }

            function closeTTSModal() {
                document.getElementById("ttsModal").classList.remove("active");
            }

            function triggerTTSAnnouncement(queueNumber, patientName, doctorName) {
                // Must be enabled
                if (localStorage.getItem("ttsEnable") === "false") return;
                
                let templateStr = localStorage.getItem("ttsTemplate") || document.getElementById("ttsTemplate").value;
                let textToSpeak = templateStr
                    .replace("{queue_number}", queueNumber)
                    .replace("{patient_name}", patientName)
                    .replace("{doctor_name}", doctorName);
                
                speakText(textToSpeak);
            }

            function testTTSVoice() {
                // Read from modal directly without saving
                let templateStr = document.getElementById("ttsTemplate").value;
                let textToSpeak = templateStr
                    .replace("{queue_number}", "A M 9 0 0 1")
                    .replace("{patient_name}", "John Doe")
                    .replace("{doctor_name}", "Smith");

                speakText(textToSpeak, true);
            }

            function speakText(text, bypassSave = false) {
                if (synth.speaking) {
                    console.error("speechSynthesis.speaking");
                    // Wait or cancel? Let's just push to queue.
                }

                let utterThis = new SpeechSynthesisUtterance(text);
                
                // Get config logic
                let targetVoiceName = bypassSave ? 
                    document.getElementById("ttsVoice").options[document.getElementById("ttsVoice").selectedIndex]?.getAttribute("data-name") : 
                    localStorage.getItem("ttsVoiceName");

                if (availableVoices.length === 0) availableVoices = synth.getVoices();

                if (targetVoiceName) {
                    let sVoice = availableVoices.find(v => v.name === targetVoiceName);
                    if (sVoice) utterThis.voice = sVoice;
                }
                
                utterThis.pitch = bypassSave ? parseFloat(document.getElementById("ttsPitch").value) : parseFloat(localStorage.getItem("ttsPitch") || 1);
                utterThis.rate = bypassSave ? parseFloat(document.getElementById("ttsRate").value) : parseFloat(localStorage.getItem("ttsRate") || 1);
                
                synth.speak(utterThis);
            }

            // Init Config on script load
            loadTTSConfig();
            populateVoiceList();
        </script>
    <?php endif; ?>

    <!-- Clock / Date script -->
    <script>
        function updateClock() {
            const now = new Date();
            let hours = now.getHours();
            let minutes = now.getMinutes();
            let seconds = now.getSeconds();
            const ampm = hours >= 12 ? 'PM' : 'AM';
            
            hours = hours % 12;
            hours = hours ? hours : 12; // the hour '0' should be '12'
            minutes = minutes < 10 ? '0'+minutes : minutes;
            seconds = seconds < 10 ? '0'+seconds : seconds;
            
            const timeStr = `${hours}:${minutes}:${seconds} ${ampm}`;
            document.getElementById('clock').textContent = timeStr;

            // Date String
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const dateStr = now.toLocaleDateString('en-US', options);
            document.getElementById('dateStr').textContent = dateStr;
        }
        
        setInterval(updateClock, 1000);
        updateClock();
    </script>
</body>
</html>
