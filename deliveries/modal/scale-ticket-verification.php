<?php
// Modal: Log Scale Ticket Verification (deliveries/modal/scale-ticket-verification.php)
?>
<style>
    #scaleTicketVerifyModal .modal-content {
        background-color: var(--theme-white);
        color: var(--theme-black);
        border: 1px solid var(--theme-gray-border);
        border-radius: 14px;
    }

    #scaleTicketVerifyModal .modal-header {
        border-bottom: 1px solid var(--theme-gray-border);
        padding: 16px 22px;
    }

    #scaleTicketVerifyModal .modal-body {
        padding: 18px 22px;
        max-height: 75vh;
        overflow-y: auto;
    }

    #scaleTicketVerifyModal .modal-footer {
        border-top: 1px solid var(--theme-gray-border);
        padding: 14px 22px;
    }

    .stv-readonly-box {
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-gray-border);
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 12.5px;
        color: var(--theme-black);
        min-height: 38px;
        display: flex;
        align-items: center;
    }

    .stv-disc-ok {
        color: var(--theme-green);
        font-weight: 700;
    }

    .stv-disc-warn {
        color: #D97706;
        font-weight: 700;
    }

    .stv-disc-err {
        color: #DC2626;
        font-weight: 700;
    }
</style>

<div class="modal fade" id="scaleTicketVerifyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold" style="font-size:16px;">Log Scale Ticket Verification</h5>
                    <div style="font-size:12px; color:var(--theme-gray-text);">Confirm weighbridge scale weights and check for transit discrepancies.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="scaleVerifyForm" enctype="multipart/form-data">
                <input type="hidden" name="action" value="verify">

                <div class="modal-body">
                    <!-- 1. Scale Ticket & Trip Details -->
                    <div class="dt-section-label">1. Scale Ticket &amp; Trip Details</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="dt-label" for="stvTripId">Scale Ticket #</label>
                            <select class="form-select" id="stvTripId" name="tripId" required>
                                <option value="">Select Trip Ticket</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="dt-label" for="stvDate">Verification Date</label>
                            <input type="date" class="form-control" id="stvDate" name="verifiedDate" required>
                        </div>
                        <div class="col-md-4">
                            <label class="dt-label" for="stvTime">Time</label>
                            <input type="time" class="form-control" id="stvTime" name="verifiedTime" required>
                        </div>

                        <div class="col-md-4">
                            <label class="dt-label">Hauler &amp; Truck</label>
                            <div class="stv-readonly-box" id="stvHaulerBox">—</div>
                        </div>
                        <div class="col-md-4">
                            <label class="dt-label">Trip Origin</label>
                            <div class="stv-readonly-box" id="stvOriginBox">—</div>
                        </div>
                        <div class="col-md-4">
                            <label class="dt-label">Mill Destination &amp; Dispatched Load</label>
                            <div class="stv-readonly-box" id="stvMillLoadBox">—</div>
                        </div>
                    </div>

                    <!-- 2. Verified Weight Data -->
                    <div class="dt-section-label">2. Verified Weight Data</div>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="dt-label" for="stvGross">Gross Weight (TC)</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="stvGross" name="verifiedGrossWeight" placeholder="0.00" required>
                        </div>
                        <div class="col-md-3">
                            <label class="dt-label" for="stvTare">Tare Weight (TC)</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="stvTare" name="verifiedTareWeight" placeholder="0.00" required>
                        </div>
                        <div class="col-md-3">
                            <label class="dt-label">Net Weight (TC)</label>
                            <div class="dt-calc-box">
                                <span id="stvNetDisplay">0.00 TC</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="dt-label">Discrepancy (TC)</label>
                            <div class="stv-readonly-box" id="stvDiscrepancyBox">
                                <span class="stv-disc-ok">±0.00 TC</span>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Verification & Notes -->
                    <div class="dt-section-label">3. Verification &amp; Notes</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="dt-label" for="stvTicketImage">Upload Scale Ticket Image</label>
                            <input type="file" class="form-control" id="stvTicketImage" name="ticketImage" accept="image/*,.pdf">
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" value="1" id="stvWeighbridge" name="weighbridgeIntegrated" checked>
                                <label class="form-check-label" for="stvWeighbridge" style="font-size:12px;">
                                    Integrated with Mill Weighbridge
                                </label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="dt-label" for="stvStatus">Verification Status</label>
                            <select class="form-select mb-2" id="stvStatus" name="verificationStatus">
                                <option value="Verified Match">Verified Match</option>
                                <option value="Minor Discrepancy">Minor Discrepancy</option>
                                <option value="Major Mismatch">Major Mismatch</option>
                            </select>

                            <label class="dt-label" for="stvVerifiedBy">Verified By</label>
                            <select class="form-select" id="stvVerifiedBy" name="verifiedBy">
                                <option value="">Select employee</option>
                                <?php foreach ($delEmployees as $emp): ?>
                                    <?php
                                        $fullName = trim(($emp['firstName'] ?? '') . ' ' . ($emp['lastName'] ?? ''));
                                        $initials = strtoupper(substr($emp['firstName'] ?? '', 0, 1) . substr($emp['lastName'] ?? '', 0, 1));
                                    ?>
                                    <option
                                        value="<?php echo htmlspecialchars($fullName); ?>"
                                        data-name="<?php echo htmlspecialchars($fullName); ?>"
                                        data-num="<?php echo htmlspecialchars($emp['employeeNum'] ?? ''); ?>"
                                        data-pos="<?php echo htmlspecialchars($emp['positionName'] ?? ''); ?>"
                                        data-img="<?php echo htmlspecialchars($emp['employeeImg'] ?? ''); ?>"
                                        data-initials="<?php echo htmlspecialchars($initials ?: 'EM'); ?>"
                                    >
                                        <?php echo htmlspecialchars($fullName); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="dt-label" for="stvNotes">Internal Notes</label>
                            <textarea class="form-control" id="stvNotes" name="verificationNotes" rows="4" placeholder="Verified Match (±0.00 TC) or discrepancy details..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="stvSubmitBtn">
                        <i class="ph ph-check-circle"></i>
                        <span>Confirm &amp; Log Verification</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalEl = document.getElementById('scaleTicketVerifyModal');
        const form    = document.getElementById('scaleVerifyForm');
        const tripSel = document.getElementById('stvTripId');
        let currentDispatchedNet = 0;

        window.populateVerifyTripDropdown = function (trips) {
            if (!tripSel) return;
            const cur = tripSel.value;
            tripSel.innerHTML = '<option value="">Select Trip Ticket</option>' + (trips || []).map(t => {
                const label = t.tripTicketNo + ' — ' + (t.tripOrigin || 'Origin') + ' (' + (t.haulingContractor || '') + ')';
                return `<option value="${t.tripId}">${delEsc(label)}</option>`;
            }).join('');
            if (cur) tripSel.value = cur;
        };

        function recalcVerifyWeights() {
            const gross = parseFloat(document.getElementById('stvGross').value) || 0;
            const tare  = parseFloat(document.getElementById('stvTare').value) || 0;
            const net   = Math.max(0, gross - tare);
            document.getElementById('stvNetDisplay').textContent = delFmtNum(net, 2) + ' TC';

            const diff = net - currentDispatchedNet;
            const absDiff = Math.abs(diff);
            const sign = diff > 0 ? '+' : (diff < 0 ? '-' : '±');
            const box = document.getElementById('stvDiscrepancyBox');

            let cls = 'stv-disc-ok';
            if (absDiff > 1.0) cls = 'stv-disc-err';
            else if (absDiff > 0.25) cls = 'stv-disc-warn';

            box.innerHTML = `<span class="${cls}">${sign}${delFmtNum(absDiff, 2)} TC</span>`;

            const stSel = document.getElementById('stvStatus');
            if (gross > 0) {
                if (absDiff <= 0.25) stSel.value = 'Verified Match';
                else if (absDiff <= 1.0) stSel.value = 'Minor Discrepancy';
                else stSel.value = 'Major Mismatch';
            }
        }

        document.getElementById('stvGross').addEventListener('input', recalcVerifyWeights);
        document.getElementById('stvTare').addEventListener('input', recalcVerifyWeights);

        tripSel.addEventListener('change', function () {
            const id = parseInt(tripSel.value, 10);
            const row = (window.delTripsCache || []).find(r => parseInt(r.tripId, 10) === id);
            if (!row) {
                currentDispatchedNet = 0;
                document.getElementById('stvHaulerBox').textContent = '—';
                document.getElementById('stvOriginBox').textContent = '—';
                document.getElementById('stvMillLoadBox').textContent = '—';
                recalcVerifyWeights();
                return;
            }

            currentDispatchedNet = parseFloat(row.estNetCane) || 0;
            document.getElementById('stvHaulerBox').textContent   = [row.haulingContractor, row.truckPlateNo].filter(Boolean).join(' • ') || '—';
            document.getElementById('stvOriginBox').textContent   = row.tripOrigin || '—';
            document.getElementById('stvMillLoadBox').textContent = (row.millDestination || '—') + ' (' + delFmtNum(currentDispatchedNet, 2) + ' TC)';

            document.getElementById('stvGross').value = row.verifiedGrossWeight !== null ? row.verifiedGrossWeight : (row.estGrossLoad || '');
            document.getElementById('stvTare').value  = row.verifiedTareWeight  !== null ? row.verifiedTareWeight  : (row.tareWeight || '');
            document.getElementById('stvNotes').value = row.verificationNotes || '';
            document.getElementById('stvWeighbridge').checked = row.weighbridgeIntegrated == 1 || row.verifiedDateTime === null;

            if (row.verifiedBy && window.jQuery) {
                $('#stvVerifiedBy').val(row.verifiedBy).trigger('change');
            }
            recalcVerifyWeights();
        });

        modalEl.addEventListener('shown.bs.modal', function () {
            if (typeof window.initDatePickers === 'function') {
                window.initDatePickers(modalEl);
            }
            if (typeof window.initEmployeeSelect2 === 'function') {
                window.initEmployeeSelect2('#stvVerifiedBy', {
                    dropdownParent: $('#scaleTicketVerifyModal'),
                    placeholder: 'Select verifier'
                });
            }
        });

        window.openScaleVerifyModal = function (tripId) {
            form.reset();
            const now = new Date();
            const today = now.toISOString().slice(0, 10);
            const hhmm  = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');

            document.getElementById('stvTime').value = hhmm;
            bootstrap.Modal.getOrCreateInstance(modalEl).show();

            setTimeout(() => {
                if (typeof window.setDatePickerValue === 'function') window.setDatePickerValue('#stvDate', today);
                if (tripId) {
                    tripSel.value = String(tripId);
                    tripSel.dispatchEvent(new Event('change'));
                } else {
                    tripSel.value = '';
                    tripSel.dispatchEvent(new Event('change'));
                }
            }, 130);
        };

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const fd  = new FormData(form);
            const btn = document.getElementById('stvSubmitBtn');
            btn.disabled = true;

            fetch(window.DEL_API_TRIP, { method: 'POST', body: fd })
                .then(r => r.json())
                .then(res => {
                    btn.disabled = false;
                    if (res.status === 'success') {
                        bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                        showAlert('success', 'Verified', res.message);
                        window.loadHaulingTrips();
                    } else {
                        showAlert('warning', 'Validation', res.message || 'Failed to log verification.');
                    }
                })
                .catch(() => {
                    btn.disabled = false;
                    showAlert('danger', 'Error', 'Network error while logging verification.');
                });
        });
    });
</script>
