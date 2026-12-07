<!-- Register New Employee Modal (Bootstrap modal-lg, 4-Step Wizard) -->
<style>
    #addEmployeeModal .modal-content {
        background-color: var(--theme-white);
        color: var(--theme-black);
        border: 1px solid var(--theme-gray-border);
        border-radius: 12px;
    }

    #addEmployeeModal .modal-header,
    #addEmployeeModal .modal-footer {
        border-color: var(--theme-gray-border);
    }

    #addEmployeeModal .modal-col-title {
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--theme-green);
        padding-bottom: 6px;
        margin-bottom: 10px;
        border-bottom: 1px solid var(--theme-gray-border);
    }

    #addEmployeeModal .form-label {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--theme-black);
        margin-bottom: 3px;
    }

    #addEmployeeModal .form-control,
    #addEmployeeModal .form-select {
        font-size: 13px;
        background-color: var(--theme-white);
        color: var(--theme-black);
        border-color: var(--theme-gray-border);
    }

    #addEmployeeModal .form-control:focus,
    #addEmployeeModal .form-select:focus {
        border-color: var(--theme-green);
        box-shadow: 0 0 0 0.15rem rgba(60, 134, 90, 0.2);
    }

    #addEmployeeModal .form-control.input-error,
    #addEmployeeModal .form-select.input-error {
        border-color: #DC2626 !important;
        box-shadow: 0 0 0 0.15rem rgba(220, 38, 38, 0.2) !important;
        color: #DC2626 !important;
    }

    #addEmployeeModal .form-control.input-valid,
    #addEmployeeModal .form-select.input-valid {
        border-color: #3C865A !important;
    }

    #addEmployeeModal .form-select:disabled,
    #addEmployeeModal .form-control:disabled {
        background-color: var(--theme-gray-bg) !important;
        color: var(--theme-gray-text) !important;
        cursor: not-allowed;
        opacity: 0.85;
    }

    #addEmployeeModal .wizard-steps {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--theme-gray-border);
    }

    #addEmployeeModal .wizard-step-indicator {
        flex: 1;
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        text-align: center;
    }

    #addEmployeeModal .wizard-step-indicator:not(:last-child)::after {
        content: '';
        position: absolute;
        top: 15px;
        left: calc(50% + 18px);
        width: calc(100% - 36px);
        height: 2px;
        background-color: var(--theme-gray-border);
        transition: background 0.2s ease;
    }

    #addEmployeeModal .wizard-step-indicator.done:not(:last-child)::after {
        background: var(--color-success);
    }

    #addEmployeeModal .wizard-step-indicator.done:has(+ .wizard-step-indicator.active)::after {
        background: linear-gradient(90deg, var(--color-success), var(--color-primary));
    }

    #addEmployeeModal .wizard-step-indicator.active:not(:last-child)::after {
        background: linear-gradient(90deg, var(--color-primary), var(--theme-gray-border));
    }

    #addEmployeeModal .wizard-step-num {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background-color: var(--theme-white);
        border: 2px solid var(--theme-gray-border);
        color: var(--theme-gray-text);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
        position: relative;
        z-index: 1;
        transition: all 0.2s ease;
    }

    #addEmployeeModal .wizard-step-indicator.active .wizard-step-num {
        background-color: var(--color-primary);
        border-color: var(--color-primary);
        color: #FFFFFF;
        box-shadow: 0 0 0 4px var(--color-primary-soft);
    }

    #addEmployeeModal .wizard-step-indicator.done .wizard-step-num {
        background-color: var(--color-success);
        border-color: var(--color-success);
        color: #FFFFFF;
    }

    #addEmployeeModal .wizard-step-label {
        font-size: 11px;
        font-weight: 600;
        color: var(--theme-gray-text);
        transition: color 0.2s ease;
    }

    #addEmployeeModal .wizard-step-indicator.active .wizard-step-label {
        color: var(--color-primary);
    }

    #addEmployeeModal .wizard-step-indicator.done .wizard-step-label {
        color: var(--color-success);
    }

    #addEmployeeModal .wizard-pane {
        display: none;
    }

    #addEmployeeModal .wizard-pane.active {
        display: block;
    }

    .wage-type-toggle {
        display: flex;
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-gray-border);
        border-radius: 30px;
        padding: 3px;
        gap: 4px;
        margin-bottom: 12px;
    }

    .wage-type-toggle input[type="radio"] {
        display: none;
    }

    .wage-type-toggle label {
        flex: 1;
        text-align: center;
        padding: 7px 10px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
        color: var(--theme-gray-text);
        cursor: pointer;
        margin: 0;
        transition: all 0.18s ease;
    }

    .wage-type-toggle input[type="radio"]:checked + label {
        background-color: var(--theme-green);
        color: #FFFFFF;
        box-shadow: 0 2px 6px rgba(60, 134, 90, 0.3);
    }

    .emp-photo-uploader {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }

    .emp-photo-circle {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background-color: var(--theme-gray-bg);
        border: 2px dashed var(--theme-gray-border);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        color: var(--theme-gray-text);
        font-size: 44px;
        position: relative;
        cursor: pointer;
        transition: border-color 0.15s ease;
    }

    .emp-photo-circle:hover {
        border-color: var(--theme-green);
    }

    .emp-photo-circle img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: none;
    }

    .emp-photo-actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .emp-photo-btn {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-white);
        color: var(--theme-black);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .emp-photo-btn:hover {
        border-color: var(--theme-green);
        color: var(--theme-green);
    }

    .emp-photo-btn.remove {
        color: #DC2626;
    }

    .emp-photo-btn.remove:hover {
        background-color: #FEE2E2;
        border-color: #DC2626;
    }

    .emp-id-display {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 600;
        color: var(--theme-gray-text);
        margin-bottom: 8px;
    }

    .emp-id-badge {
        background-color: var(--theme-green-light);
        color: var(--theme-green);
        padding: 2px 10px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 12px;
    }

    @media (max-width: 600px) {
        #addEmployeeModal .wizard-step-label {
            font-size: 9.5px;
        }

        .wage-type-toggle {
            flex-direction: column;
            border-radius: 12px;
        }

        .wage-type-toggle label {
            border-radius: 8px;
        }
    }
