<?php
$actModalFarms     = [];
$actModalFields    = [];
$actModalStocks    = [];
$actModalEquip     = [];
$actModalEmployees = [];
$actModalCrews     = [];

if (isset($conn) && isset($_SESSION['user_id'])) {
    try {
        $stmtU = $conn->prepare("SELECT clientId FROM tblUser WHERE userId = :uid LIMIT 1");
        $stmtU->execute([':uid' => (int) $_SESSION['user_id']]);
        $uRow = $stmtU->fetch(PDO::FETCH_ASSOC);
        $actClientId = isset($uRow['clientId']) && $uRow['clientId'] !== null ? (int) $uRow['clientId'] : 0;

        // Farms
        try {
            $stmtFm = $conn->prepare("SELECT farmId, farmName, farmLocation, farmMap FROM tblFarm WHERE clientId = :cid AND isDeleted = 0 ORDER BY farmName ASC");
            $stmtFm->execute([':cid' => $actClientId]);
            $actModalFarms = $stmtFm->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {}

        // Fields
        try {
            $stmtFd = $conn->prepare("SELECT fieldId, farmName, fieldNum, fieldArea, mapVertex FROM tblField WHERE clientId = :cid AND isDeleted = 0 ORDER BY farmName ASC, fieldNum ASC");
            $stmtFd->execute([':cid' => $actClientId]);
            $actModalFields = $stmtFd->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {}

        // Inventory (split into Input/Consumable vs Equipment)
        try {
            $stmtInv = $conn->prepare("
                SELECT i.inventoryId, i.inventoryNumber, i.category, i.itemName, i.quantity, i.locationType,
                       f.farmName, b.bodegaName
                FROM tblInventory i
                LEFT JOIN tblFarm f ON i.locationType = 'farm' AND f.farmId = i.mainId
                LEFT JOIN tblBodega b ON i.locationType = 'bodega' AND b.bodegaId = i.mainId
                WHERE i.clientId = :cid AND i.isDeleted = 0
                ORDER BY i.category ASC, i.itemName ASC
            ");
            $stmtInv->execute([':cid' => $actClientId]);
            $invRows = $stmtInv->fetchAll(PDO::FETCH_ASSOC);
            foreach ($invRows as $ir) {
                $cat = strtolower((string) ($ir['category'] ?? ''));
                if (strpos($cat, 'tractor') !== false || strpos($cat, 'fleet') !== false || strpos($cat, 'implement') !== false) {
                    $actModalEquip[] = $ir;
                } else {
                    $actModalStocks[] = $ir;
                }
            }
        } catch (PDOException $e) {}

        // Employees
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
            $stmtEmp->execute([':cid' => $actClientId]);
            $actModalEmployees = $stmtEmp->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {}

        // Crews
        try {
            $stmtCrew = $conn->prepare("
                SELECT c.crewId, c.supervisorId, c.crewName, c.membersId,
                       CONCAT(COALESCE(e.firstName, ''), ' ', COALESCE(e.lastName, '')) AS supervisorName
                FROM tblCrew c
                LEFT JOIN tblEmployee e ON e.employeeId = c.supervisorId AND e.isDeleted = 0
                WHERE c.clientId = :cid AND c.isDeleted = 0
                ORDER BY c.crewName ASC
            ");
            $stmtCrew->execute([':cid' => $actClientId]);
            $actModalCrews = $stmtCrew->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {}
    } catch (PDOException $e) {}
}
?>
<style>
    #addActivityModal .modal-content {
        background-color: var(--theme-white);
        color: var(--theme-black);
        border: 1px solid var(--theme-gray-border);
        border-radius: 12px;
    }

    #addActivityModal .modal-header,
    #addActivityModal .modal-footer {
        border-color: var(--theme-gray-border);
    }

    #addActivityModal .modal-col-title {
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--theme-green);
        padding-bottom: 6px;
        margin-bottom: 12px;
        border-bottom: 1px solid var(--theme-gray-border);
    }

    #addActivityModal .wizard-steps {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--theme-gray-border);
    }

    #addActivityModal .wizard-step-indicator {
        flex: 1;
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        text-align: center;
    }

    #addActivityModal .wizard-step-indicator:not(:last-child)::after {
        content: '';
        position: absolute;
        top: 15px;
        left: calc(50% + 18px);
        width: calc(100% - 36px);
        height: 2px;
        background-color: var(--theme-gray-border);
        transition: background 0.2s ease;
    }

    #addActivityModal .wizard-step-indicator.done:not(:last-child)::after {
        background: var(--color-success);
    }

    #addActivityModal .wizard-step-indicator.done:has(+ .wizard-step-indicator.active)::after {
        background: linear-gradient(90deg, var(--color-success), var(--color-primary));
    }

    #addActivityModal .wizard-step-indicator.active:not(:last-child)::after {
        background: linear-gradient(90deg, var(--color-primary), var(--theme-gray-border));
    }

    #addActivityModal .wizard-step-num {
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

    #addActivityModal .wizard-step-indicator.active .wizard-step-num {
        background-color: var(--color-primary);
        border-color: var(--color-primary);
        color: #FFFFFF;
        box-shadow: 0 0 0 4px var(--color-primary-soft);
    }

    #addActivityModal .wizard-step-indicator.done .wizard-step-num {
        background-color: var(--color-success);
        border-color: var(--color-success);
        color: #FFFFFF;
    }

    #addActivityModal .wizard-step-label {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--theme-gray-text);
        transition: color 0.2s ease;
    }

    #addActivityModal .wizard-step-indicator.active .wizard-step-label {
        color: var(--color-primary);
    }

    #addActivityModal .wizard-step-indicator.done .wizard-step-label {
        color: var(--color-success);
    }

    #addActivityModal .wizard-pane {
        display: none;
    }

    #addActivityModal .wizard-pane.active {
        display: block;
    }

    .act-status-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-right: 6px;
        vertical-align: middle;
    }

    .act-res-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 6px;
    }

    .act-res-add-btn {
        border: none;
        background: transparent;
        color: var(--theme-green);
        font-size: 12px;
        font-weight: 600;
        padding: 0;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        cursor: pointer;
    }

    .act-res-add-btn:hover {
        text-decoration: underline;
    }

    .act-res-row {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
    }

    .act-res-remove {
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

    .act-res-remove:hover {
        border-color: #DC2626;
        color: #DC2626;
        background-color: rgba(220, 38, 38, 0.1);
    }

    .act-inv-opt {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 2px 0;
    }

    .act-inv-icon {
        width: 28px;
        height: 28px;
        border-radius: 7px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    .act-inv-meta {
        font-size: 11px;
        color: var(--theme-gray-text);
    }

    .select2-results__option--highlighted .act-inv-meta {
        color: rgba(255, 255, 255, 0.85);
    }

    .act-crew-badge {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: rgba(60, 134, 90, 0.16);
        color: var(--theme-green);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }

    .select2-results__option--highlighted .act-crew-badge {
        background: rgba(255, 255, 255, 0.22);
        color: #FFFFFF;
    }

    .act-qty-hint {
        font-size: 11px;
        color: var(--theme-gray-text);
        margin-top: 3px;
    }

    /* Rich Select2 options with Map / Vertex thumbnails */
    .s2-act-opt {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 2px 0;
    }

    .s2-act-thumb {
        width: 38px;
        height: 38px;
        border-radius: 7px;
        overflow: hidden;
        flex-shrink: 0;
        position: relative;
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-gray-border);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--theme-green);
        font-size: 16px;
    }

    .s2-act-thumb.has-vertex {
        border-color: var(--theme-green);
    }

    .s2-act-thumb.no-vertex {
        border: 1px dashed var(--theme-gray-border);
        color: var(--theme-gray-text);
        opacity: 0.7;
    }

    .s2-act-thumb img,
    .s2-act-sel-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .s2-act-pin {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background-color: var(--theme-green);
        border: 1.5px solid #FFFFFF;
        box-shadow: 0 0 0 2px rgba(60, 134, 90, 0.35), 0 1px 3px rgba(0, 0, 0, 0.45);
    }

    .s2-act-poly-svg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
    }

    .s2-act-info {
        min-width: 0;
        flex: 1;
        line-height: 1.25;
    }

    .s2-act-name {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--theme-black);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .s2-act-sub {
        font-size: 11px;
        color: var(--theme-gray-text);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-top: 2px;
    }

    .select2-results__option--highlighted .s2-act-name {
        color: #FFFFFF;
    }

    .select2-results__option--highlighted .s2-act-sub {
        color: rgba(255, 255, 255, 0.85);
    }

    .s2-act-sel {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        max-width: 100%;
        vertical-align: middle;
    }

    .s2-act-sel-thumb {
        width: 20px;
        height: 20px;
        border-radius: 4px;
        overflow: hidden;
        flex-shrink: 0;
        position: relative;
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-gray-border);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--theme-green);
        font-size: 11px;
    }

    .s2-act-sel-thumb.no-vertex {
        border-style: dashed;
        color: var(--theme-gray-text);
    }

    .s2-act-sel-pin {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background-color: var(--theme-green);
        border: 1px solid #FFFFFF;
    }
