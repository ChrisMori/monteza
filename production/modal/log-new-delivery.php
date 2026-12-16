<?php
// Modal: Log New Cane Delivery (production/modal/log-new-delivery.php)
?>
<style>
    #logNewDeliveryModal .modal-content {
        background-color: var(--theme-white);
        color: var(--theme-black);
        border: 1px solid var(--theme-gray-border);
        border-radius: 14px;
    }

    #logNewDeliveryModal .modal-header {
        border-bottom: 1px solid var(--theme-gray-border);
        padding: 16px 22px;
    }

    #logNewDeliveryModal .modal-body {
        padding: 18px 22px;
        max-height: 75vh;
        overflow-y: auto;
    }

    #logNewDeliveryModal .modal-footer {
        border-top: 1px solid var(--theme-gray-border);
        padding: 14px 22px;
    }

    .del-field-info {
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-gray-border);
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 12.5px;
        min-height: 38px;
        display: flex;
        align-items: center;
        gap: 12px;
        color: var(--theme-black);
    }

    .del-sig-wrap {
        border: 1px dashed var(--theme-gray-border);
        border-radius: 8px;
        background-color: #FFFFFF;
        position: relative;
        overflow: hidden;
    }

    .del-sig-canvas {
        width: 100%;
        height: 110px;
        display: block;
        cursor: crosshair;
        touch-action: none;
    }

    .del-sig-clear {
        position: absolute;
        top: 6px;
        right: 6px;
        border: 1px solid #E5E7EB;
        background: #FFFFFF;
        color: #374151;
        font-size: 11px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 6px;
        cursor: pointer;
    }

    .del-sig-clear:hover {
        background: #F3F4F6;
    }
</style>

