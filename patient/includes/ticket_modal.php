<!-- Queue Ticket Modal Component -->
<div id="queueTicketModal" class="q-modal-overlay" style="display: none;">
    <div class="q-modal-wrapper">
        <div class="q-ticket-container">
            <!-- Ticket Header -->
            <div class="q-ticket-header">
                <div class="q-hospital-logo">
                    <i class="fas fa-hospital-user"></i>
                </div>
                <h2>MINDERO HOSPITAL</h2>
                <p class="q-ticket-subtitle">OFFICIAL APPOINTMENT QUEUE TICKET</p>
            </div>
            
            <!-- Ticket Body Info -->
            <div class="q-ticket-body">
                <div class="q-info-row">
                    <span class="q-label">Patient Name</span>
                    <span class="q-value" id="tktPatientName">-</span>
                </div>
                <div class="q-info-row">
                    <span class="q-label">Consulting Doctor</span>
                    <span class="q-value" id="tktDoctorName">-</span>
                </div>
                <div class="q-info-row">
                    <span class="q-label">Specialization</span>
                    <span class="q-value" id="tktSpecialization">-</span>
                </div>
                <div class="q-info-row">
                    <span class="q-label">Appointment Date</span>
                    <span class="q-value" id="tktDate">-</span>
                </div>
                <div class="q-info-row">
                    <span class="q-label">Time Schedule</span>
                    <span class="q-value" id="tktTime">-</span>
                </div>
            </div>

            <!-- Tear Strip / Cutouts Design -->
            <div class="q-ticket-separator">
                <div class="q-tear-left"></div>
                <div class="q-tear-line"></div>
                <div class="q-tear-right"></div>
            </div>

            <!-- Ticket Footer: Huge Queue Number -->
            <div class="q-ticket-footer">
                <p class="q-queue-label">YOUR QUEUE NUMBER</p>
                <div class="q-queue-number-box">
                    <h1 id="tktQueueNumber">-</h1>
                </div>
                <p class="q-code-label">Appointment Ref: <strong id="tktApptCode">-</strong></p>
                
                <!-- Stylized Barcode for high fidelity realism -->
                <div class="q-barcode" id="tktBarcode">
                    <!-- Javascript will insert barcode lines -->
                </div>
                
                <p class="q-screenshot-hint">
                    <i class="fas fa-camera"></i> Please screenshot or print this ticket for reference.
                </p>
            </div>
        </div>
        
        <!-- Modal Control Buttons -->
        <div class="q-modal-actions">
            <button class="q-btn q-btn-print" onclick="window.print()">
                <i class="fas fa-print"></i> Print
            </button>
            <button class="q-btn q-btn-close" id="closeQueueTicketBtn">
                <i class="fas fa-times"></i> Close
            </button>
        </div>
    </div>
</div>

<style>
/* MODAL OVERLAY */
.q-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, 0.75);
    backdrop-filter: blur(4px);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    padding: 20px;
    animation: fadeIn 0.3s ease;
}

/* WAPPER FOR ALIGNMENT */
.q-modal-wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
    max-width: 380px;
    width: 100%;
    animation: slideUp 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}

/* TICKET CONTAINER */
.q-ticket-container {
    background: #ffffff;
    border-radius: 20px;
    width: 100%;
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25);
    overflow: hidden;
    position: relative;
    border: 1px solid rgba(0, 0, 0, 0.05);
}

/* Ticket Header styles */
.q-ticket-header {
    background: linear-gradient(135deg, #032B5F 0%, #0d4a8e 100%);
    color: #ffffff;
    text-align: center;
    padding: 24px 20px 20px 20px;
}

.q-hospital-logo {
    width: 48px;
    height: 48px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0 auto 10px auto;
    font-size: 20px;
}

.q-ticket-header h2 {
    font-size: 18px;
    font-weight: 700;
    letter-spacing: 1px;
    margin-bottom: 4px;
}

.q-ticket-subtitle {
    font-size: 10px;
    letter-spacing: 1.5px;
    opacity: 0.85;
    font-weight: 600;
}

/* Ticket Body styles */
.q-ticket-body {
    padding: 24px 24px 12px 24px;
    background: #ffffff;
}

.q-info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px dashed #f0f0f0;
}

.q-info-row:last-child {
    border-bottom: none;
}

.q-label {
    font-size: 11px;
    color: #888888;
    text-transform: uppercase;
    font-weight: 600;
}

