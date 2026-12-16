<?php
// Modal: Log Harvest Batch (production/modal/log-harvest-batch.php)
?>
<style>
    #logHarvestBatchModal .modal-content {
        background-color: var(--theme-white);
        color: var(--theme-black);
        border: 1px solid var(--theme-gray-border);
        border-radius: 14px;
    }

    #logHarvestBatchModal .modal-header {
        border-bottom: 1px solid var(--theme-gray-border);
        padding: 16px 22px;
    }

    #logHarvestBatchModal .modal-body {
        padding: 18px 22px;
        max-height: 75vh;
        overflow-y: auto;
    }

    #logHarvestBatchModal .modal-footer {
        border-top: 1px solid var(--theme-gray-border);
        padding: 14px 22px;
    }

    .hb-section-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--theme-green);
        margin: 14px 0 10px;
        padding-bottom: 6px;
        border-bottom: 1px solid var(--theme-gray-border);
    }

    .hb-section-label:first-child {
        margin-top: 0;
    }

    .hb-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--theme-black);
        margin-bottom: 4px;
        display: block;
    }

    .hb-calc-box {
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

    .hb-calc-sub {
        font-size: 11px;
        font-weight: 500;
        color: var(--theme-gray-text);
    }
</style>

<div class="modal fade" id="logHarvestBatchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold" id="hbModalTitle" style="font-size:16px;">Log Harvest Batch</h5>
                    <div style="font-size:12px; color:var(--theme-gray-text);">Record cane harvest cuts, haulage, and milling data for sugarcane batches.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="harvestBatchForm">
                <input type="hidden" name="action" id="hbAction" value="add">
                <input type="hidden" name="batchId" id="hbBatchId" value="">
                <input type="hidden" name="farmName" id="hbFarmName" value="">
                <input type="hidden" name="fieldNum" id="hbFieldNum" value="">

                <div class="modal-body">
                    <!-- 1. BATCH DETAILS -->
                    <div class="hb-section-label">1. Batch Details</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="hb-label" for="hbBatchCode">Batch ID</label>
                            <input type="text" class="form-control" id="hbBatchCode" name="batchCode" placeholder="Auto-generated" required>
                        </div>
                        <div class="col-md-4">
                            <label class="hb-label" for="hbDateLogged">Date Logged</label>
                            <input type="date" class="form-control" id="hbDateLogged" name="dateLogged" required>
                        </div>
                        <div class="col-md-4">
                            <label class="hb-label" for="hbCropYear">Crop Year</label>
                            <input type="text" class="form-control js-crop-year-picker" id="hbCropYear" name="cropYear" placeholder="YYYY-YYYY">
                        </div>

                        <div class="col-md-5">
                            <label class="hb-label" for="hbFieldId">Source Farm &amp; Field Block</label>
                            <select class="form-select" id="hbFieldId" name="fieldId" required>
                                <option value="">Select Farm &amp; Field Block</option>
                                <?php foreach ($prodFieldList as $f): ?>
                                    <?php
                                        $fLabel = trim($f['farmName'] . ' - Field ' . $f['fieldNum']);
                                        $fArea  = $f['fieldArea'] ? number_format((float) $f['fieldArea'], 2, '.', '') : '0.00';
                                        $fCy    = '';
                                        if (!empty($f['cropStage'])) {
                                            $cs = json_decode($f['cropStage'], true);
                                            if (is_array($cs) && !empty($cs['cropYear'])) $fCy = $cs['cropYear'];
                                        }
                                    ?>
                                    <option
                                        value="<?php echo (int) $f['fieldId']; ?>"
                                        data-farm="<?php echo htmlspecialchars($f['farmName']); ?>"
                                        data-fieldnum="<?php echo htmlspecialchars($f['fieldNum']); ?>"
                                        data-variety="<?php echo htmlspecialchars($f['fieldVariety'] ?? ''); ?>"
                                        data-area="<?php echo htmlspecialchars($fArea); ?>"
                                        data-cropyear="<?php echo htmlspecialchars($fCy); ?>"
                                    >
                                        <?php echo htmlspecialchars($fLabel . ' (' . $fArea . ' ha)'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="hb-label" for="hbVariety">Variety</label>
                            <select class="form-select js-select2-others" id="hbVariety" name="variety" data-other-name="custom_variety" data-other-placeholder="Enter custom variety">
                                <option value="">Select variety</option>
                                <?php foreach ($prodVarieties as $v): ?>
                                    <option value="<?php echo htmlspecialchars($v); ?>"><?php echo htmlspecialchars($v); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="hb-label" for="hbAreaCut">Area Cut (ha)</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="hbAreaCut" name="areaCut" placeholder="0.00" required>
                        </div>
                        <div class="col-md-2">
                            <label class="hb-label" for="hbTruckCount">Trucks / Trips</label>
                            <input type="text" class="form-control" id="hbTruckCount" name="haulerTruckCount" placeholder="e.g. 8 Trips">
                        </div>
                    </div>

                    <!-- 2. TONNAGE & HAULING -->
                    <div class="hb-section-label">2. Tonnage &amp; Hauling</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="hb-label" for="hbMillDestination">Mill Destination</label>
                            <select class="form-select js-select2-others" id="hbMillDestination" name="millDestination" data-other-name="custom_millDestination" data-other-placeholder="Enter mill destination">
                                <option value="">Select Mill Destination</option>
                                <option value="Victorias Milling (VMC)">Victorias Milling (VMC)</option>
                                <option value="Hawaiian-Philippine">Hawaiian-Philippine</option>
                                <option value="Central Azucarera de La Carlota">Central Azucarera de La Carlota</option>
                                <option value="Lopez Sugar Corporation">Lopez Sugar Corporation</option>
                                <option value="First Farmers Holding Corp.">First Farmers Holding Corp.</option>
                                <option value="BISCOM">BISCOM</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="hb-label" for="hbEstimatedTonnage">Estimated Tonnage (TC)</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="hbEstimatedTonnage" name="estimatedTonnage" placeholder="0.00">
                        </div>
                        <div class="col-md-4">
                            <label class="hb-label" for="hbScaleTicketTonnage">Scale Ticket Tonnage (Final TC)</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="hbScaleTicketTonnage" name="scaleTicketTonnage" placeholder="0.00">
                        </div>
                    </div>

                    <!-- 3. MILLING RESULTS & OBSERVATIONS -->
                    <div class="hb-section-label">3. Milling Results &amp; Observations</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="hb-label" for="hbMillRecovery">Mill Recovery (LKG/TC)</label>
                            <input type="number" step="0.001" min="0" class="form-control" id="hbMillRecovery" name="millRecovery" placeholder="e.g. 1.98">
                        </div>
                        <div class="col-md-4">
                            <label class="hb-label">Total Sugar Produced (LKG)</label>
                            <div class="hb-calc-box">
                                <span id="hbCalcTotalSugar">0.00</span>
                                <span class="hb-calc-sub">auto-calc</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="hb-label">Planter Split Quedan (70%)</label>
                            <div class="hb-calc-box">
                                <span id="hbCalcPlanterQuedan">0.00</span>
                                <span class="hb-calc-sub">70% share</span>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="hb-label" for="hbNotes">Notes &amp; Deliveries</label>
                            <textarea class="form-control" id="hbNotes" name="notes" rows="2" placeholder="Hauling notes, mill ticket references, cane quality observations..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="prod-btn-primary" id="hbSubmitBtn">
                        <i class="ph ph-plus"></i>
                        <span id="hbSubmitBtnText">Log Batch</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalEl = document.getElementById('logHarvestBatchModal');
        const form    = document.getElementById('harvestBatchForm');
        const fieldSel = document.getElementById('hbFieldId');

        function recalcBatchSugar() {
            const est   = parseFloat(document.getElementById('hbEstimatedTonnage').value) || 0;
            const final = parseFloat(document.getElementById('hbScaleTicketTonnage').value) || 0;
            const rec   = parseFloat(document.getElementById('hbMillRecovery').value) || 0;
            const tc    = final > 0 ? final : est;
            const total = tc * rec;
            const planter = total * 0.70;
            document.getElementById('hbCalcTotalSugar').textContent    = prodFmtNum(total, 2);
            document.getElementById('hbCalcPlanterQuedan').textContent = prodFmtNum(planter, 2);
        }

        ['hbEstimatedTonnage', 'hbScaleTicketTonnage', 'hbMillRecovery'].forEach(id => {
            document.getElementById(id).addEventListener('input', recalcBatchSugar);
        });

        fieldSel.addEventListener('change', function () {
            const opt = fieldSel.options[fieldSel.selectedIndex];
            if (!opt || !opt.value) return;
            document.getElementById('hbFarmName').value = opt.dataset.farm || '';
            document.getElementById('hbFieldNum').value = opt.dataset.fieldnum || '';
            if (opt.dataset.area) {
                document.getElementById('hbAreaCut').value = opt.dataset.area;
            }
            if (opt.dataset.variety && typeof window.setSelect2OthersValue === 'function') {
                window.setSelect2OthersValue('#hbVariety', opt.dataset.variety);
            }
            if (opt.dataset.cropyear && typeof window.setCropYearValue === 'function') {
                window.setCropYearValue('#hbCropYear', opt.dataset.cropyear);
            }
        });

        modalEl.addEventListener('shown.bs.modal', function () {
            if (typeof window.initDatePickers === 'function') {
                window.initDatePickers(modalEl);
            }
            if (typeof window.initCropYearPickers === 'function') {
                window.initCropYearPickers(modalEl);
            }
            if (typeof window.initSelect2Others === 'function') {
                window.initSelect2Others('#hbVariety', {
                    dropdownParent: $('#logHarvestBatchModal'),
                    placeholder: 'Select variety'
                });
                window.initSelect2Others('#hbMillDestination', {
                    dropdownParent: $('#logHarvestBatchModal'),
                    placeholder: 'Select Mill Destination'
                });
            }
        });

        window.openAddBatchModal = function () {
            form.reset();
            if (typeof window.resetSelect2Others === 'function') {
                window.resetSelect2Others(modalEl);
            }
            document.getElementById('hbAction').value = 'add';
            document.getElementById('hbBatchId').value = '';
            document.getElementById('hbModalTitle').textContent = 'Log Harvest Batch';
            document.getElementById('hbSubmitBtnText').textContent = 'Log Batch';
            document.getElementById('hbBatchCode').value = window.prodNextBatchCode || '';

            const today = new Date().toISOString().slice(0, 10);
            if (typeof window.setDatePickerValue === 'function') {
                window.setDatePickerValue('#hbDateLogged', today);
            }
            const yr = new Date().getFullYear();
            if (typeof window.setCropYearValue === 'function') {
                window.setCropYearValue('#hbCropYear', (yr - 1) + '-' + yr);
            }
            recalcBatchSugar();

            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        };

        window.openEditBatchModal = function (batchId) {
            const row = (window.prodBatchesCache || []).find(r => parseInt(r.batchId, 10) === parseInt(batchId, 10));
            if (!row) return;

            form.reset();
            if (typeof window.resetSelect2Others === 'function') {
                window.resetSelect2Others(modalEl);
            }

            document.getElementById('hbAction').value = 'edit';
            document.getElementById('hbBatchId').value = row.batchId;
            document.getElementById('hbModalTitle').textContent = 'Edit Harvest Batch — ' + row.batchCode;
            document.getElementById('hbSubmitBtnText').textContent = 'Update Batch';

            document.getElementById('hbBatchCode').value = row.batchCode || '';
            document.getElementById('hbFarmName').value = row.farmName || '';
            document.getElementById('hbFieldNum').value = row.fieldNum || '';
            document.getElementById('hbFieldId').value = row.fieldId || '';
            document.getElementById('hbAreaCut').value = row.areaCut || '';
            document.getElementById('hbTruckCount').value = row.haulerTruckCount || '';
            document.getElementById('hbEstimatedTonnage').value = row.estimatedTonnage || '';
            document.getElementById('hbScaleTicketTonnage').value = row.scaleTicketTonnage || '';
            document.getElementById('hbMillRecovery').value = row.millRecovery || '';
            document.getElementById('hbNotes').value = row.notes || '';

            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();

            setTimeout(() => {
                if (typeof window.setDatePickerValue === 'function') {
                    window.setDatePickerValue('#hbDateLogged', row.dateLogged || '');
                }
                if (typeof window.setCropYearValue === 'function') {
                    window.setCropYearValue('#hbCropYear', row.cropYear || '');
                }
                if (typeof window.setSelect2OthersValue === 'function') {
                    window.setSelect2OthersValue('#hbVariety', row.variety || '');
                    window.setSelect2OthersValue('#hbMillDestination', row.millDestination || '');
                }
                recalcBatchSugar();
            }, 120);
        };

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const fd = new FormData(form);
            const btn = document.getElementById('hbSubmitBtn');
            btn.disabled = true;

            fetch(window.PROD_API_BATCH, { method: 'POST', body: fd })
                .then(r => r.json())
                .then(res => {
                    btn.disabled = false;
                    if (res.status === 'success') {
                        bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                        showAlert('success', 'Saved', res.message);
                        window.loadProductionBatches();
                    } else {
                        showAlert('warning', 'Validation', res.message || 'Failed to save harvest batch.');
                    }
                })
                .catch(() => {
                    btn.disabled = false;
                    showAlert('danger', 'Error', 'Network error while saving harvest batch.');
                });
        });
    });
</script>
