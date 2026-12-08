<?php
$schedFields = [];
if (isset($conn) && isset($_SESSION['user_id'])) {
    try {
        $stmtU = $conn->prepare("SELECT clientId FROM tblUser WHERE userId = :uid LIMIT 1");
        $stmtU->execute([':uid' => (int) $_SESSION['user_id']]);
        $uRow = $stmtU->fetch(PDO::FETCH_ASSOC);
        $schedClientId = isset($uRow['clientId']) && $uRow['clientId'] !== null ? (int) $uRow['clientId'] : 0;

        $stmtF = $conn->prepare("
            SELECT farmId, farmName, fieldNum, fieldLocation, fieldArea, fieldVariety, cropStage, newPlant
            FROM tblFarm
            WHERE clientId = :clientId AND isDeleted = 0
            ORDER BY fieldNum ASC, farmId DESC
        ");
        $stmtF->execute([':clientId' => $schedClientId]);
        $schedFields = $stmtF->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $schedFields = [];
    }
}
?>
<style>
    #scheduleOperationModal .modal-content {
        background-color: var(--theme-white);
        color: var(--theme-black);
        border: 1px solid var(--theme-gray-border);
        border-radius: 12px;
    }

    #scheduleOperationModal .modal-header,
    #scheduleOperationModal .modal-footer {
        border-color: var(--theme-gray-border);
    }

    #scheduleOperationModal .form-label {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--theme-black);
        margin-bottom: 4px;
    }

    #scheduleOperationModal .form-control,
    #scheduleOperationModal .form-select {
        font-size: 12.5px;
        height: 36px;
        border-radius: 10px;
        background-color: var(--theme-white);
        color: var(--theme-black);
        border: 1px solid var(--theme-gray-border);
    }

    #scheduleOperationModal .form-control:focus,
    #scheduleOperationModal .form-select:focus {
        border-color: var(--theme-green);
        box-shadow: 0 0 0 0.15rem rgba(60, 134, 90, 0.18);
    }

    .so-modal-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--theme-black);
        margin: 0;
        line-height: 1.25;
    }

    .so-modal-sub {
        font-size: 12px;
        color: var(--theme-gray-text);
        margin-top: 2px;
    }

    .so-section {
        margin-bottom: 18px;
    }

    .so-section:last-child {
        margin-bottom: 0;
    }

    .so-section-title {
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--theme-green);
        padding-bottom: 6px;
        margin-bottom: 10px;
        border-bottom: 1px solid var(--theme-gray-border);
    }

    .so-fields-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 8px;
        flex-wrap: wrap;
    }

    .so-search-wrap {
        position: relative;
        flex: 1;
        min-width: 200px;
        max-width: 320px;
    }

    .so-search-wrap i {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--theme-gray-text);
        font-size: 14px;
        pointer-events: none;
    }

    #scheduleOperationModal .so-search-input {
        padding-left: 32px;
        height: 32px;
        font-size: 12px;
    }

    .so-selected-count {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--theme-gray-text);
    }

    .so-fields-table-wrap {
        border: 1px solid var(--theme-gray-border);
        border-radius: 10px;
        overflow: hidden;
        max-height: 195px;
        overflow-y: auto;
    }

    .so-fields-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .so-fields-table thead th {
        position: sticky;
        top: 0;
        background-color: var(--theme-gray-bg);
        color: var(--theme-gray-text);
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        padding: 8px 10px;
        border-bottom: 1px solid var(--theme-gray-border);
        white-space: nowrap;
        z-index: 2;
    }

    .so-fields-table tbody td {
        padding: 7px 10px;
        border-bottom: 1px solid var(--theme-gray-border);
        color: var(--theme-black);
        vertical-align: middle;
        white-space: nowrap;
    }

    .so-fields-table tbody tr:last-child td {
        border-bottom: none;
    }

    .so-fields-table tbody tr:hover {
        background-color: var(--theme-gray-bg);
    }

    .so-fields-footer {
        padding: 6px 10px;
        font-size: 11px;
        color: var(--theme-gray-text);
        text-align: center;
        background-color: var(--theme-gray-bg);
        border-top: 1px solid var(--theme-gray-border);
    }

    .so-add-link {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        font-size: 11px;
        font-weight: 600;
        color: var(--theme-green);
        background: none;
        border: none;
        padding: 0;
        margin-top: 4px;
        cursor: pointer;
    }

    .so-add-link:hover {
        opacity: 0.8;
    }

    .so-cost-box {
        height: 36px;
        display: flex;
        align-items: center;
        padding: 0 12px;
        border-radius: 10px;
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-gray-border);
        font-size: 13px;
        font-weight: 700;
        color: var(--theme-black);
    }