.q-value {
    font-size: 13.5px;
    color: #1e293b;
    font-weight: 700;
    text-align: right;
    max-width: 65%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Tear Line styles */
.q-ticket-separator {
    position: relative;
    height: 20px;
    background: #ffffff;
    display: flex;
    align-items: center;
    overflow: hidden;
}

.q-tear-left, .q-tear-right {
    width: 20px;
    height: 20px;
    background: rgba(15, 23, 42, 0.75); /* matches modal backdrop by default */
    border-radius: 50%;
    position: absolute;
    top: 0;
}

.q-tear-left {
    left: -10px;
}

.q-tear-right {
    right: -10px;
}

.q-tear-line {
    width: 100%;
    margin: 0 15px;
    border-bottom: 2px dashed #e2e8f0;
}

/* Ticket Footer styles */
.q-ticket-footer {
    padding: 12px 24px 24px 24px;
    text-align: center;
    background: #ffffff;
}

.q-queue-label {
    font-size: 11px;
    color: #64748b;
    font-weight: 700;
    letter-spacing: 1px;
    margin-bottom: 8px;
}

.q-queue-number-box {
    background: #f1f5f9;
    background-image: radial-gradient(#e2e8f0 1.5px, transparent 1.5px);
    background-size: 8px 8px;
    border: 2px solid #032B5F;
    border-radius: 12px;
    padding: 14px 20px;
    display: inline-block;
    min-width: 160px;
    margin-bottom: 12px;
}

.q-queue-number-box h1 {
    font-size: 32px;
    color: #032B5F;
    font-weight: 900;
    letter-spacing: 1px;
    margin: 0;
}

.q-code-label {
    font-size: 11px;
    color: #64748b;
    margin-bottom: 8px;
}

.q-code-label strong {
    color: #0f172a;
}

/* Barcode */
.q-barcode {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 38px;
    gap: 2.2px;
    margin: 12px auto;
    opacity: 0.85;
    width: 180px;
}

.q-barcode span {
    background: #0f172a;
    height: 100%;
    display: inline-block;
}

.q-screenshot-hint {
    font-size: 11px;
    color: #64748b;
    font-weight: 600;
    margin-top: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}

/* Control Buttons */
.q-modal-actions {
    display: flex;
    gap: 10px;
    width: 100%;
}

.q-btn {
    flex: 1;
    border: none;
    padding: 11px;
    font-size: 13px;
    font-weight: 700;
    border-radius: 10px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: all 0.2s ease;
}

.q-btn-print {
    background: #ffffff;
    color: #0f172a;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

.q-btn-print:hover {
    background: #f8fafc;
    transform: translateY(-1px);
}

.q-btn-close {
    background: #032B5F;
    color: #ffffff;
    box-shadow: 0 4px 6px -1px rgba(3, 43, 95, 0.2), 0 2px 4px -1px rgba(3, 43, 95, 0.1);
}

.q-btn-close:hover {
    background: #0d4a8e;
    transform: translateY(-1px);
}

.q-btn:active {
    transform: translateY(1px);
}

/* KEYFRAMES */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideUp {
    from { transform: translateY(20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

/* PRINT MEDIA QUERIES */
@media print {
    body * {
        visibility: hidden;
    }
    #queueTicketModal, #queueTicketModal *, .q-ticket-container, .q-ticket-container * {
        visibility: visible;
    }
    #queueTicketModal {
        position: absolute;
        left: 0;
        top: 0;
        background: none;
        backdrop-filter: none;
        width: 100%;
        height: auto;
        padding: 0;
        display: flex !important;
        justify-content: center;
        align-items: flex-start;
    }
    .q-modal-wrapper {
        margin-top: 50px;
    }
    .q-tear-left, .q-tear-right {
        background: #ffffff; /* hide cutouts on paper print */
        border: 1px solid #e2e8f0;
    }
    .q-modal-actions {
        display: none !important;
    }
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("queueTicketModal");
    const closeBtn = document.getElementById("closeQueueTicketBtn");
    
    // Elements to update
    const tktPatientName = document.getElementById("tktPatientName");
    const tktDoctorName = document.getElementById("tktDoctorName");
    const tktSpecialization = document.getElementById("tktSpecialization");
    const tktDate = document.getElementById("tktDate");
    const tktTime = document.getElementById("tktTime");
    const tktQueueNumber = document.getElementById("tktQueueNumber");
    const tktApptCode = document.getElementById("tktApptCode");
    const tktBarcode = document.getElementById("tktBarcode");

    // Generate randomized bar widths for realistic barcode effect
    function generateBarcode() {
        tktBarcode.innerHTML = "";
        const lineCount = 38;
        const widths = [1, 1.5, 2.5, 3.5];
        for (let i = 0; i < lineCount; i++) {
            const span = document.createElement("span");
            const w = widths[Math.floor(Math.random() * widths.length)];
            span.style.width = w + "px";
            tktBarcode.appendChild(span);
        }
    }

    // Attach event listeners to all ticket buttons
    function attachBtnListeners() {
        const ticketButtons = document.querySelectorAll(".view-ticket-btn");
        ticketButtons.forEach(btn => {
            btn.addEventListener("click", function () {
                tktPatientName.textContent = this.getAttribute("data-patient") || "-";
                tktDoctorName.textContent = this.getAttribute("data-doctor") || "-";
                tktSpecialization.textContent = this.getAttribute("data-specialization") || "-";
                tktDate.textContent = this.getAttribute("data-date") || "-";
                tktTime.textContent = this.getAttribute("data-time") || "-";
                tktQueueNumber.textContent = this.getAttribute("data-queue") || "-";
                tktApptCode.textContent = this.getAttribute("data-code") || "-";
                
                generateBarcode();
                
                // Show modal
                modal.style.display = "flex";
                document.body.style.overflow = "hidden"; // Disable background scrolling
            });
        });
    }

    attachBtnListeners();

    // Close modal handlers
    function closeModal() {
        modal.style.display = "none";
        document.body.style.overflow = "auto";
    }

    closeBtn.addEventListener("click", closeModal);
    
    // Close on overlay click
    modal.addEventListener("click", function (e) {
        if (e.target === modal) {
            closeModal();
        }
    });

    // Make it accessible for dynamic updates (e.g. if content is loaded via ajax later)
    window.initQueueTicketListeners = attachBtnListeners;
});
</script>
