<?php
include("config/database.php");

// Get default date from query parameters or default to today's date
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
    <title><?php echo htmlspecialchars($clinic_name); ?> - Central Queue Board</title>
    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/queue_lobby.css">
</head>
<body>

    <!-- Header containing logo, dynamic clock, and status dot -->
    <header>
        <a href="queue_lobby.php" class="header-logo">
            <i class="fas fa-microscope"></i>
            <h1><?php echo htmlspecialchars($clinic_name); ?></h1>
        </a>
        
        <div class="header-controls">
            <button class="btn-settings" onclick="openTTSModal()" title="Voice Announcer Settings">
                <i class="fas fa-volume-up"></i>
            </button>
            <div class="header-time">
                <div class="refresh-tag">
                    <div class="dot-indicator"></div>
                    <span>Auto-Syncing Queues</span>
                </div>
                <div>
                    <div id="clock">00:00:00 AM</div>
                    <div id="dateStr">Wednesday, July 08, 2026</div>
                </div>
            </div>
        </div>
    </header>

    <div class="lobby-container">
        
        <!-- Lobby Action / Filter Bar -->
        <div class="lobby-bar">
            <div class="lobby-title">
                <h2>Central Queue Dashboard</h2>
                <p>Real-time queue distribution board for all clinic examination rooms.</p>
            </div>

            <div class="lobby-links">
                <a href="queue_monitor.php?date=<?php echo htmlspecialchars($date); ?>" class="btn-link">
                    <i class="fas fa-desktop"></i> Individual Room Monitor
                </a>
                
                <div class="date-filter-box">
                    <label for="monDate">Lobby Date:</label>
                    <input type="date" id="monDate" value="<?php echo htmlspecialchars($date); ?>">
                    <button onclick="applyDate()">Change Date</button>
                </div>
            </div>
        </div>

        <!-- Central Grid Container -->
        <div id="lobbyGrid" class="lobby-grid">
            <div style="grid-column: 1 / -1; display:flex; justify-content: center; height: 300px; align-items:center; color: var(--text-muted);">
                <div style="text-align: center;">
                    <i class="fas fa-spinner fa-spin" style="font-size: 40px; margin-bottom: 12px; color: var(--primary);"></i>
                    <p>Loading center dashboard queue feeds...</p>
                </div>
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
                <textarea id="ttsTemplate" class="form-control" rows="3">Queue number {queue_number}, please proceed to Room Doctor {doctor_name}</textarea>
                <small style="color:var(--text-muted); font-size:11px;">Available tags: {queue_number}, {patient_name}, {doctor_name}</small>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="testTTSVoice()"><i class="fas fa-play"></i> Test Voice</button>
                <div style="flex:1;"></div>
                <button class="btn btn-primary" onclick="saveTTSConfig()">Save Defaults</button>
            </div>
        </div>
    </div>

    <!-- Date selector code -->
    <script>
        function applyDate() {
            let dateVal = document.getElementById("monDate").value;
            window.location.href = "queue_lobby.php?date=" + dateVal;
        }
    </script>

    <!-- AJAX updates script -->
    <script>
        const checkDate = "<?php echo $date; ?>";
        // TTS State dictionary: { doctor_id: appointment_id }
        let lastServedDict = {};
        let availableVoices = [];

        function updateLobbyBoard() {
            fetch(`api/get_lobby_queues.php?date=${checkDate}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Lobby connection error');
                    }
                    return response.json();
                })
                .then(data => {
                    const grid = document.getElementById("lobbyGrid");
                    
                    if (data.status !== "success" || !data.queues || data.queues.length === 0) {
                        grid.innerHTML = `
                            <div style="grid-column: 1 / -1; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 60px 20px; color: var(--text-muted); text-align: center; gap: 15px;">
                                <i class="fas fa-database" style="font-size: 50px; opacity:0.3;"></i>
                                <h3>No Doctor Scheduing or Accounts Found</h3>
                                <p>Ensure at least one doctor is registered on the system before viewing the lobby queue.</p>
                            </div>
                        `;
                        return;
                    }

                    let gridHtml = "";

                    data.queues.forEach(q => {
                        let innerHtml = "";
                        let statusClass = q.status === "available" ? "available" : "not-available";
                        let statusText = q.status === "available" ? "Active" : "Closed";
                        let statusPillClass = q.status === "available" ? "active" : "closed";
                        let avatarHtml = q.profile_photo 
                            ? `<img src="${q.profile_photo}" alt="Dr. ${escapeHtml(q.doctor_name)}" style="width:100%; height:100%; border-radius:50%; object-fit:cover;">` 
                            : `<i class="fas fa-user-md"></i>`;

                        // Header Portion
                        let cardHeader = `
                            <div class="column-header">
                                <div class="column-header-info">
                                    <div class="column-avatar">
                                        ${avatarHtml}
                                    </div>
                                    <div class="column-doctor-details">
                                        <h4>Dr. ${escapeHtml(q.doctor_name)}</h4>
                                        <p>${escapeHtml(q.specialization)}</p>
                                    </div>
                                </div>
                                <span class="status-pill ${statusPillClass}">${statusText}</span>
                            </div>
                        `;

                        if (q.status === "not_available") {
                            // Render Closed Room layout
                            innerHtml = `
                                ${cardHeader}
                                <div class="column-not-available-state">
                                    <i class="far fa-calendar-times"></i>
                                    <h5>Room Closed</h5>
                                    <p>Doctor is not scheduled or available on this room today.</p>
                                </div>
                            `;
                        } else {
                            // Render Active Room layout
                            let servingHtml = "";
                            if (q.now_serving) {
                                servingHtml = `
                                    <div class="column-now-serving">
                                        <div class="now-serving-title">Now Serving</div>
                                        <div class="now-serving-badge-number">${escapeHtml(q.now_serving.queue_number)}</div>
                                        <div class="now-serving-patient-name">${escapeHtml(q.now_serving.patient_name)}</div>
                                        <div class="now-serving-time-slot">${escapeHtml(q.now_serving.time_slot)}</div>
                                    </div>
                                `;
                            } else {
                                servingHtml = `
                                    <div class="column-now-serving">
                                        <div class="now-serving-title">Now Serving</div>
                                        <div class="now-serving-empty">-- --</div>
                                        <div class="now-serving-patient-name" style="color:var(--text-muted); font-weight: normal; font-size:13px;">No Patient in Room</div>
                                    </div>
                                `;
                            }

                            let waitHtml = "";
                            if (q.waiting_list && q.waiting_list.length > 0) {
                                waitHtml += `<div class="waiting-list-title">Next In Line (${q.waiting_list.length})</div>`;
                                q.waiting_list.forEach(pat => {
                                    waitHtml += `
                                        <div class="lobby-queue-row">
                                            <span class="lobby-queue-badge">${escapeHtml(pat.queue_number)}</span>
                                            <span class="lobby-queue-patient">${escapeHtml(pat.patient_name)}</span>
                                            <span class="lobby-queue-time">${escapeHtml(pat.time_slot)}</span>
                                        </div>
                                    `;
                                });
                            } else {
                                waitHtml = `
                                    <div class="lobby-queue-empty">
                                        <i class="far fa-check-circle"></i>
                                        <p>No waiting patients remaining in queue.</p>
                                    </div>
                                `;
                            }

                            innerHtml = `
                                ${cardHeader}
                                ${servingHtml}
                                <div class="column-waiting-list">
                                    ${waitHtml}
                                </div>
                            `;
                        }

                        gridHtml += `
                            <div class="doctor-column-card ${statusClass}">
                                ${innerHtml}
                            </div>
                        `;

                        // TTS Trigger Logic for this Doctor
                        if (q.status === "available" && q.now_serving) {
                            let currId = q.now_serving.appointment_id;
                            let docId = q.doctor_id;
                            if (lastServedDict[docId] !== undefined && lastServedDict[docId] !== currId) {
                                // New patient called in this room
                                triggerTTSAnnouncement(
                                    q.now_serving.queue_number,
                                    q.now_serving.patient_name,
                                    q.doctor_name
                                );
                            }
                            lastServedDict[docId] = currId;
                        } else if (q.status === "available" && !q.now_serving) {
                            // Reset tracking for empty queue so it calls when next person populated
                            lastServedDict[q.doctor_id] = null;
                        }

                    });

                    grid.innerHTML = gridHtml;
                })
                .catch(error => {
                    console.error('Lobby fetch connection error:', error);
                    const grid = document.getElementById("lobbyGrid");
                    grid.innerHTML = `
                        <div style="grid-column: 1 / -1; display:flex; flex-direction:column; align-items:center; justify-content:center; padding: 60px 10px; color: var(--warning); gap:15px; text-align:center;">
                            <i class="fas fa-exclamation-triangle" style="font-size: 50px;"></i>
                            <h3>Syncing Connection Interrupted</h3>
                            <button onclick="updateLobbyBoard()" style="background:var(--primary); color:var(--primary-dark); font-weight:700; border:none; padding:10px 20px; border-radius:30px; cursor:pointer;">
                                <i class="fas fa-sync"></i> Reconnect Dashboard
                            </button>
                        </div>
                    `;
                });
        }

        // HTML escaping
        function escapeHtml(str) {
            if(!str) return '';
            return str
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        // Periodic triggers
        updateLobbyBoard();
        setInterval(updateLobbyBoard, 5000); // sync every 5 seconds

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
            let utterThis = new SpeechSynthesisUtterance(text);
            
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
            
            // Queue it to speech
            synth.speak(utterThis);
        }

        // Init Config on script load
        loadTTSConfig();
        populateVoiceList();
    </script>

    <!-- Clock / Date script -->
    <script>
        function updateClock() {
            const now = new Date();
            let hours = now.getHours();
            let minutes = now.getMinutes();
            let seconds = now.getSeconds();
            const ampm = hours >= 12 ? 'PM' : 'AM';
            
            hours = hours % 12;
            hours = hours ? hours : 12;
            minutes = minutes < 10 ? '0'+minutes : minutes;
            seconds = seconds < 10 ? '0'+seconds : seconds;
            
            const timeStr = `${hours}:${minutes}:${seconds} ${ampm}`;
            document.getElementById('clock').textContent = timeStr;

            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const dateStr = now.toLocaleDateString('en-US', options);
            document.getElementById('dateStr').textContent = dateStr;
        }
        
        setInterval(updateClock, 1000);
        updateClock();
    </script>
</body>
</html>
