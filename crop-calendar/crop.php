<?php
$ccActiveHa     = 0.0;
$ccActiveBlocks = 0;
$ccCriticalOps  = 0;
$ccHarvestBlks  = 0;
$ccRatoonBlks   = 0;
$ccScheduleRows = [];
$ccAlerts       = [];

if (isset($conn) && isset($_SESSION['user_id'])) {
    try {
        $stmtU = $conn->prepare("SELECT clientId FROM tblUser WHERE userId = :uid LIMIT 1");
        $stmtU->execute([':uid' => (int) $_SESSION['user_id']]);
        $uRow = $stmtU->fetch(PDO::FETCH_ASSOC);
        $ccClientId = isset($uRow['clientId']) && $uRow['clientId'] !== null ? (int) $uRow['clientId'] : 0;

        // 1. Fields for KPIs + lookup
        $fieldLookup = [];
        $stmtF = $conn->prepare("
            SELECT fieldId, farmName, fieldNum, fieldArea, fieldVariety, newPlant, estimatedHarvestDate, fieldStatus, mapVertex
            FROM tblField
            WHERE clientId = :cid AND isDeleted = 0
            ORDER BY farmName ASC, fieldNum ASC
        ");
        $stmtF->execute([':cid' => $ccClientId]);
        $allFields = $stmtF->fetchAll(PDO::FETCH_ASSOC);
        $nowTs = time();
        $in90Days = strtotime('+90 days');

        foreach ($allFields as $f) {
            $fieldLookup[(string) $f['fieldId']] = $f;
            $ccActiveBlocks++;
            $ccActiveHa += (float) ($f['fieldArea'] ?? 0);
            if ((int) ($f['newPlant'] ?? 1) === 0) $ccRatoonBlks++;
            if (!empty($f['estimatedHarvestDate'])) {
                $hTs = strtotime($f['estimatedHarvestDate']);
                if ($hTs && $hTs >= $nowTs && $hTs <= $in90Days) $ccHarvestBlks++;
            }
        }

        // 2. Scheduled Operations from tblCropOperation
        try {
            $stmtOp = $conn->prepare("
                SELECT * FROM tblCropOperation
                WHERE clientId = :cid AND isDeleted = 0
                ORDER BY COALESCE(targetStartDate, DATE(dateAdded)) ASC, operationId ASC
            ");
            $stmtOp->execute([':cid' => $ccClientId]);
            $ops = $stmtOp->fetchAll(PDO::FETCH_ASSOC);

            $byField = [];
            foreach ($ops as $op) {
                $prio = strtolower((string) ($op['priority'] ?? 'medium'));
                $isCrit = ($prio === 'high' || $prio === 'critical');
                if ($isCrit) $ccCriticalOps++;

                $startStr = $op['targetStartDate'] ?: date('Y-m-d', strtotime($op['dateAdded']));
                $dur = max(1, (int) ($op['durationDays'] ?? 1));
                $endStr = date('Y-m-d', strtotime($startStr . ' +' . ($dur - 1) . ' days'));

                $opTypeL = strtolower((string) ($op['operationType'] ?? ''));
                $barCls = 'bar-growth';
                if (strpos($opTypeL, 'harvest') !== false || strpos($opTypeL, 'mill') !== false) $barCls = 'bar-green';
                elseif (strpos($opTypeL, 'fertil') !== false) $barCls = 'bar-amber';
                elseif (strpos($opTypeL, 'ratoon') !== false) $barCls = 'bar-purple';
                elseif (strpos($opTypeL, 'weed') !== false || strpos($opTypeL, 'herbic') !== false || strpos($opTypeL, 'pest') !== false) $barCls = $isCrit ? 'bar-danger' : 'bar-blue';
                elseif (strpos($opTypeL, 'irrig') !== false) $barCls = 'bar-cyan';

                $fIds = [];
                if (!empty($op['affectedFields'])) {
                    $dec = json_decode($op['affectedFields'], true);
                    if (is_array($dec)) $fIds = $dec;
                }
                foreach ($fIds as $fid) {
                    $fk = (string) $fid;
                    if (!isset($byField[$fk])) {
                        $fm = $fieldLookup[$fk] ?? null;
                        $byField[$fk] = [
                            'farmName'  => $fm ? ($fm['farmName'] ?: 'Unassigned Farm') : 'Unassigned Farm',
                            'fieldNum'  => $fm ? ('Field ' . ($fm['fieldNum'] ?: $fk)) : ('Field #' . $fk),
                            'name'      => $fm ? (($fm['farmName'] ?: 'Farm') . ' • Field ' . ($fm['fieldNum'] ?: $fk)) : ('Field #' . $fk),
                            'meta'      => $fm ? (number_format((float) ($fm['fieldArea'] ?? 0), 1) . ' ha' . (!empty($fm['fieldVariety']) ? ' • ' . $fm['fieldVariety'] : '')) : '',
                            'mapVertex' => $fm ? ($fm['mapVertex'] ?? '') : '',
                            'bars'      => []
                        ];
                    }
                    $fmRow = $fieldLookup[$fk] ?? null;
                    $byField[$fk]['bars'][] = [
                        'label'           => $op['operationName'] ?: $op['operationType'],
                        'start'           => $startStr,
                        'end'             => $endStr,
                        'cls'             => $barCls,
                        'critical'        => $isCrit,
                        'operationId'     => (int) $op['operationId'],
                        'operationType'   => $op['operationType'] ?? '',
                        'operationName'   => $op['operationName'] ?? '',
                        'targetStartDate' => $startStr,
                        'durationDays'    => $dur,
                        'assignedTo'      => $op['assignedTo'] ?? '—',
                        'priority'        => $op['priority'] ?? 'Medium',
                        'status'          => $op['status'] ?? 'Scheduled',
                        'requiredLabor'   => $op['requiredLabor'] ?? 0,
                        'estimatedCost'   => (float) ($op['estimatedCost'] ?? 0),
                        'farmName'        => $fmRow ? ($fmRow['farmName'] ?: '—') : '—',
                        'fieldNum'        => $fmRow ? ('Field ' . ($fmRow['fieldNum'] ?: $fk)) : ('Field #' . $fk),
                        'fieldArea'       => $fmRow ? (number_format((float) ($fmRow['fieldArea'] ?? 0), 1) . ' ha') : '—',
                        'fieldVariety'    => $fmRow ? ($fmRow['fieldVariety'] ?: '—') : '—'
                    ];
                }

                // Add High-priority / upcoming operation to Business Protection Alerts
                if ($isCrit && count($ccAlerts) < 4) {
                    $firstFld = !empty($fIds) && isset($fieldLookup[(string) $fIds[0]]) ? $fieldLookup[(string) $fIds[0]] : null;
                    $fldLbl = $firstFld ? (($firstFld['farmName'] ?: 'Farm') . ' Field ' . ($firstFld['fieldNum'] ?: '')) : (count($fIds) . ' Fields');
                    $ccAlerts[] = [
                        'tone'  => 'danger',
                        'icon'  => 'ph-warning',
                        'pill'  => $op['operationType'] . ' (High Priority)',
                        'title' => $fldLbl,
                        'desc'  => ($op['operationName'] ?: $op['operationType']) . ' scheduled for ' . date('M d, Y', strtotime($startStr))
                    ];
                }
            }
            $idx = 1;
            foreach ($byField as $row) {
                $row['name'] = $idx . '. ' . $row['name'];
                $ccScheduleRows[] = $row;
                $idx++;
            }
        } catch (PDOException $e) {}

        // 3. Low Stock Alerts from tblInventory
        try {
            $stmtLow = $conn->prepare("
                SELECT itemName, quantity, reorderPoint
                FROM tblInventory
                WHERE clientId = :cid AND isDeleted = 0 AND reorderPoint IS NOT NULL AND reorderPoint > 0 AND quantity <= reorderPoint
                ORDER BY quantity ASC
                LIMIT 3
            ");
            $stmtLow->execute([':cid' => $ccClientId]);
            foreach ($stmtLow->fetchAll(PDO::FETCH_ASSOC) as $ls) {
                $ccAlerts[] = [
                    'tone'  => 'amber',
                    'icon'  => 'ph-package',
                    'pill'  => 'Low Input Stock',
                    'title' => $ls['itemName'],
                    'desc'  => 'Only ' . (float) $ls['quantity'] . ' left (reorder point: ' . (float) $ls['reorderPoint'] . ')'
                ];
            }
        } catch (PDOException $e) {}
    } catch (PDOException $e) {}
}
?>
<style>
    .tl-phase-farm {
        font-size: 11px;
        font-weight: 700;
        color: var(--theme-green);
        text-transform: uppercase;
        letter-spacing: 0.03em;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-bottom: 3px;
    }

    .tl-phase-field-row {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .tl-phase-thumb {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        overflow: hidden;
        flex-shrink: 0;
        position: relative;
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-green);
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .tl-phase-thumb.empty {
        border: 1px dashed var(--theme-gray-border);
        color: var(--theme-gray-text);
        font-size: 13px;
        opacity: 0.7;
    }

    .tl-phase-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .tl-phase-thumb svg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
    }

    .timeline-bar,
    .mg-pill {
        cursor: pointer;
    }

    .vco-section-title {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--theme-green);
        padding-bottom: 6px;
        margin-bottom: 10px;
        border-bottom: 1px solid var(--theme-gray-border);
    }

    .vco-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px 16px;
        margin-bottom: 14px;
    }

    .vco-item {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .vco-label {
        font-size: 11px;
        color: var(--theme-gray-text);
    }

    .vco-value {
        font-size: 13px;
        font-weight: 600;
        color: var(--theme-black);
    }

    .crop-dash-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .crop-dash-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--theme-black);
        margin-bottom: 2px;
    }

    .crop-dash-desc {
        font-size: 12.5px;
        color: var(--theme-gray-text);
    }

    .crop-dash-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .crop-dash-select {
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

    .crop-dash-select:focus {
        border-color: var(--theme-green);
    }

    .timeline-card {
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        border-radius: 12px;
        padding: 18px;
    }

    .timeline-title-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }

    .timeline-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--theme-black);
        margin-bottom: 0;
    }

    .timeline-nav-group {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .tl-nav-btn {
        width: 30px;
        height: 30px;
        padding: 0;
        border-radius: 50%;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-gray-bg);
        color: var(--theme-black);
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s ease;
    }

    .tl-nav-btn.tl-today-btn {
        width: auto;
        padding: 0 14px;
        border-radius: 30px;
        font-size: 12px;
    }

    .tl-nav-btn:hover {
        border-color: var(--theme-green);
        color: var(--theme-green);
    }

    .tl-range-label {
        font-size: 12px;
        font-weight: 700;
        color: var(--theme-black);
        padding: 0 8px;
        white-space: nowrap;
    }

    .timeline-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .timeline-tabs {
        display: inline-flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .timeline-tab-btn {
        padding: 6px 14px;
        border-radius: 8px;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-gray-bg);
        color: var(--theme-gray-text);
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .timeline-tab-btn:hover {
        color: var(--theme-black);
    }

    .timeline-tab-btn.active {
        background-color: var(--theme-green);
        border-color: var(--theme-green);
        color: #FFFFFF;
    }

    .timeline-legend {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        font-size: 11.5px;
        font-weight: 500;
        color: var(--theme-gray-text);
    }

    .tl-legend-item {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .tl-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }

    .timeline-scroll {
        width: 100%;
        overflow-x: auto;
        border: 1px solid var(--theme-gray-border);
        border-radius: 10px;
        scroll-behavior: smooth;
    }

    .timeline-grid {
        position: relative;
        width: max-content;
    }

    .timeline-head {
        display: flex;
        background-color: var(--theme-gray-bg);
        border-bottom: 1px solid var(--theme-gray-border);
    }

    .timeline-head-cell {
        width: 130px;
        min-width: 130px;
        padding: 10px 8px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--theme-gray-text);
        text-align: center;
        border-right: 1px solid var(--theme-gray-border);
        position: relative;
        flex-shrink: 0;
    }

    .timeline-head-cell:first-child {
        width: 200px;
        min-width: 200px;
        text-align: left;
        padding-left: 12px;
        position: sticky;
        left: 0;
        z-index: 11;
        background-color: var(--theme-gray-bg);
    }

    .timeline-head-cell:last-child {
        border-right: none;
    }

    .today-pill {
        display: inline-block;
        background-color: #DC2626;
        color: #FFFFFF;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 6px;
        white-space: nowrap;
    }

    .timeline-body {
        position: relative;
    }

    .timeline-today-line {
        position: absolute;
        top: 0;
        bottom: 0;
        width: 14px;
        margin-left: -7px;
        z-index: 3;
        cursor: pointer;
    }

    .timeline-today-line::before {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        left: 50%;
        border-left: 2px dashed rgba(220, 38, 38, 0.8);
    }

    .timeline-today-tooltip {
        position: absolute;
        top: 6px;
        left: 50%;
        transform: translateX(-50%);
        background-color: #DC2626;
        color: #FFFFFF;
        font-size: 10px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        white-space: nowrap;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.25);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.15s ease;
    }

    .timeline-today-line:hover .timeline-today-tooltip {
        opacity: 1;
    }

    .timeline-row {
        display: flex;
        border-bottom: 1px solid var(--theme-gray-border);
        min-height: 58px;
    }

    .timeline-row:last-child {
        border-bottom: none;
    }

    .timeline-field-cell {
        width: 200px;
        min-width: 200px;
        padding: 10px 12px;
        border-right: 1px solid var(--theme-gray-border);
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: sticky;
        left: 0;
        z-index: 10;
        background-color: var(--theme-white);
        flex-shrink: 0;
    }

    .timeline-field-name {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--theme-black);
        line-height: 1.3;
    }

    .timeline-field-meta {
        font-size: 11px;
        color: var(--theme-gray-text);
    }

    .timeline-track-cell {
        position: relative;
        display: flex;
        align-items: center;
    }

    .timeline-month-bg {
        width: 130px;
        min-width: 130px;
        height: 100%;
        border-right: 1px solid var(--theme-gray-border);
        flex-shrink: 0;
    }

    .timeline-month-bg:last-child {
        border-right: none;
    }

    .timeline-bar {
        position: absolute;
        height: 30px;
        border-radius: 7px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 10px;
        font-size: 11.5px;
        font-weight: 600;
        color: #FFFFFF;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        z-index: 2;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.16);
    }

    .bar-green  { background-color: #2E8B57; }
    .bar-growth { background-color: #4CAF50; }
    .bar-amber  { background-color: #C2881E; }
    .bar-purple { background-color: #8E3FA8; }
    .bar-blue   { background-color: #3B82F6; }
    .bar-cyan   { background-color: #0EA5B7; }
    .bar-danger { background: linear-gradient(90deg, #DC2626 0%, #4B5563 50%, #DC2626 100%); }

    /* Monthly Grid Pill Cells */
    .mg-cell {
        width: 150px;
        min-width: 150px;
        padding: 8px;
        border-right: 1px solid var(--theme-gray-border);
        display: flex;
        flex-direction: column;
        gap: 5px;
        flex-shrink: 0;
    }

    .mg-cell:last-child {
        border-right: none;
    }

    .mg-head-cell {
        width: 150px;
        min-width: 150px;
    }

    .mg-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        color: #FFFFFF;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 100%;
    }

    .cw-badge {
        position: absolute;
        height: 28px;
        padding: 0 10px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 700;
        color: #FFFFFF;
        white-space: nowrap;
        z-index: 2;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
    }

    .cw-badge-amber  { background-color: #C2881E; }
    .cw-badge-danger { background-color: #DC2626; }
    .cw-badge-blue   { background-color: #2563EB; }

    .bar-crimson { background-color: #991B1B; }
    .bar-slate   { background-color: #374151; }

    .cw-footer-note {
        padding: 10px 14px;
        text-align: center;
        font-size: 12px;
        font-weight: 500;
        color: var(--theme-gray-text);
        background-color: var(--theme-gray-bg);
        border-top: 1px solid var(--theme-gray-border);
    }

    .timeline-empty-pane {
        padding: 56px 16px;
        text-align: center;
        color: var(--theme-gray-text);
        opacity: 0.65;
    }

    .timeline-empty-pane i {
        font-size: 36px;
        display: block;
        margin-bottom: 8px;
    }

    .bpa-header {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
    }

    .bpa-header-icon {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background-color: var(--color-warning);
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .bpa-item {
        padding: 10px 12px;
        margin-bottom: 10px;
        border-radius: 10px;
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-gray-border);
    }

    .bpa-item:last-child {
        margin-bottom: 0;
    }

    .bpa-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        color: #FFFFFF;
        margin-bottom: 6px;
    }

    .bpa-pill.amber  { background-color: #C2881E; }
    .bpa-pill.danger { background-color: #DC2626; }
    .bpa-pill.blue   { background-color: #2563EB; }

    .bpa-text {
        font-size: 12px;
        color: var(--theme-gray-text);
        line-height: 1.45;
    }

    .bpa-text strong {
        color: var(--theme-black);
        font-weight: 600;
    }

    .quick-action-heading {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--theme-gray-text);
        margin-bottom: 8px;
        padding-left: 2px;
    }

    .quick-action-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .quick-action-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 12px;
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        color: var(--theme-black);
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .quick-action-left {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .quick-action-icon {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background-color: var(--color-primary);
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }

    .quick-action-row:hover {
        border-color: var(--color-primary);
        color: var(--color-primary);
        transform: translateY(-1px);
    }
</style>

<!-- Top Header -->
<div class="crop-dash-header">
    <div>
        <div class="crop-dash-title">Crop Calendar &amp; Agronomic Schedule</div>
        <div class="crop-dash-desc">Plan planting windows, fertilization schedules, ratoon transitions, and harvest timelines.</div>
    </div>

    <div class="crop-dash-actions">
        <select class="crop-dash-select" aria-label="Crop Year">
            <option value="2026-2027" selected>Crop Year: 2026-2027</option>
            <option value="2025-2026">Crop Year: 2025-2026</option>
            <option value="2024-2025">Crop Year: 2024-2025</option>
        </select>

        <select class="crop-dash-select" aria-label="All Farms">
            <option value="all" selected>All Farms</option>
            <option value="Riverside Farm">Riverside Farm</option>
            <option value="Talisay Estate">Talisay Estate</option>
            <option value="Bago Plantation">Bago Plantation</option>
        </select>

        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#scheduleOperationModal">
            <i class="ph ph-plus"></i>
            <span>Schedule Operation</span>
        </button>
    </div>
</div>

<!-- 4 KPI Cards -->
<div class="kpi-grid">
    <!-- Active Field Blocks -->
    <div class="kpi-card bg-success-card">
        <div class="kpi-content">
            <span class="kpi-title">Active Field Blocks</span>
            <span class="kpi-value"><?php echo number_format($ccActiveHa, 1); ?> ha</span>
            <span class="kpi-sub"><?php echo $ccActiveBlocks; ?> <?php echo $ccActiveBlocks === 1 ? 'Block' : 'Blocks'; ?> Tracked</span>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-squares-four"></i>
        </div>
    </div>

    <!-- Critical Window Alerts -->
    <div class="kpi-card bg-warning-card">
        <div class="kpi-content">
            <span class="kpi-title">Critical Window Alerts</span>
            <span class="kpi-value"><?php echo $ccCriticalOps; ?> <?php echo $ccCriticalOps === 1 ? 'Alert' : 'Alerts'; ?></span>
            <span class="kpi-sub">High-Priority Operations</span>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-warning-circle"></i>
        </div>
    </div>

    <!-- Peak Milling / Harvest Window -->
    <div class="kpi-card bg-primary-card">
        <div class="kpi-content">
            <span class="kpi-title">Peak Milling / Harvest Window</span>
            <span class="kpi-value"><?php echo $ccHarvestBlks; ?> <?php echo $ccHarvestBlks === 1 ? 'Block' : 'Blocks'; ?></span>
            <span class="kpi-sub">Harvest Due Within 90 Days</span>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-calendar-check"></i>
        </div>
    </div>

    <!-- Ratoon Transition Due -->
    <div class="kpi-card bg-purple-card">
        <div class="kpi-content">
            <span class="kpi-title">Ratoon Transition Due</span>
            <span class="kpi-value"><?php echo $ccRatoonBlks; ?> <?php echo $ccRatoonBlks === 1 ? 'Block' : 'Blocks'; ?></span>
            <span class="kpi-sub">Active Ratoon Parcels</span>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-arrows-clockwise"></i>
        </div>
    </div>
</div>

<!-- Lower 2-Column Layout -->
<div class="row g-3">
    <!-- Left: Field Cycle Timeline -->
    <div class="col-lg-9">
        <div class="timeline-card">
            <div class="timeline-title-row">
                <div class="timeline-title">Field Cycle Timeline</div>
                <div class="timeline-nav-group">
                    <button type="button" class="tl-nav-btn" id="tlPrevMonth" title="Previous Month"><i class="ph ph-caret-left"></i></button>
                    <span class="tl-range-label" id="tlRangeLabel">DEC 2026</span>
                    <button type="button" class="tl-nav-btn" id="tlNextMonth" title="Next Month"><i class="ph ph-caret-right"></i></button>
                    <button type="button" class="tl-nav-btn tl-today-btn" id="tlTodayBtn" title="Jump to Today">Today</button>
                </div>
            </div>

            <div class="timeline-toolbar">
                <div class="timeline-tabs">
                    <button type="button" class="timeline-tab-btn active" data-tl-tab="timeline">Schedule Timeline</button>
                    <button type="button" class="timeline-tab-btn" data-tl-tab="monthly">Monthly Grid</button>
                    <button type="button" class="timeline-tab-btn" data-tl-tab="critical">Critical Windows</button>
                </div>

                <div class="timeline-legend">
                    <span class="tl-legend-item"><span class="tl-dot" style="background: #6B7280;"></span>Land Prep</span>
                    <span class="tl-legend-item"><span class="tl-dot" style="background: #EAB308;"></span>Planting</span>
                    <span class="tl-legend-item"><span class="tl-dot" style="background: #C2881E;"></span>Fertilizer</span>
                    <span class="tl-legend-item"><span class="tl-dot" style="background: #3B82F6;"></span>Weed/Pest</span>
                    <span class="tl-legend-item"><span class="tl-dot" style="background: #4CAF50;"></span>Growth</span>
                    <span class="tl-legend-item"><span class="tl-dot" style="background: #2E8B57;"></span>Harvest</span>
                    <span class="tl-legend-item"><span class="tl-dot" style="background: #8E3FA8;"></span>Ratoon</span>
                </div>
            </div>

            <!-- Tab 1: Schedule Timeline (Dynamic Infinite Calendar) -->
            <div data-tl-pane="timeline">
                <div class="timeline-scroll" id="tlScrollContainer">
                    <div class="timeline-grid">
                        <div class="timeline-head" id="tlHeadRow"></div>
                        <div class="timeline-body" id="tlBodyRows"></div>
                    </div>
                </div>
            </div>

            <!-- Tab 2: Monthly Grid (Stacked Pills per Month) -->
            <div class="d-none" data-tl-pane="monthly">
                <div class="timeline-scroll" id="mgScrollContainer">
                    <div class="timeline-grid">
                        <div class="timeline-head" id="mgHeadRow"></div>
                        <div class="timeline-body" id="mgBodyRows"></div>
                    </div>
                </div>
            </div>

            <!-- Tab 3: Critical Windows Only -->
            <div class="d-none" data-tl-pane="critical">
                <div class="timeline-scroll" id="cwScrollContainer">
                    <div class="timeline-grid">
                        <div class="timeline-head" id="cwHeadRow"></div>
                        <div class="timeline-body" id="cwBodyRows"></div>
                    </div>
                </div>
                <div class="cw-footer-note">
                    Showing 4 Critical Windows (63.5 ha Affected) &bull; Non-critical routine phases hidden
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Business Protection Alerts + Quick Actions & Sync -->
    <div class="col-lg-3 d-flex flex-column gap-3">
        <!-- Business Protection Alerts -->
        <div class="timeline-card">
            <div class="bpa-header">
                <span class="bpa-header-icon"><i class="ph-fill ph-warning"></i></span>
                <div class="timeline-title mb-0">Business Protection Alerts</div>
            </div>

            <?php if (empty($ccAlerts)): ?>
                <div class="d-flex flex-column align-items-center justify-content-center text-center py-4" style="color: var(--theme-gray-text); gap: 6px;">
                    <i class="ph ph-shield-check" style="font-size: 32px; color: var(--theme-green); opacity: 0.75;"></i>
                    <span style="font-size: 12.5px;">No active alerts. All clear!</span>
                </div>
            <?php else: ?>
                <?php foreach ($ccAlerts as $al): ?>
                    <div class="bpa-item <?php echo htmlspecialchars($al['tone']); ?>">
                        <span class="bpa-pill <?php echo htmlspecialchars($al['tone']); ?>"><i class="ph <?php echo htmlspecialchars($al['icon']); ?>"></i><span><?php echo htmlspecialchars($al['pill']); ?></span></span>
                        <div class="bpa-text">
                            <strong><?php echo htmlspecialchars($al['title']); ?></strong> &bull; <?php echo htmlspecialchars($al['desc']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Quick Actions & Sync (No Outer Card) -->
        <div>
            <div class="quick-action-heading">Quick Actions &amp; Sync</div>

            <div class="quick-action-list">
                <button type="button" class="quick-action-row">
                    <span class="quick-action-left">
                        <span class="quick-action-icon"><i class="ph ph-list-checks"></i></span>
                        <span>Auto-Generate Activity Tasks</span>
                    </span>
                    <i class="ph ph-arrow-right"></i>
                </button>
                <button type="button" class="quick-action-row">
                    <span class="quick-action-left">
                        <span class="quick-action-icon"><i class="ph ph-package"></i></span>
                        <span>Check Input Stock Availability</span>
                    </span>
                    <i class="ph ph-arrow-right"></i>
                </button>
                <button type="button" class="quick-action-row">
                    <span class="quick-action-left">
                        <span class="quick-action-icon"><i class="ph ph-cloud-rain"></i></span>
                        <span>Sync Weather &amp; Rainfall Forecast</span>
                    </span>
                    <i class="ph ph-arrow-right"></i>
                </button>
                <button type="button" class="quick-action-row">
                    <span class="quick-action-left">
                        <span class="quick-action-icon"><i class="ph ph-export"></i></span>
                        <span>Export Agronomic Master Plan</span>
                    </span>
                    <i class="ph ph-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const tabBtns = document.querySelectorAll('[data-tl-tab]');
        const panes   = document.querySelectorAll('[data-tl-pane]');

        tabBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const target = btn.getAttribute('data-tl-tab');
                tabBtns.forEach(function (b) { b.classList.toggle('active', b === btn); });
                panes.forEach(function (p) { p.classList.toggle('d-none', p.getAttribute('data-tl-pane') !== target); });
            });
        });

        // ===== HORIZONTALLY SCROLLABLE CALENDAR TIMELINE =====
        const MONTHS_SHORT = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'];
        const COL_WIDTH = 130;
        const PAST_MONTHS = 12;
        const FUTURE_MONTHS = 24;
        const TOTAL_MONTHS = PAST_MONTHS + FUTURE_MONTHS;

        const now = new Date();
        const originDate = new Date(now.getFullYear(), now.getMonth() - PAST_MONTHS, 1);
        const endDate    = new Date(now.getFullYear(), now.getMonth() + FUTURE_MONTHS, 1);
        const totalMs    = endDate.getTime() - originDate.getTime();
        const trackTotalPx = TOTAL_MONTHS * COL_WIDTH;

        const sampleSchedule = <?php echo json_encode($ccScheduleRows, JSON_UNESCAPED_UNICODE); ?>;

        const scrollEl    = document.getElementById('tlScrollContainer');
        const headRowEl   = document.getElementById('tlHeadRow');
        const bodyRowsEl  = document.getElementById('tlBodyRows');
        const mgScrollEl  = document.getElementById('mgScrollContainer');
        const mgHeadRowEl = document.getElementById('mgHeadRow');
        const mgBodyEl    = document.getElementById('mgBodyRows');
        const cwScrollEl  = document.getElementById('cwScrollContainer');
        const cwHeadRowEl = document.getElementById('cwHeadRow');
        const cwBodyEl    = document.getElementById('cwBodyRows');
        const rangeLabel  = document.getElementById('tlRangeLabel');
        const MG_COL_WIDTH = 150;
        let activeTab = 'timeline';

        function getActiveScroll() {
            if (activeTab === 'monthly') return { el: mgScrollEl, w: MG_COL_WIDTH };
            if (activeTab === 'critical') return { el: cwScrollEl, w: COL_WIDTH };
            return { el: scrollEl, w: COL_WIDTH };
        }

        function updateVisibleRangeLabel() {
            const ctx = getActiveScroll();
            const firstIdx = Math.max(0, Math.min(TOTAL_MONTHS - 1, Math.round(ctx.el.scrollLeft / ctx.w)));
            const visibleCols = Math.max(1, Math.floor((ctx.el.clientWidth - 200) / ctx.w));
            const lastIdx = Math.min(TOTAL_MONTHS - 1, firstIdx + visibleCols - 1);

            const d1 = new Date(originDate.getFullYear(), originDate.getMonth() + firstIdx, 1);
            const d2 = new Date(originDate.getFullYear(), originDate.getMonth() + lastIdx, 1);

            rangeLabel.textContent =
                MONTHS_SHORT[d1.getMonth()] + ' ' + d1.getFullYear() +
                ' – ' +
                MONTHS_SHORT[d2.getMonth()] + ' ' + d2.getFullYear();
        }

        function ccTileUrl(lat, lng, z) {
            const latRad = lat * Math.PI / 180;
            const n = Math.pow(2, z);
            const x = Math.floor((lng + 180) / 360 * n);
            const y = Math.floor((1 - Math.log(Math.tan(latRad) + 1 / Math.cos(latRad)) / Math.PI) / 2 * n);
            return 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/' + z + '/' + y + '/' + x;
        }

        function ccPolySvg(verts, size) {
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
            return '<svg viewBox="0 0 ' + size + ' ' + size + '"><polygon points="' + pts + '" fill="rgba(60,134,90,0.48)" stroke="#22D3EE" stroke-width="1.4" stroke-linejoin="round"/></svg>';
        }

        function renderPhaseCellHtml(row) {
            let verts = [];
            try {
                const p = row.mapVertex ? JSON.parse(row.mapVertex) : [];
                if (Array.isArray(p) && p.length >= 3) verts = p;
            } catch (e) {}

            let thumbHtml = '<span class="tl-phase-thumb empty"><i class="ph ph-polygon"></i></span>';
            if (verts.length >= 3) {
                const cLat = verts.reduce(function (s, p) { return s + p[0]; }, 0) / verts.length;
                const cLng = verts.reduce(function (s, p) { return s + p[1]; }, 0) / verts.length;
                thumbHtml = '<span class="tl-phase-thumb"><img src="' + ccTileUrl(cLat, cLng, 15) + '" alt="" loading="lazy">' + ccPolySvg(verts, 28) + '</span>';
            }

            return (
                '<div class="timeline-field-cell">' +
                    '<div class="tl-phase-farm">' + (row.farmName || 'Farm') + '</div>' +
                    '<div class="tl-phase-field-row">' +
                        thumbHtml +
                        '<div style="min-width:0;">' +
                            '<div class="timeline-field-name text-truncate">' + (row.fieldNum || row.name) + '</div>' +
                            '<div class="timeline-field-meta text-truncate">' + (row.meta || '') + '</div>' +
                        '</div>' +
                    '</div>' +
                '</div>'
            );
        }

        function formatVcoDate(str) {
            if (!str) return '—';
            const d = new Date(str + 'T00:00:00');
            if (isNaN(d.getTime())) return str;
            const months = ['Jan.', 'Feb.', 'Mar.', 'Apr.', 'May', 'Jun.', 'Jul.', 'Aug.', 'Sep.', 'Oct.', 'Nov.', 'Dec.'];
            return months[d.getMonth()] + ' ' + d.getDate() + ', ' + d.getFullYear();
        }

        function openViewCropOpModal(bar) {
            if (!bar) return;
            const setTxt = function (id, val) {
                const el = document.getElementById(id);
                if (el) el.textContent = (val !== null && val !== undefined && String(val).trim() !== '') ? val : '—';
            };
            const startStr = bar.targetStartDate || bar.start || '';
            const dur = Math.max(1, parseInt(bar.durationDays || '1', 10));
            setTxt('vcoOpType', bar.operationType || bar.label);
            setTxt('vcoOpName', bar.operationName || bar.label);
            setTxt('vcoStartDate', formatVcoDate(startStr));
            setTxt('vcoDuration', dur + (dur === 1 ? ' Day' : ' Days'));
            setTxt('vcoAssignedTo', bar.assignedTo);
            setTxt('vcoPriority', bar.priority);
            setTxt('vcoStatus', bar.status);
            setTxt('vcoFarmName', bar.farmName);
            setTxt('vcoFieldNum', bar.fieldNum);
            setTxt('vcoFieldArea', bar.fieldArea);
            setTxt('vcoVariety', bar.fieldVariety);
            setTxt('vcoLabor', bar.requiredLabor ? (bar.requiredLabor + ' Staff') : '—');
            setTxt('vcoCost', '₱ ' + Number(bar.estimatedCost || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
            const mEl = document.getElementById('viewCropOpModal');
            if (mEl && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(mEl).show();
            }
        }

        function renderMonthlyGrid() {
            if (!sampleSchedule.length) {
                mgScrollEl.innerHTML = '<div class="d-flex flex-column align-items-center justify-content-center text-center py-5" style="color: var(--theme-gray-text); gap: 8px;"><i class="ph ph-calendar-blank" style="font-size: 38px; opacity: 0.45;"></i><span style="font-size: 13px; font-weight: 600;">No scheduled operations yet.</span><span style="font-size: 12px; opacity: 0.8;">Click Schedule Operation to add one to the timeline.</span></div>';
                return;
            }
            let headHtml = '<div class="timeline-head-cell">Field</div>';
            for (let i = 0; i < TOTAL_MONTHS; i++) {
                const d = new Date(originDate.getFullYear(), originDate.getMonth() + i, 1);
                const mLabel = MONTHS_SHORT[d.getMonth()] + ' ' + String(d.getFullYear()).slice(-2);
                headHtml += '<div class="timeline-head-cell mg-head-cell">' + mLabel + '</div>';
            }
            mgHeadRowEl.innerHTML = headHtml;

            const daysInCurrentMonth = new Date(now.getFullYear(), now.getMonth() + 1, 0).getDate();
            const dayFraction = (now.getDate() - 1) / daysInCurrentMonth;
            const todayPx = 200 + (PAST_MONTHS + dayFraction) * MG_COL_WIDTH;
            const todayBadgeText = 'TODAY (' + MONTHS_SHORT[now.getMonth()] + ' ' + now.getDate() + ')';
            const todayLineHtml =
                '<div class="timeline-today-line" style="left: ' + todayPx.toFixed(1) + 'px;">' +
                    '<span class="timeline-today-tooltip">' + todayBadgeText + '</span>' +
                '</div>';

            let rowsHtml = todayLineHtml;
            sampleSchedule.forEach(function (row, rIdx) {
                let cellsHtml = '';
                for (let i = 0; i < TOTAL_MONTHS; i++) {
                    const mStart = new Date(originDate.getFullYear(), originDate.getMonth() + i, 1).getTime();
                    const mEnd   = new Date(originDate.getFullYear(), originDate.getMonth() + i + 1, 0, 23, 59, 59).getTime();

                    let pillsHtml = '';
                    row.bars.forEach(function (bar, bIdx) {
                        const bStart = new Date(bar.start + 'T00:00:00').getTime();
                        const bEnd   = new Date(bar.end + 'T23:59:59').getTime();
                        if (bEnd >= mStart && bStart <= mEnd) {
                            pillsHtml += '<span class="mg-pill ' + bar.cls + '" data-ridx="' + rIdx + '" data-bidx="' + bIdx + '" title="' + bar.label + '">' + bar.label + '</span>';
                        }
                    });

                    cellsHtml += '<div class="mg-cell">' + pillsHtml + '</div>';
                }

                rowsHtml +=
                    '<div class="timeline-row">' +
                        renderPhaseCellHtml(row) +
                        '<div class="timeline-track-cell">' +
                            cellsHtml +
                        '</div>' +
                    '</div>';
            });

            mgBodyEl.innerHTML = rowsHtml;
        }

        function renderTimeline() {
            if (!sampleSchedule.length) {
                scrollEl.innerHTML = '<div class="d-flex flex-column align-items-center justify-content-center text-center py-5" style="color: var(--theme-gray-text); gap: 8px;"><i class="ph ph-calendar-blank" style="font-size: 38px; opacity: 0.45;"></i><span style="font-size: 13px; font-weight: 600;">No scheduled operations yet.</span><span style="font-size: 12px; opacity: 0.8;">Click Schedule Operation to add one to the timeline.</span></div>';
                return;
            }
            let headHtml = '<div class="timeline-head-cell">Phase</div>';
            for (let i = 0; i < TOTAL_MONTHS; i++) {
                const d = new Date(originDate.getFullYear(), originDate.getMonth() + i, 1);
                const mLabel = MONTHS_SHORT[d.getMonth()] + ' ' + String(d.getFullYear()).slice(-2);
                headHtml += '<div class="timeline-head-cell">' + mLabel + '</div>';
            }
            headRowEl.innerHTML = headHtml;

            const daysInCurrentMonth = new Date(now.getFullYear(), now.getMonth() + 1, 0).getDate();
            const dayFraction = (now.getDate() - 1) / daysInCurrentMonth;
            const todayPx = 200 + (PAST_MONTHS + dayFraction) * COL_WIDTH;
            const todayBadgeText = 'TODAY (' + MONTHS_SHORT[now.getMonth()] + ' ' + now.getDate() + ')';
            const todayLineHtml =
                '<div class="timeline-today-line" style="left: ' + todayPx.toFixed(1) + 'px;">' +
                    '<span class="timeline-today-tooltip">' + todayBadgeText + '</span>' +
                '</div>';

            const monthBgCells = '<div class="timeline-month-bg"></div>'.repeat(TOTAL_MONTHS);

            let rowsHtml = todayLineHtml;
            sampleSchedule.forEach(function (row, rIdx) {
                let barsHtml = '';
                row.bars.forEach(function (bar, bIdx) {
                    const bStart = new Date(bar.start + 'T00:00:00').getTime();
                    const bEnd   = new Date(bar.end + 'T23:59:59').getTime();

                    if (bEnd < originDate.getTime() || bStart > endDate.getTime()) return;

                    const clampedStart = Math.max(bStart, originDate.getTime());
                    const clampedEnd   = Math.min(bEnd, endDate.getTime());
                    const leftPx  = ((clampedStart - originDate.getTime()) / totalMs) * trackTotalPx;
                    const widthPx = Math.max(40, ((clampedEnd - clampedStart) / totalMs) * trackTotalPx);

                    barsHtml += '<div class="timeline-bar ' + bar.cls + '" data-ridx="' + rIdx + '" data-bidx="' + bIdx + '" style="left: ' + leftPx.toFixed(1) + 'px; width: ' + widthPx.toFixed(1) + 'px;" title="' + bar.label + ' (' + bar.start + ' to ' + bar.end + ')">' + bar.label + '</div>';
                });

                rowsHtml +=
                    '<div class="timeline-row">' +
                        renderPhaseCellHtml(row) +
                        '<div class="timeline-track-cell">' +
                            monthBgCells +
                            barsHtml +
                        '</div>' +
                    '</div>';
            });

            bodyRowsEl.innerHTML = rowsHtml;

            // Click any timeline bar or monthly pill to open read-only View Operation Modal
            [bodyRowsEl, mgBodyEl].forEach(function (container) {
                if (!container || container.dataset.vcoBound) return;
                container.dataset.vcoBound = '1';
                container.addEventListener('click', function (e) {
                    const el = e.target.closest('.timeline-bar, .mg-pill');
                    if (!el) return;
                    const rIdx = parseInt(el.getAttribute('data-ridx'), 10);
                    const bIdx = parseInt(el.getAttribute('data-bidx'), 10);
                    if (!isNaN(rIdx) && !isNaN(bIdx) && sampleSchedule[rIdx] && sampleSchedule[rIdx].bars[bIdx]) {
                        openViewCropOpModal(sampleSchedule[rIdx].bars[bIdx]);
                    }
                });
            });

            // Scroll to current month as default starting line
            scrollEl.scrollLeft = PAST_MONTHS * COL_WIDTH;
            updateVisibleRangeLabel();
        }

        function renderCriticalWindows() {
            const cwFooter = document.querySelector('[data-tl-pane="critical"] .cw-footer-note');
            const critRows = [];
            let critCount = 0;
            sampleSchedule.forEach(function (row, rIdx) {
                const cBars = [];
                row.bars.forEach(function (bar, bIdx) {
                    if (bar.critical) {
                        cBars.push({ bar: bar, rIdx: rIdx, bIdx: bIdx });
                        critCount++;
                    }
                });
                if (cBars.length) critRows.push({ row: row, bars: cBars });
            });

            if (!critRows.length) {
                cwScrollEl.innerHTML = '<div class="d-flex flex-column align-items-center justify-content-center text-center py-5" style="color: var(--theme-gray-text); gap: 8px;"><i class="ph ph-shield-check" style="font-size: 38px; color: var(--theme-green); opacity: 0.7;"></i><span style="font-size: 13px; font-weight: 600;">No critical windows scheduled.</span><span style="font-size: 12px; opacity: 0.8;">High or Critical priority operations will appear here.</span></div>';
                if (cwFooter) cwFooter.textContent = 'Showing 0 Critical Windows • Non-critical routine phases hidden';
                return;
            }

            let headHtml = '<div class="timeline-head-cell">Phase</div>';
            for (let i = 0; i < TOTAL_MONTHS; i++) {
                const d = new Date(originDate.getFullYear(), originDate.getMonth() + i, 1);
                const mLabel = MONTHS_SHORT[d.getMonth()] + ' ' + String(d.getFullYear()).slice(-2);
                headHtml += '<div class="timeline-head-cell">' + mLabel + '</div>';
            }
            cwHeadRowEl.innerHTML = headHtml;

            const daysInCurrentMonth = new Date(now.getFullYear(), now.getMonth() + 1, 0).getDate();
            const dayFraction = (now.getDate() - 1) / daysInCurrentMonth;
            const todayPx = 200 + (PAST_MONTHS + dayFraction) * COL_WIDTH;
            const todayBadgeText = 'TODAY (' + MONTHS_SHORT[now.getMonth()] + ' ' + now.getDate() + ')';
            const todayLineHtml =
                '<div class="timeline-today-line" style="left: ' + todayPx.toFixed(1) + 'px;">' +
                    '<span class="timeline-today-tooltip">' + todayBadgeText + '</span>' +
                '</div>';

            const monthBgCells = '<div class="timeline-month-bg"></div>'.repeat(TOTAL_MONTHS);

            let rowsHtml = todayLineHtml;
            critRows.forEach(function (entry) {
                let barsHtml = '';
                entry.bars.forEach(function (item) {
                    const bar = item.bar;
                    const bStart = new Date(bar.start + 'T00:00:00').getTime();
                    const bEnd   = new Date(bar.end + 'T23:59:59').getTime();
                    if (bEnd < originDate.getTime() || bStart > endDate.getTime()) return;
                    const clampedStart = Math.max(bStart, originDate.getTime());
                    const clampedEnd   = Math.min(bEnd, endDate.getTime());
                    const leftPx  = ((clampedStart - originDate.getTime()) / totalMs) * trackTotalPx;
                    const widthPx = Math.max(40, ((clampedEnd - clampedStart) / totalMs) * trackTotalPx);

                    barsHtml += '<div class="timeline-bar ' + bar.cls + '" data-ridx="' + item.rIdx + '" data-bidx="' + item.bIdx + '" style="left: ' + leftPx.toFixed(1) + 'px; width: ' + widthPx.toFixed(1) + 'px;" title="' + bar.label + ' (' + bar.start + ' to ' + bar.end + ')">' + bar.label + '</div>';
                });

                rowsHtml +=
                    '<div class="timeline-row">' +
                        renderPhaseCellHtml(entry.row) +
                        '<div class="timeline-track-cell">' +
                            monthBgCells +
                            barsHtml +
                        '</div>' +
                    '</div>';
            });

            cwBodyEl.innerHTML = rowsHtml;
            if (!cwBodyEl.dataset.vcoBound) {
                cwBodyEl.dataset.vcoBound = '1';
                cwBodyEl.addEventListener('click', function (e) {
                    const el = e.target.closest('.timeline-bar');
                    if (!el) return;
                    const rIdx = parseInt(el.getAttribute('data-ridx'), 10);
                    const bIdx = parseInt(el.getAttribute('data-bidx'), 10);
                    if (!isNaN(rIdx) && !isNaN(bIdx) && sampleSchedule[rIdx] && sampleSchedule[rIdx].bars[bIdx]) {
                        openViewCropOpModal(sampleSchedule[rIdx].bars[bIdx]);
                    }
                });
            }
            if (cwFooter) {
                cwFooter.textContent = 'Showing ' + critCount + (critCount === 1 ? ' Critical Window' : ' Critical Windows') + ' • Non-critical routine phases hidden';
            }
        }

        scrollEl.addEventListener('scroll', updateVisibleRangeLabel);
        mgScrollEl.addEventListener('scroll', updateVisibleRangeLabel);
        cwScrollEl.addEventListener('scroll', updateVisibleRangeLabel);

        document.getElementById('tlPrevMonth').addEventListener('click', function () {
            const ctx = getActiveScroll();
            ctx.el.scrollLeft = Math.max(0, ctx.el.scrollLeft - ctx.w * 2);
        });
        document.getElementById('tlNextMonth').addEventListener('click', function () {
            const ctx = getActiveScroll();
            ctx.el.scrollLeft = ctx.el.scrollLeft + ctx.w * 2;
        });
        document.getElementById('tlTodayBtn').addEventListener('click', function () {
            const ctx = getActiveScroll();
            ctx.el.scrollLeft = PAST_MONTHS * ctx.w;
        });

        tabBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                activeTab = btn.getAttribute('data-tl-tab');
                if (activeTab === 'monthly' && mgScrollEl.scrollLeft === 0) {
                    mgScrollEl.scrollLeft = PAST_MONTHS * MG_COL_WIDTH;
                }
                if (activeTab === 'critical' && cwScrollEl.scrollLeft === 0) {
                    cwScrollEl.scrollLeft = (PAST_MONTHS - 1) * COL_WIDTH;
                }
                updateVisibleRangeLabel();
            });
        });

        renderTimeline();
        renderMonthlyGrid();
        renderCriticalWindows();
    })();
</script>

<!-- Read-Only View Scheduled Operation Modal -->
<div class="modal fade" id="viewCropOpModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="background-color: var(--theme-white); color: var(--theme-black); border: 1px solid var(--theme-gray-border); border-radius: 12px;">
            <div class="modal-header py-2 px-3" style="border-color: var(--theme-gray-border);">
                <h6 class="modal-title fw-bold d-flex align-items-center gap-2">
                    <i class="ph-fill ph-calendar-check" style="color: var(--theme-green); font-size: 18px;"></i>
                    <span>Scheduled Operation Details</span>
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div class="vco-section-title">Operation Details</div>
                <div class="vco-grid">
                    <div class="vco-item"><span class="vco-label">Operation Type</span><span class="vco-value" id="vcoOpType">—</span></div>
                    <div class="vco-item"><span class="vco-label">Operation Name</span><span class="vco-value" id="vcoOpName">—</span></div>
                    <div class="vco-item"><span class="vco-label">Target Start Date</span><span class="vco-value" id="vcoStartDate">—</span></div>
                    <div class="vco-item"><span class="vco-label">Duration</span><span class="vco-value" id="vcoDuration">—</span></div>
                    <div class="vco-item"><span class="vco-label">Assigned To</span><span class="vco-value" id="vcoAssignedTo">—</span></div>
                    <div class="vco-item"><span class="vco-label">Priority / Status</span><span class="vco-value"><span id="vcoPriority">—</span> &bull; <span id="vcoStatus">—</span></span></div>
                </div>

                <div class="vco-section-title">Field Parcel</div>
                <div class="vco-grid">
                    <div class="vco-item"><span class="vco-label">Farm</span><span class="vco-value" id="vcoFarmName">—</span></div>
                    <div class="vco-item"><span class="vco-label">Field</span><span class="vco-value" id="vcoFieldNum">—</span></div>
                    <div class="vco-item"><span class="vco-label">Area</span><span class="vco-value" id="vcoFieldArea">—</span></div>
                    <div class="vco-item"><span class="vco-label">Variety</span><span class="vco-value" id="vcoVariety">—</span></div>
                </div>

                <div class="vco-section-title">Resource &amp; Cost Estimates</div>
                <div class="vco-grid mb-0">
                    <div class="vco-item"><span class="vco-label">Required Labor</span><span class="vco-value" id="vcoLabor">—</span></div>
                    <div class="vco-item"><span class="vco-label">Estimated Cost</span><span class="vco-value" style="color: var(--theme-green);" id="vcoCost">—</span></div>
                </div>
            </div>
            <div class="modal-footer py-2 px-3" style="border-color: var(--theme-gray-border);">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/modal/schedule-operation.php'; ?>
