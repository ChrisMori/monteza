<?php
// Modal: Dispatch Cane Hauling Trip (deliveries/modal/dispatch-trip.php)
?>
<style>
    #dispatchTripModal .modal-content {
        background-color: var(--theme-white);
        color: var(--theme-black);
        border: 1px solid var(--theme-gray-border);
        border-radius: 14px;
    }

    #dispatchTripModal .modal-header {
        border-bottom: 1px solid var(--theme-gray-border);
        padding: 16px 22px;
    }

    #dispatchTripModal .modal-body {
        padding: 18px 22px;
        max-height: 75vh;
        overflow-y: auto;
    }

    #dispatchTripModal .modal-footer {
        border-top: 1px solid var(--theme-gray-border);
        padding: 14px 22px;
    }

    .dt-section-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--theme-green);
        margin: 14px 0 10px;
        padding-bottom: 6px;
        border-bottom: 1px solid var(--theme-gray-border);
    }

    .dt-section-label:first-child {
        margin-top: 0;
    }

    .dt-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--theme-black);
        margin-bottom: 4px;
        display: block;
    }

    .dt-calc-box {
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-gray-border);
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 13.5px;
        font-weight: 700;
        color: var(--theme-green);
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .dt-calc-sub {
        font-size: 11px;
        font-weight: 500;
        color: var(--theme-gray-text);
    }
</style>

