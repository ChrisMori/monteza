<?php
$farmModalEmployees = [];
$farmModalCropTypes = [];
$farmModalVarieties = [];
$farmModalSoilTypes = [];
$farmModalIrrigations = [];
if (isset($conn) && isset($_SESSION['user_id'])) {
    try {
        $stmtU = $conn->prepare('SELECT clientId FROM tblUser WHERE userId = :uid LIMIT 1');
        $stmtU->execute([':uid' => (int) $_SESSION['user_id']]);
        $uRow = $stmtU->fetch(PDO::FETCH_ASSOC);
        $modalClientId = isset($uRow['clientId']) && $uRow['clientId'] !== null ? (int) $uRow['clientId'] : 0;

        $stmtEmpList = $conn->prepare("
            SELECT e.employeeId, e.employeeNum, e.firstName, e.lastName, ed.IDPicture, d.departmentName, p.positionName
            FROM tblEmployee e
            LEFT JOIN tblEmployeeDetails ed ON ed.employeeId = e.employeeId AND ed.isDeleted = 0
            LEFT JOIN tblDepartment d ON d.departmentId = e.departmentId AND d.isDeleted = 0
            LEFT JOIN tblPosition p ON p.positionId = e.positionId AND p.isDeleted = 0
            WHERE e.clientId = :clientId AND e.isDeleted = 0
            ORDER BY COALESCE(d.departmentName, 'Unassigned') ASC, e.lastName ASC, e.firstName ASC
        ");
        $stmtEmpList->execute([':clientId' => $modalClientId]);
        $farmModalEmployees = $stmtEmpList->fetchAll(PDO::FETCH_ASSOC);

        $stmtCropTypes = $conn->prepare('
            SELECT cropTypeId, cropTypeName
            FROM tblCropType
            WHERE (isDefault = 1 OR clientId = :clientId) AND isDeleted = 0
            ORDER BY cropTypeId ASC
        ');
        $stmtCropTypes->execute([':clientId' => $modalClientId]);
        $farmModalCropTypes = $stmtCropTypes->fetchAll(PDO::FETCH_ASSOC);

        try {
            $stmtVar = $conn->prepare('
                SELECT varietyId, varietyName
                FROM tblVariety
                WHERE (isDefault = 1 OR clientId = :clientId) AND isDeleted = 0
                ORDER BY varietyName ASC
            ');
            $stmtVar->execute([':clientId' => $modalClientId]);
            $farmModalVarieties = $stmtVar->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $farmModalVarieties = [];
        }

        try {
            $stmtSoil = $conn->prepare('
                SELECT soilTypeId, soilTypeName
                FROM tblSoilType
                WHERE (isDefault = 1 OR clientId = :clientId) AND isDeleted = 0
                ORDER BY soilTypeName ASC
            ');
            $stmtSoil->execute([':clientId' => $modalClientId]);
            $farmModalSoilTypes = $stmtSoil->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $farmModalSoilTypes = [];
        }

        try {
            $stmtIrr = $conn->prepare('
                SELECT irrigationId, irrigationName
                FROM tblIrrigation
                WHERE (isDefault = 1 OR clientId = :clientId) AND isDeleted = 0
                ORDER BY irrigationName ASC
            ');
            $stmtIrr->execute([':clientId' => $modalClientId]);
            $farmModalIrrigations = $stmtIrr->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $farmModalIrrigations = [];
        }
    } catch (PDOException $e) {
        $farmModalEmployees = [];
        $farmModalCropTypes = [];
    }
}
?>
<!-- Add Field Modal (Bootstrap modal-lg, 4-Step Wizard) -->
<style>
    #addFieldModal .modal-content {
        background-color: var(--theme-white);
        color: var(--theme-black);
        border: 1px solid var(--theme-gray-border);
        border-radius: 12px;
    }

    #addFieldModal .modal-header,
    #addFieldModal .modal-footer {
        border-color: var(--theme-gray-border);
    }

    #addFieldModal .modal-col-title {
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--theme-green);
        padding-bottom: 6px;
        margin-bottom: 10px;
        border-bottom: 1px solid var(--theme-gray-border);
    }

    #addFieldModal .form-label {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--theme-black);
        margin-bottom: 3px;
    }

    #addFieldModal .form-control,
    #addFieldModal .form-select {
        font-size: 13px;
        background-color: var(--theme-white);
        color: var(--theme-black);
        border-color: var(--theme-gray-border);
    }

    #addFieldModal .form-control:focus,
    #addFieldModal .form-select:focus {
        border-color: var(--theme-green);
        box-shadow: 0 0 0 0.15rem rgba(60, 134, 90, 0.2);
    }

    #addFieldModal .wizard-steps {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--theme-gray-border);
    }

    #addFieldModal .wizard-step-indicator {
        flex: 1;
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        text-align: center;
    }

    #addFieldModal .wizard-step-indicator:not(:last-child)::after {
        content: '';
        position: absolute;
        top: 15px;
        left: calc(50% + 18px);
        width: calc(100% - 36px);
        height: 2px;
        background-color: var(--theme-gray-border);
        transition: background 0.2s ease;
    }

    #addFieldModal .wizard-step-indicator.done:not(:last-child)::after {
        background: var(--color-success);
    }

    #addFieldModal .wizard-step-indicator.done:has(+ .wizard-step-indicator.active)::after {
        background: linear-gradient(90deg, var(--color-success), var(--color-primary));
    }

    #addFieldModal .wizard-step-indicator.active:not(:last-child)::after {
        background: linear-gradient(90deg, var(--color-primary), var(--theme-gray-border));
    }

    #addFieldModal .wizard-step-num {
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

    #addFieldModal .wizard-step-indicator.active .wizard-step-num {
        background-color: var(--color-primary);
        border-color: var(--color-primary);
        color: #FFFFFF;
        box-shadow: 0 0 0 4px var(--color-primary-soft);
    }

    #addFieldModal .wizard-step-indicator.done .wizard-step-num {
        background-color: var(--color-success);
        border-color: var(--color-success);
        color: #FFFFFF;
    }

    #addFieldModal .wizard-step-label {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--theme-gray-text);
        transition: color 0.2s ease;
    }

    #addFieldModal .wizard-step-indicator.active .wizard-step-label {
        color: var(--color-primary);
    }

    #addFieldModal .wizard-step-indicator.done .wizard-step-label {
        color: var(--color-success);
    }

    #addFieldModal .wizard-pane {
        display: none;
    }

    #addFieldModal .wizard-pane.active {
        display: block;
    }

    .new-plant-toggle {
        display: inline-flex;
        align-items: center;
        height: 33.5px;
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-gray-border);
        border-radius: 30px;
        padding: 2px;
        gap: 4px;
    }

    .new-plant-toggle input[type="radio"] {
        display: none;
    }

    .new-plant-toggle label {
        display: inline-flex;
        align-items: center;
        height: 100%;
        gap: 5px;
        padding: 0 16px;
        border-radius: 30px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--theme-gray-text);
        cursor: pointer;
        margin: 0;
        transition: all 0.18s ease;
    }

    .new-plant-toggle input[type="radio"]:checked + label {
        background-color: var(--theme-green);
        color: #FFFFFF;
        box-shadow: 0 2px 6px rgba(60, 134, 90, 0.3);
    }

    .new-plant-toggle input#newPlantNo:checked + label {
        background-color: var(--theme-gray-text);
        color: #FFFFFF;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
    }

    .field-dropzone {
        border: 2px dashed var(--theme-gray-border);
        border-radius: 12px;
        background-color: var(--theme-gray-bg);
        padding: 20px 16px;
        text-align: center;
        cursor: pointer;
        transition: border-color 0.18s ease, background-color 0.18s ease;
    }

    .field-dropzone:hover,
    .field-dropzone.dragover {
        border-color: var(--theme-green);
        background-color: var(--theme-green-light);
    }

    .field-dropzone-icon {
        font-size: 28px;
        color: var(--theme-green);
        margin-bottom: 4px;
    }

    .field-dropzone-title {
        font-size: 13px;
        font-weight: 600;
        color: var(--theme-black);
    }

    .field-dropzone-sub {
        font-size: 11.5px;
        color: var(--theme-gray-text);
        margin-top: 2px;
    }

    .dropzone-preview-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 8px;
        margin-top: 10px;
    }

    .dropzone-preview-item {
        position: relative;
        border: 1px solid var(--theme-gray-border);
        border-radius: 10px;
        background-color: var(--theme-white);
        padding: 6px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        overflow: hidden;
    }

    .dropzone-preview-thumb {
        width: 100%;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
    }

    .dropzone-preview-file-icon {
        width: 100%;
        height: 60px;
        border-radius: 6px;
        background-color: var(--theme-gray-bg);
        color: var(--theme-green);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .dropzone-preview-name {
        font-size: 10.5px;
        color: var(--theme-black);
        width: 100%;
        text-align: center;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .dropzone-remove-btn {
        position: absolute;
        top: 4px;
        right: 4px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: none;
        background-color: rgba(0, 0, 0, 0.65);
        color: #FFFFFF;
        font-size: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .dropzone-remove-btn:hover {
        background-color: #DC2626;
    }

    .dropzone-limit-msg {
        font-size: 11.5px;
        color: #DC2626;
        margin-top: 6px;
        display: none;
    }

    @media (max-width: 600px) {
        .dropzone-preview-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    .map-step-wrap {
        position: relative;
        width: 100%;
        height: 360px;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--theme-gray-border);
    }

    #fieldLocationMap {
        width: 100%;
        height: 100%;
        z-index: 1;
    }

    .map-floating-note {
        position: absolute;
        left: 50%;
        bottom: 12px;
        transform: translateX(-50%);
        z-index: 500;
        background-color: rgba(255, 255, 255, 0.94);
        color: #111827;
        border: 1px solid var(--theme-gray-border);
        border-radius: 30px;
        padding: 7px 16px;
        font-size: 12px;
        font-weight: 500;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.14);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        max-width: calc(100% - 24px);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .map-floating-note i {
        color: var(--theme-green);
        font-size: 15px;
        flex-shrink: 0;
    }

    .map-coords-badge {
        background-color: var(--theme-green-light);
        color: var(--theme-green);
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .map-layer-toggle {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 500;
        display: inline-flex;
        background-color: rgba(255, 255, 255, 0.94);
        border: 1px solid var(--theme-gray-border);
        border-radius: 30px;
        padding: 3px;
        gap: 3px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.14);
    }

    .map-layer-btn {
        border: none;
        background: none;
        padding: 4px 12px;
        border-radius: 30px;
        font-size: 11.5px;
        font-weight: 600;
        color: #4B5563;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.15s ease;
    }

    .map-layer-btn.active {
        background-color: #111827;
        color: #FFFFFF;
    }
</style>
<div class="modal fade" id="addFieldModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="addFieldModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header py-2 px-3">
                <h6 class="modal-title fw-bold d-flex align-items-center gap-2" id="addFieldModalLabel">
                    <i class="ph ph-plant" style="color: var(--theme-green); font-size: 18px;"></i>
                    <span id="addFieldModalTitleText">Add New Field</span>
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-3">
                <!-- 4-Step Wizard Stepper -->
                <div class="wizard-steps" id="fieldWizardSteps">
                    <div class="wizard-step-indicator active" data-step="1">
                        <span class="wizard-step-num">1</span>
                        <span class="wizard-step-label">Agronomic &amp; ID</span>
                    </div>
                    <div class="wizard-step-indicator" data-step="2">
                        <span class="wizard-step-num">2</span>
                        <span class="wizard-step-label">Technical &amp; Yield</span>
                    </div>
                    <div class="wizard-step-indicator" data-step="3">
                        <span class="wizard-step-num">3</span>
                        <span class="wizard-step-label">Farm Location</span>
                    </div>
                    <div class="wizard-step-indicator" data-step="4">
                        <span class="wizard-step-num">4</span>
                        <span class="wizard-step-label">Multimedia &amp; Remarks</span>
                    </div>
                </div>

                <form id="addFieldForm">
                    <input type="hidden" id="editFarmId" name="farmId" value="">
                    <!-- Step 1: Agronomic & ID Fields -->
                    <div class="wizard-pane active" data-step="1">
                        <div class="modal-col-title">Step 1: Agronomic &amp; ID Fields</div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label" for="fieldStatus">Status</label>
                                <select class="form-select" id="fieldStatus" name="fieldStatus">
                                    <option value="" selected>Select status</option>
                                    <option value="Active">Active</option>
                                    <option value="Completed">Completed</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="farmName">Farm Name</label>
                                <input type="text" class="form-control" id="farmName" name="farmName" placeholder="Enter farm name">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="fieldNum">Field No.</label>
                                <input type="text" class="form-control" id="fieldNum" name="fieldNum" placeholder="Enter field no.">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="fieldArea">Area (Hectares)</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" class="form-control" id="fieldArea" name="fieldArea" placeholder="Enter area">
                                    <span class="input-group-text" style="font-size: 11px;">Ha</span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="fieldVariety">Variety</label>
                                <select class="form-select js-select2-others" id="fieldVariety" name="fieldVariety" data-other-name="customVariety" data-other-placeholder="Enter custom variety">
                                    <option value="" selected>Select variety</option>
                                    <?php
                                    $varList = !empty($farmModalVarieties)
                                        ? array_column($farmModalVarieties, 'varietyName')
                                        : ['Phil 8013', 'Phil 99-1793', 'VMC 84-524', 'VMC 86-550', 'VMC 00-344', 'PSR 2009-1'];
                                    foreach ($varList as $vName):
                                        ?>
                                        <option value="<?php echo htmlspecialchars($vName); ?>"><?php echo htmlspecialchars($vName); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="cropTypeId">Crop Type</label>
                                <select class="form-select js-select2-others" id="cropTypeId" name="cropTypeId" data-other-name="customCropType" data-other-placeholder="Enter custom crop type">
                                    <option value="" selected>Select crop type</option>
                                    <?php foreach ($farmModalCropTypes as $ct): ?>
                                        <option value="<?php echo (int) $ct['cropTypeId']; ?>"><?php echo htmlspecialchars($ct['cropTypeName']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="cropStage">Crop Stage</label>
                                <select class="form-select js-select2-others" id="cropStage" name="cropStage" data-other-name="customCropStage" data-other-placeholder="Enter custom crop stage">
                                    <option value="" selected>Select crop stage</option>
                                    <option value="Germination">Germination</option>
                                    <option value="Tillering">Tillering</option>
                                    <option value="Growing">Growing</option>
                                    <option value="Maturing">Maturing</option>
                                    <option value="Harvested">Harvested</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="ratoonType">Ratoon</label>
                                <select class="form-select js-select2-others" id="ratoonType" name="ratoonType" data-other-name="customRatoon" data-other-placeholder="Enter ratoon number">
                                    <option value="" selected>Select ratoon</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="cropYear">Crop Year</label>
                                <input type="text" class="form-control js-crop-year-picker" id="cropYear" name="cropYear" placeholder="Select crop year" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="datePlanted">Date Planted</label>
                                <input type="date" class="form-control" id="datePlanted" name="datePlanted">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="dateHarvested">Estimated Harvest Date</label>
                                <input type="date" class="form-control" id="dateHarvested" name="dateHarvested">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">New Plant</label>
                                <div>
                                    <div class="new-plant-toggle">
                                        <input type="radio" name="newPlant" id="newPlantYes" value="1" checked>
                                        <label for="newPlantYes"><i class="ph ph-check-circle"></i><span>Yes</span></label>

                                        <input type="radio" name="newPlant" id="newPlantNo" value="0">
                                        <label for="newPlantNo"><i class="ph ph-x-circle"></i><span>No</span></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Technical Fields -->
                    <div class="wizard-pane" data-step="2">
                        <div class="modal-col-title">Step 2: Technical Fields</div>
                        <div class="row g-2">
                            <div class="col-12">
                                <label class="form-label" for="farmManager">Farm Manager</label>
                                <select class="form-select" id="farmManager" name="farmManager">
                                    <option value=""></option>
                                    <?php
                                    $groupedManagers = [];
                                    foreach ($farmModalEmployees as $emp) {
                                        $dept = $emp['departmentName'] ?: 'Unassigned';
                                        $groupedManagers[$dept][] = $emp;
                                    }
                                    foreach ($groupedManagers as $deptName => $emps):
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
                                <label class="form-label" for="soilType">Soil Type</label>
                                <select class="form-select js-select2-others" id="soilType" name="soilType" data-other-name="customSoilType" data-other-placeholder="Enter custom soil type">
                                    <option value="" selected>Select soil type</option>
                                    <?php
                                    $soilList = !empty($farmModalSoilTypes)
                                        ? array_column($farmModalSoilTypes, 'soilTypeName')
                                        : ['Clay Loam', 'Loam', 'Clay', 'Sandy Loam', 'Silt Loam', 'Sandy Clay Loam'];
                                    foreach ($soilList as $sName):
                                        ?>
                                        <option value="<?php echo htmlspecialchars($sName); ?>"><?php echo htmlspecialchars($sName); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="irrigationStatus">Irrigation Status</label>
                                <select class="form-select js-select2-others" id="irrigationStatus" name="IrrigationStatus" data-other-name="customIrrigationStatus" data-other-placeholder="Enter custom irrigation">
                                    <option value="" selected>Select irrigation</option>
                                    <?php
                                    $irrList = !empty($farmModalIrrigations)
                                        ? array_column($farmModalIrrigations, 'irrigationName')
                                        : ['Irrigated', 'Rainfed', 'Drip', 'Sprinkler', 'Furrow', 'None'];
                                    foreach ($irrList as $iName):
                                        ?>
                                        <option value="<?php echo htmlspecialchars($iName); ?>"><?php echo htmlspecialchars($iName); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Farm Location (Leaflet OpenStreetMap) -->
                    <div class="wizard-pane" data-step="3">
                        <input type="hidden" id="fieldLocation" name="fieldLocation">
                        <input type="hidden" id="farmLat" name="farmLat">
                        <input type="hidden" id="farmLong" name="farmLong">

                        <div class="row g-2 mb-2">
                            <div class="col-md-6">
                                <label class="form-label" for="phRegion">Region</label>
                                <select class="form-select" id="phRegion">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="phProvince">Province</label>
                                <select class="form-select" id="phProvince" disabled>
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="phCity">City / Municipality</label>
                                <select class="form-select" id="phCity" disabled>
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="phBarangay">Barangay</label>
                                <select class="form-select" id="phBarangay" disabled>
                                    <option value=""></option>
                                </select>
                            </div>
                        </div>

                        <div class="map-step-wrap" style="height: 310px;">
                            <div class="map-layer-toggle">
                                <button type="button" class="map-layer-btn active" id="btnStreetView">
                                    <i class="ph ph-map-trifold"></i><span>Street</span>
                                </button>
                                <button type="button" class="map-layer-btn" id="btnSatelliteView">
                                    <i class="ph ph-globe-hemisphere-east"></i><span>Satellite</span>
                                </button>
                            </div>
                            <div id="fieldLocationMap"></div>
                            <div class="map-floating-note" id="mapFloatingNote">
                                <i class="ph ph-map-pin"></i>
                                <span>Click anywhere on the map to pin the farm's exact location.</span>
                                <span class="map-coords-badge d-none" id="mapCoordsBadge"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Step 4: Multimedia & Remarks -->
                    <div class="wizard-pane" data-step="4">
                        <div class="modal-col-title">Step 4: Multimedia &amp; Remarks</div>
                        <div class="row g-2">
                            <div class="col-12 mb-2">
                                <label class="form-label">Field Attachments <span class="text-muted fw-normal" id="dropzoneCount">(0 / 4)</span></label>
                                <div class="field-dropzone" id="fieldDropzone">
                                    <input type="file" id="farmAttachments" name="farmAttachments[]" multiple hidden>
                                    <div class="field-dropzone-icon"><i class="ph ph-cloud-arrow-up"></i></div>
                                    <div class="field-dropzone-title">Drag &amp; drop files here or click to browse</div>
                                    <div class="field-dropzone-sub">Upload photos, maps, or soil reports (maximum 4 files)</div>
                                </div>
                                <div class="dropzone-limit-msg" id="dropzoneLimitMsg">Maximum of 4 files allowed.</div>
                                <div class="dropzone-preview-grid" id="dropzonePreviewGrid"></div>
                            </div>

                            <div class="col-12">
                                <label class="form-label" for="remarksObservation">Remarks / Observation</label>
                                <textarea class="form-control" id="remarksObservation" name="remarksObservation" rows="5" placeholder="Enter field notes, observations, or recommendations..."></textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer py-2 px-3 d-flex justify-content-between">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline d-none" id="wizardPrevBtn">Previous</button>
                    <button type="button" class="btn btn-success" id="wizardNextBtn">Next</button>
                    <button type="button" class="btn btn-success d-none" id="wizardSaveBtn">Save Field</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        // 4-Step Add Field Wizard Navigation
        let currentStep = 1;
        const totalSteps = 4;
        const indicators = document.querySelectorAll('#fieldWizardSteps .wizard-step-indicator');
        const panes = document.querySelectorAll('#addFieldForm .wizard-pane');
        const prevBtn = document.getElementById('wizardPrevBtn');
        const nextBtn = document.getElementById('wizardNextBtn');
        const saveBtn = document.getElementById('wizardSaveBtn');
        const modalEl = document.getElementById('addFieldModal');

        // Leaflet OpenStreetMap (Step 3)
        let fieldMap = null;
        let fieldMarker = null;
        let streetLayer = null;
        let satelliteLayer = null;
        const latInput = document.getElementById('farmLat');
        const lngInput = document.getElementById('farmLong');
        const coordsBadge = document.getElementById('mapCoordsBadge');
        const btnStreetView = document.getElementById('btnStreetView');
        const btnSatelliteView = document.getElementById('btnSatelliteView');

        function setFieldPin(lat, lng, zoomLevel) {
            if (!fieldMap) return;
            if (!fieldMarker) {
                fieldMarker = L.marker([lat, lng], { draggable: true }).addTo(fieldMap);
                fieldMarker.on('dragend', function (ev) {
                    const pos = ev.target.getLatLng();
                    updateCoords(pos.lat, pos.lng);
                });
            } else {
                fieldMarker.setLatLng([lat, lng]);
            }
            if (zoomLevel) {
                fieldMap.flyTo([lat, lng], zoomLevel, { duration: 1.0 });
            }
            updateCoords(lat, lng);
        }

        // PH Address Cascading Dropdowns (assets/json/ph-json/)
        const PH_JSON_BASE = '<?php echo WEB_ROOT; ?>assets/json/ph-json/';
        let phRegions = null;
        let phProvinces = null;
        let phCities = null;
        let phBarangays = null;
        let phInitialized = false;

        function initPhSelect2($el, placeholder) {
            if (!window.jQuery || !$.fn || !$.fn.select2) return;
            if ($el.hasClass('select2-hidden-accessible')) {
                $el.select2('destroy');
            }
            $el.select2({
                dropdownParent: $('#addFieldModal'),
                placeholder: placeholder,
                allowClear: true,
                minimumResultsForSearch: 0,
                width: '100%'
            });
        }

        function geocodePhLocation(queryText, zoomLevel) {
            if (!queryText) return;
            fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(queryText + ', Philippines'))
                .then(function (r) { return r.json(); })
                .then(function (results) {
                    if (Array.isArray(results) && results.length) {
                        const lat = parseFloat(results[0].lat);
                        const lng = parseFloat(results[0].lon);
                        if (!isNaN(lat) && !isNaN(lng)) {
                            setFieldPin(lat, lng, zoomLevel || 13);
                        }
                    }
                })
                .catch(function () {});
        }

        function loadPhAddressDropdowns() {
            if (phInitialized) return;
            phInitialized = true;

            const $region   = $('#phRegion');
            const $province = $('#phProvince');
            const $city     = $('#phCity');
            const $brgy     = $('#phBarangay');

            initPhSelect2($region, 'Select region');
            initPhSelect2($province, 'Select province');
            initPhSelect2($city, 'Select city / municipality');
            initPhSelect2($brgy, 'Select barangay');

            fetch(PH_JSON_BASE + 'region.json')
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    phRegions = data;
                    $region.empty().append('<option value=""></option>');
                    data.forEach(function (item) {
                        $region.append(new Option(item.region_name, item.region_code));
                    });
                    initPhSelect2($region, 'Select region');
                });

            function syncFieldLocationText() {
                const parts = [
                    $brgy.val() ? $brgy.find('option:selected').text() : '',
                    $city.val() ? $city.find('option:selected').text() : '',
                    $province.val() ? $province.find('option:selected').text() : '',
                    $region.val() ? $region.find('option:selected').text() : ''
                ].filter(Boolean);
                if (parts.length) {
                    document.getElementById('fieldLocation').value = parts.join(', ');
                }
            }

            $region.on('change', function () {
                const regCode = $(this).val();
                const regName = $(this).find('option:selected').text();

                $province.empty().append('<option value=""></option>').prop('disabled', !regCode);
                $city.empty().append('<option value=""></option>').prop('disabled', true);
                $brgy.empty().append('<option value=""></option>').prop('disabled', true);
                initPhSelect2($province, 'Select province');
                initPhSelect2($city, 'Select city / municipality');
                initPhSelect2($brgy, 'Select barangay');

                if (!regCode) return;
                document.getElementById('fieldLocation').value = regName;

                const populateProvinces = function (list) {
                    const filtered = list.filter(function (p) { return String(p.region_code) === String(regCode); });
                    filtered.forEach(function (p) {
                        $province.append(new Option(p.province_name, p.province_code));
                    });
                    $province.prop('disabled', false);
                    initPhSelect2($province, 'Select province');
                    geocodePhLocation(regName, 8);
                };

                if (phProvinces) {
                    populateProvinces(phProvinces);
                } else {
                    fetch(PH_JSON_BASE + 'province.json')
                        .then(function (r) { return r.json(); })
                        .then(function (data) {
                            phProvinces = data;
                            populateProvinces(data);
                        });
                }
            });

            $province.on('change', function () {
                const provCode = $(this).val();
                const provName = $(this).find('option:selected').text();

                $city.empty().append('<option value=""></option>').prop('disabled', !provCode);
                $brgy.empty().append('<option value=""></option>').prop('disabled', true);
                initPhSelect2($city, 'Select city / municipality');
                initPhSelect2($brgy, 'Select barangay');

                if (!provCode) return;
                syncFieldLocationText();

                const populateCities = function (list) {
                    const filtered = list.filter(function (c) { return String(c.province_code) === String(provCode); });
                    filtered.forEach(function (c) {
                        $city.append(new Option(c.city_name, c.city_code));
                    });
                    $city.prop('disabled', false);
                    initPhSelect2($city, 'Select city / municipality');
                    geocodePhLocation(provName, 10);
                };

                if (phCities) {
                    populateCities(phCities);
                } else {
                    fetch(PH_JSON_BASE + 'city.json')
                        .then(function (r) { return r.json(); })
                        .then(function (data) {
                            phCities = data;
                            populateCities(data);
                        });
                }
            });

            $city.on('change', function () {
                const cityCode = $(this).val();
                const cityName = $(this).find('option:selected').text();
                const provName = $province.find('option:selected').text();

                $brgy.empty().append('<option value=""></option>').prop('disabled', !cityCode);
                initPhSelect2($brgy, 'Select barangay');

                if (!cityCode) return;
                syncFieldLocationText();

                const populateBrgys = function (list) {
                    const filtered = list.filter(function (b) { return String(b.city_code) === String(cityCode); });
                    filtered.forEach(function (b) {
                        $brgy.append(new Option(b.brgy_name, b.brgy_code));
                    });
                    $brgy.prop('disabled', false);
                    initPhSelect2($brgy, 'Select barangay');
                    geocodePhLocation(cityName + ', ' + provName, 13);
                };

                if (phBarangays) {
                    populateBrgys(phBarangays);
                } else {
                    fetch(PH_JSON_BASE + 'barangay.json')
                        .then(function (r) { return r.json(); })
                        .then(function (data) {
                            phBarangays = data;
                            populateBrgys(data);
                        });
                }
            });

            $brgy.on('change', function () {
                const brgyCode = $(this).val();
                if (!brgyCode) return;
                syncFieldLocationText();
                const brgyName = $(this).find('option:selected').text();
                const cityName = $city.find('option:selected').text();
                const provName = $province.find('option:selected').text();
                geocodePhLocation(brgyName + ', ' + cityName + ', ' + provName, 15);
            });
        }

        function updateCoords(lat, lng) {
            const latFixed = Number(lat).toFixed(6);
            const lngFixed = Number(lng).toFixed(6);
            latInput.value = latFixed;
            lngInput.value = lngFixed;
            coordsBadge.textContent = latFixed + ', ' + lngFixed;
            coordsBadge.classList.remove('d-none');
        }

        function setMapLayer(type) {
            if (!fieldMap) return;
            if (type === 'satellite') {
                if (fieldMap.hasLayer(streetLayer)) fieldMap.removeLayer(streetLayer);
                if (!fieldMap.hasLayer(satelliteLayer)) satelliteLayer.addTo(fieldMap);
                btnSatelliteView.classList.add('active');
                btnStreetView.classList.remove('active');
            } else {
                if (fieldMap.hasLayer(satelliteLayer)) fieldMap.removeLayer(satelliteLayer);
                if (!fieldMap.hasLayer(streetLayer)) streetLayer.addTo(fieldMap);
                btnStreetView.classList.add('active');
                btnSatelliteView.classList.remove('active');
            }
        }

        btnStreetView.addEventListener('click', function () {
            setMapLayer('street');
        });

        btnSatelliteView.addEventListener('click', function () {
            setMapLayer('satellite');
        });

        function initFieldMap() {
            if (!window.L) return;

            if (!fieldMap) {
                const defaultLat = parseFloat(latInput.value) || 10.6765;
                const defaultLng = parseFloat(lngInput.value) || 122.9509;

                fieldMap = L.map('fieldLocationMap').setView([defaultLat, defaultLng], 11);

                streetLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                });

                satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    maxZoom: 19,
                    attribution: '&copy; Esri World Imagery'
                });

                streetLayer.addTo(fieldMap);

                fieldMap.on('click', function (e) {
                    const { lat, lng } = e.latlng;
                    if (!fieldMarker) {
                        fieldMarker = L.marker([lat, lng], { draggable: true }).addTo(fieldMap);
                        fieldMarker.on('dragend', function (ev) {
                            const pos = ev.target.getLatLng();
                            updateCoords(pos.lat, pos.lng);
                        });
                    } else {
                        fieldMarker.setLatLng([lat, lng]);
                    }
                    updateCoords(lat, lng);
                });

                // Automatically pin user's current location on first open
                if (!latInput.value && !lngInput.value && navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        function (pos) {
                            if (!fieldMarker) {
                                setFieldPin(pos.coords.latitude, pos.coords.longitude, 15);
                            }
                        },
                        function () {},
                        { enableHighAccuracy: true, timeout: 10000 }
                    );
                }
            }

            setTimeout(function () {
                fieldMap.invalidateSize();
            }, 150);
        }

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

            if (currentStep === 3) {
                initFieldMap();
                loadPhAddressDropdowns();
            }
        }

        prevBtn.addEventListener('click', function () {
            showStep(currentStep - 1);
        });

        nextBtn.addEventListener('click', function () {
            showStep(currentStep + 1);
        });

        indicators.forEach(function (el) {
            el.addEventListener('click', function () {
                showStep(parseInt(el.getAttribute('data-step'), 10));
            });
        });

        modalEl.addEventListener('shown.bs.modal', function () {
            if (typeof window.initEmployeeSelect2 === 'function') {
                window.initEmployeeSelect2('#farmManager', {
                    dropdownParent: $('#addFieldModal'),
                    placeholder: 'Assign manager'
                });
            }

            if (window.jQuery && $.fn && $.fn.select2) {
                const simpleSelects = [
                    { id: '#fieldVariety',     placeholder: 'Select variety' },
                    { id: '#cropTypeId',       placeholder: 'Select crop type' },
                    { id: '#cropStage',        placeholder: 'Select crop stage' },
                    { id: '#ratoonType',       placeholder: 'Select ratoon' },
                    { id: '#fieldStatus',      placeholder: 'Select status' },
                    { id: '#soilType',         placeholder: 'Select soil type' },
                    { id: '#irrigationStatus', placeholder: 'Select irrigation' }
                ];

                simpleSelects.forEach(function (cfg) {
                    const $sel = $(cfg.id);
                    if (!$sel.length) return;
                    if ($sel.hasClass('js-select2-others') && typeof window.initSelect2Others === 'function') {
                        window.initSelect2Others($sel, {
                            dropdownParent: $('#addFieldModal'),
                            placeholder: cfg.placeholder
                        });
                        return;
                    }
                    if ($sel.hasClass('select2-hidden-accessible')) {
                        $sel.select2('destroy');
                    }
                    $sel.select2({
                        dropdownParent: $('#addFieldModal'),
                        placeholder: cfg.placeholder,
                        allowClear: true,
                        minimumResultsForSearch: 0,
                        width: '100%'
                    });
                });
            }
        });

        modalEl.addEventListener('hidden.bs.modal', function () {
            showStep(1);
            document.getElementById('editFarmId').value = '';
            document.getElementById('addFieldModalTitleText').textContent = 'Add New Field';
            saveBtn.textContent = 'Save Field';
            document.getElementById('addFieldForm').reset();
            existingFiles = [];
            selectedFiles = [];
            syncFileInput();
            renderPreviews();
            coordsBadge.classList.add('d-none');
            if (window.jQuery && $.fn && $.fn.select2) {
                $('#fieldStatus, #fieldVariety, #cropTypeId, #cropStage, #ratoonType, #farmManager, #soilType, #irrigationStatus').val('').trigger('change');
            }
            if (typeof window.setCropYearValue === 'function') window.setCropYearValue('#cropYear', '');
            if (typeof window.setDatePickerValue === 'function') {
                window.setDatePickerValue('#datePlanted', '');
                window.setDatePickerValue('#dateHarvested', '');
            }
            if (typeof window.resetSelect2Others === 'function') window.resetSelect2Others(modalEl);
        });

        // Open modal in Edit mode pre-filled with saved tblFarm + tblFarmDetails data
        window.openEditFieldModal = function (field) {
            if (!field) return;
            const form = document.getElementById('addFieldForm');
            form.reset();

            document.getElementById('editFarmId').value = field.farmId || '';
            document.getElementById('addFieldModalTitleText').textContent = 'Edit Field';
            saveBtn.textContent = 'Update Field';

            document.getElementById('farmName').value      = field.farmName || '';
            document.getElementById('fieldNum').value      = field.fieldNum || '';
            document.getElementById('fieldLocation').value = field.fieldLocation || '';
            document.getElementById('fieldArea').value     = field.fieldArea !== null && field.fieldArea !== undefined ? field.fieldArea : '';
            if (typeof window.setDatePickerValue === 'function') {
                window.setDatePickerValue('#datePlanted', field.datePlanted || '');
                window.setDatePickerValue('#dateHarvested', field.dateHarvested || '');
            } else {
                document.getElementById('datePlanted').value   = field.datePlanted || '';
                document.getElementById('dateHarvested').value = field.dateHarvested || '';
            }

            let stObj = {};
            try { stObj = field.cropStage ? JSON.parse(field.cropStage) : {}; } catch (e) { stObj = {}; }
            if (typeof window.setCropYearValue === 'function') window.setCropYearValue('#cropYear', stObj.cropYear || '');

            if (parseInt(field.newPlant, 10) === 0) {
                document.getElementById('newPlantNo').checked = true;
            } else {
                document.getElementById('newPlantYes').checked = true;
            }

            document.getElementById('farmLat').value            = field.farmLat !== null && field.farmLat !== undefined ? field.farmLat : '';
            document.getElementById('farmLong').value           = field.farmLong !== null && field.farmLong !== undefined ? field.farmLong : '';
            document.getElementById('remarksObservation').value = field.remarksObservation || '';

            if (field.farmLat && field.farmLong) {
                coordsBadge.textContent = Number(field.farmLat).toFixed(6) + ', ' + Number(field.farmLong).toFixed(6);
                coordsBadge.classList.remove('d-none');
            }

            document.getElementById('fieldStatus').value      = field.fieldStatus || 'Active';
            document.getElementById('fieldVariety').value     = field.fieldVariety || '';
            document.getElementById('cropTypeId').value       = field.cropTypeId || '';
            document.getElementById('cropStage').value        = stObj.stage || '';
            document.getElementById('ratoonType').value       = stObj.ratoon || '';
            document.getElementById('farmManager').value      = field.farmManager || '';
            document.getElementById('soilType').value         = field.soilType || '';
            document.getElementById('irrigationStatus').value = field.IrrigationStatus || 'None';

            // Load existing saved attachments into Step 4 Dropzone
            existingFiles = [];
            selectedFiles = [];
            try {
                const parsedAtt = field.farmAttachments ? JSON.parse(field.farmAttachments) : [];
                if (Array.isArray(parsedAtt)) existingFiles = parsedAtt.slice(0, MAX_FILES);
            } catch (e) {
                existingFiles = [];
            }
            syncFileInput();
            renderPreviews();

            showStep(1);
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        };

        // Dropzone (Max 4 files: existing saved images + newly added files)
        const MAX_FILES = 4;
        const FIELD_IMG_URL = '<?php echo WEB_ROOT; ?>assets/images/field/';
        const dropzone = document.getElementById('fieldDropzone');
        const fileInput = document.getElementById('farmAttachments');
        const previewGrid = document.getElementById('dropzonePreviewGrid');
        const countEl = document.getElementById('dropzoneCount');
        const limitMsg = document.getElementById('dropzoneLimitMsg');
        let existingFiles = []; // saved filenames when editing
        let selectedFiles = []; // newly picked File objects

        function totalAttachmentCount() {
            return existingFiles.length + selectedFiles.length;
        }

        function syncFileInput() {
            const dt = new DataTransfer();
            selectedFiles.forEach(function (file) {
                dt.items.add(file);
            });
            fileInput.files = dt.files;
            countEl.textContent = '(' + totalAttachmentCount() + ' / ' + MAX_FILES + ')';
        }

        function renderPreviews() {
            previewGrid.innerHTML = '';

            // 1. Existing saved attachments
            existingFiles.forEach(function (fname, index) {
                const item = document.createElement('div');
                item.className = 'dropzone-preview-item';

                const isImg = /\.(png|jpe?g|gif|webp|bmp)$/i.test(fname);
                if (isImg) {
                    const img = document.createElement('img');
                    img.className = 'dropzone-preview-thumb js-view-image';
                    img.src = FIELD_IMG_URL + encodeURIComponent(fname);
                    img.alt = fname;
                    item.appendChild(img);
                } else {
                    const iconBox = document.createElement('div');
                    iconBox.className = 'dropzone-preview-file-icon';
                    iconBox.innerHTML = '<i class="ph ph-file-text"></i>';
                    item.appendChild(iconBox);
                }

                const name = document.createElement('div');
                name.className = 'dropzone-preview-name';
                name.title = fname;
                name.textContent = fname;
                item.appendChild(name);

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'dropzone-remove-btn';
                removeBtn.innerHTML = '<i class="ph ph-x"></i>';
                removeBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    existingFiles.splice(index, 1);
                    limitMsg.style.display = 'none';
                    syncFileInput();
                    renderPreviews();
                });
                item.appendChild(removeBtn);

                previewGrid.appendChild(item);
            });

            // 2. Newly added files
            selectedFiles.forEach(function (file, index) {
                const item = document.createElement('div');
                item.className = 'dropzone-preview-item';

                if (file.type.startsWith('image/')) {
                    const img = document.createElement('img');
                    img.className = 'dropzone-preview-thumb';
                    img.src = URL.createObjectURL(file);
                    img.onload = function () { URL.revokeObjectURL(img.src); };
                    item.appendChild(img);
                } else {
                    const iconBox = document.createElement('div');
                    iconBox.className = 'dropzone-preview-file-icon';
                    iconBox.innerHTML = '<i class="ph ph-file-text"></i>';
                    item.appendChild(iconBox);
                }

                const name = document.createElement('div');
                name.className = 'dropzone-preview-name';
                name.title = file.name;
                name.textContent = file.name;
                item.appendChild(name);

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'dropzone-remove-btn';
                removeBtn.innerHTML = '<i class="ph ph-x"></i>';
                removeBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    selectedFiles.splice(index, 1);
                    limitMsg.style.display = 'none';
                    syncFileInput();
                    renderPreviews();
                });
                item.appendChild(removeBtn);

                previewGrid.appendChild(item);
            });
        }

        function addFiles(files) {
            let hitLimit = false;
            Array.from(files).forEach(function (file) {
                if (totalAttachmentCount() < MAX_FILES) {
                    selectedFiles.push(file);
                } else {
                    hitLimit = true;
                }
            });
            limitMsg.style.display = hitLimit ? 'block' : 'none';
            syncFileInput();
            renderPreviews();
        }

        dropzone.addEventListener('click', function () {
            if (totalAttachmentCount() >= MAX_FILES) {
                limitMsg.style.display = 'block';
                return;
            }
            fileInput.click();
        });

        fileInput.addEventListener('change', function () {
            if (fileInput.files.length) {
                addFiles(fileInput.files);
            }
        });

        dropzone.addEventListener('dragover', function (e) {
            e.preventDefault();
            dropzone.classList.add('dragover');
        });

        dropzone.addEventListener('dragleave', function () {
            dropzone.classList.remove('dragover');
        });

        dropzone.addEventListener('drop', function (e) {
            e.preventDefault();
            dropzone.classList.remove('dragover');
            if (e.dataTransfer.files.length) {
                addFiles(e.dataTransfer.files);
            }
        });

        // Submit Add / Edit Field Form
        saveBtn.addEventListener('click', function () {
            const form = document.getElementById('addFieldForm');
            const formData = new FormData(form);
            const isEdit = document.getElementById('editFarmId').value.trim() !== '';
            if (isEdit) {
                formData.append('existingAttachments', JSON.stringify(existingFiles));
            }
            const endpoint = isEdit
                ? '<?php echo WEB_ROOT; ?>farm/api/edit-farm.php'
                : '<?php echo WEB_ROOT; ?>farm/api/add-farm.php';

            saveBtn.disabled = true;
            const origText = saveBtn.textContent;
            saveBtn.textContent = isEdit ? 'Updating...' : 'Saving...';

            fetch(endpoint, {
                method: 'POST',
                body: formData
            })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data.status === 'success') {
                        const modalInstance = bootstrap.Modal.getInstance(modalEl);
                        if (modalInstance) modalInstance.hide();
                        form.reset();
                        selectedFiles = [];
                        syncFileInput();
                        renderPreviews();
                        showAlert('success', 'Success', data.message || 'Field saved successfully.').then(function () {
                            if (typeof window.loadFields === 'function') {
                                window.loadFields();
                            } else {
                                window.location.reload();
                            }
                        });
                    } else {
                        showAlert('warning', 'Failed', data.message || 'Failed to add field.');
                    }
                })
                .catch(function () {
                    showAlert('warning', 'Failed', 'Something went wrong while saving the field.');
                })
                .finally(function () {
                    saveBtn.disabled = false;
                    saveBtn.textContent = origText;
                });
        });
    })();
</script>