<div class="modal fade" id="logNewDeliveryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold" id="delModalTitle" style="font-size:16px;">Log New Cane Delivery</h5>
                    <div style="font-size:12px; color:var(--theme-gray-text);">Record scale ticket weight, deductions, and driver verification.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="caneDeliveryForm" enctype="multipart/form-data">
                <input type="hidden" name="action" id="delAction" value="add">
                <input type="hidden" name="deliveryId" id="delDeliveryId" value="">
                <input type="hidden" name="driverSignature" id="delDriverSignature" value="">

                <div class="modal-body">
                    <!-- 1. Delivery & Scale Ticket Details -->
                    <div class="hb-section-label">1. Delivery &amp; Scale Ticket Details</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="hb-label" for="delScaleTicketNum">Scale Ticket #</label>
                            <input type="text" class="form-control" id="delScaleTicketNum" name="scaleTicketNum" placeholder="Auto-generated" required>
                        </div>
                        <div class="col-md-4">
                            <label class="hb-label" for="delDate">Delivery Date</label>
                            <input type="date" class="form-control" id="delDate" name="deliveryDate" required>
                        </div>
                        <div class="col-md-4">
                            <label class="hb-label" for="delTime">Time</label>
                            <input type="time" class="form-control" id="delTime" name="deliveryTime" required>
                        </div>

                        <div class="col-md-4">
                            <label class="hb-label" for="delTruckHauler">Truck / Hauler</label>
                            <select class="form-select js-select2-others" id="delTruckHauler" name="truckHauler" data-other-name="custom_truckHauler" data-other-placeholder="Enter truck # / driver">
                                <option value="">Select Truck / Hauler</option>
                                <option value="T-05 - Pedro Garcia">T-05 - Pedro Garcia</option>
                                <option value="T-01 - Mario Santos">T-01 - Mario Santos</option>
                                <option value="T-08 - Juan Dela Cruz">T-08 - Juan Dela Cruz</option>
                                <option value="T-12 - Roberto Reyes">T-12 - Roberto Reyes</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="hb-label" for="delGrossWeight">Gross Weight (TC)</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="delGrossWeight" name="grossWeight" placeholder="0.00" required>
                        </div>
                        <div class="col-md-2">
                            <label class="hb-label" for="delDeductions">Deductions (TC)</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="delDeductions" name="deductions" placeholder="0.00" value="0">
                        </div>
                        <div class="col-md-3">
                            <label class="hb-label">Net Weight (TC)</label>
                            <div class="hb-calc-box">
                                <span id="delNetWeightDisplay">0.00 TC</span>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Associated Harvest Batch & Field -->
                    <div class="hb-section-label">2. Associated Harvest Batch &amp; Field</div>
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="hb-label" for="delBatchId">Select Harvest Batch</label>
                            <select class="form-select" id="delBatchId" name="batchId" required>
                                <option value="">Select Harvest Batch</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="hb-label">Field Details</label>
                            <div class="del-field-info" id="delFieldDetailsBox">
                                <span style="color:var(--theme-gray-text);">Select a batch</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="hb-label" for="delDestination">Destination</label>
                            <select class="form-select js-select2-others" id="delDestination" name="destination" data-other-name="custom_destination" data-other-placeholder="Enter destination">
                                <option value="">Select Mill Destination</option>
                                <option value="Victorias Milling (VMC)">Victorias Milling (VMC)</option>
                                <option value="Hawaiian-Philippine">Hawaiian-Philippine</option>
                                <option value="Central Azucarera de La Carlota">Central Azucarera de La Carlota</option>
                                <option value="Lopez Sugar Corporation">Lopez Sugar Corporation</option>
                                <option value="First Farmers Holding Corp.">First Farmers Holding Corp.</option>
                                <option value="BISCOM">BISCOM</option>
                            </select>
                        </div>
                    </div>

                    <!-- 3. Verification & Notes -->
                    <div class="hb-section-label">3. Verification &amp; Notes</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="hb-label" for="delTicketImage">Upload Scale Ticket Image</label>
                            <input type="file" class="form-control" id="delTicketImage" name="ticketImage" accept="image/*,.pdf">
                            <div class="mt-2">
                                <label class="hb-label" for="delStatus">Status</label>
                                <select class="form-select" id="delStatus" name="deliveryStatus">
                                    <option value="Verified">Verified</option>
                                    <option value="Pending">Pending</option>
                                    <option value="Rejected">Rejected</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="hb-label">Driver Signature</label>
                            <div class="del-sig-wrap">
                                <canvas id="delSigCanvas" class="del-sig-canvas" width="280" height="110"></canvas>
                                <button type="button" class="del-sig-clear" id="btnClearSig">Clear</button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="hb-label" for="delInternalNotes">Internal Notes</label>
                            <textarea class="form-control" id="delInternalNotes" name="internalNotes" rows="4" placeholder="Trash deduction notes, weighbridge remarks..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="prod-btn-primary" id="delSubmitBtn">
                        <i class="ph ph-check"></i>
                        <span id="delSubmitBtnText">Save &amp; Log Delivery</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalEl = document.getElementById('logNewDeliveryModal');
        const form    = document.getElementById('caneDeliveryForm');
        const batchSel = document.getElementById('delBatchId');

        // Signature Pad
        const canvas = document.getElementById('delSigCanvas');
        const ctx    = canvas.getContext('2d');
        let drawing  = false;
        let hasSig   = false;

        function getSigPos(e) {
            const rect = canvas.getBoundingClientRect();
            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
            const clientY = e.touches ? e.touches[0].clientY : e.clientY;
            return {
                x: (clientX - rect.left) * (canvas.width / rect.width),
                y: (clientY - rect.top) * (canvas.height / rect.height)
            };
        }

        function startDraw(e) {
            drawing = true;
            hasSig = true;
            const pos = getSigPos(e);
            ctx.beginPath();
            ctx.moveTo(pos.x, pos.y);
        }

        function moveDraw(e) {
            if (!drawing) return;
            e.preventDefault();
            const pos = getSigPos(e);
            ctx.lineWidth = 2;
            ctx.lineCap = 'round';
            ctx.strokeStyle = '#111827';
            ctx.lineTo(pos.x, pos.y);
            ctx.stroke();
        }

        function endDraw() {
            drawing = false;
        }

        canvas.addEventListener('mousedown', startDraw);
        canvas.addEventListener('mousemove', moveDraw);
        window.addEventListener('mouseup', endDraw);
        canvas.addEventListener('touchstart', startDraw, { passive: false });
        canvas.addEventListener('touchmove', moveDraw, { passive: false });
        window.addEventListener('touchend', endDraw);

        function clearSignature() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            hasSig = false;
            document.getElementById('delDriverSignature').value = '';
        }

        document.getElementById('btnClearSig').addEventListener('click', clearSignature);

        function recalcNetWeight() {
            const gross = parseFloat(document.getElementById('delGrossWeight').value) || 0;
            const ded   = parseFloat(document.getElementById('delDeductions').value) || 0;
            const net   = Math.max(0, gross - ded);
            document.getElementById('delNetWeightDisplay').textContent = prodFmtNum(net, 2) + ' TC';
        }

        document.getElementById('delGrossWeight').addEventListener('input', recalcNetWeight);
        document.getElementById('delDeductions').addEventListener('input', recalcNetWeight);

        batchSel.addEventListener('change', function () {
            const opt = batchSel.options[batchSel.selectedIndex];
            const box = document.getElementById('delFieldDetailsBox');
            if (!opt || !opt.value) {
                box.innerHTML = '<span style="color:var(--theme-gray-text);">Select a batch</span>';
                return;
            }
            const v = opt.dataset.variety || '—';
            const a = opt.dataset.area ? (prodFmtNum(opt.dataset.area, 2) + ' ha') : '—';
            box.innerHTML = '<span><strong>' + prodEsc(v) + '</strong></span><span>' + prodEsc(a) + '</span>';

            if (opt.dataset.dest && typeof window.setSelect2OthersValue === 'function') {
                window.setSelect2OthersValue('#delDestination', opt.dataset.dest);
            }
        });

        modalEl.addEventListener('shown.bs.modal', function () {
            if (typeof window.initDatePickers === 'function') {
                window.initDatePickers(modalEl);
            }
            if (typeof window.initSelect2Others === 'function') {
                window.initSelect2Others('#delTruckHauler', {
                    dropdownParent: $('#logNewDeliveryModal'),
                    placeholder: 'Select Truck / Hauler'
                });
                window.initSelect2Others('#delDestination', {
                    dropdownParent: $('#logNewDeliveryModal'),
                    placeholder: 'Select Mill Destination'
                });
            }
        });

        window.openAddDeliveryModal = function (preselectBatchId) {
            form.reset();
            clearSignature();
            if (typeof window.resetSelect2Others === 'function') {
                window.resetSelect2Others(modalEl);
            }

            document.getElementById('delAction').value = 'add';
            document.getElementById('delDeliveryId').value = '';
            document.getElementById('delModalTitle').textContent = 'Log New Cane Delivery';
            document.getElementById('delSubmitBtnText').textContent = 'Save & Log Delivery';
            document.getElementById('delScaleTicketNum').value = window.prodNextTicketNum || '';
            document.getElementById('delDeductions').value = '0';
            document.getElementById('delStatus').value = 'Verified';

            const now = new Date();
            const today = now.toISOString().slice(0, 10);
            const hhmm  = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
            if (typeof window.setDatePickerValue === 'function') {
                window.setDatePickerValue('#delDate', today);
            }
            document.getElementById('delTime').value = hhmm;

            recalcNetWeight();

            bootstrap.Modal.getOrCreateInstance(modalEl).show();

            setTimeout(() => {
                if (preselectBatchId) {
                    batchSel.value = String(preselectBatchId);
                    batchSel.dispatchEvent(new Event('change'));
                } else {
                    document.getElementById('delFieldDetailsBox').innerHTML = '<span style="color:var(--theme-gray-text);">Select a batch</span>';
                }
            }, 120);
        };

        window.openEditDeliveryModal = function (deliveryId) {
            const row = (window.prodDeliveriesCache || []).find(r => parseInt(r.deliveryId, 10) === parseInt(deliveryId, 10));
            if (!row) return;

            form.reset();
            clearSignature();
            if (typeof window.resetSelect2Others === 'function') {
                window.resetSelect2Others(modalEl);
            }

            document.getElementById('delAction').value = 'edit';
            document.getElementById('delDeliveryId').value = row.deliveryId;
            document.getElementById('delModalTitle').textContent = 'Edit Cane Delivery — ' + row.scaleTicketNum;
            document.getElementById('delSubmitBtnText').textContent = 'Update Delivery';

            document.getElementById('delScaleTicketNum').value = row.scaleTicketNum || '';
            document.getElementById('delGrossWeight').value = row.grossWeight || '';
            document.getElementById('delDeductions').value = row.deductions || '0';
            document.getElementById('delStatus').value = row.deliveryStatus || 'Verified';
            document.getElementById('delInternalNotes').value = row.internalNotes || '';

            const dtParts = String(row.deliveryDateTime || '').split(' ');
            const dPart = dtParts[0] || '';
            const tPart = (dtParts[1] || '08:00').slice(0, 5);
            document.getElementById('delTime').value = tPart;

            bootstrap.Modal.getOrCreateInstance(modalEl).show();

            setTimeout(() => {
                if (typeof window.setDatePickerValue === 'function') {
                    window.setDatePickerValue('#delDate', dPart);
                }
                batchSel.value = row.batchId ? String(row.batchId) : '';
                batchSel.dispatchEvent(new Event('change'));
                if (typeof window.setSelect2OthersValue === 'function') {
                    window.setSelect2OthersValue('#delTruckHauler', row.truckHauler || '');
                    window.setSelect2OthersValue('#delDestination', row.destination || '');
                }
                if (row.driverSignature) {
                    const img = new Image();
                    img.onload = () => {
                        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                        hasSig = true;
                    };
                    img.src = row.driverSignature;
                }
                recalcNetWeight();
            }, 140);
        };

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (hasSig) {
                document.getElementById('delDriverSignature').value = canvas.toDataURL('image/png');
            }
            const fd = new FormData(form);
            const btn = document.getElementById('delSubmitBtn');
            btn.disabled = true;

            fetch(window.PROD_API_DELIVERY, { method: 'POST', body: fd })
                .then(r => r.json())
                .then(res => {
                    btn.disabled = false;
                    if (res.status === 'success') {
                        bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                        showAlert('success', 'Saved', res.message);
                        if (typeof window.loadDeliveriesLog === 'function') {
                            window.loadDeliveriesLog();
                        }
                    } else {
                        showAlert('warning', 'Validation', res.message || 'Failed to save delivery.');
                    }
                })
                .catch(() => {
                    btn.disabled = false;
                    showAlert('danger', 'Error', 'Network error while saving delivery.');
                });
        });
    });
</script>