<div class="modal fade" id="dispatchTripModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold" id="dtModalTitle" style="font-size:16px;">Dispatch Cane Hauling Trip</h5>
                    <div style="font-size:12px; color:var(--theme-gray-text);">Issue digital trip ticket, assign hauler truck, and link harvest batch to mill destination.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="dispatchTripForm">
                <input type="hidden" name="action" id="dtAction" value="dispatch">
                <input type="hidden" name="tripId" id="dtTripId" value="">
                <input type="hidden" name="cropYear" id="dtCropYear" value="">

                <div class="modal-body">
                    <!-- 1. TRIP TICKET & HARVEST ORIGIN -->
                    <div class="dt-section-label">1. Trip Ticket &amp; Harvest Origin</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="dt-label" for="dtTicketNo">Trip Ticket No.</label>
                            <input type="text" class="form-control" id="dtTicketNo" name="tripTicketNo" placeholder="Auto-generated" required>
                        </div>
                        <div class="col-md-4">
                            <label class="dt-label" for="dtDate">Dispatch Date</label>
                            <input type="date" class="form-control" id="dtDate" name="dispatchDate" required>
                        </div>
                        <div class="col-md-4">
                            <label class="dt-label" for="dtTime">Dispatch Time</label>
                            <input type="time" class="form-control" id="dtTime" name="dispatchTime" required>
                        </div>

                        <div class="col-md-6">
                            <label class="dt-label" for="dtBatchId">Linked Harvest Batch</label>
                            <select class="form-select" id="dtBatchId" name="batchId">
                                <option value="">Select Harvest Batch (optional)</option>
                                <?php foreach ($delBatches as $b): ?>
                                    <?php $bLabel = trim($b['batchCode'] . ' - ' . $b['farmName'] . ($b['fieldNum'] ? ' Field ' . $b['fieldNum'] : '')); ?>
                                    <option
                                        value="<?php echo (int) $b['batchId']; ?>"
                                        data-origin="<?php echo htmlspecialchars(trim($b['farmName'] . ($b['fieldNum'] ? ' - Field ' . $b['fieldNum'] : ''))); ?>"
                                        data-variety="<?php echo htmlspecialchars($b['variety'] ?? ''); ?>"
                                        data-cropyear="<?php echo htmlspecialchars($b['cropYear'] ?? ''); ?>"
                                        data-dest="<?php echo htmlspecialchars($b['millDestination'] ?? ''); ?>"
                                    >
                                        <?php echo htmlspecialchars($bLabel); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="dt-label" for="dtOrigin">Trip Origin (Farm &amp; Field)</label>
                            <input type="text" class="form-control" id="dtOrigin" name="tripOrigin" placeholder="e.g. Riverside - Field 04" required>
                        </div>

                        <div class="col-md-4">
                            <label class="dt-label" for="dtVariety">Sugarcane Variety</label>
                            <select class="form-select js-select2-others" id="dtVariety" name="variety" data-other-name="custom_variety" data-other-placeholder="Enter custom variety">
                                <option value="">Select variety</option>
                                <?php foreach ($delVarieties as $v): ?>
                                    <option value="<?php echo htmlspecialchars($v); ?>"><?php echo htmlspecialchars($v); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="dt-label" for="dtFieldLeader">Field Leader / Crew Gang</label>
                            <select class="form-select js-select2-others" id="dtFieldLeader" name="fieldLeader" data-other-name="custom_fieldLeader" data-other-placeholder="Enter leader / crew">
                                <option value="">Select Crew / Leader</option>
                                <?php foreach ($delCrews as $c): ?>
                                    <option value="<?php echo htmlspecialchars($c['crewName']); ?>"><?php echo htmlspecialchars($c['crewName']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="dt-label" for="dtStatus">Trip Status</label>
                            <select class="form-select" id="dtStatus" name="tripStatus">
                                <option value="In Transit to Mill">In Transit to Mill</option>
                                <option value="Loading at Field">Loading at Field</option>
                                <option value="Arrived at Weighbridge">Arrived at Weighbridge</option>
                                <option value="Verified">Verified</option>
                            </select>
                        </div>
                    </div>

                    <!-- 2. HAULER, TRUCK & DRIVER -->
                    <div class="dt-section-label">2. Hauler, Truck &amp; Driver</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="dt-label" for="dtContractor">Hauling Contractor</label>
                            <select class="form-select js-select2-others" id="dtContractor" name="haulingContractor" data-other-name="custom_haulingContractor" data-other-placeholder="Enter contractor name">
                                <option value="">Select Contractor</option>
                                <option value="Negros Trucking Corp.">Negros Trucking Corp.</option>
                                <option value="Hda. Salamanca Hauling">Hda. Salamanca Hauling</option>
                                <option value="Silay Transit">Silay Transit</option>
                                <option value="In-House Farm Fleet">In-House Farm Fleet</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="dt-label" for="dtPlateNo">Truck Plate No.</label>
                            <input type="text" class="form-control" id="dtPlateNo" name="truckPlateNo" placeholder="e.g. GHR-921 (10-Wheeler)">
                        </div>
                        <div class="col-md-4">
                            <label class="dt-label" for="dtDriver">Assigned Driver</label>
                            <input type="text" class="form-control" id="dtDriver" name="assignedDriver" placeholder="e.g. Rodolfo M. Espino">
                        </div>

                        <div class="col-md-4">
                            <label class="dt-label" for="dtTareWeight">Truck Tare Weight (Tons)</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="dtTareWeight" name="tareWeight" placeholder="0.00">
                        </div>
                        <div class="col-md-4">
                            <label class="dt-label" for="dtEstGross">Est. Gross Load (Tons)</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="dtEstGross" name="estGrossLoad" placeholder="0.00">
                        </div>
                        <div class="col-md-4">
                            <label class="dt-label">Est. Net Cane (TC)</label>
                            <div class="dt-calc-box">
                                <span id="dtEstNetDisplay">0.00 TC</span>
                                <span class="dt-calc-sub">auto-calc</span>
                            </div>
                        </div>
                    </div>

                    <!-- 3. MILL DESTINATION & WAYBILL NOTES -->
                    <div class="dt-section-label">3. Mill Destination &amp; Waybill Notes</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="dt-label" for="dtMillDest">Destination Sugar Central</label>
                            <select class="form-select js-select2-others" id="dtMillDest" name="millDestination" data-other-name="custom_millDestination" data-other-placeholder="Enter sugar central">
                                <option value="">Select Sugar Central</option>
                                <option value="Victorias Milling (VMC)">Victorias Milling (VMC)</option>
                                <option value="Hawaiian-Philippine (HPCO)">Hawaiian-Philippine (HPCO)</option>
                                <option value="Central Azucarera de La Carlota (CAC)">Central Azucarera de La Carlota (CAC)</option>
                                <option value="Lopez Sugar Corporation">Lopez Sugar Corporation</option>
                                <option value="First Farmers Holding Corp.">First Farmers Holding Corp.</option>
                                <option value="BISCOM">BISCOM</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="dt-label" for="dtWaybill">Waybill / Planter Code</label>
                            <input type="text" class="form-control" id="dtWaybill" name="waybillCode" placeholder="e.g. MONTEZA-0147 • Planter Share 70%">
                        </div>
                        <div class="col-12">
                            <label class="dt-label" for="dtRemarks">Dispatch Remarks</label>
                            <textarea class="form-control" id="dtRemarks" name="dispatchRemarks" rows="2" placeholder="Fresh cut green cane loaded, proceed directly to mill weighbridge..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="dtSubmitBtn">
                        <i class="ph ph-check"></i>
                        <span id="dtSubmitBtnText">Issue Trip Ticket</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalEl  = document.getElementById('dispatchTripModal');
        const form     = document.getElementById('dispatchTripForm');
        const batchSel = document.getElementById('dtBatchId');

        function recalcDispatchNet() {
            const tare  = parseFloat(document.getElementById('dtTareWeight').value) || 0;
            const gross = parseFloat(document.getElementById('dtEstGross').value) || 0;
            const net   = Math.max(0, gross - tare);
            document.getElementById('dtEstNetDisplay').textContent = delFmtNum(net, 2) + ' TC';
        }

        document.getElementById('dtTareWeight').addEventListener('input', recalcDispatchNet);
        document.getElementById('dtEstGross').addEventListener('input', recalcDispatchNet);

        batchSel.addEventListener('change', function () {
            const opt = batchSel.options[batchSel.selectedIndex];
            if (!opt || !opt.value) return;
            if (opt.dataset.origin) document.getElementById('dtOrigin').value = opt.dataset.origin;
            if (opt.dataset.cropyear) document.getElementById('dtCropYear').value = opt.dataset.cropyear;
            if (opt.dataset.variety && typeof window.setSelect2OthersValue === 'function') {
                window.setSelect2OthersValue('#dtVariety', opt.dataset.variety);
            }
            if (opt.dataset.dest && typeof window.setSelect2OthersValue === 'function') {
                window.setSelect2OthersValue('#dtMillDest', opt.dataset.dest);
            }
        });

        modalEl.addEventListener('shown.bs.modal', function () {
            if (typeof window.initDatePickers === 'function') {
                window.initDatePickers(modalEl);
            }
            if (typeof window.initSelect2Others === 'function') {
                window.initSelect2Others('#dtVariety', { dropdownParent: $('#dispatchTripModal'), placeholder: 'Select variety' });
                window.initSelect2Others('#dtFieldLeader', { dropdownParent: $('#dispatchTripModal'), placeholder: 'Select Crew / Leader' });
                window.initSelect2Others('#dtContractor', { dropdownParent: $('#dispatchTripModal'), placeholder: 'Select Contractor' });
                window.initSelect2Others('#dtMillDest', { dropdownParent: $('#dispatchTripModal'), placeholder: 'Select Sugar Central' });
            }
        });

        window.openAddDispatchModal = function () {
            form.reset();
            if (typeof window.resetSelect2Others === 'function') window.resetSelect2Others(modalEl);

            document.getElementById('dtAction').value = 'dispatch';
            document.getElementById('dtTripId').value = '';
            document.getElementById('dtModalTitle').textContent = 'Dispatch Cane Hauling Trip';
            document.getElementById('dtSubmitBtnText').textContent = 'Issue Trip Ticket';
            document.getElementById('dtTicketNo').value = window.delNextTicketNo || '';
            document.getElementById('dtStatus').value = 'In Transit to Mill';

            const now = new Date();
            const today = now.toISOString().slice(0, 10);
            const hhmm  = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
            if (typeof window.setDatePickerValue === 'function') window.setDatePickerValue('#dtDate', today);
            document.getElementById('dtTime').value = hhmm;

            recalcDispatchNet();
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        };

        window.openEditDispatchModal = function (tripId) {
            const row = (window.delTripsCache || []).find(r => parseInt(r.tripId, 10) === parseInt(tripId, 10));
            if (!row) return;

            form.reset();
            if (typeof window.resetSelect2Others === 'function') window.resetSelect2Others(modalEl);

            document.getElementById('dtAction').value = 'edit';
            document.getElementById('dtTripId').value = row.tripId;
            document.getElementById('dtModalTitle').textContent = 'Edit Hauling Trip — ' + row.tripTicketNo;
            document.getElementById('dtSubmitBtnText').textContent = 'Update Trip Ticket';

            document.getElementById('dtTicketNo').value = row.tripTicketNo || '';
            document.getElementById('dtBatchId').value  = row.batchId || '';
            document.getElementById('dtOrigin').value   = row.tripOrigin || '';
            document.getElementById('dtCropYear').value = row.cropYear || '';
            document.getElementById('dtPlateNo').value  = row.truckPlateNo || '';
            document.getElementById('dtDriver').value   = row.assignedDriver || '';
            document.getElementById('dtTareWeight').value = row.tareWeight || '';
            document.getElementById('dtEstGross').value = row.estGrossLoad || '';
            document.getElementById('dtWaybill').value  = row.waybillCode || '';
            document.getElementById('dtRemarks').value  = row.dispatchRemarks || '';
            document.getElementById('dtStatus').value   = row.tripStatus || 'In Transit to Mill';

            const dtParts = String(row.dispatchDateTime || '').split(' ');
            const dPart = dtParts[0] || '';
            const tPart = (dtParts[1] || '08:00').slice(0, 5);
            document.getElementById('dtTime').value = tPart;

            bootstrap.Modal.getOrCreateInstance(modalEl).show();

            setTimeout(() => {
                if (typeof window.setDatePickerValue === 'function') window.setDatePickerValue('#dtDate', dPart);
                if (typeof window.setSelect2OthersValue === 'function') {
                    window.setSelect2OthersValue('#dtVariety', row.variety || '');
                    window.setSelect2OthersValue('#dtFieldLeader', row.fieldLeader || '');
                    window.setSelect2OthersValue('#dtContractor', row.haulingContractor || '');
                    window.setSelect2OthersValue('#dtMillDest', row.millDestination || '');
                }
                recalcDispatchNet();
            }, 130);
        };

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const fd  = new FormData(form);
            const btn = document.getElementById('dtSubmitBtn');
            btn.disabled = true;

            fetch(window.DEL_API_TRIP, { method: 'POST', body: fd })
                .then(r => r.json())
                .then(res => {
                    btn.disabled = false;
                    if (res.status === 'success') {
                        bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                        showAlert('success', 'Saved', res.message);
                        window.loadHaulingTrips();
                    } else {
                        showAlert('warning', 'Validation', res.message || 'Failed to save hauling trip.');
                    }
                })
                .catch(() => {
                    btn.disabled = false;
                    showAlert('danger', 'Error', 'Network error while saving hauling trip.');
                });
        });
    });
</script>
