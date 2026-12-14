<?php
$dashFields = [];
$dashFarmNames = [];
$dashCropYears = [];
$totalArea = 0.0;
$activeArea = 0.0;
$activeCount = 0;
$plantCaneCount = 0;
$ratoonCount = 0;
$yieldSum = 0.0;
$yieldCount = 0;
$lkgSum = 0.0;
$lkgCount = 0;

$growingArea = 0.0;
$harvestedArea = 0.0;
$otherStageArea = 0.0;

if (isset($conn) && isset($_SESSION['user_id'])) {
    try {
        $stmtU = $conn->prepare('SELECT clientId FROM tblUser WHERE userId = :uid LIMIT 1');
        $stmtU->execute([':uid' => (int) $_SESSION['user_id']]);
        $uRow = $stmtU->fetch(PDO::FETCH_ASSOC);
        $dashClientId = isset($uRow['clientId']) && $uRow['clientId'] !== null ? (int) $uRow['clientId'] : 0;

        $stmtDash = $conn->prepare('
            SELECT
                f.fieldId,
                f.farmName,
                f.fieldNum,
                f.fieldLocation,
                f.fieldArea,
                f.fieldVariety,
                f.cropStage,
                f.newPlant,
                f.fieldStatus,
                f.mapVertex,
                d.farmLat,
                d.farmLong
            FROM tblField f
            LEFT JOIN tblFieldDetails d ON d.fieldId = f.fieldId
            WHERE f.clientId = :clientId AND f.isDeleted = 0
            ORDER BY f.fieldId DESC
        ');
        $stmtDash->execute([':clientId' => $dashClientId]);
        $dashFields = $stmtDash->fetchAll(PDO::FETCH_ASSOC);

        foreach ($dashFields as $df) {
            $area = $df['fieldArea'] !== null ? (float) $df['fieldArea'] : 0.0;
            $totalArea += $area;

            if (!empty($df['farmName']) && !in_array($df['farmName'], $dashFarmNames, true)) {
                $dashFarmNames[] = $df['farmName'];
            }

            $statusLower = strtolower($df['fieldStatus'] ?? 'active');
            if ($statusLower === 'active') {
                $activeCount++;
                $activeArea += $area;
            }

            if ((int) ($df['newPlant'] ?? 1) === 1) {
                $plantCaneCount++;
            } else {
                $ratoonCount++;
            }

            if (!empty($df['farmYield']) && (float) $df['farmYield'] > 0) {
                $yieldSum += (float) $df['farmYield'];
                $yieldCount++;
            }
            if (!empty($df['LKGResult']) && (float) $df['LKGResult'] > 0) {
                $lkgSum += (float) $df['LKGResult'];
                $lkgCount++;
            }

            $stageObj = $df['cropStage'] ? json_decode($df['cropStage'], true) : [];
            $cyVal = trim($stageObj['cropYear'] ?? '');
            if ($cyVal !== '' && !in_array($cyVal, $dashCropYears, true)) {
                $dashCropYears[] = $cyVal;
            }
            $stageLower = strtolower($stageObj['stage'] ?? '');
            if (strpos($stageLower, 'harvest') !== false || (int) ($df['newPlant'] ?? 1) === 0) {
                $harvestedArea += $area;
            } elseif (strpos($stageLower, 'grow') !== false || strpos($stageLower, 'matur') !== false) {
                $growingArea += $area;
            } else {
                $otherStageArea += $area;
            }
        }
        rsort($dashCropYears);
    } catch (PDOException $e) {
        $dashFields = [];
    }
}

$avgYield = $yieldCount > 0 ? ($yieldSum / $yieldCount) : 0.0;
$avgLkg = $lkgCount > 0 ? ($lkgSum / $lkgCount) : 0.0;

$pctGrowing = $totalArea > 0 ? round(($growingArea / $totalArea) * 100) : 0;
$pctHarvested = $totalArea > 0 ? round(($harvestedArea / $totalArea) * 100) : 0;
$pctOther = $totalArea > 0 ? max(0, 100 - $pctGrowing - $pctHarvested) : 0;

$quickField = !empty($dashFields) ? $dashFields[0] : null;
$quickStageObj = ($quickField && !empty($quickField['cropStage'])) ? json_decode($quickField['cropStage'], true) : [];
$quickStageLabel = !empty($quickStageObj['stage']) ? $quickStageObj['stage'] : 'Growing';
?>
<style>
    .farm-dash-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .farm-dash-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--theme-black);
        margin-bottom: 2px;
    }

    .farm-dash-desc {
        font-size: 12.5px;
        color: var(--theme-gray-text);
    }

    .farm-dash-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .farm-dash-select {
        height: 34px;
        padding: 4px 12px;
        font-size: 12.5px;
        font-weight: 500;
        color: var(--theme-black);
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        outline: none;
        cursor: pointer;
    }

    .farm-dash-select:focus {
        border-color: var(--theme-green);
    }

    .dash-card {
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        border-radius: 12px;
        padding: 18px;
    }

    .dash-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .dash-card-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--theme-black);
    }

    .dash-search-wrap {
        position: relative;
        width: 240px;
        max-width: 100%;
    }

    .dash-search-wrap i {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--theme-gray-text);
        font-size: 14px;
        pointer-events: none;
    }

    .dash-search-input {
        width: 100%;
        height: 32px;
        padding: 4px 12px 4px 32px;
        font-size: 12px;
        color: var(--theme-black);
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-gray-border);
        outline: none;
    }

    .dash-search-input:focus {
        border-color: var(--theme-green);
    }

    .dash-table-wrap {
        width: 100%;
        overflow-x: auto;
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        border-radius: 10px;
    }

    .snapshot-badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        background-color: var(--color-success-soft);
        color: var(--color-success);
    }

    .dash-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12.5px;
        text-align: left;
    }

    .dash-table thead th {
        background-color: var(--theme-gray-bg);
        color: var(--theme-gray-text);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 10px 12px;
        border-bottom: 1px solid var(--theme-gray-border);
        border-right: 1px solid var(--theme-gray-border);
        white-space: nowrap;
    }

    .dash-table thead th:last-child {
        border-right: none;
    }

    .dash-table tbody td {
        padding: 12px;
        border-bottom: 1px solid var(--theme-gray-border);
        border-right: 1px solid var(--theme-gray-border);
        color: var(--theme-black);
        vertical-align: middle;
        white-space: nowrap;
    }

    .dash-table tbody td:last-child {
        border-right: none;
    }

    .dash-table tbody tr:last-child td {
        border-bottom: none;
    }

    .dash-table tbody tr:hover {
        background-color: var(--theme-gray-bg);
    }

    .dash-field-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .mini-map-square {
        width: 48px;
        height: 48px;
        border-radius: 8px;
        background: var(--theme-gray-bg);
        border: 1px solid var(--theme-gray-border);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        flex-shrink: 0;
        color: var(--color-success);
        font-size: 18px;
    }

    .mini-map-square .leaflet-container {
        width: 100%;
        height: 100%;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.25s ease;
    }

    .mini-map-square.loaded .leaflet-container {
        opacity: 1;
    }

    .mini-map-loader {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: var(--theme-gray-bg);
        z-index: 5;
        transition: opacity 0.25s ease;
    }

    .mini-map-spinner {
        width: 16px;
        height: 16px;
        border: 2px solid var(--theme-gray-border);
        border-top-color: var(--color-success);
        border-radius: 50%;
        animation: miniMapSpin 0.7s linear infinite;
    }

    .mini-map-square.loaded .mini-map-loader {
        opacity: 0;
        pointer-events: none;
    }

    @keyframes miniMapSpin {
        to { transform: rotate(360deg); }
    }

    .mini-map-square.no-pin {
        background: var(--theme-gray-bg);
        color: var(--theme-gray-text);
        opacity: 0.65;
    }

    .dash-cell-stack {
        display: flex;
        flex-direction: column;
        gap: 2px;
        line-height: 1.3;
    }

    .dash-cell-sub {
        font-size: 11.5px;
        color: var(--theme-gray-text);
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

    .stage-item {
        margin-bottom: 14px;
    }

    .stage-item:last-child {
        margin-bottom: 0;
    }

    .stage-label {
        font-size: 12.5px;
        font-weight: 500;
        color: var(--theme-black);
        margin-bottom: 6px;
    }

    .stage-track {
        width: 100%;
        height: 8px;
        border-radius: 999px;
        background-color: var(--theme-gray-bg);
        overflow: hidden;
    }

    .stage-fill {
        height: 100%;
        border-radius: 999px;
    }

    .stage-fill.green  { background-color: var(--color-success); }
    .stage-fill.amber  { background-color: var(--color-warning); }
    .stage-fill.purple { background-color: var(--color-purple); }

    .quick-view-row {
        font-size: 12.5px;
        color: var(--theme-gray-text);
        margin-bottom: 8px;
        line-height: 1.45;
    }

    .quick-view-row strong {
        color: var(--theme-black);
        font-weight: 600;
    }
</style>

<div class="farm-dash-header">
    <div>
        <div class="farm-dash-title">Farm Management Dashboard</div>
        <div class="farm-dash-desc">Overview of registered farms, active fields, and harvest performance.</div>
    </div>

    <div class="farm-dash-actions">
        <select class="farm-dash-select" id="dashFilterCropYear" aria-label="Crop Year" style="min-width: 170px;">
            <option value="all" selected>All Crop Years</option>
            <?php foreach ($dashCropYears as $cy): ?>
                <option value="<?php echo htmlspecialchars($cy); ?>">Crop Year: <?php echo htmlspecialchars($cy); ?></option>
            <?php endforeach; ?>
        </select>

        <select class="farm-dash-select" id="dashFilterFarm" aria-label="Farm Name" style="min-width: 220px; max-width: 280px;">
            <option value="all" selected>All Farms</option>
            <?php foreach ($dashFarmNames as $fn): ?>
                <option value="<?php echo htmlspecialchars($fn); ?>"><?php echo htmlspecialchars($fn); ?></option>
            <?php endforeach; ?>
        </select>

        <a href="<?php echo WEB_ROOT; ?>farm/?map" class="btn btn-gray">
            <i class="ph ph-map-trifold"></i>
            <span>Field Map</span>
        </a>

        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addFieldModal">
            <i class="ph ph-plus"></i>
            <span>Add Field</span>
        </button>

        <span style="width: 1px; height: 22px; background-color: var(--theme-gray-border); margin: 0 2px;"></span>

        <button type="button" class="btn btn-gray" id="btnFarmDrawer" data-bs-toggle="offcanvas" data-bs-target="#farmDrawer" aria-controls="farmDrawer">
            <i class="ph ph-plant"></i>
            <span>Farm</span>
        </button>
    </div>
</div>

<!-- 4 KPI Cards -->
<div class="kpi-grid">
    <!-- Total Managed Area -->
    <div class="kpi-card bg-success-card">
        <div class="kpi-content">
            <span class="kpi-title">Total Managed Area</span>
            <span class="kpi-value"><?php echo number_format($totalArea, 1); ?> ha</span>
            <span class="kpi-sub"><?php echo $activeCount; ?> Active <?php echo $activeCount === 1 ? 'Field' : 'Fields'; ?></span>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-map-trifold"></i>
        </div>
    </div>

    <!-- Active Sugarcane Area -->
    <div class="kpi-card bg-primary-card">
        <div class="kpi-content">
            <span class="kpi-title">Active Sugarcane Area</span>
            <span class="kpi-value"><?php echo number_format($activeArea, 1); ?> ha</span>
            <span class="kpi-sub"><?php echo $plantCaneCount; ?> Plant Cane &bull; <?php echo $ratoonCount; ?> Ratoon</span>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-plant"></i>
        </div>
    </div>

    <!-- Estimated / Actual Yield -->
    <div class="kpi-card bg-warning-card">
        <div class="kpi-content">
            <span class="kpi-title">Estimated / Actual Yield</span>
            <span class="kpi-value"><?php echo number_format($avgYield, 1); ?> TC/ha</span>
            <span class="kpi-sub"><?php echo number_format($avgLkg, 2); ?> LKG/TC Avg</span>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-trend-up"></i>
        </div>
    </div>

    <!-- Total Registered Fields -->
    <div class="kpi-card bg-purple-card">
        <div class="kpi-content">
            <span class="kpi-title">Registered Fields</span>
            <span class="kpi-value"><?php echo count($dashFields); ?> <?php echo count($dashFields) === 1 ? 'Field' : 'Fields'; ?></span>
            <span class="kpi-sub"><?php echo count($dashFarmNames); ?> <?php echo count($dashFarmNames) === 1 ? 'Farm' : 'Farms'; ?> Tracked</span>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-grains"></i>
        </div>
    </div>
</div>

<!-- Dashboard Lower Grid -->
<div class="row g-3">
    <!-- Left: Field & Parcel Overview -->
    <div class="col-lg-8">
        <div class="dash-card-header">
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="dash-card-title">Field &amp; Parcel Overview</span>
                    <span class="snapshot-badge">Farm Details Snapshot</span>
                </div>
                <div class="farm-dash-desc">Quick summary of active parcels, crop varieties, and field status.</div>
            </div>
            <div class="dash-search-wrap">
                <i class="ph ph-magnifying-glass"></i>
                <input type="text" id="dashSearchInput" class="dash-search-input" placeholder="Search field no., location, or variety...">
            </div>
        </div>

        <div class="dash-table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Field No.</th>
                        <th>Location</th>
                        <th>Area (HA)</th>
                        <th>Stage / Variety</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="dashTableBody">
                    <?php if (empty($dashFields)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 36px; color: var(--theme-gray-text); opacity: 0.7;">
                                <i class="ph ph-plant" style="font-size: 30px; display: block; margin-bottom: 6px;"></i>
                                No fields added yet.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php
                        foreach ($dashFields as $df):
                            $stObj = $df['cropStage'] ? json_decode($df['cropStage'], true) : [];
                            $stLabel = !empty($stObj['stage']) ? $stObj['stage'] : 'Growing';
                            $cyRowVal = trim($stObj['cropYear'] ?? '');
                            $stVal = $df['fieldStatus'] ?: 'Active';
                            $stCls = (strtolower($stVal) === 'completed' || strtolower($stVal) === 'harvested') ? 'status-completed' : 'status-active';
                            $areaFmt = $df['fieldArea'] !== null ? number_format((float) $df['fieldArea'], 1) . ' ha' : '—';
                            $hasPin = ($df['farmLat'] !== null && $df['farmLong'] !== null);
                            $hasVertex = !empty($df['mapVertex']) && $df['mapVertex'] !== '[]';
                            $gpsFmt = $hasPin
                                ? number_format((float) $df['farmLat'], 4) . '° N, ' . number_format((float) $df['farmLong'], 4) . '° E'
                                : 'Not pinned';

                            $locRaw = trim($df['fieldLocation'] ?? '');
                            $locHtml = '—';
                            if ($locRaw !== '') {
                                $locParts = array_values(array_filter(array_map('trim', explode(',', $locRaw))));
                                if (count($locParts) >= 4) {
                                    array_pop($locParts);  // remove Region
                                }
                                if (count($locParts) >= 3) {
                                    $l1 = implode(', ', array_slice($locParts, 0, 2));
                                    $l2 = implode(', ', array_slice($locParts, 2));
                                    $locHtml = '<div class="dash-cell-stack"><span>' . htmlspecialchars($l1) . '</span><span class="dash-cell-sub">' . htmlspecialchars($l2) . '</span></div>';
                                } else {
                                    $locHtml = htmlspecialchars(implode(', ', $locParts));
                                }
                            }
                            ?>
                            <tr class="dash-field-row"
                                style="cursor: pointer;"
                                data-farm="<?php echo htmlspecialchars($df['farmName'] ?? ''); ?>"
                                data-cropyear="<?php echo htmlspecialchars($cyRowVal); ?>"
                                data-search="<?php echo htmlspecialchars(strtolower(($df['fieldNum'] ?? '') . ' ' . ($df['farmName'] ?? '') . ' ' . ($df['fieldLocation'] ?? '') . ' ' . ($df['fieldVariety'] ?? ''))); ?>"
                                data-block="<?php echo htmlspecialchars(($df['fieldNum'] ? 'Field ' . $df['fieldNum'] : 'Field') . ' (' . $areaFmt . ')'); ?>"
                                data-variety="<?php echo htmlspecialchars(($df['fieldVariety'] ?: '—') . ' • ' . $stLabel); ?>"
                                data-gps="<?php echo htmlspecialchars($gpsFmt); ?>">
                                <td>
                                    <div class="dash-field-cell">
                                        <?php if ($hasPin || $hasVertex): ?>
                                            <div class="mini-map-square js-mini-map"
                                                data-lat="<?php echo htmlspecialchars((string) ($df['farmLat'] ?? '')); ?>"
                                                data-lng="<?php echo htmlspecialchars((string) ($df['farmLong'] ?? '')); ?>"
                                                data-vertex="<?php echo htmlspecialchars($df['mapVertex'] ?? ''); ?>"
                                                title="<?php echo htmlspecialchars($gpsFmt); ?>">
                                                <div class="mini-map-loader"><span class="mini-map-spinner"></span></div>
                                            </div>
                                        <?php else: ?>
                                            <span class="mini-map-square no-pin" title="Not pinned">
                                                <i class="ph-fill ph-map-pin"></i>
                                            </span>
                                        <?php endif; ?>
                                        <div class="dash-cell-stack">
                                            <strong><?php echo htmlspecialchars($df['fieldNum']); ?></strong>
                                            <span class="dash-cell-sub"><?php echo htmlspecialchars($df['farmName'] ?: '—'); ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo $locHtml; ?></td>
                                <td><?php echo htmlspecialchars($areaFmt); ?></td>
                                <td><?php echo htmlspecialchars($stLabel . ' • ' . ($df['fieldVariety'] ?: '—')); ?></td>
                                <td><span class="status-badge <?php echo $stCls; ?>"><?php echo htmlspecialchars($stVal); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right: Crop Stage Distribution + Field Map Quick View -->
    <div class="col-lg-4 d-flex flex-column gap-3">
        <!-- Crop Stage Distribution -->
        <div class="dash-card">
            <div class="dash-card-title mb-3">Crop Stage Distribution (<?php echo number_format($totalArea, 1); ?> ha)</div>

            <div class="stage-item">
                <div class="stage-label">Growing &amp; Maturing: <?php echo number_format($growingArea, 1); ?> ha (<?php echo $pctGrowing; ?>%)</div>
                <div class="stage-track">
                    <div class="stage-fill green" style="width: <?php echo $pctGrowing; ?>%;"></div>
                </div>
            </div>

            <div class="stage-item">
                <div class="stage-label">Harvested / Ratoon Ready: <?php echo number_format($harvestedArea, 1); ?> ha (<?php echo $pctHarvested; ?>%)</div>
                <div class="stage-track">
                    <div class="stage-fill amber" style="width: <?php echo $pctHarvested; ?>%;"></div>
                </div>
            </div>

            <div class="stage-item">
                <div class="stage-label">Planting / Other Stages: <?php echo number_format($otherStageArea, 1); ?> ha (<?php echo $pctOther; ?>%)</div>
                <div class="stage-track">
                    <div class="stage-fill purple" style="width: <?php echo $pctOther; ?>%;"></div>
                </div>
            </div>
        </div>

        <!-- Field Map & Parcel Quick View -->
        <div class="dash-card">
            <div class="dash-card-title mb-3">Field Map &amp; Parcel Quick View</div>

            <?php if ($quickField): ?>
                <div class="quick-view-row">Selected Block: <strong id="qvBlock"><?php echo htmlspecialchars('Field ' . $quickField['fieldNum'] . ' (' . ($quickField['fieldArea'] !== null ? number_format((float) $quickField['fieldArea'], 1) . ' ha' : '—') . ')'); ?></strong></div>
                <div class="quick-view-row">Variety &amp; Stage: <strong id="qvVariety"><?php echo htmlspecialchars(($quickField['fieldVariety'] ?: '—') . ' • ' . $quickStageLabel); ?></strong></div>
                <div class="quick-view-row mb-3">GPS Coordinates: <strong id="qvGps"><?php echo ($quickField['farmLat'] !== null && $quickField['farmLong'] !== null) ? htmlspecialchars(number_format((float) $quickField['farmLat'], 4) . '° N, ' . number_format((float) $quickField['farmLong'], 4) . '° E') : 'Not pinned'; ?></strong></div>
            <?php else: ?>
                <div class="quick-view-row mb-3">No fields available yet. Add a field to inspect it on the map.</div>
            <?php endif; ?>

            <a href="<?php echo WEB_ROOT; ?>farm/?map" class="btn btn-success w-100">
                <span>Open Interactive Field Map</span>
                <i class="ph ph-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<script>
    (function () {
        const searchInput   = document.getElementById('dashSearchInput');
        const farmSelect    = document.getElementById('dashFilterFarm');
        const cropYrSelect  = document.getElementById('dashFilterCropYear');
        const rows          = document.querySelectorAll('.dash-field-row');

        function filterDashTable() {
            const q    = (searchInput ? searchInput.value.trim().toLowerCase() : '');
            const farm = (farmSelect ? farmSelect.value : 'all');
            const cy   = (cropYrSelect ? cropYrSelect.value : 'all');

            rows.forEach(function (tr) {
                const hay     = tr.getAttribute('data-search') || '';
                const rowFarm = tr.getAttribute('data-farm') || '';
                const rowCy   = tr.getAttribute('data-cropyear') || '';
                const matchSearch = !q || hay.includes(q);
                const matchFarm   = (farm === 'all') || (rowFarm === farm);
                const matchCy     = (cy === 'all') || (rowCy === cy);
                tr.style.display  = (matchSearch && matchFarm && matchCy) ? '' : 'none';
            });
        }

        if (searchInput) searchInput.addEventListener('input', filterDashTable);
        if (farmSelect) farmSelect.addEventListener('change', filterDashTable);
        if (cropYrSelect) cropYrSelect.addEventListener('change', filterDashTable);

        rows.forEach(function (tr) {
            tr.addEventListener('click', function () {
                const qvBlock = document.getElementById('qvBlock');
                const qvVariety = document.getElementById('qvVariety');
                const qvGps = document.getElementById('qvGps');
                if (qvBlock) qvBlock.textContent = tr.getAttribute('data-block') || '—';
                if (qvVariety) qvVariety.textContent = tr.getAttribute('data-variety') || '—';
                if (qvGps) qvGps.textContent = tr.getAttribute('data-gps') || '—';
            });
        });

        // Render mini OpenStreetMap thumbnails inside .js-mini-map squares (polygon vertex centered, no pin)
        window.addEventListener('DOMContentLoaded', function () {
            if (!window.L) return;
            document.querySelectorAll('.js-mini-map').forEach(function (el) {
                const lat = parseFloat(el.getAttribute('data-lat'));
                const lng = parseFloat(el.getAttribute('data-lng'));
                let vertexCoords = [];
                try {
                    const rawV = el.getAttribute('data-vertex');
                    const parsed = rawV ? JSON.parse(rawV) : [];
                    if (Array.isArray(parsed)) vertexCoords = parsed;
                } catch (e) {
                    vertexCoords = [];
                }

                const hasValidCoords = !isNaN(lat) && !isNaN(lng);
                const hasPolygon = vertexCoords.length >= 3;
                if (!hasValidCoords && !hasPolygon) return;

                const initCenter = hasPolygon ? vertexCoords[0] : [lat, lng];
                const miniMap = L.map(el, {
                    zoomControl: false,
                    attributionControl: false,
                    dragging: false,
                    scrollWheelZoom: false,
                    doubleClickZoom: false,
                    boxZoom: false,
                    keyboard: false,
                    touchZoom: false
                }).setView(initCenter, 15);

                const tiles = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    maxNativeZoom: 17,
                    maxZoom: 20
                }).addTo(miniMap);

                if (hasPolygon) {
                    const poly = L.polygon(vertexCoords, {
                        color: '#22D3EE',
                        weight: 1.5,
                        fillColor: '#3C865A',
                        fillOpacity: 0.45
                    }).addTo(miniMap);
                    miniMap.fitBounds(poly.getBounds(), { padding: [4, 4] });
                }

                function revealMiniMap() {
                    el.classList.add('loaded');
                }

                tiles.once('load', revealMiniMap);
                setTimeout(revealMiniMap, 2500);
            });
        });
    })();
</script>

<?php include __DIR__ . '/modal/field.php'; ?>
<?php include __DIR__ . '/modal/farm-drawer.php'; ?>
