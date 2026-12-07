<?php
$fieldRows = [];
if (isset($conn) && isset($_SESSION['user_id'])) {
    try {
        $stmtU = $conn->prepare("SELECT clientId FROM tblUser WHERE userId = :uid LIMIT 1");
        $stmtU->execute([':uid' => (int) $_SESSION['user_id']]);
        $uRow = $stmtU->fetch(PDO::FETCH_ASSOC);
        $fieldClientId = isset($uRow['clientId']) && $uRow['clientId'] !== null ? (int) $uRow['clientId'] : 0;

        $stmtFields = $conn->prepare("
            SELECT
                f.farmId,
                f.farmName,
                f.fieldNum,
                f.fieldLocation,
                f.fieldArea,
                f.cropTypeId,
                ct.cropTypeName,
                f.fieldVariety,
                f.cropStage,
                f.datePlanted,
                f.dateHarvested,
                f.newPlant,
                f.fieldStatus,
                f.mapVertex,
                d.farmManager,
                d.soilType,
                d.IrrigationStatus,
                d.farmYield,
                d.tonnageResult,
                d.LKGResult,
                d.farmLat,
                d.farmLong,
                d.farmAttachments,
                d.remarksObservation
            FROM tblFarm f
            LEFT JOIN tblFarmDetails d ON d.farmId = f.farmId
            LEFT JOIN tblCropType ct ON ct.cropTypeId = f.cropTypeId
            WHERE f.clientId = :clientId AND f.isDeleted = 0
            ORDER BY f.farmId DESC
        ");
        $stmtFields->execute([':clientId' => $fieldClientId]);
        $fieldRows = $stmtFields->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $fieldRows = [];
    }
}

$kpiActiveFields = 0;
$kpiCompletedCycles = 0;
$kpiYieldSum = 0.0;
$kpiYieldCount = 0;
$kpiLkgSum = 0.0;
$kpiLkgCount = 0;
$kpiTotalArea = 0.0;

foreach ($fieldRows as $fr) {
    $st = strtolower($fr['fieldStatus'] ?? 'active');
    if ($st === 'active') {
        $kpiActiveFields++;
    } elseif ($st === 'completed' || $st === 'harvested') {
        $kpiCompletedCycles++;
    }
    if ($fr['farmYield'] !== null && (float) $fr['farmYield'] > 0) {
        $kpiYieldSum += (float) $fr['farmYield'];
        $kpiYieldCount++;
    }
    if ($fr['LKGResult'] !== null && (float) $fr['LKGResult'] > 0) {
        $kpiLkgSum += (float) $fr['LKGResult'];
        $kpiLkgCount++;
    }
    if ($fr['fieldArea'] !== null) {
        $kpiTotalArea += (float) $fr['fieldArea'];
    }
}

$kpiAvgYield = $kpiYieldCount > 0 ? ($kpiYieldSum / $kpiYieldCount) : 0.0;
$kpiAvgLkg   = $kpiLkgCount > 0 ? ($kpiLkgSum / $kpiLkgCount) : 0.0;
?>
<style>
    .field-topbar {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        margin-bottom: 20px;
    }

    .field-filters {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .filter-item {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .filter-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--theme-black);
        white-space: nowrap;
    }

    .filter-select {
        height: 28px;
        padding: 3px 8px;
        font-size: 12px;
        font-weight: 500;
        color: var(--theme-black);
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        border-radius: 5px;
        outline: none;
        cursor: pointer;
        transition: border-color 0.15s ease;
    }

    .filter-select:focus {
        border-color: var(--theme-green);
    }

    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }

    .kpi-card {
        border: none;
        border-radius: 10px;
        padding: 16px 18px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        color: #FFFFFF;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.12);
    }

    .kpi-content {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }

    .kpi-title {
        font-size: 12px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.85);
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .kpi-value {
        font-size: 24px;
        font-weight: 700;
        color: #FFFFFF;
        line-height: 1.2;
    }

    .kpi-sub {
        font-size: 12px;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.85);
    }

    .kpi-sub.kpi-trend-up {
        color: #FFFFFF;
        font-weight: 600;
    }

    .kpi-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.2);
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    @media (max-width: 1100px) {
        .kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .kpi-card {
            padding: 12px;
            gap: 8px;
        }

        .kpi-title {
            font-size: 10px;
        }

        .kpi-value {
            font-size: 18px;
        }

        .kpi-sub {
            font-size: 10.5px;
        }

        .kpi-icon {
            width: 32px;
            height: 32px;
            font-size: 16px;
        }

        .section-title {
            font-size: 14px;
        }

        .section-desc {
            font-size: 11.5px;
        }
    }

    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
        flex-wrap: wrap;
    }

    .section-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--theme-black);
        margin-bottom: 2px;
    }

    .section-desc {
        font-size: 12.5px;
        color: var(--theme-gray-text);
    }

    .table-card {
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        border-radius: 10px;
        overflow: hidden;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .field-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12.5px;
        text-align: left;
    }

    .field-table thead th {
        background-color: var(--theme-gray-bg);
        color: var(--theme-gray-text);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 11px 12px;
        border-bottom: 1px solid var(--theme-gray-border);
        border-right: 1px solid var(--theme-gray-border);
        white-space: nowrap;
    }

    .field-table thead th:last-child {
        border-right: none;
    }

    .field-table tbody td {
        padding: 12px;
        border-bottom: 1px solid var(--theme-gray-border);
        border-right: 1px solid var(--theme-gray-border);
        color: var(--theme-black);
        vertical-align: middle;
        white-space: nowrap;
    }

    .field-table tbody td:last-child {
        border-right: none;
    }

    .field-table tbody tr:last-child td {
        border-bottom: none;
    }

    .field-table tbody tr:hover {
        background-color: var(--theme-gray-bg);
    }

    .cell-stack {
        display: flex;
        flex-direction: column;
        gap: 2px;
        line-height: 1.35;
    }

    .cell-sub {
        color: var(--theme-gray-text);
        font-size: 12px;
    }

    .status-action-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        min-width: 78px;
    }

    .status-active {
        background-color: var(--color-success-soft);
        color: var(--color-success);
    }

    .status-completed {
        background-color: var(--color-primary-soft);
        color: var(--color-primary);
    }

    .action-dropdown {
        position: relative;
        display: inline-flex;
        justify-content: center;
    }

    .action-circle-btn {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-white);
        color: var(--theme-gray-text);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }

    .action-circle-btn:hover {
        background-color: var(--theme-gray-bg);
        color: var(--theme-black);
        border-color: var(--theme-green);
    }

    .action-menu {
        display: none;
        position: fixed;
        min-width: 130px;
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        border-radius: 8px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        padding: 4px;
        z-index: 1200;
    }

    .action-menu.open {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .action-menu-item {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        padding: 7px 10px;
        border: none;
        background: none;
        border-radius: 6px;
        font-size: 12.5px;
        font-weight: 500;
        color: var(--theme-black);
        cursor: pointer;
        text-align: left;
        font-family: inherit;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .action-menu-item:hover {
        background-color: var(--theme-gray-bg);
    }

    .action-menu-item.delete:hover {
        background-color: #FEE2E2;
        color: #DC2626;
    }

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

    .wizard-steps {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--theme-gray-border);
    }

    .wizard-step-indicator {
        flex: 1;
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        text-align: center;
    }

    .wizard-step-indicator:not(:last-child)::after {
        content: '';
        position: absolute;
        top: 15px;
        left: calc(50% + 18px);
        width: calc(100% - 36px);
        height: 2px;
        background-color: var(--theme-gray-border);
        transition: background-color 0.2s ease;
    }

    .wizard-step-indicator.done:not(:last-child)::after {
        background: var(--color-success);
    }

    .wizard-step-indicator.done:has(+ .wizard-step-indicator.active)::after {
        background: linear-gradient(90deg, var(--color-success), var(--color-primary));
    }

    .wizard-step-indicator.active:not(:last-child)::after {
        background: linear-gradient(90deg, var(--color-primary), var(--theme-gray-border));
    }

    .wizard-step-num {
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

    .wizard-step-indicator.active .wizard-step-num {
        background-color: var(--color-primary);
        border-color: var(--color-primary);
        color: #FFFFFF;
        box-shadow: 0 0 0 4px var(--color-primary-soft);
    }

    .wizard-step-indicator.done .wizard-step-num {
        background-color: var(--color-success);
        border-color: var(--color-success);
        color: #FFFFFF;
    }

    .wizard-step-label {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--theme-gray-text);
        transition: color 0.2s ease;
    }

    .wizard-step-indicator.active .wizard-step-label {
        color: var(--color-primary);
    }

    .wizard-step-indicator.done .wizard-step-label {
        color: var(--color-success);
    }

    .wizard-pane {
        display: none;
    }

    .wizard-pane.active {
        display: block;
    }

    @media (max-width: 600px) {
        .wizard-step-label {
            font-size: 10px;
        }
    }
</style>

<div class="field-topbar">
    <div class="field-filters">
        <div class="filter-item">
            <label for="filterCropYear" class="filter-label">Crop Year:</label>
            <select id="filterCropYear" class="filter-select">
                <option value="2026" selected>2026</option>
                <option value="2025">2025</option>
                <option value="2024">2024</option>
                <option value="2023">2023</option>
            </select>
        </div>

        <div class="filter-item">
            <label for="filterCropStage" class="filter-label">Crop Stage:</label>
            <select id="filterCropStage" class="filter-select">
                <option value="all" selected>All</option>
                <option value="Germination">Germination</option>
                <option value="Tillering">Tillering</option>
                <option value="Grand Growth">Grand Growth</option>
                <option value="Maturity">Maturity</option>
            </select>
        </div>

        <div class="filter-item">
            <label for="filterStatus" class="filter-label">Status:</label>
            <select id="filterStatus" class="filter-select">
                <option value="all" selected>All</option>
                <option value="Active">Active</option>
                <option value="Harvested">Harvested</option>
                <option value="Fallow">Fallow</option>
            </select>
        </div>

        <div class="filter-item">
            <label for="filterVariety" class="filter-label">Variety:</label>
            <select id="filterVariety" class="filter-select">
                <option value="all" selected>All</option>
                <option value="Phil 8013">Phil 8013</option>
                <option value="Phil 2009-1969">Phil 2009-1969</option>
                <option value="VMC 84-524">VMC 84-524</option>
                <option value="PSR 07-195">PSR 07-195</option>
            </select>
        </div>
    </div>
</div>

<div class="kpi-grid">
    <!-- Active Fields (Success) -->
    <div class="kpi-card bg-success-card">
        <div class="kpi-content">
            <span class="kpi-title">Active Fields</span>
            <span class="kpi-value" id="kpiActiveFields"><?php echo $kpiActiveFields; ?></span>
            <span class="kpi-sub">Growing/Harvesting</span>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-plant"></i>
        </div>
    </div>

    <!-- Completed Cycles (Primary) -->
    <div class="kpi-card bg-primary-card">
        <div class="kpi-content">
            <span class="kpi-title">Completed Cycles</span>
            <span class="kpi-value" id="kpiCompletedCycles"><?php echo $kpiCompletedCycles; ?></span>
            <span class="kpi-sub">Ratoon Preparation</span>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-check-circle"></i>
        </div>
    </div>

    <!-- Avg. Estimated Yield (Warning) -->
    <div class="kpi-card bg-warning-card">
        <div class="kpi-content">
            <span class="kpi-title">Avg. Estimated Yield</span>
            <span class="kpi-value" id="kpiAvgYield"><?php echo number_format($kpiAvgYield, 1); ?> TC/ha</span>
            <span class="kpi-sub kpi-trend-up" id="kpiAvgLkg"><?php echo number_format($kpiAvgLkg, 2); ?> LKG/TC Avg</span>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-trend-up"></i>
        </div>
    </div>

    <!-- Total Planted Area (Info - Purple) -->
    <div class="kpi-card bg-purple-card">
        <div class="kpi-content">
            <span class="kpi-title">Total Planted Area</span>
            <span class="kpi-value" id="kpiTotalArea"><?php echo number_format($kpiTotalArea, 1); ?> ha</span>
            <span class="kpi-sub" id="kpiTotalFields"><?php echo count($fieldRows); ?> <?php echo count($fieldRows) === 1 ? 'Field' : 'Fields'; ?> Total</span>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-map-trifold"></i>
        </div>
    </div>
</div>

<!-- Field Performance Section Header -->
<div class="section-header">
    <div>
        <div class="section-title">Field Performance</div>
        <div class="section-desc">Overview of field status, crop stages, irrigation, and yield metrics.</div>
    </div>
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addFieldModal">
        <i class="ph ph-plus"></i>
        <span>Add Field</span>
    </button>
</div>

<!-- Field Performance Table -->
<div class="table-card">
    <div class="table-responsive">
        <table class="field-table">
            <thead>
                <tr>
                    <th>Field No.</th>
                    <th>Location</th>
                    <th>Area (HA)</th>
                    <th>Crop &amp; Variety</th>
                    <th>Planted / Harvested</th>
                    <th>Stage &amp; Ratoon</th>
                    <th>Crop Year</th>
                    <th>Soil &amp; Irrigation</th>
                    <th>Yield / LKG</th>
                    <th>Status</th>
                    <th style="text-align: center;">Action</th>
                </tr>
            </thead>
            <tbody id="fieldTableBody">
                <?php if (empty($fieldRows)): ?>
                    <tr>
                        <td colspan="11" style="text-align: center; padding: 36px; color: var(--theme-gray-text); opacity: 0.7;">
                            <i class="ph ph-plant" style="font-size: 32px; display: block; margin-bottom: 6px;"></i>
                            No fields added yet.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($fieldRows as $row):
                        $stageData = $row['cropStage'] ? json_decode($row['cropStage'], true) : [];
                        $stageLabel = !empty($stageData['stage']) ? $stageData['stage'] : '—';
                        $cropYearLabel = !empty($stageData['cropYear']) ? $stageData['cropYear'] : '—';
                        $ratoonLabel = ((int) $row['newPlant'] === 1) ? 'Plant Cane' : 'Ratoon';
                        $statusVal = $row['fieldStatus'] ?: 'Active';
                        $statusClass = (strtolower($statusVal) === 'completed' || strtolower($statusVal) === 'harvested') ? 'status-completed' : 'status-active';
                    ?>
                        <tr>
                            <td>
                                <div class="cell-stack">
                                    <strong><?php echo htmlspecialchars($row['fieldNum']); ?></strong>
                                    <?php if (!empty($row['farmName'])): ?>
                                        <span class="cell-sub"><?php echo htmlspecialchars($row['farmName']); ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <?php
                                $locRaw = trim($row['fieldLocation'] ?? '');
                                if ($locRaw === '') {
                                    echo '—';
                                } else {
                                    $locParts = array_values(array_filter(array_map('trim', explode(',', $locRaw))));
                                    if (count($locParts) >= 4) {
                                        array_pop($locParts); // remove Region
                                    }
                                    if (count($locParts) >= 3) {
                                        $line1 = implode(', ', array_slice($locParts, 0, 2));
                                        $line2 = implode(', ', array_slice($locParts, 2));
                                        echo '<div class="cell-stack"><span>' . htmlspecialchars($line1) . '</span><span class="cell-sub">' . htmlspecialchars($line2) . '</span></div>';
                                    } else {
                                        echo htmlspecialchars(implode(', ', $locParts));
                                    }
                                }
                                ?>
                            </td>
                            <td><?php echo $row['fieldArea'] !== null ? number_format((float) $row['fieldArea'], 2) . ' ha' : '—'; ?></td>
                            <td>
                                <div class="cell-stack">
                                    <?php if (!empty($row['cropTypeName'])): ?>
                                        <span>&bull; <?php echo htmlspecialchars($row['cropTypeName']); ?></span>
                                    <?php else: ?>
                                        <span style="color: #DC2626; font-weight: 600;">&bull; NO CROP</span>
                                    <?php endif; ?>
                                    <span class="cell-sub">&bull; <?php echo htmlspecialchars($row['fieldVariety'] ?: '—'); ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="cell-stack">
                                    <span><?php echo htmlspecialchars($row['datePlanted'] ?: '—'); ?></span>
                                    <span class="cell-sub"><?php echo htmlspecialchars($row['dateHarvested'] ?: '—'); ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="cell-stack">
                                    <span>&bull; <?php echo htmlspecialchars($stageLabel); ?></span>
                                    <span class="cell-sub">&bull; <?php echo htmlspecialchars($ratoonLabel); ?></span>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($cropYearLabel); ?></td>
                            <td>
                                <div class="cell-stack">
                                    <span>&bull; <?php echo htmlspecialchars($row['soilType'] ?: '—'); ?></span>
                                    <span class="cell-sub">&bull; <?php echo htmlspecialchars($row['IrrigationStatus'] ?: 'None'); ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="cell-stack">
                                    <span><?php echo $row['farmYield'] !== null ? number_format((float) $row['farmYield'], 2) . ' TC/ha' : '—'; ?></span>
                                    <span class="cell-sub"><?php echo $row['LKGResult'] !== null ? number_format((float) $row['LKGResult'], 2) . ' LKG' : '—'; ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="status-badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars($statusVal); ?></span>
                            </td>
                            <td style="text-align: center;">
                                <div class="action-dropdown">
                                    <button type="button" class="action-circle-btn" aria-label="Actions"><i class="ph ph-dots-three"></i></button>
                                    <div class="action-menu">
                                        <button type="button" class="action-menu-item js-view-field" data-farm-id="<?php echo (int) $row['farmId']; ?>"><i class="ph ph-eye"></i><span>View</span></button>
                                        <button type="button" class="action-menu-item js-edit-field" data-farm-id="<?php echo (int) $row['farmId']; ?>"><i class="ph ph-pencil-simple"></i><span>Edit</span></button>
                                        <button type="button" class="action-menu-item delete js-delete-field" data-farm-id="<?php echo (int) $row['farmId']; ?>" data-farm-name="<?php echo htmlspecialchars($row['farmName'] ?? ''); ?>" data-field-num="<?php echo htmlspecialchars($row['fieldNum'] ?? ''); ?>"><i class="ph ph-trash"></i><span>Delete</span></button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/modal/field.php'; ?>
<?php include __DIR__ . '/modal/view-field.php'; ?>

<script>
    (function () {
        const FARM_LIST_API = '<?php echo WEB_ROOT; ?>farm/api/farm.php';
        const tbody = document.getElementById('fieldTableBody');
        let fieldRowsData = <?php echo json_encode($fieldRows, JSON_UNESCAPED_UNICODE); ?>;

        function escHtml(str) {
            const div = document.createElement('div');
            div.textContent = str == null ? '' : String(str);
            return div.innerHTML;
        }

        function closeAllActionMenus() {
            document.querySelectorAll('.action-menu.open').forEach(function (menu) {
                menu.classList.remove('open');
            });
        }

        function formatLocationHtml(locRaw) {
            const raw = (locRaw || '').trim();
            if (!raw) return '—';
            const parts = raw.split(',').map(function (s) { return s.trim(); }).filter(Boolean);
            if (parts.length >= 4) {
                parts.pop(); // remove Region
            }
            if (parts.length >= 3) {
                return '<div class="cell-stack"><span>' + escHtml(parts.slice(0, 2).join(', ')) + '</span><span class="cell-sub">' + escHtml(parts.slice(2).join(', ')) + '</span></div>';
            }
            return escHtml(parts.join(', '));
        }

        function updateKpis(rows) {
            let active = 0, completed = 0, ySum = 0, yCnt = 0, lSum = 0, lCnt = 0, area = 0;
            rows.forEach(function (r) {
                const st = (r.fieldStatus || 'active').toLowerCase();
                if (st === 'active') active++;
                else if (st === 'completed' || st === 'harvested') completed++;
                if (r.farmYield !== null && Number(r.farmYield) > 0) { ySum += Number(r.farmYield); yCnt++; }
                if (r.LKGResult !== null && Number(r.LKGResult) > 0) { lSum += Number(r.LKGResult); lCnt++; }
                if (r.fieldArea !== null) area += Number(r.fieldArea);
            });
            document.getElementById('kpiActiveFields').textContent = active;
            document.getElementById('kpiCompletedCycles').textContent = completed;
            document.getElementById('kpiAvgYield').textContent = (yCnt > 0 ? (ySum / yCnt).toFixed(1) : '0.0') + ' TC/ha';
            document.getElementById('kpiAvgLkg').textContent = (lCnt > 0 ? (lSum / lCnt).toFixed(2) : '0.00') + ' LKG/TC Avg';
            document.getElementById('kpiTotalArea').textContent = area.toFixed(1) + ' ha';
            document.getElementById('kpiTotalFields').textContent = rows.length + (rows.length === 1 ? ' Field Total' : ' Fields Total');
        }

        function renderFieldRows(rows) {
            fieldRowsData = rows || [];
            updateKpis(fieldRowsData);

            if (!fieldRowsData.length) {
                tbody.innerHTML = '<tr><td colspan="11" style="text-align: center; padding: 36px; color: var(--theme-gray-text); opacity: 0.7;"><i class="ph ph-plant" style="font-size: 32px; display: block; margin-bottom: 6px;"></i>No fields added yet.</td></tr>';
                return;
            }

            tbody.innerHTML = fieldRowsData.map(function (row) {
                let stageData = {};
                try { stageData = row.cropStage ? JSON.parse(row.cropStage) : {}; } catch (e) { stageData = {}; }
                const stageLabel = stageData.stage || '—';
                const cropYearLabel = stageData.cropYear || '—';
                const ratoonLabel = parseInt(row.newPlant, 10) === 1 ? 'Plant Cane' : 'Ratoon';
                const statusVal = row.fieldStatus || 'Active';
                const statusClass = (statusVal.toLowerCase() === 'completed' || statusVal.toLowerCase() === 'harvested') ? 'status-completed' : 'status-active';

                const cropHtml = row.cropTypeName
                    ? '<span>&bull; ' + escHtml(row.cropTypeName) + '</span>'
                    : '<span style="color: #DC2626; font-weight: 600;">&bull; NO CROP</span>';

                return (
                    '<tr>' +
                        '<td><div class="cell-stack"><strong>' + escHtml(row.fieldNum) + '</strong>' + (row.farmName ? '<span class="cell-sub">' + escHtml(row.farmName) + '</span>' : '') + '</div></td>' +
                        '<td>' + formatLocationHtml(row.fieldLocation) + '</td>' +
                        '<td>' + (row.fieldArea !== null ? Number(row.fieldArea).toFixed(2) + ' ha' : '—') + '</td>' +
                        '<td><div class="cell-stack">' + cropHtml + '<span class="cell-sub">&bull; ' + escHtml(row.fieldVariety || '—') + '</span></div></td>' +
                        '<td><div class="cell-stack"><span>' + escHtml(row.datePlanted || '—') + '</span><span class="cell-sub">' + escHtml(row.dateHarvested || '—') + '</span></div></td>' +
                        '<td><div class="cell-stack"><span>&bull; ' + escHtml(stageLabel) + '</span><span class="cell-sub">&bull; ' + escHtml(ratoonLabel) + '</span></div></td>' +
                        '<td>' + escHtml(cropYearLabel) + '</td>' +
                        '<td><div class="cell-stack"><span>&bull; ' + escHtml(row.soilType || '—') + '</span><span class="cell-sub">&bull; ' + escHtml(row.IrrigationStatus || 'None') + '</span></div></td>' +
                        '<td><div class="cell-stack"><span>' + (row.farmYield !== null ? Number(row.farmYield).toFixed(2) + ' TC/ha' : '—') + '</span><span class="cell-sub">' + (row.LKGResult !== null ? Number(row.LKGResult).toFixed(2) + ' LKG' : '—') + '</span></div></td>' +
                        '<td><span class="status-badge ' + statusClass + '">' + escHtml(statusVal) + '</span></td>' +
                        '<td style="text-align: center;">' +
                            '<div class="action-dropdown">' +
                                '<button type="button" class="action-circle-btn" aria-label="Actions"><i class="ph ph-dots-three"></i></button>' +
                                '<div class="action-menu">' +
                                    '<button type="button" class="action-menu-item js-view-field" data-farm-id="' + row.farmId + '"><i class="ph ph-eye"></i><span>View</span></button>' +
                                    '<button type="button" class="action-menu-item js-edit-field" data-farm-id="' + row.farmId + '"><i class="ph ph-pencil-simple"></i><span>Edit</span></button>' +
                                    '<button type="button" class="action-menu-item delete js-delete-field" data-farm-id="' + row.farmId + '" data-farm-name="' + escHtml(row.farmName || '') + '" data-field-num="' + escHtml(row.fieldNum || '') + '"><i class="ph ph-trash"></i><span>Delete</span></button>' +
                                '</div>' +
                            '</div>' +
                        '</td>' +
                    '</tr>'
                );
            }).join('');
        }

        function loadFields() {
            fetch(FARM_LIST_API)
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.status === 'success') {
                        renderFieldRows(res.data || []);
                    }
                })
                .catch(function () {});
        }

        window.loadFields = loadFields;

        // Delegated clicks for Action Menu, Edit, and Delete
        tbody.addEventListener('click', function (e) {
            const actionBtn = e.target.closest('.action-circle-btn');
            if (actionBtn) {
                e.stopPropagation();
                const menu = actionBtn.nextElementSibling;
                const isOpen = menu.classList.contains('open');
                closeAllActionMenus();

                if (!isOpen) {
                    const rect = actionBtn.getBoundingClientRect();
                    menu.classList.add('open');
                    const menuWidth = menu.offsetWidth || 130;
                    const menuHeight = menu.offsetHeight || 110;
                    const top = (rect.bottom + menuHeight + 6 > window.innerHeight)
                        ? rect.top - menuHeight - 6
                        : rect.bottom + 6;
                    const left = Math.max(8, rect.right - menuWidth);
                    menu.style.top = top + 'px';
                    menu.style.left = left + 'px';
                }
                return;
            }

            const viewBtn = e.target.closest('.js-view-field');
            if (viewBtn) {
                closeAllActionMenus();
                const id = viewBtn.getAttribute('data-farm-id');
                const field = fieldRowsData.find(function (r) { return String(r.farmId) === String(id); });
                if (field && typeof window.openViewFieldModal === 'function') {
                    window.openViewFieldModal(field);
                }
                return;
            }

            const editBtn = e.target.closest('.js-edit-field');
            if (editBtn) {
                closeAllActionMenus();
                const id = editBtn.getAttribute('data-farm-id');
                const field = fieldRowsData.find(function (r) { return String(r.farmId) === String(id); });
                if (field && typeof window.openEditFieldModal === 'function') {
                    window.openEditFieldModal(field);
                }
                return;
            }

            const delBtn = e.target.closest('.js-delete-field');
            if (delBtn) {
                closeAllActionMenus();
                const id       = delBtn.getAttribute('data-farm-id');
                const farmName = delBtn.getAttribute('data-farm-name') || 'this farm';
                const fieldNum = delBtn.getAttribute('data-field-num') || '';
                const label    = fieldNum ? (farmName + ' • Field ' + fieldNum) : farmName;

                Swal.fire({
                    icon: 'warning',
                    title: 'You want to delete?',
                    text: label,
                    showCancelButton: true,
                    cancelButtonText: 'Cancel',
                    confirmButtonText: 'Delete',
                    confirmButtonColor: '#DC2626',
                    reverseButtons: true
                }).then(function (result) {
                    if (!result.isConfirmed) return;
                    const fd = new FormData();
                    fd.append('farmId', id);

                    fetch('<?php echo WEB_ROOT; ?>farm/api/delete-farm.php', {
                        method: 'POST',
                        body: fd
                    })
                        .then(function (r) { return r.json(); })
                        .then(function (res) {
                            if (res.status === 'success') {
                                loadFields();
                                showAlert('success', 'Deleted', res.message);
                            } else {
                                showAlert('warning', 'Failed', res.message || 'Failed to delete field.');
                            }
                        })
                        .catch(function () {
                            showAlert('warning', 'Failed', 'Something went wrong while deleting the field.');
                        });
                });
            }
        });

        document.addEventListener('click', closeAllActionMenus);
        window.addEventListener('scroll', closeAllActionMenus, true);
    })();
</script>