</style>

<div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="addEmployeeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header py-2 px-3">
                <h6 class="modal-title fw-bold d-flex align-items-center gap-2" id="addEmployeeModalLabel">
                    <i class="ph ph-user-plus" style="color: var(--theme-green); font-size: 18px;"></i>
                    <span>Register New Employee</span>
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-3">
                <!-- 4-Step Wizard Stepper -->
                <div class="wizard-steps" id="empWizardSteps">
                    <div class="wizard-step-indicator active" data-step="1">
                        <span class="wizard-step-num">1</span>
                        <span class="wizard-step-label">Basic Profile</span>
                    </div>
                    <div class="wizard-step-indicator" data-step="2">
                        <span class="wizard-step-num">2</span>
                        <span class="wizard-step-label">Farm Role &amp; Gang</span>
                    </div>
                    <div class="wizard-step-indicator" data-step="3">
                        <span class="wizard-step-num">3</span>
                        <span class="wizard-step-label">Compliance IDs</span>
                    </div>
                    <div class="wizard-step-indicator" data-step="4">
                        <span class="wizard-step-num">4</span>
                        <span class="wizard-step-label">Wage &amp; Pay</span>
                    </div>
                </div>

                <form id="addEmployeeForm">
                    <!-- Step 1: Basic Profile & Emergency Contact -->
                    <div class="wizard-pane active" data-step="1">
                        <div class="modal-col-title">Step 1: Basic Profile &amp; Emergency Contact</div>

                        <div class="row g-3 align-items-center mb-2">
                            <!-- Left: Circular ID Photo Upload -->
                            <div class="col-12 col-md-6 d-flex justify-content-center">
                                <div class="emp-photo-uploader">
                                    <label class="form-label mb-0">ID Picture</label>
                                    <input type="file" id="empPhotoInput" name="empPhoto" accept="image/*" hidden>
                                    <div class="emp-photo-circle" id="empPhotoCircle" title="Upload ID picture">
                                        <i class="ph ph-user" id="empPhotoPlaceholder"></i>
                                        <img id="empPhotoPreview" alt="Employee ID Picture">
                                    </div>
                                    <div class="emp-photo-actions">
                                        <button type="button" class="emp-photo-btn" id="empPhotoUploadBtn" title="Upload / Update Photo">
                                            <i class="ph ph-camera"></i>
                                        </button>
                                        <button type="button" class="emp-photo-btn remove d-none" id="empPhotoRemoveBtn" title="Remove Photo">
                                            <i class="ph ph-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Right: Name Fields (1 per row) -->
                            <div class="col-12 col-md-6">
                                <input type="hidden" id="empCode" name="empCode" value="EMP-006">

                                <div class="row g-2">
                                    <div class="col-12">
                                        <label class="form-label" for="empFirstName">First Name</label>
                                        <input type="text" class="form-control" id="empFirstName" name="empFirstName" placeholder="Enter first name">
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label" for="empLastName">Last Name</label>
                                        <input type="text" class="form-control" id="empLastName" name="empLastName" placeholder="Enter last name">
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label" for="empNickname">Nickname / Alias</label>
                                        <input type="text" class="form-control" id="empNickname" name="empNickname" placeholder="Enter nickname">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-3" style="border-color: var(--theme-gray-border); opacity: 1;">

                        <div class="modal-col-title" style="border-bottom: none; margin-bottom: 6px; padding-bottom: 0;">Contact Information</div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center justify-content-between">
                                    <label class="form-label" for="empMobile">Mobile Number</label>
                                    <span id="empMobileStatus" style="font-size: 11px; font-weight: 600;"></span>
                                </div>
                                <input type="text" inputmode="numeric" class="form-control" id="empMobile" name="mobileNumber" placeholder="Enter mobile number" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex align-items-center justify-content-between">
                                    <label class="form-label" for="empEmail">Email Address</label>
                                    <span id="empEmailStatus" style="font-size: 11px; font-weight: 600;"></span>
                                </div>
                                <input type="email" class="form-control" id="empEmail" name="emailAddress" placeholder="Enter email address">
                            </div>

                            <div class="col-12">
                                <label class="form-label" for="empAddress">Home Address</label>
                                <textarea class="form-control" id="empAddress" name="empAddress" rows="2" placeholder="Enter home address"></textarea>
                            </div>
                        </div>

                        <hr class="my-3" style="border-color: var(--theme-gray-border); opacity: 1;">

                        <div class="modal-col-title" style="border-bottom: none; margin-bottom: 6px; padding-bottom: 0;">Emergency Contact</div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label" for="empEmergencyName">Contact Name</label>
                                <input type="text" class="form-control" id="empEmergencyName" name="empEmergencyName" placeholder="Enter contact name">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="empEmergencyMobile">Mobile Number</label>
                                <input type="text" inputmode="numeric" class="form-control" id="empEmergencyMobile" name="empEmergencyMobile" placeholder="Enter mobile number" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Farm Role & Gang Assignment -->
                    <div class="wizard-pane" data-step="2">
                        <div class="modal-col-title">Step 2: Farm Role &amp; Gang Assignment</div>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label class="form-label" for="empDepartment">Department</label>
                                <select class="form-select" id="empDepartment" name="empDepartment">
                                    <option value="" selected>Select department</option>
                                    <option value="Field Operations">Field Operations</option>
                                    <option value="Agronomy">Agronomy</option>
                                    <option value="Logistics &amp; Fleet">Logistics &amp; Fleet</option>
                                    <option value="Administration">Administration</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label" for="empRole">Job Role / Position</label>
                                <select class="form-select" id="empRole" name="empRole" disabled>
                                    <option value="" selected>Select department first</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label" for="empLocation">Base Location / Farm</label>
                                <select class="form-select" id="empLocation" name="empLocation">
                                    <option value="" selected>Select farm location</option>
                                    <option value="Riverside Farm">Riverside Farm</option>
                                    <option value="All Farms (HQ)">All Farms (HQ)</option>
                                    <option value="Logistics &amp; Fleet">Logistics &amp; Fleet</option>
                                    <option value="Main Bodega">Main Bodega</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label" for="empGang">Assigned Crew / Gang</label>
                                <select class="form-select" id="empGang" name="empGang">
                                    <option value="" selected>Select crew / gang</option>
                                    <option value="Gang 01 - A. Magbanua">Gang 01 - A. Magbanua</option>
                                    <option value="Gang 02 - R. Cruz">Gang 02 - R. Cruz</option>
                                    <option value="Unassigned">Unassigned</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label" for="empDateHired">Date Hired</label>
                                <input type="date" class="form-control" id="empDateHired" name="empDateHired">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label" for="empStatus">Employment Status</label>
                                <select class="form-select" id="empStatus" name="empStatus">
                                    <option value="" selected>Select status</option>
                                    <option value="Regular">Regular</option>
                                    <option value="Seasonal">Seasonal</option>
                                    <option value="Probationary">Probationary</option>
                                    <option value="Contractual">Contractual</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Government Compliance IDs -->
                    <div class="wizard-pane" data-step="3">
                        <div class="modal-col-title">Step 3: Government Compliance IDs <span class="text-muted fw-normal text-none">(Optional on Day 1)</span></div>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label class="form-label" for="empSss">SSS No.</label>
                                <input type="text" class="form-control" id="empSss" name="empSss" placeholder="00-0000000-0">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label" for="empPhilhealth">PhilHealth No.</label>
                                <input type="text" class="form-control" id="empPhilhealth" name="empPhilhealth" placeholder="00-000000000-0">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label" for="empPagibig">Pag-IBIG No.</label>
                                <input type="text" class="form-control" id="empPagibig" name="empPagibig" placeholder="0000-0000-0000">
                            </div>
                        </div>
                    </div>

                    <!-- Step 4: Wage & Compensations -->
                    <div class="wizard-pane" data-step="4">
                        <div class="modal-col-title">Step 4: Wage &amp; Compensations (Philippine Standard)</div>

                        <div class="wage-type-toggle">
                            <input type="radio" name="wageType" id="wageDaily" value="Daily" checked>
                            <label for="wageDaily">Daily (WO VI-30: &#8369;565)</label>

                            <input type="radio" name="wageType" id="wagePakyaw" value="Pakyaw">
                            <label for="wagePakyaw">Pakyaw / Task Basis</label>

                            <input type="radio" name="wageType" id="wageMonthly" value="Monthly">
                            <label for="wageMonthly">Monthly Salary</label>
                        </div>

                        <div class="row g-2">
                            <div class="col-md-4">
                                <label class="form-label" for="empRate" id="empRateLabel">Default Day Rate</label>
                                <input type="text" class="form-control" id="empRate" name="empRate" placeholder="Enter rate (e.g., 565.00)">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label" for="empPayoutMethod">Payout Method</label>
                                <select class="form-select" id="empPayoutMethod" name="empPayoutMethod">
                                    <option value="" selected>Select payout method</option>
                                    <option value="Cash Envelope at Farm">Cash Envelope at Farm</option>
                                    <option value="GCash">GCash</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label" for="empAccountNo">GCash / Bank Account No.</label>
                                <input type="text" class="form-control" id="empAccountNo" name="empAccountNo" placeholder="Enter GCash or bank no.">
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer py-2 px-3 d-flex justify-content-between">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline d-none" id="empWizardPrevBtn">Previous</button>
                    <button type="button" class="btn btn-success" id="empWizardNextBtn">Next</button>
                    <button type="button" class="btn btn-success d-none" id="empWizardSaveBtn">Register</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        let currentStep = 1;
        const totalSteps = 4;
        const indicators = document.querySelectorAll('#empWizardSteps .wizard-step-indicator');
        const panes = document.querySelectorAll('#addEmployeeForm .wizard-pane');
        const prevBtn = document.getElementById('empWizardPrevBtn');
        const nextBtn = document.getElementById('empWizardNextBtn');
        const saveBtn = document.getElementById('empWizardSaveBtn');
        const modalEl = document.getElementById('addEmployeeModal');

        function showStep(step) {
            currentStep = Math.max(1, Math.min(totalSteps, step));

            indicators.forEach(function (el) {
                const s = parseInt(el.getAttribute('data-step'), 10);
                el.classList.toggle('active', s === currentStep);
                el.classList.toggle('done', s < currentStep);
            });

            panes.forEach(function (pane) {
                const s = parseInt(pane.getAttribute('data-step'), 10);
                pane.classList.toggle('active', s === currentStep);
            });

            prevBtn.classList.toggle('d-none', currentStep === 1);
            nextBtn.classList.toggle('d-none', currentStep === totalSteps);
            saveBtn.classList.toggle('d-none', currentStep !== totalSteps);
        }

        const EMP_API = '<?php echo WEB_ROOT; ?>human-resources/api/employee.php';
        const empMobileInput  = document.getElementById('empMobile');
        const empEmailInput   = document.getElementById('empEmail');
        const empMobileStatus = document.getElementById('empMobileStatus');
        const empEmailStatus  = document.getElementById('empEmailStatus');

        let mobileTaken    = false;
        let emailTaken     = false;
        let emailInvalid   = false;
        let mobileTimer    = null;
        let emailTimer     = null;
        let mobileCheckSeq = 0;
        let emailCheckSeq  = 0;
        const emailRegex   = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        function setAvailabilityStatus(el, inputEl, state, text) {
            el.textContent = text || '';
            inputEl.classList.remove('input-error', 'input-valid');
            if (state === 'available') {
                el.style.color = '#3C865A';
                inputEl.classList.add('input-valid');
            } else if (state === 'taken' || state === 'invalid') {
                el.style.color = '#DC2626';
                inputEl.classList.add('input-error');
            } else {
                el.style.color = 'var(--theme-gray-text)';
            }
        }

        function checkAvailability(type, value) {
            const val = value.trim();
            const statusEl = type === 'mobile' ? empMobileStatus : empEmailStatus;
            const inputEl  = type === 'mobile' ? empMobileInput  : empEmailInput;

            const seq = (type === 'mobile') ? (++mobileCheckSeq) : (++emailCheckSeq);

            if (!val) {
                if (type === 'mobile') mobileTaken = false;
                if (type === 'email') { emailTaken = false; emailInvalid = false; }
                setAvailabilityStatus(statusEl, inputEl, '', '');
                return;
            }

            if (type === 'email' && !emailRegex.test(val)) {
                emailInvalid = true;
                emailTaken = false;
                setAvailabilityStatus(statusEl, inputEl, 'invalid', 'Invalid email');
                return;
            }

            if (type === 'email') emailInvalid = false;
            setAvailabilityStatus(statusEl, inputEl, 'checking', 'Checking...');

            const minDelay = new Promise(function (resolve) { setTimeout(resolve, 1000); });
            const req = fetch(EMP_API + '?check=' + encodeURIComponent(type) + '&value=' + encodeURIComponent(val))
                .then(function (r) { return r.json(); });

            Promise.all([req, minDelay])
                .then(function (results) {
                    const currentSeq = (type === 'mobile') ? mobileCheckSeq : emailCheckSeq;
                    if (seq !== currentSeq) return;

                    const res = results[0];
                    if (res.status === 'success') {
                        if (res.available) {
                            if (type === 'mobile') mobileTaken = false;
                            if (type === 'email') emailTaken = false;
                            setAvailabilityStatus(statusEl, inputEl, 'available', 'Available');
                        } else {
                            if (type === 'mobile') mobileTaken = true;
                            if (type === 'email') emailTaken = true;
                            setAvailabilityStatus(statusEl, inputEl, 'taken', 'Taken');
                        }
                    }
                })
                .catch(function () {
                    const currentSeq = (type === 'mobile') ? mobileCheckSeq : emailCheckSeq;
                    if (seq !== currentSeq) return;
                    setAvailabilityStatus(statusEl, inputEl, '', '');
                });
        }

        empMobileInput.addEventListener('input', function () {
            clearTimeout(mobileTimer);
            mobileTimer = setTimeout(function () {
                checkAvailability('mobile', empMobileInput.value);
            }, 400);
        });
        empMobileInput.addEventListener('blur', function () {
            clearTimeout(mobileTimer);
            checkAvailability('mobile', empMobileInput.value);
        });

        empEmailInput.addEventListener('input', function () {
            clearTimeout(emailTimer);
            emailTimer = setTimeout(function () {
                checkAvailability('email', empEmailInput.value);
            }, 400);
        });
        empEmailInput.addEventListener('blur', function () {
            clearTimeout(emailTimer);
            checkAvailability('email', empEmailInput.value);
        });

        function canProceedFromStep1() {
            if (mobileTaken) {
                showAlert('warning', 'Mobile Number Taken', 'This mobile number is already registered. Please use another one.');
                return false;
            }
            if (emailInvalid) {
                showAlert('warning', 'Invalid Email', 'Please enter a valid email address.');
                return false;
            }
            if (emailTaken) {
                showAlert('warning', 'Email Address Taken', 'This email address is already registered. Please use another one.');
                return false;
            }
            return true;
        }

        prevBtn.addEventListener('click', function () {
            showStep(currentStep - 1);
        });

        nextBtn.addEventListener('click', function () {
            if (currentStep === 1 && !canProceedFromStep1()) return;
            showStep(currentStep + 1);
        });

        indicators.forEach(function (el) {
            el.addEventListener('click', function () {
                const targetStep = parseInt(el.getAttribute('data-step'), 10);
                if (currentStep === 1 && targetStep > 1 && !canProceedFromStep1()) return;
                showStep(targetStep);
            });
        });

        modalEl.addEventListener('hidden.bs.modal', function () {
            showStep(1);
            mobileTaken = false;
            emailTaken = false;
            emailInvalid = false;
            setAvailabilityStatus(empMobileStatus, empMobileInput, '', '');
            setAvailabilityStatus(empEmailStatus, empEmailInput, '', '');
        });

        // Circular ID Photo Upload / Update / Remove
        const photoInput = document.getElementById('empPhotoInput');
        const photoCircle = document.getElementById('empPhotoCircle');
        const photoPreview = document.getElementById('empPhotoPreview');
        const photoPlaceholder = document.getElementById('empPhotoPlaceholder');
        const photoUploadBtn = document.getElementById('empPhotoUploadBtn');
        const photoRemoveBtn = document.getElementById('empPhotoRemoveBtn');

        function triggerPhotoUpload() {
            photoInput.click();
        }

        photoCircle.addEventListener('click', triggerPhotoUpload);
        photoUploadBtn.addEventListener('click', triggerPhotoUpload);

        photoInput.addEventListener('change', function () {
            const file = photoInput.files && photoInput.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                photoPreview.src = e.target.result;
                photoPreview.style.display = 'block';
                photoPlaceholder.style.display = 'none';
                photoRemoveBtn.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });

        photoRemoveBtn.addEventListener('click', function () {
            photoInput.value = '';
            photoPreview.src = '';
            photoPreview.style.display = 'none';
            photoPlaceholder.style.display = 'block';
            photoRemoveBtn.classList.add('d-none');
        });

        // Submit Register New Employee -> human-resources/api/employee.php
        saveBtn.addEventListener('click', function () {
            const form = document.getElementById('addEmployeeForm');
            const firstName = document.getElementById('empFirstName').value.trim();
            const lastName  = document.getElementById('empLastName').value.trim();

            if (!firstName || !lastName) {
                showAlert('danger', 'Error', 'First Name and Last Name are required.');
                showStep(1);
                return;
            }

            if (!canProceedFromStep1()) {
                showStep(1);
                return;
            }

            const formData = new FormData(form);
            saveBtn.disabled = true;
            const origText = saveBtn.textContent;
            saveBtn.textContent = 'Saving...';

            fetch('<?php echo WEB_ROOT; ?>human-resources/api/employee.php', {
                method: 'POST',
                body: formData
            })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.status === 'success') {
                        const modalInst = bootstrap.Modal.getInstance(modalEl);
                        if (modalInst) modalInst.hide();
                        form.reset();
                        photoInput.value = '';
                        photoPreview.src = '';
                        photoPreview.style.display = 'none';
                        photoPlaceholder.style.display = 'block';
                        photoRemoveBtn.classList.add('d-none');
                        if (typeof window.loadEmployees === 'function') {
                            window.loadEmployees();
                        }
                        showAlert('success', 'Success', res.message);
                    } else {
                        showAlert('danger', 'Error', res.message || 'Failed to register employee.');
                    }
                })
                .catch(function () {
                    showAlert('danger', 'Error', 'Something went wrong while registering the employee.');
                })
                .finally(function () {
                    saveBtn.disabled = false;
                    saveBtn.textContent = origText;
                });
        });
    })();
</script>