</style>

<!-- Schedule New Agronomic Operation Modal -->
<div class="modal fade" id="scheduleOperationModal" tabindex="-1" aria-labelledby="scheduleOperationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header align-items-start">
                <div>
                    <h5 class="so-modal-title" id="scheduleOperationModalLabel">Schedule New Agronomic Operation</h5>
                    <div class="so-modal-sub">Define operation parameters, select affected fields, and assign resources.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="scheduleOperationForm">
                <div class="modal-body">
                    <!-- 1. Operation Details -->
                    <div class="so-section">
                        <div class="so-section-title">1. Operation Details</div>
                        <div class="row g-2">
                            <div class="col-md-3 col-6">
                                <label class="form-label" for="soOperationType">Operation Type</label>
                                <select class="form-select" id="soOperationType" name="operationType" required>
                                    <option value="Top-Dress Fertilizer" selected>Top-Dress Fertilizer</option>
                                    <option value="Land Prep">Land Prep</option>
                                    <option value="Planting">Planting</option>
                                    <option value="Basal Fertilizer">Basal Fertilizer</option>
                                    <option value="Weed Control">Weed Control</option>
                                    <option value="Pest Control">Pest Control</option>
                                    <option value="Irrigation">Irrigation</option>
                                    <option value="Harvest">Harvest</option>
                                    <option value="Ratoon Stubble Shaving">Ratoon Stubble Shaving</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="form-label" for="soOperationName">Operation Name</label>
                                <input type="text" class="form-control" id="soOperationName" name="operationName" placeholder="e.g. 14-14-14 NPK" required>
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="form-label" for="soStartDate">Target Start Date</label>
                                <input type="date" class="form-control" id="soStartDate" name="targetStartDate" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="form-label" for="soDuration">Duration (Days)</label>
                                <input type="number" class="form-control" id="soDuration" name="durationDays" min="1" value="3" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="soAssignedTo">Assigned To</label>
                                <select class="form-select" id="soAssignedTo" name="assignedTo">
                                    <option value="">Select Employee...</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="soPriority">Priority</label>
                                <select class="form-select" id="soPriority" name="priority">
                                    <option value="Critical">Critical</option>
                                    <option value="High" selected>High</option>
                                    <option value="Normal">Normal</option>
                                    <option value="Low">Low</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Select Affected Fields -->
                    <div class="so-section">
                        <div class="so-section-title">2. Select Affected Fields</div>
                        <div class="so-fields-toolbar">
                            <div class="so-search-wrap">
                                <i class="ph ph-magnifying-glass"></i>
                                <input type="text" class="form-control so-search-input" id="soFieldSearch" placeholder="Search field no., location, variety...">
                            </div>
                            <span class="so-selected-count" id="soSelectedSummary">0 selected</span>
                        </div>
                        <div class="so-fields-table-wrap" id="soFieldsScrollWrap">
                            <table class="so-fields-table">
                                <thead>
                                    <tr>
                                        <th style="width: 44px; text-align: center;">
                                            <input type="checkbox" class="form-check-input" id="soSelectAllFields" aria-label="Select all fields">
                                        </th>
                                        <th>Field No.</th>
                                        <th>Location</th>
                                        <th>Area (ha)</th>
                                        <th>Variety</th>
                                        <th>Current Stage</th>
                                    </tr>
                                </thead>
                                <tbody id="soFieldsTableBody"></tbody>
                            </table>
                            <div class="so-fields-footer" id="soFieldsFooter"></div>
                        </div>
                    </div>

                    <!-- 3. Resource & Cost Estimates -->
                    <div class="so-section">
                        <div class="so-section-title">3. Resource &amp; Cost Estimates</div>
                        <div class="row g-2 align-items-start">
                            <div class="col-md-3 col-6">
                                <label class="form-label" for="soInputStock">Required Input Stock</label>
                                <select class="form-select" id="soInputStock" name="inputStock">
                                    <option value="Urea 46-0-0" data-rate="30" data-price="30" selected>Urea 46-0-0</option>
                                    <option value="14-14-14 NPK" data-rate="35" data-price="32">14-14-14 NPK</option>
                                    <option value="Muriate of Potash (0-0-60)" data-rate="25" data-price="34">Muriate of Potash (0-0-60)</option>
                                    <option value="Herbicide (Glyphosate)" data-rate="4" data-price="420">Herbicide (Glyphosate)</option>
                                    <option value="None" data-rate="0" data-price="0">None</option>
                                </select>
                                <div class="d-flex justify-content-between align-items-center mt-1">
                                    <button type="button" class="so-add-link" id="soAddInputBtn">+ Add Input</button>
                                    <span style="font-size: 11px; font-weight: 600; color: var(--theme-gray-text);" id="soInputQtyText">0 kg</span>
                                </div>
                            </div>

                            <div class="col-md-3 col-6">
                                <label class="form-label" for="soEquipment">Required Equipment</label>
                                <select class="form-select" id="soEquipment" name="equipment">
                                    <option value="Tractor + Fertilizer Spreader" data-cost="1200" selected>Tractor + Fertilizer Spreader</option>
                                    <option value="Tractor + Disc Plough" data-cost="1800">Tractor + Disc Plough</option>
                                    <option value="Boom Sprayer" data-cost="900">Boom Sprayer</option>
                                    <option value="Mechanical Harvester" data-cost="3500">Mechanical Harvester</option>
                                    <option value="Manual / None" data-cost="0">Manual / None</option>
                                </select>
                                <button type="button" class="so-add-link" id="soAddEquipBtn">+ Add Equipment</button>
                            </div>

                            <div class="col-md-3 col-6">
                                <label class="form-label" for="soLabor">Required Labor (Staff)</label>
                                <input type="number" class="form-control" id="soLabor" name="requiredLabor" min="0" value="3">
                            </div>

                            <div class="col-md-3 col-6">
                                <label class="form-label">Estimated Cost (&#8369;)</label>
                                <div class="so-cost-box" id="soEstimatedCost">&#8369; 0.00</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="ph ph-calendar-plus"></i> Schedule Operation
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalEl = document.getElementById('scheduleOperationModal');
        if (!modalEl) return;

        // Initialize Employee Select2 inside modal
        if (typeof window.initEmployeeSelect2 === 'function') {
            window.initEmployeeSelect2('#soAssignedTo', {
                dropdownParent: $('#scheduleOperationModal'),
                placeholder: 'Select Employee...'
            });
        }

        const allSchedFields = <?php echo json_encode($schedFields, JSON_UNESCAPED_UNICODE); ?>.map(function (f) {
            let stObj = {};
            try { stObj = f.cropStage ? JSON.parse(f.cropStage) : {}; } catch (e) { stObj = {}; }
            const stLbl = stObj.stage || (parseInt(f.newPlant, 10) === 0 ? 'Ratoon' : 'Growing');
            return {
                farmId: String(f.farmId),
                fieldNum: f.fieldNum || '—',
                location: f.farmName || f.fieldLocation || '—',
                area: f.fieldArea !== null ? Number(f.fieldArea) : 0,
                variety: f.fieldVariety || '—',
                stage: stLbl
            };
        });

        const selectedFieldIds = new Set();
        let filteredFields = allSchedFields.slice();
        let visibleCount = 5; // Show 5 initially, load 10 more on scroll

        const scrollWrap  = document.getElementById('soFieldsScrollWrap');
        const tbody       = document.getElementById('soFieldsTableBody');
        const footerEl    = document.getElementById('soFieldsFooter');
        const searchInput = document.getElementById('soFieldSearch');
        const selectAllCb = document.getElementById('soSelectAllFields');
        const selSummary  = document.getElementById('soSelectedSummary');
        const inputSel    = document.getElementById('soInputStock');
        const equipSel    = document.getElementById('soEquipment');
        const laborInput  = document.getElementById('soLabor');
        const durInput    = document.getElementById('soDuration');
        const qtyText     = document.getElementById('soInputQtyText');
        const costBox     = document.getElementById('soEstimatedCost');

        function escHtml(str) {
            const d = document.createElement('div');
            d.textContent = str == null ? '' : String(str);
            return d.innerHTML;
        }

        function recalcEstimates() {
            let totalHa = 0;
            allSchedFields.forEach(function (f) {
                if (selectedFieldIds.has(f.farmId)) totalHa += f.area;
            });

            if (selSummary) {
                selSummary.textContent = selectedFieldIds.size + ' selected' + (totalHa > 0 ? ' (' + totalHa.toFixed(1) + ' ha)' : '');
            }

            const optIn   = inputSel.options[inputSel.selectedIndex];
            const rate    = parseFloat(optIn ? optIn.getAttribute('data-rate') : '0') || 0;
            const unitPx  = parseFloat(optIn ? optIn.getAttribute('data-price') : '0') || 0;

            const optEq   = equipSel.options[equipSel.selectedIndex];
            const eqDay   = parseFloat(optEq ? optEq.getAttribute('data-cost') : '0') || 0;

            const staff   = Math.max(0, parseInt(laborInput.value || '0', 10) || 0);
            const days    = Math.max(1, parseInt(durInput.value || '1', 10) || 1);

            const totalQty   = Math.round(totalHa * rate);
            const inputCost  = totalQty * unitPx;
            const equipCost  = totalHa > 0 ? (eqDay * days) : 0;
            const laborCost  = totalHa > 0 ? (staff * 500 * days) : 0;
            const grandTotal = inputCost + equipCost + laborCost;

            if (qtyText) qtyText.textContent = totalQty.toLocaleString() + ' kg';
            if (costBox) costBox.textContent = '₱ ' + grandTotal.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function renderFieldsTable() {
            if (!filteredFields.length) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 18px; color: var(--theme-gray-text);">No matching fields found.</td></tr>';
                footerEl.style.display = 'none';
                if (selectAllCb) selectAllCb.checked = false;
                return;
            }

            const slice = filteredFields.slice(0, visibleCount);
            tbody.innerHTML = slice.map(function (f) {
                const checked = selectedFieldIds.has(f.farmId) ? ' checked' : '';
                return '<tr>' +
                    '<td style="text-align: center;"><input type="checkbox" class="form-check-input js-so-field-cb" value="' + escHtml(f.farmId) + '"' + checked + '></td>' +
                    '<td><strong>' + escHtml(f.fieldNum) + '</strong></td>' +
                    '<td>' + escHtml(f.location) + '</td>' +
                    '<td>' + f.area.toFixed(1) + '</td>' +
                    '<td>' + escHtml(f.variety) + '</td>' +
                    '<td>' + escHtml(f.stage) + '</td>' +
                '</tr>';
            }).join('');

            if (filteredFields.length > slice.length) {
                footerEl.style.display = 'block';
                footerEl.textContent = 'Showing ' + slice.length + ' of ' + filteredFields.length + ' fields — scroll down to load 10 more';
            } else {
                footerEl.style.display = 'block';
                footerEl.textContent = 'Showing all ' + filteredFields.length + (filteredFields.length === 1 ? ' field' : ' fields');
            }

            if (selectAllCb) {
                selectAllCb.checked = filteredFields.length > 0 && filteredFields.every(function (f) { return selectedFieldIds.has(f.farmId); });
            }
        }

        // Infinite scroll: load 10 more when near bottom
        if (scrollWrap) {
            scrollWrap.addEventListener('scroll', function () {
                if (visibleCount >= filteredFields.length) return;
                if (scrollWrap.scrollTop + scrollWrap.clientHeight >= scrollWrap.scrollHeight - 24) {
                    visibleCount = Math.min(filteredFields.length, visibleCount + 10);
                    renderFieldsTable();
                }
            });
        }

        // Search filter
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const q = this.value.trim().toLowerCase();
                filteredFields = !q ? allSchedFields.slice() : allSchedFields.filter(function (f) {
                    return [f.fieldNum, f.location, f.variety, f.stage].join(' ').toLowerCase().includes(q);
                });
                visibleCount = 5;
                if (scrollWrap) scrollWrap.scrollTop = 0;
                renderFieldsTable();
            });
        }

        // Delegated checkbox toggle
        tbody.addEventListener('change', function (e) {
            const cb = e.target.closest('.js-so-field-cb');
            if (!cb) return;
            if (cb.checked) selectedFieldIds.add(cb.value);
            else selectedFieldIds.delete(cb.value);

            if (selectAllCb) {
                selectAllCb.checked = filteredFields.length > 0 && filteredFields.every(function (f) { return selectedFieldIds.has(f.farmId); });
            }
            recalcEstimates();
        });

        // Select All (applies to current filtered list)
        if (selectAllCb) {
            selectAllCb.addEventListener('change', function () {
                filteredFields.forEach(function (f) {
                    if (selectAllCb.checked) selectedFieldIds.add(f.farmId);
                    else selectedFieldIds.delete(f.farmId);
                });
                renderFieldsTable();
                recalcEstimates();
            });
        }

        [inputSel, equipSel, laborInput, durInput].forEach(function (el) {
            if (el) el.addEventListener('change', recalcEstimates);
            if (el) el.addEventListener('input', recalcEstimates);
        });

        renderFieldsTable();
        recalcEstimates();

        const form = document.getElementById('scheduleOperationForm');
        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                if (selectedFieldIds.size === 0) {
                    if (typeof showAlert === 'function') {
                        showAlert('warning', 'Select Fields', 'Please select at least one affected field.');
                    }
                    return;
                }
                if (typeof showAlert === 'function') {
                    showAlert('success', 'Operation Scheduled', 'Agronomic operation has been scheduled for ' + selectedFieldIds.size + (selectedFieldIds.size === 1 ? ' field.' : ' fields.'));
                }
                bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                form.reset();
                selectedFieldIds.clear();
                visibleCount = 5;
                filteredFields = allSchedFields.slice();
                renderFieldsTable();
                recalcEstimates();
            });
        }
    });
</script>
