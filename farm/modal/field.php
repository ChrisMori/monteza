<?php
$farmModalEmployees = [];
$farmModalCropTypes = [];
$farmModalVarieties = [];
$farmModalSoilTypes = [];
$farmModalIrrigations = [];
$farmModalCropStages = [];
$farmModalFarms = [];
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

        try {
            $stmtStage = $conn->prepare('
                SELECT cropStageId, cropStageName
                FROM tblCropStage
                WHERE (isDefault = 1 OR clientId = :clientId) AND isDeleted = 0
                ORDER BY cropStageId ASC
            ');
            $stmtStage->execute([':clientId' => $modalClientId]);
            $farmModalCropStages = $stmtStage->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $farmModalCropStages = [];
        }

        try {
            $stmtFarms = $conn->prepare('
                SELECT farmId, farmName, farmLocation, farmMap
                FROM tblFarm
                WHERE clientId = :clientId AND isDeleted = 0
                ORDER BY farmName ASC
            ');
            $stmtFarms->execute([':clientId' => $modalClientId]);
            $farmModalFarms = $stmtFarms->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $farmModalFarms = [];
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

    /* Farm Name Select2 rich option with map thumbnail */
    .s2-farm-opt {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 2px 0;
    }

    .s2-farm-thumb {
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

    .s2-farm-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .s2-farm-pin {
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

    .s2-farm-info {
        min-width: 0;
        flex: 1;
        line-height: 1.25;
    }

    .s2-farm-name {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--theme-black);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .s2-farm-loc {
        font-size: 11px;
        color: var(--theme-gray-text);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-top: 2px;
    }

    .select2-results__option--highlighted .s2-farm-name {
        color: #FFFFFF;
    }

    .select2-results__option--highlighted .s2-farm-loc {
        color: rgba(255, 255, 255, 0.85);
    }

    .s2-farm-sel {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        max-width: 100%;
        vertical-align: middle;
    }

    .s2-farm-sel-thumb {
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

    .s2-farm-sel-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .s2-farm-sel-pin {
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
                <!-- 3-Step Wizard Stepper -->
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
                        <span class="wizard-step-label">Multimedia &amp; Remarks</span>
                    </div>
                </div>

                <form id="addFieldForm">
                    <input type="hidden" id="editFarmId" name="fieldId" value="">
                    <input type="hidden" id="fieldLocation" name="fieldLocation" value="">
                    <input type="hidden" id="farmLat" name="farmLat" value="">
                    <input type="hidden" id="farmLong" name="farmLong" value="">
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
                                <label class="form-label" for="farmName">Farm</label>
                                <select class="form-select" id="farmName" name="farmName">
                                    <option value=""></option>
                                    <?php
                                    foreach ($farmModalFarms as $fm):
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
                                            // Order as Province, City/Municipality, Barangay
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
                                            data-loc="<?php echo htmlspecialchars($fmLocRaw); ?>"
                                            data-loc-short="<?php echo htmlspecialchars($fmLocShort); ?>"
                                            data-lat="<?php echo htmlspecialchars($fmLat); ?>"
                                            data-lng="<?php echo htmlspecialchars($fmLng); ?>"
                                        ><?php echo htmlspecialchars($fm['farmName']); ?></option>
                                    <?php endforeach; ?>
                                </select>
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
                                    <?php
                                    $stageList = !empty($farmModalCropStages)
                                        ? array_column($farmModalCropStages, 'cropStageName')
                                        : ['Germination', 'Tillering', 'Growing', 'Maturing', 'Harvested'];
                                    foreach ($stageList as $stName):
                                        ?>
                                        <option value="<?php echo htmlspecialchars($stName); ?>"><?php echo htmlspecialchars($stName); ?></option>
                                    <?php endforeach; ?>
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
                                <label class="form-label" for="fieldManager">Field Manager</label>
                                <select class="form-select" id="fieldManager" name="fieldManager">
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

                    <!-- Step 3: Multimedia & Remarks -->
                    <div class="wizard-pane" data-step="3">
                        <div class="modal-col-title">Step 3: Multimedia &amp; Remarks</div>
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
        // 3-Step Add Field Wizard Navigation
        let currentStep = 1;
        const totalSteps = 3;
        const indicators = document.querySelectorAll('#fieldWizardSteps .wizard-step-indicator');
        const panes = document.querySelectorAll('#addFieldForm .wizard-pane');
        const prevBtn = document.getElementById('wizardPrevBtn');
        const nextBtn = document.getElementById('wizardNextBtn');
        const saveBtn = document.getElementById('wizardSaveBtn');
        const modalEl = document.getElementById('addFieldModal');

        function latLngToEsriTile(lat, lng, z) {
            const latRad = lat * Math.PI / 180;
            const n = Math.pow(2, z);
            const x = Math.floor((lng + 180) / 360 * n);
            const y = Math.floor((1 - Math.log(Math.tan(latRad) + 1 / Math.cos(latRad)) / Math.PI) / 2 * n);
            return 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/' + z + '/' + y + '/' + x;
        }

        function escFarmHtml(str) {
            const d = document.createElement('div');
            d.textContent = str == null ? '' : String(str);
            return d.innerHTML;
        }

        function formatFarmResult(opt) {
            if (!opt.id) return opt.text;
            const el = opt.element;
            const locShort = el ? (el.getAttribute('data-loc-short') || '') : '';
            const lat = el ? parseFloat(el.getAttribute('data-lat') || '') : NaN;
            const lng = el ? parseFloat(el.getAttribute('data-lng') || '') : NaN;
            const hasCoords = !isNaN(lat) && !isNaN(lng);
            const thumbHtml = hasCoords
                ? '<div class="s2-farm-thumb"><img src="' + latLngToEsriTile(lat, lng, 14) + '" alt="" loading="lazy"><span class="s2-farm-pin"></span></div>'
                : '<div class="s2-farm-thumb"><i class="ph-fill ph-map-pin"></i></div>';

            return $(
                '<div class="s2-farm-opt">' +
                    thumbHtml +
                    '<div class="s2-farm-info">' +
                        '<div class="s2-farm-name">' + escFarmHtml(opt.text) + '</div>' +
                        (locShort ? '<div class="s2-farm-loc">' + escFarmHtml(locShort) + '</div>' : '') +
                    '</div>' +
                '</div>'
            );
        }

        function formatFarmSelection(opt) {
            if (!opt.id) return opt.text;
            const el = opt.element;
            const lat = el ? parseFloat(el.getAttribute('data-lat') || '') : NaN;
            const lng = el ? parseFloat(el.getAttribute('data-lng') || '') : NaN;
            const hasCoords = !isNaN(lat) && !isNaN(lng);
            const thumbHtml = hasCoords
                ? '<span class="s2-farm-sel-thumb"><img src="' + latLngToEsriTile(lat, lng, 14) + '" alt=""><span class="s2-farm-sel-pin"></span></span>'
                : '<span class="s2-farm-sel-thumb"><i class="ph-fill ph-map-pin"></i></span>';

            return $('<span class="s2-farm-sel">' + thumbHtml + '<span class="text-truncate">' + escFarmHtml(opt.text) + '</span></span>');
        }

        function syncSelectedFarmMeta() {
            const sel = document.getElementById('farmName');
            if (!sel) return;
            const opt = sel.options[sel.selectedIndex];
            const locEl = document.getElementById('fieldLocation');
            const latEl = document.getElementById('farmLat');
            const lngEl = document.getElementById('farmLong');
            if (opt && opt.value) {
                if (locEl) locEl.value = opt.getAttribute('data-loc') || '';
                if (latEl) latEl.value = opt.getAttribute('data-lat') || '';
                if (lngEl) lngEl.value = opt.getAttribute('data-lng') || '';
            } else {
                if (locEl) locEl.value = '';
                if (latEl) latEl.value = '';
                if (lngEl) lngEl.value = '';
            }
        }

        function initFarmNameSelect2() {
            if (!window.jQuery || !$.fn || !$.fn.select2) return;
            const $farm = $('#farmName');
            if (!$farm.length) return;
            if ($farm.hasClass('select2-hidden-accessible')) {
                $farm.select2('destroy');
            }
            $farm.select2({
                dropdownParent: $('#addFieldModal'),
                placeholder: 'Select farm',
                allowClear: true,
                minimumResultsForSearch: 0,
                width: '100%',
                templateResult: formatFarmResult,
                templateSelection: formatFarmSelection
            });
            $farm.off('change.farmMeta').on('change.farmMeta', syncSelectedFarmMeta);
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

        function initAllFieldModalSelect2() {
            try { initFarmNameSelect2(); } catch (e) { console.error('initFarmNameSelect2:', e); }

            if (typeof window.initEmployeeSelect2 === 'function') {
                window.initEmployeeSelect2('#fieldManager', {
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
        }

        document.addEventListener('DOMContentLoaded', initAllFieldModalSelect2);
        modalEl.addEventListener('show.bs.modal', initAllFieldModalSelect2);
        modalEl.addEventListener('shown.bs.modal', initAllFieldModalSelect2);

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
            document.getElementById('fieldLocation').value = '';
            document.getElementById('farmLat').value = '';
            document.getElementById('farmLong').value = '';
            if (window.jQuery && $.fn && $.fn.select2) {
                $('#farmName, #fieldStatus, #fieldVariety, #cropTypeId, #cropStage, #ratoonType, #fieldManager, #soilType, #irrigationStatus').val('').trigger('change');
            }
            if (typeof window.setCropYearValue === 'function') window.setCropYearValue('#cropYear', '');
            if (typeof window.setDatePickerValue === 'function') {
                window.setDatePickerValue('#datePlanted', '');
                window.setDatePickerValue('#dateHarvested', '');
            }
            if (typeof window.resetSelect2Others === 'function') window.resetSelect2Others(modalEl);
        });

        // Open modal in Edit mode pre-filled with saved tblField + tblFieldDetails data
        window.openEditFieldModal = function (field) {
            if (!field) return;
            const form = document.getElementById('addFieldForm');
            form.reset();

            document.getElementById('editFarmId').value = field.fieldId || '';
            document.getElementById('addFieldModalTitleText').textContent = 'Edit Field';
            saveBtn.textContent = 'Update Field';

            const farmSel = document.getElementById('farmName');
            const editFarmName = field.farmName || '';
            if (farmSel) {
                if (editFarmName && !Array.from(farmSel.options).some(function (o) { return o.value === editFarmName; })) {
                    const opt = document.createElement('option');
                    opt.value = editFarmName;
                    opt.textContent = editFarmName;
                    opt.setAttribute('data-loc', field.fieldLocation || '');
                    opt.setAttribute('data-loc-short', field.fieldLocation || '');
                    opt.setAttribute('data-lat', field.farmLat != null ? field.farmLat : '');
                    opt.setAttribute('data-lng', field.farmLong != null ? field.farmLong : '');
                    farmSel.appendChild(opt);
                }
                farmSel.value = editFarmName;
            }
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

            if (typeof window.resetSelect2Others === 'function') window.resetSelect2Others(modalEl);

            function setSelectVal(id, val) {
                const el = document.getElementById(id);
                if (!el) return;
                const v = val == null ? '' : String(val);
                if (v && !Array.from(el.options).some(function (o) { return o.value === v; })) {
                    const opt = document.createElement('option');
                    opt.value = v;
                    opt.textContent = v;
                    el.appendChild(opt);
                }
                el.value = v;
            }

            setSelectVal('fieldStatus', field.fieldStatus || 'Active');
            setSelectVal('fieldManager', field.fieldManager || '');
            setSelectVal('fieldVariety', field.fieldVariety || '');
            setSelectVal('cropTypeId', field.cropTypeId || '');
            setSelectVal('cropStage', stObj.stage || '');
            setSelectVal('ratoonType', stObj.ratoon || '');
            setSelectVal('soilType', field.soilType || '');
            setSelectVal('irrigationStatus', field.IrrigationStatus || 'None');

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