</style>

<!-- Add Field Activity Modal (Static, 3-Step Wizard) -->
<div class="modal fade" id="addActivityModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="addActivityModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header py-2 px-3">
                <h6 class="modal-title fw-bold d-flex align-items-center gap-2" id="addActivityModalLabel">
                    <i class="ph-fill ph-tractor" style="color: var(--theme-green); font-size: 18px;"></i>
                    <span id="addActivityModalTitle">Add Activity</span>
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="addActivityForm">
                <div class="modal-body p-3">
                    <!-- 3-Step Wizard Stepper -->
                    <div class="wizard-steps" id="actWizardSteps">
                        <div class="wizard-step-indicator active" data-step="1">
                            <span class="wizard-step-num">1</span>
                            <span class="wizard-step-label">Activity &amp; Location</span>
                        </div>
                        <div class="wizard-step-indicator" data-step="2">
                            <span class="wizard-step-num">2</span>
                            <span class="wizard-step-label">Consumables &amp; Machinery</span>
                        </div>
                        <div class="wizard-step-indicator" data-step="3">
                            <span class="wizard-step-num">3</span>
                            <span class="wizard-step-label">Crew &amp; Field Notes</span>
                        </div>
                    </div>

                    <!-- Step 1: Activity & Location -->
                    <div class="wizard-pane active" data-step="1">
                        <div class="modal-col-title">1. Activity &amp; Location</div>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label class="form-label" for="actType">Activity Type</label>
                                <select class="form-select js-select2-others" id="actType" name="activityType" data-other-name="customActivityType" data-other-placeholder="Enter activity type">
                                    <option value="" selected>Select activity</option>
                                    <option value="Land Preparation">Land Preparation</option>
                                    <option value="Planting">Planting</option>
                                    <option value="Fertilizer Application">Fertilizer Application</option>
                                    <option value="Herbicide">Herbicide</option>
                                    <option value="Insecticide">Insecticide</option>
                                    <option value="Molasses">Molasses</option>
                                    <option value="Irrigation">Irrigation</option>
                                    <option value="Cultivation">Cultivation</option>
                                    <option value="Harvesting">Harvesting</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label" for="actFarm">Farm</label>
                                <select class="form-select" id="actFarm" name="farmName">
                                    <option value=""></option>
                                    <?php
                                    foreach ($actModalFarms as $fm):
                                        $fmLocRaw = trim((string) ($fm['farmLocation'] ?? ''));
                                        $fmLocShort = '';
                                        if ($fmLocRaw !== '') {
                                            $parts = array_values(array_filter(array_map('trim', explode(',', $fmLocRaw))));
                                            if (count($parts) > 1) {
                                                $last = end($parts);
                                                if (count($parts) >= 4 || preg_match('/\b(region|ncr|car|barmm|armm|visayas|mindanao|luzon|calabarzon|mimaropa|soccsksargen)\b/i', $last)) {
                                                    array_pop($parts);
                                                }
                                            }
                                            $fmLocShort = implode(', ', array_reverse($parts));
                                        }
                                        $fmLat = '';
                                        $fmLng = '';
                                        if (!empty($fm['farmMap'])) {
                                            $mDec = json_decode($fm['farmMap'], true);
                                            if (is_array($mDec) && isset($mDec['lat'], $mDec['lng'])) {
                                                $fmLat = (string) $mDec['lat'];
                                                $fmLng = (string) $mDec['lng'];
                                            }
                                        }
                                        ?>
                                        <option
                                            value="<?php echo htmlspecialchars($fm['farmName']); ?>"
                                            data-loc-short="<?php echo htmlspecialchars($fmLocShort); ?>"
                                            data-lat="<?php echo htmlspecialchars($fmLat); ?>"
                                            data-lng="<?php echo htmlspecialchars($fmLng); ?>"
                                        ><?php echo htmlspecialchars($fm['farmName']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label" for="actFieldBlock">Field Block</label>
                                <select class="form-select" id="actFieldBlock" name="fieldId" disabled>
                                    <option value=""></option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="actDate">Activity Date</label>
                                <input type="date" class="form-control" id="actDate" name="activityDate">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="actAreaCovered">Area Covered (ha)</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" class="form-control" id="actAreaCovered" name="areaCovered" placeholder="Enter area">
                                    <span class="input-group-text" style="font-size: 11px;">Ha</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Consumables & Machinery -->
                    <div class="wizard-pane" data-step="2">
                        <div class="modal-col-title">2. Consumables &amp; Machinery</div>

                        <div class="mb-3">
                            <div class="act-res-header">
                                <label class="form-label mb-0">Required Input Stock</label>
                                <button type="button" class="act-res-add-btn" id="actAddStockBtn">
                                    <i class="ph ph-plus"></i><span>Add Input Stock</span>
                                </button>
                            </div>
                            <div id="actStockRowsWrap"></div>
                        </div>

                        <div>
                            <div class="act-res-header">
                                <label class="form-label mb-0">Required Equipment</label>
                                <button type="button" class="act-res-add-btn" id="actAddEquipBtn">
                                    <i class="ph ph-plus"></i><span>Add Equipment</span>
                                </button>
                            </div>
                            <div id="actEquipRowsWrap"></div>
                        </div>
                    </div>

                    <!-- Step 3: Crew & Field Notes -->
                    <div class="wizard-pane" data-step="3">
                        <div class="modal-col-title">3. Crew &amp; Field Notes</div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label" for="actLeadBy">Lead</label>
                                <select class="form-select" id="actLeadBy" name="leadBy">
                                    <option value=""></option>
                                    <?php
                                    $actGroupedEmps = [];
                                    foreach ($actModalEmployees as $emp) {
                                        $dept = $emp['departmentName'] ?: 'Unassigned';
                                        $actGroupedEmps[$dept][] = $emp;
                                    }
                                    foreach ($actGroupedEmps as $deptName => $emps):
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
                                                    data-emp-id="<?php echo (int) $emp['employeeId']; ?>"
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
                                <label class="form-label" for="actCrew">Crew</label>
                                <select class="form-select" id="actCrew" name="crewId" disabled>
                                    <option value=""></option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label" for="actRemarks">Remarks</label>
                                <textarea class="form-control" id="actRemarks" name="remarks" rows="4" placeholder="Enter remarks or field observations..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer py-2 px-3 d-flex justify-content-between">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline d-none" id="actPrevBtn">Previous</button>
                        <button type="button" class="btn btn-success" id="actNextBtn">Next</button>
                        <button type="submit" class="btn btn-success d-none" id="actSaveBtn">Save Activity</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const allActFields = <?php echo json_encode($actModalFields, JSON_UNESCAPED_UNICODE); ?>;
        const allActCrews  = <?php echo json_encode($actModalCrews, JSON_UNESCAPED_UNICODE); ?>;
        const actStockItems = <?php echo json_encode($actModalStocks, JSON_UNESCAPED_UNICODE); ?>;
        const actEquipItems = <?php echo json_encode($actModalEquip, JSON_UNESCAPED_UNICODE); ?>;
        const modalEl    = document.getElementById('addActivityModal');
        if (!modalEl) return;

        const indicators = modalEl.querySelectorAll('#actWizardSteps .wizard-step-indicator');
        const panes      = modalEl.querySelectorAll('#addActivityForm .wizard-pane');
        const prevBtn    = document.getElementById('actPrevBtn');
        const nextBtn    = document.getElementById('actNextBtn');
        const saveBtn    = document.getElementById('actSaveBtn');
        const formEl     = document.getElementById('addActivityForm');
        const areaInput  = document.getElementById('actAreaCovered');
        const stockWrap  = document.getElementById('actStockRowsWrap');
        const equipWrap  = document.getElementById('actEquipRowsWrap');
        const addStockBtn = document.getElementById('actAddStockBtn');
        const addEquipBtn = document.getElementById('actAddEquipBtn');

        let currentStep = 1;
        const totalSteps = 3;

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

        prevBtn.addEventListener('click', function () { showStep(currentStep - 1); });
        nextBtn.addEventListener('click', function () { showStep(currentStep + 1); });
        indicators.forEach(function (el) {
            el.addEventListener('click', function () {
                showStep(parseInt(el.getAttribute('data-step'), 10));
            });
        });

        function escActHtml(str) {
            const d = document.createElement('div');
            d.textContent = str == null ? '' : String(str);
            return d.innerHTML;
        }

        function latLngToEsriTile(lat, lng, z) {
            const latRad = lat * Math.PI / 180;
            const n = Math.pow(2, z);
            const x = Math.floor((lng + 180) / 360 * n);
            const y = Math.floor((1 - Math.log(Math.tan(latRad) + 1 / Math.cos(latRad)) / Math.PI) / 2 * n);
            return 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/' + z + '/' + y + '/' + x;
        }

        function buildVertexSvg(verts, size) {
            if (!Array.isArray(verts) || verts.length < 3) return '';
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
                const x = ox + (p[1] - minLng) * scale;
                const y = oy + (maxLat - p[0]) * scale;
                return x.toFixed(1) + ',' + y.toFixed(1);
            }).join(' ');
            return '<svg class="s2-act-poly-svg" viewBox="0 0 ' + size + ' ' + size + '"><polygon points="' + pts + '" fill="rgba(60,134,90,0.48)" stroke="#22D3EE" stroke-width="1.6" stroke-linejoin="round"/></svg>';
        }

        function formatActFarmResult(opt) {
            if (!opt.id) return opt.text;
            const el = opt.element;
            const locShort = el ? (el.getAttribute('data-loc-short') || '') : '';
            const lat = el ? parseFloat(el.getAttribute('data-lat') || '') : NaN;
            const lng = el ? parseFloat(el.getAttribute('data-lng') || '') : NaN;
            const hasCoords = !isNaN(lat) && !isNaN(lng);
            const thumbHtml = hasCoords
                ? '<div class="s2-act-thumb"><img src="' + latLngToEsriTile(lat, lng, 14) + '" alt="" loading="lazy"><span class="s2-act-pin"></span></div>'
                : '<div class="s2-act-thumb"><i class="ph-fill ph-map-pin"></i></div>';

            return $(
                '<div class="s2-act-opt">' +
                    thumbHtml +
                    '<div class="s2-act-info">' +
                        '<div class="s2-act-name">' + escActHtml(opt.text) + '</div>' +
                        (locShort ? '<div class="s2-act-sub">' + escActHtml(locShort) + '</div>' : '') +
                    '</div>' +
                '</div>'
            );
        }

        function formatActFarmSelection(opt) {
            if (!opt.id) return opt.text;
            const el = opt.element;
            const lat = el ? parseFloat(el.getAttribute('data-lat') || '') : NaN;
            const lng = el ? parseFloat(el.getAttribute('data-lng') || '') : NaN;
            const hasCoords = !isNaN(lat) && !isNaN(lng);
            const thumbHtml = hasCoords
                ? '<span class="s2-act-sel-thumb"><img src="' + latLngToEsriTile(lat, lng, 14) + '" alt=""><span class="s2-act-sel-pin"></span></span>'
                : '<span class="s2-act-sel-thumb"><i class="ph-fill ph-map-pin"></i></span>';

            return $('<span class="s2-act-sel">' + thumbHtml + '<span class="text-truncate">' + escActHtml(opt.text) + '</span></span>');
        }

        function formatActFieldResult(opt) {
            if (!opt.id) return opt.text;
            const el = opt.element;
            const fNum = el ? (el.getAttribute('data-field-num') || opt.text) : opt.text;
            const fArea = el ? (el.getAttribute('data-area') || '') : '';
            const vRaw = el ? (el.getAttribute('data-vertex') || '') : '';
            let verts = [];
            try { const p = vRaw ? JSON.parse(vRaw) : []; if (Array.isArray(p) && p.length >= 3) verts = p; } catch (e) {}

            let thumbHtml = '<div class="s2-act-thumb no-vertex"><i class="ph ph-polygon"></i></div>';
            if (verts.length >= 3) {
                const cLat = verts.reduce(function (s, p) { return s + p[0]; }, 0) / verts.length;
                const cLng = verts.reduce(function (s, p) { return s + p[1]; }, 0) / verts.length;
                thumbHtml = '<div class="s2-act-thumb has-vertex"><img src="' + latLngToEsriTile(cLat, cLng, 15) + '" alt="" loading="lazy">' + buildVertexSvg(verts, 38) + '</div>';
            }

            return $(
                '<div class="s2-act-opt">' +
                    thumbHtml +
                    '<div class="s2-act-info">' +
                        '<div class="s2-act-name">Field ' + escActHtml(fNum) + '</div>' +
                        (fArea ? '<div class="s2-act-sub">' + Number(fArea).toFixed(1) + ' ha</div>' : '') +
                    '</div>' +
                '</div>'
            );
        }

        function formatActFieldSelection(opt) {
            if (!opt.id) return opt.text;
            const el = opt.element;
            const vRaw = el ? (el.getAttribute('data-vertex') || '') : '';
            let verts = [];
            try { const p = vRaw ? JSON.parse(vRaw) : []; if (Array.isArray(p) && p.length >= 3) verts = p; } catch (e) {}

            let thumbHtml = '<span class="s2-act-sel-thumb no-vertex"><i class="ph ph-polygon"></i></span>';
            if (verts.length >= 3) {
                const cLat = verts.reduce(function (s, p) { return s + p[0]; }, 0) / verts.length;
                const cLng = verts.reduce(function (s, p) { return s + p[1]; }, 0) / verts.length;
                thumbHtml = '<span class="s2-act-sel-thumb" style="border-color: var(--theme-green);"><img src="' + latLngToEsriTile(cLat, cLng, 15) + '" alt="">' + buildVertexSvg(verts, 20) + '</span>';
            }
            return $('<span class="s2-act-sel">' + thumbHtml + '<span class="text-truncate">' + escActHtml(opt.text) + '</span></span>');
        }

        function formatStatusOpt(state) {
            if (!state.id) return state.text;
            const col = state.element ? (state.element.getAttribute('data-color') || '#16A34A') : '#16A34A';
            return $('<span><span class="act-status-dot" style="background-color:' + col + ';"></span>' + state.text + '</span>');
        }

        function populateFieldBlocks(farmName) {
            const $fb = $('#actFieldBlock');
            $fb.empty().append('<option value=""></option>');
            if (!farmName) {
                $fb.prop('disabled', true).val('').trigger('change.select2');
                areaInput.value = '';
                return;
            }
            const list = allActFields.filter(function (f) { return (f.farmName || '') === farmName; });
            list.forEach(function (f) {
                const areaTxt = f.fieldArea ? (' (' + Number(f.fieldArea).toFixed(1) + ' ha)') : '';
                const $o = $('<option></option>')
                    .val(f.fieldId)
                    .attr('data-field-num', f.fieldNum || '')
                    .attr('data-area', f.fieldArea || '')
                    .attr('data-vertex', f.mapVertex || '')
                    .text('Field ' + (f.fieldNum || '') + areaTxt);
                $fb.append($o);
            });
            $fb.prop('disabled', false).val('').trigger('change.select2');
        }

        function getActInvCatStyle(cat) {
            const c = String(cat || '').toLowerCase();
            if (c.indexOf('tractor') !== -1 || c.indexOf('fleet') !== -1) return { icon: 'ph-tractor', bg: 'rgba(37, 99, 235, 0.14)', color: '#3B82F6' };
            if (c.indexOf('implement') !== -1) return { icon: 'ph-gear', bg: 'rgba(60, 134, 90, 0.16)', color: '#3C865A' };
            if (c.indexOf('spare') !== -1) return { icon: 'ph-wrench', bg: 'rgba(234, 140, 21, 0.16)', color: '#EA8C15' };
            return { icon: 'ph-package', bg: 'rgba(124, 58, 237, 0.14)', color: '#8B5CF6' };
        }

        function formatActInvOpt(state) {
            if (!state.id || !state.element) return state.text;
            const el = state.element;
            const cat  = el.getAttribute('data-cat') || '';
            const code = el.getAttribute('data-code') || '';
            const qty  = el.getAttribute('data-qty-lbl') || '';
            const loc  = el.getAttribute('data-loc') || '';
            const st = getActInvCatStyle(cat);
            return $(
                '<div class="s2-emp-option">' +
                    '<div class="s2-emp-left">' +
                        '<span style="width:28px;height:28px;border-radius:7px;background:' + st.bg + ';color:' + st.color + ';display:inline-flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;"><i class="ph ' + st.icon + '"></i></span>' +
                        '<div>' +
                            '<div class="s2-emp-name">' + escActHtml(el.getAttribute('data-name') || state.text) + '</div>' +
                            '<div class="s2-emp-num">' + escActHtml((code || '') + (qty ? ' • ' + qty : '')) + '</div>' +
                        '</div>' +
                    '</div>' +
                    (loc ? '<span class="s2-emp-position">' + escActHtml(loc) + '</span>' : '') +
                '</div>'
            );
        }

        function formatActInvSel(state) {
            if (!state.id || !state.element) return state.text;
            const el = state.element;
            const st = getActInvCatStyle(el.getAttribute('data-cat') || '');
            const qty = el.getAttribute('data-qty-lbl') || '';
            return $(
                '<span class="s2-emp-selected">' +
                    '<span style="width:20px;height:20px;border-radius:5px;background:' + st.bg + ';color:' + st.color + ';display:inline-flex;align-items:center;justify-content:center;font-size:11px;flex-shrink:0;"><i class="ph ' + st.icon + '"></i></span>' +
                    '<span class="text-truncate">' + escActHtml(el.getAttribute('data-name') || state.text) + '</span>' +
                    (qty ? '<span class="s2-emp-selected-sub">(' + escActHtml(qty) + ')</span>' : '') +
                '</span>'
            );
        }

        function buildActGroupedInvOptions(items, placeholder, showQty) {
            let html = '<option value="">' + escActHtml(placeholder) + '</option>';
            const groups = {};
            items.forEach(function (it) {
                const cat = it.category || 'Other';
                if (!groups[cat]) groups[cat] = [];
                groups[cat].push(it);
            });
            Object.keys(groups).forEach(function (cat) {
                html += '<optgroup label="' + escActHtml(cat) + '">';
                groups[cat].forEach(function (it) {
                    const q = Number(it.quantity || 0);
                    const qtyLbl = showQty ? q.toLocaleString() : '1 Unit';
                    const locTxt = it.locationType === 'bodega'
                        ? (it.bodegaName || 'Bodega')
                        : (it.farmName || 'Farm');
                    html += '<option value="' + it.inventoryId + '"' +
                        ' data-cat="' + escActHtml(cat) + '"' +
                        ' data-name="' + escActHtml(it.itemName || '') + '"' +
                        ' data-code="' + escActHtml(it.inventoryNumber || '') + '"' +
                        ' data-qty="' + q + '"' +
                        ' data-qty-lbl="' + escActHtml(qtyLbl) + '"' +
                        ' data-loc="' + escActHtml(locTxt) + '">' +
                        escActHtml(it.itemName || '') +
                    '</option>';
                });
                html += '</optgroup>';
            });
            return html;
        }

        function addActStockRow() {
            if (!stockWrap) return;
            const row = document.createElement('div');
            row.className = 'act-res-row js-act-stock-row';
            row.innerHTML =
                '<div style="flex:1; min-width:0;">' +
                    '<select class="form-select js-act-stock-sel" name="inputStockIds[]">' +
                        buildActGroupedInvOptions(actStockItems, 'Select stock item', true) +
                    '</select>' +
                '</div>' +
                '<div style="width:115px; flex-shrink:0;">' +
                    '<input type="number" class="form-control js-act-stock-qty" name="inputStockQtys[]" min="0" step="0.01" placeholder="Qty" readonly style="cursor:not-allowed; opacity:0.65;">' +
                '</div>' +
                '<button type="button" class="act-res-remove js-act-remove-row" title="Remove"><i class="ph ph-x"></i></button>';
            stockWrap.appendChild(row);

            const stockSel = row.querySelector('.js-act-stock-sel');
            const qtyInp   = row.querySelector('.js-act-stock-qty');

            function syncLimit() {
                const opt = stockSel.options[stockSel.selectedIndex];
                if (!stockSel.value || !opt) {
                    qtyInp.value = '';
                    qtyInp.readOnly = true;
                    qtyInp.style.cursor = 'not-allowed';
                    qtyInp.style.opacity = '0.65';
                    qtyInp.removeAttribute('max');
                    qtyInp.placeholder = 'Qty';
                } else {
                    const maxAvail = parseFloat(opt.getAttribute('data-qty') || '0') || 0;
                    qtyInp.readOnly = false;
                    qtyInp.style.cursor = '';
                    qtyInp.style.opacity = '1';
                    qtyInp.max = maxAvail;
                    qtyInp.placeholder = 'Max ' + maxAvail.toLocaleString();
                    if (qtyInp.value !== '' && parseFloat(qtyInp.value) > maxAvail) {
                        qtyInp.value = maxAvail;
                    }
                }
            }

            function warnFirst() {
                if (!stockSel.value) {
                    qtyInp.blur();
                    if (typeof showAlert === 'function') {
                        showAlert('warning', 'Select Stock First', 'Please select an input stock item first before entering a quantity.');
                    } else if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'warning', title: 'Select Stock First', text: 'Please select an input stock item first before entering a quantity.' });
                    }
                }
            }

            qtyInp.addEventListener('click', warnFirst);
            qtyInp.addEventListener('keydown', function (ev) {
                if (!stockSel.value) { ev.preventDefault(); warnFirst(); }
            });
            qtyInp.addEventListener('input', function () {
                const mx = parseFloat(this.getAttribute('max'));
                const cv = parseFloat(this.value);
                if (!isNaN(mx) && !isNaN(cv) && cv > mx) this.value = mx;
                else if (!isNaN(cv) && cv < 0) this.value = 0;
            });

            if (window.jQuery && $.fn && $.fn.select2) {
                $(stockSel).select2({
                    dropdownParent: $('#addActivityModal'),
                    placeholder: 'Select stock item',
                    allowClear: true,
                    templateResult: formatActInvOpt,
                    templateSelection: formatActInvSel,
                    width: '100%'
                }).on('change', syncLimit);
            }

            row.querySelector('.js-act-remove-row').addEventListener('click', function () {
                if (stockWrap.querySelectorAll('.js-act-stock-row').length > 1) row.remove();
            });
        }

        function addActEquipRow() {
            if (!equipWrap) return;
            const row = document.createElement('div');
            row.className = 'act-res-row js-act-equip-row';
            row.innerHTML =
                '<div style="flex:1; min-width:0;">' +
                    '<select class="form-select js-act-equip-sel" name="equipmentIds[]">' +
                        buildActGroupedInvOptions(actEquipItems, 'Select equipment', false) +
                    '</select>' +
                '</div>' +
                '<button type="button" class="act-res-remove js-act-remove-row" title="Remove"><i class="ph ph-x"></i></button>';
            equipWrap.appendChild(row);

            if (window.jQuery && $.fn && $.fn.select2) {
                $(row.querySelector('.js-act-equip-sel')).select2({
                    dropdownParent: $('#addActivityModal'),
                    placeholder: 'Select equipment',
                    allowClear: true,
                    templateResult: formatActInvOpt,
                    templateSelection: formatActInvSel,
                    width: '100%'
                });
            }

            row.querySelector('.js-act-remove-row').addEventListener('click', function () {
                if (equipWrap.querySelectorAll('.js-act-equip-row').length > 1) row.remove();
            });
        }

        if (addStockBtn) addStockBtn.addEventListener('click', addActStockRow);
        if (addEquipBtn) addEquipBtn.addEventListener('click', addActEquipRow);

        function initActSelect2() {
            if (!window.jQuery || !$.fn || !$.fn.select2) return;

            if (typeof window.initSelect2Others === 'function') {
                window.initSelect2Others('#actType', {
                    dropdownParent: $('#addActivityModal'),
                    placeholder: 'Select activity'
                });
            }

            const $fm = $('#actFarm');
            if ($fm.hasClass('select2-hidden-accessible')) $fm.select2('destroy');
            $fm.select2({
                dropdownParent: $('#addActivityModal'),
                placeholder: 'Select farm',
                allowClear: true,
                minimumResultsForSearch: 0,
                width: '100%',
                templateResult: formatActFarmResult,
                templateSelection: formatActFarmSelection
            });

            const $fb = $('#actFieldBlock');
            if ($fb.hasClass('select2-hidden-accessible')) $fb.select2('destroy');
            $fb.select2({
                dropdownParent: $('#addActivityModal'),
                placeholder: 'Select field block',
                allowClear: true,
                minimumResultsForSearch: 0,
                width: '100%',
                templateResult: formatActFieldResult,
                templateSelection: formatActFieldSelection
            });

            if (typeof window.initEmployeeSelect2 === 'function') {
                window.initEmployeeSelect2('#actLeadBy', {
                    dropdownParent: $('#addActivityModal'),
                    placeholder: 'Select lead'
                });
            }

            const $cr = $('#actCrew');
            if ($cr.hasClass('select2-hidden-accessible')) $cr.select2('destroy');
            $cr.select2({
                dropdownParent: $('#addActivityModal'),
                placeholder: 'Select crew',
                allowClear: true,
                minimumResultsForSearch: 0,
                width: '100%',
                templateResult: function (state) {
                    if (!state.id || !state.element) return state.text;
                    const el = state.element;
                    const name = el.getAttribute('data-name') || state.text;
                    const sup  = el.getAttribute('data-sup') || '';
                    const cnt  = parseInt(el.getAttribute('data-count') || '0', 10);
                    const meta = (sup ? 'Lead: ' + sup : 'No lead') + ' • ' + cnt + (cnt === 1 ? ' member' : ' members');
                    return $(
                        '<div class="s2-emp-option">' +
                            '<div class="s2-emp-left">' +
                                '<span class="act-crew-badge"><i class="ph ph-users-three"></i></span>' +
                                '<div>' +
                                    '<div class="s2-emp-name">' + escActHtml(name) + '</div>' +
                                    '<div class="s2-emp-num">' + escActHtml(meta) + '</div>' +
                                '</div>' +
                            '</div>' +
                        '</div>'
                    );
                },
                templateSelection: function (state) {
                    if (!state.id || !state.element) return state.text;
                    const el = state.element;
                    const name = el.getAttribute('data-name') || state.text;
                    const cnt  = parseInt(el.getAttribute('data-count') || '0', 10);
                    return $(
                        '<span class="s2-emp-selected">' +
                            '<span class="act-crew-badge" style="width:20px;height:20px;border-radius:5px;font-size:11px;"><i class="ph ph-users-three"></i></span>' +
                            '<span class="text-truncate">' + escActHtml(name) + '</span>' +
                            '<span class="s2-emp-selected-sub">(' + cnt + ')</span>' +
                        '</span>'
                    );
                }
            });
        }

        function populateCrewsByLead(empId) {
            const $cr = $('#actCrew');
            $cr.empty().append('<option value=""></option>');
            if (!empId) {
                $cr.prop('disabled', true).val('').trigger('change.select2');
                return;
            }
            const list = allActCrews.filter(function (c) {
                return String(c.supervisorId || '') === String(empId);
            });
            list.forEach(function (c) {
                let cnt = 0;
                try {
                    const m = c.membersId ? JSON.parse(c.membersId) : [];
                    if (Array.isArray(m)) cnt = m.length;
                } catch (e) {}
                const $o = $('<option></option>')
                    .val(c.crewId)
                    .attr('data-name', c.crewName || '')
                    .attr('data-sup', (c.supervisorName || '').trim())
                    .attr('data-count', cnt)
                    .text(c.crewName || '');
                $cr.append($o);
            });
            $cr.prop('disabled', false).val('').trigger('change.select2');
        }

        $('#actLeadBy').on('change', function () {
            const empId = $(this).find('option:selected').attr('data-emp-id') || '';
            populateCrewsByLead(empId);
        });

        $('#actFarm').on('change', function () {
            populateFieldBlocks($(this).val());
        });

        $('#actFieldBlock').on('change', function () {
            const area = $(this).find('option:selected').attr('data-area') || '';
            if (area) areaInput.value = area;
        });

        modalEl.addEventListener('show.bs.modal', function () {
            populateFieldBlocks($('#actFarm').val());
            populateCrewsByLead($('#actLeadBy option:selected').attr('data-emp-id') || '');
            initActSelect2();
            if (stockWrap && !stockWrap.querySelector('.js-act-stock-row')) addActStockRow();
            if (equipWrap && !equipWrap.querySelector('.js-act-equip-row')) addActEquipRow();
        });

        modalEl.addEventListener('hidden.bs.modal', function () {
            showStep(1);
            formEl.reset();
            if (stockWrap) { stockWrap.innerHTML = ''; addActStockRow(); }
            if (equipWrap) { equipWrap.innerHTML = ''; addActEquipRow(); }
            if (window.jQuery && $.fn && $.fn.select2) {
                $('#actType, #actFarm, #actFieldBlock, #actLeadBy, #actCrew').val('').trigger('change');
            }
            if (typeof window.setDatePickerValue === 'function') window.setDatePickerValue('#actDate', '');
            if (typeof window.resetSelect2Others === 'function') window.resetSelect2Others(modalEl);
        });

        formEl.addEventListener('submit', function (e) {
            e.preventDefault();
            const fd = new FormData(formEl);
            fd.append('action', 'add');

            saveBtn.disabled = true;
            const origText = saveBtn.textContent;
            saveBtn.textContent = 'Saving...';

            fetch('<?php echo WEB_ROOT; ?>field-activity/api/activity.php', {
                method: 'POST',
                body: fd
            })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.status === 'success') {
                        const inst = bootstrap.Modal.getInstance(modalEl);
                        if (inst) inst.hide();
                        showAlert('success', 'Saved', res.message || 'Field activity saved successfully.').then(function () {
                            if (typeof window.loadFieldActivities === 'function') {
                                window.loadFieldActivities();
                            }
                        });
                    } else {
                        showAlert('warning', 'Unable to Save', res.message || 'Failed to save activity.');
                    }
                })
                .catch(function () {
                    showAlert('warning', 'Error', 'Something went wrong while saving the activity.');
                })
                .finally(function () {
                    saveBtn.disabled = false;
                    saveBtn.textContent = origText;
                });
        });
    });
</script>
