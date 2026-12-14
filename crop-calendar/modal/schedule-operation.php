<?php
$schedFields    = [];
$soStockItems   = [];
$soEquipItems   = [];
$schedOpTypes   = [];
$schedEmployees = [];
if (isset($conn) && isset($_SESSION['user_id'])) {
    try {
        $stmtU = $conn->prepare("SELECT clientId FROM tblUser WHERE userId = :uid LIMIT 1");
        $stmtU->execute([':uid' => (int) $_SESSION['user_id']]);
        $uRow = $stmtU->fetch(PDO::FETCH_ASSOC);
        $schedClientId = isset($uRow['clientId']) && $uRow['clientId'] !== null ? (int) $uRow['clientId'] : 0;

        try {
            $stmtOt = $conn->prepare("
                SELECT operationTypeId, operationTypeName
                FROM tblOperationType
                WHERE (isDefault = 1 OR clientId = :cid) AND isDeleted = 0
                ORDER BY operationTypeId ASC
            ");
            $stmtOt->execute([':cid' => $schedClientId]);
            $schedOpTypes = $stmtOt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $schedOpTypes = [];
        }

        try {
            $stmtEmp = $conn->prepare("
                SELECT e.employeeId, e.employeeNum, e.firstName, e.lastName, ed.IDPicture, d.departmentName, p.positionName
                FROM tblEmployee e
                LEFT JOIN tblEmployeeDetails ed ON ed.employeeId = e.employeeId AND ed.isDeleted = 0
                LEFT JOIN tblDepartment d ON d.departmentId = e.departmentId AND d.isDeleted = 0
                LEFT JOIN tblPosition p ON p.positionId = e.positionId AND p.isDeleted = 0
                WHERE e.clientId = :cid AND e.isDeleted = 0
                ORDER BY COALESCE(d.departmentName, 'Unassigned') ASC, e.lastName ASC, e.firstName ASC
            ");
            $stmtEmp->execute([':cid' => $schedClientId]);
            $schedEmployees = $stmtEmp->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $schedEmployees = [];
        }

        $stmtF = $conn->prepare("
            SELECT fieldId, farmName, fieldNum, fieldLocation, fieldArea, fieldVariety, cropStage, newPlant, mapVertex
            FROM tblField
            WHERE clientId = :clientId AND isDeleted = 0
            ORDER BY farmName ASC, fieldNum ASC, fieldId DESC
        ");
        $stmtF->execute([':clientId' => $schedClientId]);
        $schedFields = $stmtF->fetchAll(PDO::FETCH_ASSOC);

        try {
            $stmtInv = $conn->prepare("
                SELECT i.inventoryId, i.inventoryNumber, i.category, i.itemName, i.locationType, i.quantity, i.unitCost, i.status,
                       f.farmName, f.fieldNum, b.bodegaName
                FROM tblInventory i
                LEFT JOIN tblField f ON i.locationType = 'farm' AND f.fieldId = i.mainId
                LEFT JOIN tblBodega b ON i.locationType = 'bodega' AND b.bodegaId = i.mainId
                WHERE i.clientId = :clientId AND i.isDeleted = 0
                ORDER BY i.category ASC, i.itemName ASC
            ");
            $stmtInv->execute([':clientId' => $schedClientId]);
            foreach ($stmtInv->fetchAll(PDO::FETCH_ASSOC) as $inv) {
                if ($inv['category'] === 'Tractors & Fleet' || $inv['category'] === 'Implements') {
                    $soEquipItems[] = $inv;
                } else {
                    $soStockItems[] = $inv;
                }
            }
        } catch (PDOException $e) {
            $soStockItems = [];
            $soEquipItems = [];
        }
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
        height: 38px;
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

    .so-res-row {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
    }

    .so-res-remove {
        width: 34px;
        height: 38px;
        flex-shrink: 0;
        border-radius: 10px;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-gray-bg);
        color: var(--theme-gray-text);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .so-res-remove:hover {
        border-color: #DC2626;
        color: #DC2626;
        background-color: rgba(220, 38, 38, 0.1);
    }

    .so-farm-group-hdr {
        font-size: 11.5px;
        font-weight: 700;
        color: var(--theme-green);
        text-transform: uppercase;
        letter-spacing: 0.03em;
        padding: 8px 10px 4px;
        display: flex;
        align-items: center;
        gap: 6px;
        background-color: var(--theme-gray-bg);
        border-bottom: 1px solid var(--theme-gray-border);
    }

    .so-field-card {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 12px;
        border-bottom: 1px solid var(--theme-gray-border);
        cursor: pointer;
        transition: background-color 0.14s ease;
        user-select: none;
    }

    .so-field-card:hover {
        background-color: var(--theme-gray-bg);
    }

    .so-field-card.selected {
        background-color: rgba(60, 134, 90, 0.12);
    }

    .so-field-thumb {
        width: 36px;
        height: 36px;
        border-radius: 7px;
        overflow: hidden;
        flex-shrink: 0;
        position: relative;
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-green);
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .so-field-thumb.empty {
        border: 1px dashed var(--theme-gray-border);
        color: var(--theme-gray-text);
        font-size: 15px;
        opacity: 0.7;
    }

    .so-field-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .so-field-thumb svg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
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
                            <div class="col-md-6">
                                <label class="form-label" for="soOperationType">Operation Type</label>
                                <select class="form-select js-select2-others" id="soOperationType" name="operationType" data-other-name="customOperationType" data-other-placeholder="Enter custom operation type" required>
                                    <option value="">Select operation type</option>
                                    <?php
                                    $otList = !empty($schedOpTypes)
                                        ? array_column($schedOpTypes, 'operationTypeName')
                                        : ['Top-Dress Fertilizer', 'Land Prep', 'Planting', 'Basal Fertilizer', 'Weed Control', 'Irrigation', 'Cultivation', 'Harvesting', 'Ratoon Stubble Shaving'];
                                    foreach ($otList as $otName):
                                        ?>
                                        <option value="<?php echo htmlspecialchars($otName); ?>"><?php echo htmlspecialchars($otName); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="soOperationName">Operation Name</label>
                                <input type="text" class="form-control" id="soOperationName" name="operationName" placeholder="Enter operation name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="soStartDate">Target Start Date</label>
                                <input type="date" class="form-control" id="soStartDate" name="targetStartDate" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="soDuration">Duration (Days)</label>
                                <input type="number" class="form-control" id="soDuration" name="durationDays" min="1" value="3" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="soAssignedTo">Assigned To</label>
                                <select class="form-select" id="soAssignedTo" name="assignedTo">
                                    <option value=""></option>
                                    <?php
                                    $soGroupedEmps = [];
                                    foreach ($schedEmployees as $emp) {
                                        $dept = $emp['departmentName'] ?: 'Unassigned';
                                        $soGroupedEmps[$dept][] = $emp;
                                    }
                                    foreach ($soGroupedEmps as $deptName => $emps):
                                        ?>
                                        <optgroup label="<?php echo htmlspecialchars($deptName); ?>">
                                            <?php
                                            foreach ($emps as $emp):
                                                $empFull = trim($emp['firstName'] . ' ' . $emp['lastName']);
                                                $empDisplay = $emp['lastName'] . ', ' . $emp['firstName'];
                                                $empInitials = strtoupper(substr($emp['firstName'] ?? '', 0, 1) . substr($emp['lastName'] ?? '', 0, 1)) ?: 'EM';
                                                ?>
                                                <option
                                                    value="<?php echo htmlspecialchars($empFull); ?>"
                                                    data-name="<?php echo htmlspecialchars($empDisplay); ?>"
                                                    data-num="<?php echo htmlspecialchars($emp['employeeNum'] ?? ''); ?>"
                                                    data-pos="<?php echo htmlspecialchars($emp['positionName'] ?? ''); ?>"
                                                    data-img="<?php echo htmlspecialchars($emp['IDPicture'] ?? ''); ?>"
                                                    data-initials="<?php echo htmlspecialchars($empInitials); ?>"
                                                ><?php echo htmlspecialchars($empDisplay . ' (' . ($emp['employeeNum'] ?? '') . ')'); ?></option>
                                            <?php endforeach; ?>
                                        </optgroup>
                                    <?php endforeach; ?>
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

                        <!-- Required Input Stock (Warehouse Stock / Spare Parts) -->
                        <div class="mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <label class="form-label mb-0">Required Input Stock</label>
                                <button type="button" class="so-add-link mt-0" id="soAddInputBtn">
                                    <i class="ph ph-plus"></i> Add Input Stock
                                </button>
                            </div>
                            <div id="soInputRowsWrap"></div>
                        </div>

                        <!-- Required Equipment (Tractors & Fleet / Implements) -->
                        <div class="mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <label class="form-label mb-0">Required Equipment</label>
                                <button type="button" class="so-add-link mt-0" id="soAddEquipBtn">
                                    <i class="ph ph-plus"></i> Add Equipment
                                </button>
                            </div>
                            <div id="soEquipRowsWrap"></div>
                        </div>

                        <!-- Labor & Estimated Cost -->
                        <div class="row g-2">
                            <div class="col-md-6 col-6">
                                <label class="form-label" for="soLabor">Required Labor (Staff)</label>
                                <input type="number" class="form-control" id="soLabor" name="requiredLabor" min="0" value="3">
                            </div>
                            <div class="col-md-6 col-6">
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
                fieldId: String(f.fieldId),
                fieldNum: f.fieldNum || '—',
                farmName: (f.farmName && f.farmName.trim()) ? f.farmName.trim() : 'Unassigned Farm',
                location: f.farmName || f.fieldLocation || '—',
                area: f.fieldArea !== null ? Number(f.fieldArea) : 0,
                variety: f.fieldVariety || '—',
                stage: stLbl,
                mapVertex: f.mapVertex || ''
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
        const soStockItems = <?php echo json_encode($soStockItems, JSON_UNESCAPED_UNICODE); ?>;
        const soEquipItems = <?php echo json_encode($soEquipItems, JSON_UNESCAPED_UNICODE); ?>;

        const inputRowsWrap = document.getElementById('soInputRowsWrap');
        const equipRowsWrap = document.getElementById('soEquipRowsWrap');
        const addInputBtn   = document.getElementById('soAddInputBtn');
        const addEquipBtn   = document.getElementById('soAddEquipBtn');
        const laborInput    = document.getElementById('soLabor');
        const durInput      = document.getElementById('soDuration');
        const costBox       = document.getElementById('soEstimatedCost');

        const soCatMeta = {
            'Tractors & Fleet': { bg: 'rgba(37, 99, 235, 0.14)', color: '#2563EB', icon: 'ph-fill ph-tractor' },
            'Implements':       { bg: 'rgba(60, 134, 90, 0.14)', color: '#3C865A', icon: 'ph-fill ph-gear-six' },
            'Spare Parts':      { bg: 'rgba(217, 119, 6, 0.14)', color: '#D97706', icon: 'ph-fill ph-wrench' },
            'Warehouse Stock':  { bg: 'rgba(124, 58, 237, 0.14)', color: '#7C3AED', icon: 'ph-fill ph-package' }
        };

        function formatSoInvOption(state) {
            if (!state.id || !state.element) return state.text;
            const ds = state.element.dataset || {};
            if (!ds.name) return state.text;
            const meta = soCatMeta[ds.cat] || soCatMeta['Warehouse Stock'];
            return $(
                '<div class="s2-emp-option">' +
                    '<div class="s2-emp-left">' +
                        '<span style="width:28px;height:28px;border-radius:7px;background:' + meta.bg + ';color:' + meta.color + ';display:inline-flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;"><i class="' + meta.icon + '"></i></span>' +
                        '<div><div class="s2-emp-name"></div><div class="s2-emp-num"></div></div>' +
                    '</div>' +
                    (ds.loc ? '<span class="s2-emp-position"></span>' : '') +
                '</div>'
            ).each(function () {
                $(this).find('.s2-emp-name').text(ds.name);
                $(this).find('.s2-emp-num').text((ds.num || '') + (ds.qty ? ' • ' + ds.qty : ''));
                if (ds.loc) $(this).find('.s2-emp-position').text(ds.loc);
            });
        }

        function formatSoInvSelection(state) {
            if (!state.id || !state.element) return state.text;
            const ds = state.element.dataset || {};
            if (!ds.name) return state.text;
            const meta = soCatMeta[ds.cat] || soCatMeta['Warehouse Stock'];
            return $(
                '<span class="s2-emp-selected">' +
                    '<span style="width:20px;height:20px;border-radius:5px;background:' + meta.bg + ';color:' + meta.color + ';display:inline-flex;align-items:center;justify-content:center;font-size:11px;flex-shrink:0;"><i class="' + meta.icon + '"></i></span>' +
                    '<span class="js-so-sel-name"></span>' +
                    (ds.qty ? '<span class="s2-emp-selected-sub">(' + ds.qty + ')</span>' : '') +
                '</span>'
            ).each(function () {
                $(this).find('.js-so-sel-name').text(ds.name);
            });
        }

        function buildGroupedOptions(items, placeholderText, includeQty) {
            let html = '<option value="">' + escHtml(placeholderText) + '</option>';
            const grouped = {};
            items.forEach(function (it) {
                const c = it.category || 'Other';
                if (!grouped[c]) grouped[c] = [];
                grouped[c].push(it);
            });
            Object.keys(grouped).forEach(function (cat) {
                html += '<optgroup label="' + escHtml(cat) + '">';
                grouped[cat].forEach(function (it) {
                    const qtyLbl = includeQty ? Number(it.quantity || 0).toLocaleString() : '1 Unit';
                    const locTxt = it.locationType === 'bodega'
                        ? (it.bodegaName || 'Bodega')
                        : (it.farmName ? (it.farmName + (it.fieldNum ? ' (' + it.fieldNum + ')' : '')) : 'Farm');
                    html += '<option value="' + escHtml(it.inventoryId) + '"' +
                        ' data-cost="' + Number(it.unitCost || 0) + '"' +
                        ' data-max="' + Number(it.quantity || 0) + '"' +
                        ' data-name="' + escHtml(it.itemName || '') + '"' +
                        ' data-num="' + escHtml(it.inventoryNumber || '') + '"' +
                        ' data-qty="' + escHtml(qtyLbl) + '"' +
                        ' data-cat="' + escHtml(it.category || '') + '"' +
                        ' data-loc="' + escHtml(locTxt) + '">' +
                        escHtml(it.itemName + ' (' + qtyLbl + ')') +
                    '</option>';
                });
                html += '</optgroup>';
            });
            return html;
        }

        function addInputStockRow() {
            if (!inputRowsWrap) return;
            const row = document.createElement('div');
            row.className = 'so-res-row js-so-input-row';
            row.innerHTML =
                '<div style="flex: 1; min-width: 0;">' +
                    '<select class="form-select js-so-stock-sel" name="inputStockIds[]">' +
                        buildGroupedOptions(soStockItems, 'Select stock item (Warehouse / Spare Parts)', true) +
                    '</select>' +
                '</div>' +
                '<div style="width: 115px; flex-shrink: 0;">' +
                    '<input type="number" class="form-control js-so-stock-qty" name="inputStockQtys[]" min="0" step="0.01" placeholder="Qty" readonly style="cursor: not-allowed; opacity: 0.65;">' +
                '</div>' +
                '<button type="button" class="so-res-remove js-so-remove-row" title="Remove"><i class="ph ph-x"></i></button>';
            inputRowsWrap.appendChild(row);

            const stockSel = row.querySelector('.js-so-stock-sel');
            const qtyInput = row.querySelector('.js-so-stock-qty');

            function syncQtyLimit(selectEl) {
                const opt = selectEl.options[selectEl.selectedIndex];
                const hasVal = selectEl.value !== '';
                if (!hasVal || !opt) {
                    qtyInput.value = '';
                    qtyInput.readOnly = true;
                    qtyInput.style.cursor = 'not-allowed';
                    qtyInput.style.opacity = '0.65';
                    qtyInput.removeAttribute('max');
                    qtyInput.placeholder = 'Qty';
                } else {
                    const maxAvail = parseFloat(opt.getAttribute('data-max') || '0') || 0;
                    qtyInput.readOnly = false;
                    qtyInput.style.cursor = '';
                    qtyInput.style.opacity = '1';
                    qtyInput.max = maxAvail;
                    qtyInput.placeholder = 'Max ' + maxAvail.toLocaleString();
                    if (qtyInput.value !== '' && parseFloat(qtyInput.value) > maxAvail) {
                        qtyInput.value = maxAvail;
                    }
                }
                recalcEstimates();
            }

            function warnSelectStockFirst() {
                if (!stockSel.value) {
                    qtyInput.blur();
                    if (typeof showAlert === 'function') {
                        showAlert('warning', 'Select Stock First', 'Please select an input stock item first before entering a quantity.');
                    }
                }
            }

            qtyInput.addEventListener('click', warnSelectStockFirst);
            qtyInput.addEventListener('keydown', function (ev) {
                if (!stockSel.value) {
                    ev.preventDefault();
                    warnSelectStockFirst();
                }
            });

            if (window.jQuery && $.fn && $.fn.select2) {
                const $sel = $(row).find('.js-so-stock-sel');
                $sel.select2({
                    dropdownParent: $('#scheduleOperationModal'),
                    placeholder: 'Select stock item',
                    allowClear: true,
                    templateResult: formatSoInvOption,
                    templateSelection: formatSoInvSelection,
                    width: '100%'
                }).on('change', function () {
                    syncQtyLimit(this);
                });
            }

            qtyInput.addEventListener('input', function () {
                const maxVal = parseFloat(this.getAttribute('max'));
                const curVal = parseFloat(this.value);
                if (!isNaN(maxVal) && !isNaN(curVal) && curVal > maxVal) {
                    this.value = maxVal;
                } else if (!isNaN(curVal) && curVal < 0) {
                    this.value = 0;
                }
                recalcEstimates();
            });
            row.querySelector('.js-so-remove-row').addEventListener('click', function () {
                if (inputRowsWrap.querySelectorAll('.js-so-input-row').length > 1) {
                    row.remove();
                    recalcEstimates();
                }
            });
        }

        function addEquipmentRow() {
            if (!equipRowsWrap) return;
            const row = document.createElement('div');
            row.className = 'so-res-row js-so-equip-row';
            row.innerHTML =
                '<div style="flex: 1; min-width: 0;">' +
                    '<select class="form-select js-so-equip-sel" name="equipmentIds[]">' +
                        buildGroupedOptions(soEquipItems, 'Select equipment (Tractors & Fleet / Implements)', false) +
                    '</select>' +
                '</div>' +
                '<button type="button" class="so-res-remove js-so-remove-row" title="Remove"><i class="ph ph-x"></i></button>';
            equipRowsWrap.appendChild(row);

            if (window.jQuery && $.fn && $.fn.select2) {
                const $sel = $(row).find('.js-so-equip-sel');
                $sel.select2({
                    dropdownParent: $('#scheduleOperationModal'),
                    placeholder: 'Select equipment',
                    allowClear: true,
                    templateResult: formatSoInvOption,
                    templateSelection: formatSoInvSelection,
                    width: '100%'
                });
            }
            row.querySelector('.js-so-remove-row').addEventListener('click', function () {
                if (equipRowsWrap.querySelectorAll('.js-so-equip-row').length > 1) {
                    row.remove();
                }
            });
        }

        if (addInputBtn) addInputBtn.addEventListener('click', addInputStockRow);
        if (addEquipBtn) addEquipBtn.addEventListener('click', addEquipmentRow);

        function escHtml(str) {
            const d = document.createElement('div');
            d.textContent = str == null ? '' : String(str);
            return d.innerHTML;
        }

        function recalcEstimates() {
            let totalHa = 0;
            allSchedFields.forEach(function (f) {
                if (selectedFieldIds.has(f.fieldId)) totalHa += f.area;
            });

            if (selSummary) {
                selSummary.textContent = selectedFieldIds.size + ' selected' + (totalHa > 0 ? ' (' + totalHa.toFixed(1) + ' ha)' : '');
            }

            let inputCost = 0;
            if (inputRowsWrap) {
                inputRowsWrap.querySelectorAll('.js-so-input-row').forEach(function (row) {
                    const sel = row.querySelector('.js-so-stock-sel');
                    const qtyEl = row.querySelector('.js-so-stock-qty');
                    if (!sel || !qtyEl) return;
                    const opt = sel.options[sel.selectedIndex];
                    const unitCost = parseFloat(opt ? opt.getAttribute('data-cost') : '0') || 0;
                    const qty = Math.max(0, parseFloat(qtyEl.value || '0') || 0);
                    inputCost += (qty * unitCost);
                });
            }

            const staff = Math.max(0, parseInt(laborInput.value || '0', 10) || 0);
            const days  = Math.max(1, parseInt(durInput.value || '1', 10) || 1);
            const laborCost = selectedFieldIds.size > 0 ? (staff * 500 * days) : 0;
            const grandTotal = inputCost + laborCost;

            if (costBox) costBox.textContent = '₱ ' + grandTotal.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function soTileUrl(lat, lng, z) {
            const latRad = lat * Math.PI / 180;
            const n = Math.pow(2, z);
            const x = Math.floor((lng + 180) / 360 * n);
            const y = Math.floor((1 - Math.log(Math.tan(latRad) + 1 / Math.cos(latRad)) / Math.PI) / 2 * n);
            return 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/' + z + '/' + y + '/' + x;
        }

        function soPolySvg(verts, size) {
            let minLat = Infinity, maxLat = -Infinity, minLng = Infinity, maxLng = -Infinity;
            verts.forEach(function (p) {
                if (p[0] < minLat) minLat = p[0];
                if (p[0] > maxLat) maxLat = p[0];
                if (p[1] < minLng) minLng = p[1];
                if (p[1] > maxLng) maxLng = p[1];
            });
            const pad = size * 0.16;
            const spanLat = (maxLat - minLat) || 0.0001;
            const spanLng = (maxLng - minLng) || 0.0001;
            const scale = (size - pad * 2) / Math.max(spanLat, spanLng);
            const ox = (size - spanLng * scale) / 2;
            const oy = (size - spanLat * scale) / 2;
            const pts = verts.map(function (p) {
                return (ox + (p[1] - minLng) * scale).toFixed(1) + ',' + (oy + (maxLat - p[0]) * scale).toFixed(1);
            }).join(' ');
            return '<svg viewBox="0 0 ' + size + ' ' + size + '"><polygon points="' + pts + '" fill="rgba(60,134,90,0.48)" stroke="#22D3EE" stroke-width="1.5" stroke-linejoin="round"/></svg>';
        }

        function renderFieldsTable() {
            if (!filteredFields.length) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 18px; color: var(--theme-gray-text);">No matching fields found.</td></tr>';
                footerEl.style.display = 'none';
                if (selectAllCb) selectAllCb.checked = false;
                return;
            }

            const slice = filteredFields.slice(0, visibleCount);
            const grouped = {};
            slice.forEach(function (f) {
                const fn = f.farmName || 'Unassigned Farm';
                if (!grouped[fn]) grouped[fn] = [];
                grouped[fn].push(f);
            });

            let html = '';
            Object.keys(grouped).forEach(function (farmName) {
                html += '<tr><td colspan="6" style="padding:0;"><div class="so-farm-group-hdr"><i class="ph-fill ph-plant"></i><span>' + escHtml(farmName) + '</span></div></td></tr>';
                grouped[farmName].forEach(function (f) {
                    const isChecked = selectedFieldIds.has(f.fieldId);
                    let verts = [];
                    try {
                        const p = f.mapVertex ? JSON.parse(f.mapVertex) : [];
                        if (Array.isArray(p) && p.length >= 3) verts = p;
                    } catch (e) {}

                    let thumbHtml = '<span class="so-field-thumb empty"><i class="ph ph-polygon"></i></span>';
                    if (verts.length >= 3) {
                        const cLat = verts.reduce(function (s, p) { return s + p[0]; }, 0) / verts.length;
                        const cLng = verts.reduce(function (s, p) { return s + p[1]; }, 0) / verts.length;
                        thumbHtml = '<span class="so-field-thumb"><img src="' + soTileUrl(cLat, cLng, 15) + '" alt="" loading="lazy">' + soPolySvg(verts, 36) + '</span>';
                    }

                    html += '<tr><td colspan="6" style="padding:0;">' +
                        '<div class="so-field-card' + (isChecked ? ' selected' : '') + '" data-fid="' + escHtml(f.fieldId) + '">' +
                            '<input type="checkbox" class="form-check-input js-so-field-cb m-0" value="' + escHtml(f.fieldId) + '"' + (isChecked ? ' checked' : '') + '>' +
                            thumbHtml +
                            '<div style="min-width:0; flex:1;">' +
                                '<div style="font-size:12.5px; font-weight:600; color:var(--theme-black);">Field ' + escHtml(f.fieldNum) + '</div>' +
                                '<div style="font-size:11px; color:var(--theme-gray-text);">' + f.area.toFixed(1) + ' ha &bull; ' + escHtml(f.variety) + ' &bull; ' + escHtml(f.stage) + '</div>' +
                            '</div>' +
                        '</div>' +
                    '</td></tr>';
                });
            });
            tbody.innerHTML = html;

            if (filteredFields.length > slice.length) {
                footerEl.style.display = 'block';
                footerEl.textContent = 'Showing ' + slice.length + ' of ' + filteredFields.length + ' fields — scroll down to load 10 more';
            } else {
                footerEl.style.display = 'block';
                footerEl.textContent = 'Showing all ' + filteredFields.length + (filteredFields.length === 1 ? ' field' : ' fields');
            }

            if (selectAllCb) {
                selectAllCb.checked = filteredFields.length > 0 && filteredFields.every(function (f) { return selectedFieldIds.has(f.fieldId); });
            }
        }

        // Click anywhere on a field card row to toggle its checkbox
        tbody.addEventListener('click', function (e) {
            if (e.target.closest('.js-so-field-cb')) return;
            const card = e.target.closest('.so-field-card');
            if (!card) return;
            const cb = card.querySelector('.js-so-field-cb');
            if (!cb) return;
            cb.checked = !cb.checked;
            cb.dispatchEvent(new Event('change', { bubbles: true }));
        });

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
            const card = cb.closest('.so-field-card');
            if (card) card.classList.toggle('selected', cb.checked);
            if (cb.checked) selectedFieldIds.add(cb.value);
            else selectedFieldIds.delete(cb.value);

            if (selectAllCb) {
                selectAllCb.checked = filteredFields.length > 0 && filteredFields.every(function (f) { return selectedFieldIds.has(f.fieldId); });
            }
            recalcEstimates();
        });

        // Select All (applies to current filtered list)
        if (selectAllCb) {
            selectAllCb.addEventListener('change', function () {
                filteredFields.forEach(function (f) {
                    if (selectAllCb.checked) selectedFieldIds.add(f.fieldId);
                    else selectedFieldIds.delete(f.fieldId);
                });
                renderFieldsTable();
                recalcEstimates();
            });
        }

        [laborInput, durInput].forEach(function (el) {
            if (el) el.addEventListener('change', recalcEstimates);
            if (el) el.addEventListener('input', recalcEstimates);
        });

        if (typeof window.initSelect2Others === 'function') {
            window.initSelect2Others('#soOperationType', {
                dropdownParent: $('#scheduleOperationModal'),
                placeholder: 'Select operation type'
            });
        }

        if (typeof window.initEmployeeSelect2 === 'function') {
            window.initEmployeeSelect2('#soAssignedTo', {
                dropdownParent: $('#scheduleOperationModal'),
                placeholder: 'Select employee'
            });
        }

        addInputStockRow();
        addEquipmentRow();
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

                const fd = new FormData(form);
                fd.append('action', 'add');
                fd.append('affectedFields', JSON.stringify(Array.from(selectedFieldIds)));

                const submitBtn = form.querySelector('button[type="submit"]');
                const origHtml = submitBtn ? submitBtn.innerHTML : '';
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Saving...';
                }

                fetch('<?php echo WEB_ROOT; ?>crop-calendar/api/operation.php', {
                    method: 'POST',
                    body: fd
                })
                    .then(function (r) { return r.json(); })
                    .then(function (res) {
                        if (res.status === 'success') {
                            bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                            form.reset();
                            selectedFieldIds.clear();
                            visibleCount = 5;
                            filteredFields = allSchedFields.slice();
                            renderFieldsTable();
                            recalcEstimates();
                            if (typeof showAlert === 'function') {
                                showAlert('success', 'Operation Scheduled', res.message || 'Operation saved successfully.').then(function () {
                                    if (typeof window.loadCropOperations === 'function') {
                                        window.loadCropOperations();
                                    } else {
                                        window.location.reload();
                                    }
                                });
                            } else if (typeof window.loadCropOperations === 'function') {
                                window.loadCropOperations();
                            } else {
                                window.location.reload();
                            }
                        } else if (typeof showAlert === 'function') {
                            showAlert('warning', 'Unable to Save', res.message || 'Failed to schedule operation.');
                        }
                    })
                    .catch(function () {
                        if (typeof showAlert === 'function') {
                            showAlert('warning', 'Error', 'Something went wrong while scheduling the operation.');
                        }
                    })
                    .finally(function () {
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = origHtml;
                        }
                    });
            });
        }
    });
</script>
