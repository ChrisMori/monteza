<?php
$faMapFields = [];
$faFarmList  = [];
$faCropYears = [];
if (isset($conn) && isset($_SESSION['user_id'])) {
    try {
        $stmtU = $conn->prepare("SELECT clientId FROM tblUser WHERE userId = :uid LIMIT 1");
        $stmtU->execute([':uid' => (int) $_SESSION['user_id']]);
        $uRow = $stmtU->fetch(PDO::FETCH_ASSOC);
        $faClientId = isset($uRow['clientId']) && $uRow['clientId'] !== null ? (int) $uRow['clientId'] : 0;

        $stmtF = $conn->prepare("
            SELECT f.fieldId, f.farmName, f.fieldNum, f.fieldArea, f.cropStage, f.mapVertex, d.farmLat, d.farmLong
            FROM tblField f
            LEFT JOIN tblFieldDetails d ON d.fieldId = f.fieldId
            WHERE f.clientId = :cid AND f.isDeleted = 0
            ORDER BY f.fieldId DESC
        ");
        $stmtF->execute([':cid' => $faClientId]);
        $faMapFields = $stmtF->fetchAll(PDO::FETCH_ASSOC);

        foreach ($faMapFields as $mf) {
            if (!empty($mf['cropStage'])) {
                $cs = json_decode($mf['cropStage'], true);
                if (is_array($cs) && !empty($cs['cropYear'])) {
                    $cy = trim((string) $cs['cropYear']);
                    if ($cy !== '' && !in_array($cy, $faCropYears, true)) {
                        $faCropYears[] = $cy;
                    }
                }
            }
        }
        rsort($faCropYears);

        try {
            $stmtFarms = $conn->prepare("
                SELECT farmId, farmName, farmMap
                FROM tblFarm
                WHERE clientId = :cid AND isDeleted = 0
                ORDER BY farmName ASC
            ");
            $stmtFarms->execute([':cid' => $faClientId]);
            $faFarmList = $stmtFarms->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $faFarmList = [];
        }
    } catch (PDOException $e) {
        $faMapFields = [];
    }
}
?>
<style>
    .fa-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .fa-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--theme-black);
        margin-bottom: 2px;
    }

    .fa-desc {
        font-size: 12.5px;
        color: var(--theme-gray-text);
    }

    .fa-toolbar-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-wrap: nowrap;
        margin-top: 16px;
        overflow-x: auto;
    }

    .fa-tabs-bar {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        flex-wrap: nowrap;
        flex-shrink: 0;
        padding: 3px;
        border-radius: 30px;
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
    }

    .fa-tab-btn {
        border: none;
        background: transparent;
        color: var(--theme-gray-text);
        padding: 6px 10px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .fa-filter-group {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-wrap: nowrap;
        flex-shrink: 0;
    }

    .fa-filter-select {
        height: 36px;
        min-width: 125px;
        width: auto;
        padding: 0 28px 0 10px;
        border-radius: 10px;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-white);
        color: var(--theme-black);
        font-size: 12px;
        font-weight: 500;
    }

    .fa-filter-select:focus {
        border-color: var(--theme-green);
        box-shadow: 0 0 0 0.15rem rgba(60, 134, 90, 0.2);
    }

    .fa-tab-btn:hover {
        color: var(--theme-black);
        background-color: var(--theme-gray-bg);
    }

    .fa-tab-btn.active {
        background-color: var(--theme-green);
        color: #FFFFFF;
        border-radius: 30px;
    }

    .fa-table-wrap {
        margin-top: 14px;
        border: 1px solid var(--theme-gray-border);
        border-radius: 12px;
        background-color: var(--theme-white);
        overflow: visible;
    }

    .fa-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12.5px;
    }

    .fa-table thead th {
        padding: 11px 14px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--theme-gray-text);
        background-color: var(--theme-gray-bg);
        border-bottom: 1px solid var(--theme-gray-border);
        white-space: nowrap;
    }

    .fa-table thead th:first-child {
        border-top-left-radius: 11px;
    }

    .fa-table thead th:last-child {
        border-top-right-radius: 11px;
    }

    .fa-table tbody td {
        padding: 11px 14px;
        color: var(--theme-black);
        border-bottom: 1px solid var(--theme-gray-border);
        vertical-align: middle;
    }

    .fa-table tbody tr:last-child td {
        border-bottom: none;
    }

    .fa-table tbody tr:hover td {
        background-color: var(--theme-gray-bg);
    }

    .fa-ff-farm {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--theme-black);
        line-height: 1.25;
    }

    .fa-ff-field-row {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 3px;
        font-size: 11.5px;
        color: var(--theme-gray-text);
    }

    .fa-ff-thumb {
        width: 24px;
        height: 24px;
        border-radius: 5px;
        overflow: hidden;
        flex-shrink: 0;
        position: relative;
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-green);
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .fa-ff-thumb.empty {
        border: 1px dashed var(--theme-gray-border);
        color: var(--theme-gray-text);
        font-size: 12px;
    }

    .fa-ff-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .fa-ff-thumb svg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
    }

    .fa-status-text {
        font-weight: 600;
        font-size: 12px;
        white-space: nowrap;
    }

    .fa-status-text.completed { color: #22C55E; }
    .fa-status-text.in-progress { color: #F59E0B; }
    .fa-status-text.pending { color: #A855F7; }

    .fa-dots-btn {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-gray-bg);
        color: var(--theme-black);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .fa-dots-btn:hover {
        border-color: var(--theme-green);
        background-color: var(--theme-green-light);
        color: var(--theme-green);
    }

    .fa-action-menu {
        min-width: 130px;
        border-radius: 10px;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-white);
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.22);
        padding: 4px;
    }

    .fa-action-menu .dropdown-item {
        border-radius: 7px;
        font-size: 12.5px;
        font-weight: 500;
        color: var(--theme-black);
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 7px 10px;
    }

    .fa-action-menu .dropdown-item:hover {
        background-color: var(--theme-gray-bg);
    }

    .fa-action-menu .dropdown-item.text-danger {
        color: #EF4444 !important;
    }

    .fa-preview-map-wrap {
        margin-top: 14px;
        position: relative;
        width: 100%;
        height: 460px;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-gray-bg);
    }

    #faPreviewMap {
        width: 100%;
        height: 100%;
    }

    .fa-pm-cluster {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background-color: var(--theme-green);
        color: #FFFFFF;
        border: 2.5px solid #FFFFFF;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
    }

    .fa-pm-poly-label {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        color: #FFFFFF;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
        text-shadow: 0 1px 4px rgba(0, 0, 0, 0.9);
        white-space: nowrap;
        transform: translate(-50%, -50%);
        pointer-events: none;
    }

    .fa-pm-poly-sub {
        font-size: 10.5px;
        font-weight: 500;
        opacity: 0.92;
    }

    .fa-pm-act-pin {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        color: #FFFFFF;
        border: 2px solid #FFFFFF;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
    }

    .fa-report-wrap {
        margin-top: 14px;
        border: 1px solid var(--theme-gray-border);
        border-radius: 12px;
        background-color: var(--theme-white);
        padding: 16px;
    }

    .fa-report-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .fa-report-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--theme-black);
    }

    .fa-report-kpis {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 16px;
    }

    .fa-report-kpi {
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-gray-border);
        border-radius: 10px;
        padding: 12px 14px;
    }

    .fa-report-kpi-lbl {
        font-size: 11.5px;
        color: var(--theme-gray-text);
        margin-bottom: 4px;
    }

    .fa-report-kpi-val {
        font-size: 18px;
        font-weight: 700;
        color: var(--theme-black);
    }

    .fa-report-sub {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--theme-black);
        margin-bottom: 10px;
    }

    @media (max-width: 767px) {
        .fa-report-kpis {
            grid-template-columns: 1fr;
        }
    }

    .vfa-section-title {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--theme-green);
        padding-bottom: 6px;
        margin-bottom: 10px;
        border-bottom: 1px solid var(--theme-gray-border);
    }

    .vfa-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px 16px;
        margin-bottom: 14px;
    }

    .vfa-item {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .vfa-label {
        font-size: 11px;
        color: var(--theme-gray-text);
    }

    .vfa-value {
        font-size: 13px;
        font-weight: 600;
        color: var(--theme-black);
    }

    .fa-panel-card {
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        border-radius: 12px;
        padding: 16px;
    }

    .fa-panel-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--theme-black);
        margin-bottom: 12px;
    }

    .fa-map-wrap {
        position: relative;
        width: 100%;
        height: 230px;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-gray-bg);
        margin-bottom: 12px;
    }

    #faFieldMap {
        width: 100%;
        height: 100%;
    }

    .fa-map-farm-pill {
        position: absolute;
        top: 10px;
        left: 10px;
        z-index: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 10px;
        border-radius: 8px;
        background-color: #FFFFFF;
        color: #111827;
        font-size: 12px;
        font-weight: 700;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
    }

    .fa-farm-filter-row {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
        margin-bottom: 10px;
    }

    .fa-farm-pill {
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-gray-bg);
        color: var(--theme-gray-text);
        border-radius: 999px;
        padding: 4px 12px;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .fa-farm-pill:hover {
        border-color: var(--theme-green);
        color: var(--theme-black);
    }

    .fa-farm-pill.active {
        background-color: var(--theme-green);
        border-color: var(--theme-green);
        color: #FFFFFF;
    }

    .fa-map-zoom {
        position: absolute;
        top: 46px;
        right: 10px;
        z-index: 500;
        display: flex;
        flex-direction: column;
        border-radius: 8px;
        overflow: hidden;
        background-color: #FFFFFF;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
    }

    .fa-map-zoom button {
        width: 28px;
        height: 28px;
        border: none;
        background: #FFFFFF;
        color: #111827;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .fa-map-zoom button:first-child {
        border-bottom: 1px solid #E5E7EB;
    }

    .fa-map-tools {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 500;
        display: flex;
        gap: 6px;
    }

    .fa-map-tool-btn {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        border: none;
        background-color: #FFFFFF;
        color: #111827;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        text-decoration: none;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
        cursor: pointer;
    }

    .fa-map-label {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        transform: translate(-50%, -50%);
        color: #FFFFFF;
        font-size: 11px;
        font-weight: 700;
        line-height: 1.2;
        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.9);
        white-space: nowrap;
        pointer-events: none;
    }

    .fa-legend-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 6px 12px;
        padding-bottom: 14px;
        margin-bottom: 14px;
        border-bottom: 1px solid var(--theme-gray-border);
    }

    .fa-legend-item {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11.5px;
        color: var(--theme-black);
    }

    .fa-legend-dot {
        width: 9px;
        height: 9px;
        border-radius: 3px;
        flex-shrink: 0;
    }

    .fa-donut-section {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .fa-donut-wrap {
        position: relative;
        width: 132px;
        height: 132px;
        flex-shrink: 0;
    }

    .fa-donut-center {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        pointer-events: none;
        line-height: 1.15;
    }

    .fa-donut-total {
        font-size: 20px;
        font-weight: 700;
        color: var(--theme-black);
    }

    .fa-donut-sub {
        font-size: 11px;
        color: var(--theme-gray-text);
    }

    .fa-breakdown-list {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .fa-breakdown-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        font-size: 11.5px;
    }

    .fa-breakdown-left {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--theme-black);
        min-width: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .fa-breakdown-val {
        font-weight: 600;
        color: var(--theme-black);
        white-space: nowrap;
    }

    .fa-breakdown-pct {
        color: var(--theme-gray-text);
        font-weight: 400;
    }

    @media (max-width: 576px) {
        .fa-donut-section {
            flex-direction: column;
            align-items: stretch;
        }
        .fa-donut-wrap {
            margin: 0 auto;
        }
    }
</style>

<!-- 2-Column Layout: Left (Field Activities + KPI Cards) | Right (Field Map + Activity Donut) -->
<div class="row g-3">
    <!-- Left Column -->
    <div class="col-lg-8">
        <!-- Header -->
        <div class="fa-header">
            <div>
                <div class="fa-title">Field Activities</div>
                <div class="fa-desc">Plan, record and monitor all operations</div>
            </div>

            <div>
                <button type="button" class="btn btn-success" id="btnAddActivity" data-bs-toggle="modal" data-bs-target="#addActivityModal">
                    <i class="ph ph-plus"></i>
                    <span>Add Activity</span>
                </button>
            </div>
        </div>

        <!-- 4 KPI Cards -->
        <div class="kpi-grid">
            <!-- Total Activities -->
            <div class="kpi-card bg-success-card">
                <div class="kpi-content">
                    <span class="kpi-title">Total Activities</span>
                    <span class="kpi-value">142 <span style="font-size: 12px; font-weight: 500; opacity: 0.85;">(+12%)</span></span>
                </div>
                <div class="kpi-icon">
                    <i class="ph-fill ph-clipboard-text"></i>
                </div>
            </div>

            <!-- Completed -->
            <div class="kpi-card bg-primary-card">
                <div class="kpi-content">
                    <span class="kpi-title">Completed</span>
                    <span class="kpi-value">118 <span style="font-size: 12px; font-weight: 500; opacity: 0.85;">(83%)</span></span>
                </div>
                <div class="kpi-icon">
                    <i class="ph-fill ph-check-circle"></i>
                </div>
            </div>

            <!-- In Progress -->
            <div class="kpi-card bg-warning-card">
                <div class="kpi-content">
                    <span class="kpi-title">In Progress</span>
                    <span class="kpi-value">12 <span style="font-size: 12px; font-weight: 500; opacity: 0.85;">(8%)</span></span>
                </div>
                <div class="kpi-icon">
                    <i class="ph-fill ph-tractor"></i>
                </div>
            </div>

            <!-- Pending -->
            <div class="kpi-card bg-purple-card">
                <div class="kpi-content">
                    <span class="kpi-title">Pending</span>
                    <span class="kpi-value">12 <span style="font-size: 12px; font-weight: 500; opacity: 0.85;">(8%)</span></span>
                </div>
                <div class="kpi-icon">
                    <i class="ph-fill ph-clock-countdown"></i>
                </div>
            </div>
        </div>

        <!-- View Tabs + Filters -->
        <div class="fa-toolbar-row">
            <div class="fa-tabs-bar" id="faTabsBar">
                <button type="button" class="fa-tab-btn active" data-tab="activity-list">
                    <i class="ph ph-list-bullets"></i>
                    <span>Activity List</span>
                </button>
                <button type="button" class="fa-tab-btn" data-tab="preview-map">
                    <i class="ph ph-map-trifold"></i>
                    <span>Preview Map</span>
                </button>
                <button type="button" class="fa-tab-btn" data-tab="input-usage">
                    <i class="ph ph-flask"></i>
                    <span>Input Usage</span>
                </button>
                <button type="button" class="fa-tab-btn" data-tab="activity-report">
                    <i class="ph ph-chart-bar"></i>
                    <span>Activity Report</span>
                </button>
            </div>

            <div class="fa-filter-group">
                <select class="form-select fa-filter-select" id="faFilterCropYear">
                    <option value="">All Crop Years</option>
                    <?php foreach ($faCropYears as $cy): ?>
                        <option value="<?php echo htmlspecialchars($cy); ?>"><?php echo htmlspecialchars($cy); ?></option>
                    <?php endforeach; ?>
                </select>
                <select class="form-select fa-filter-select" id="faFilterFarm" style="min-width: 145px;">
                    <option value="">All Farms</option>
                    <?php foreach ($faFarmList as $fm): ?>
                        <option value="<?php echo htmlspecialchars($fm['farmName']); ?>"><?php echo htmlspecialchars($fm['farmName']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Tab Pane: Activity List -->
        <div class="fa-tab-pane" data-pane="activity-list">
            <div class="fa-table-wrap">
                <div class="table-responsive" style="overflow: visible;">
                    <table class="fa-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Farm &amp; Field</th>
                                <th>Activity</th>
                                <th>Area</th>
                                <th>Status</th>
                                <th>Recorded</th>
                                <th class="text-end"></th>
                            </tr>
                        </thead>
                        <tbody id="faActivityTableBody">
                            <tr>
                                <td colspan="7" class="text-center py-4" style="color: var(--theme-gray-text);">
                                    Loading activities...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tab Pane: Preview Map -->
        <div class="fa-tab-pane d-none" data-pane="preview-map">
            <div class="fa-preview-map-wrap">
                <div class="fa-map-tools">
                    <button type="button" class="fa-map-tool-btn" id="faPmFitBtn" title="Fit to parcels">
                        <i class="ph ph-corners-out"></i>
                    </button>
                </div>
                <div class="fa-map-zoom">
                    <button type="button" id="faPmZoomIn" title="Zoom in">+</button>
                    <button type="button" id="faPmZoomOut" title="Zoom out">&minus;</button>
                </div>
                <div id="faPreviewMap"></div>
            </div>
        </div>

        <!-- Tab Pane: Input Usage -->
        <div class="fa-tab-pane d-none" data-pane="input-usage">
            <div class="fa-table-wrap">
                <div class="table-responsive">
                    <table class="fa-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Input / Consumable</th>
                                <th>Farm &amp; Field</th>
                                <th>Activity</th>
                                <th>Qty Used</th>
                                <th>Est. Cost</th>
                                <th>Recorded</th>
                            </tr>
                        </thead>
                        <tbody id="faInputUsageBody">
                            <tr>
                                <td colspan="7" class="text-center py-4" style="color: var(--theme-gray-text);">
                                    No input usage recorded yet.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tab Pane: Activity Report -->
        <div class="fa-tab-pane d-none" data-pane="activity-report">
            <div class="fa-report-wrap">
                <div class="fa-report-header">
                    <div class="fa-report-title" id="faReportTitle">Activity Report Summary</div>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 175px;">
                            <input type="text" class="form-control js-crop-year-picker" id="faReportYearFilter" placeholder="Select crop year" readonly>
                        </div>
                        <button type="button" class="btn btn-success" id="faExportReportBtn">
                            <i class="ph ph-download-simple"></i>
                            <span>Export Report</span>
                        </button>
                    </div>
                </div>

                <div class="fa-report-kpis">
                    <div class="fa-report-kpi">
                        <div class="fa-report-kpi-lbl">Total Hectares Treated</div>
                        <div class="fa-report-kpi-val" id="faRepTotalHa">0.0 ha</div>
                    </div>
                    <div class="fa-report-kpi">
                        <div class="fa-report-kpi-lbl">Total Input Cost Applied</div>
                        <div class="fa-report-kpi-val" id="faRepTotalCost">&#8369; 0.00</div>
                    </div>
                    <div class="fa-report-kpi">
                        <div class="fa-report-kpi-lbl">On-Schedule Completion Rate</div>
                        <div class="fa-report-kpi-val" id="faRepCompRate">0.0%</div>
                    </div>
                </div>

                <div class="fa-report-sub">Activity Category Breakdown</div>
                <div class="fa-table-wrap" style="margin-top: 0;">
                    <div class="table-responsive">
                        <table class="fa-table">
                            <thead>
                                <tr>
                                    <th>Activity Category</th>
                                    <th>Sessions</th>
                                    <th>Area Covered</th>
                                    <th>Input Cost (&#8369;)</th>
                                    <th>Completion</th>
                                </tr>
                            </thead>
                            <tbody id="faReportTableBody">
                                <tr>
                                    <td colspan="5" class="text-center py-4" style="color: var(--theme-gray-text);">
                                        No activity data for report yet.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Field Map + Activity Breakdown Donut -->
    <div class="col-lg-4">
        <div class="fa-panel-card">
            <div class="fa-panel-title">Field Map</div>

            <!-- Farm Filter Pills -->
            <div class="fa-farm-filter-row" id="faFarmFilterRow">
                <?php foreach ($faFarmList as $idx => $fm): ?>
                    <button type="button" class="fa-farm-pill <?php echo $idx === 0 ? 'active' : ''; ?>" data-farm="<?php echo htmlspecialchars($fm['farmName']); ?>">
                        <?php echo htmlspecialchars($fm['farmName']); ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Mini Satellite Map -->
            <div class="fa-map-wrap">
                <div class="fa-map-tools">
                    <a href="<?php echo WEB_ROOT; ?>farm/?map" class="fa-map-tool-btn" title="Open Full Map">
                        <i class="ph ph-corners-out"></i>
                    </a>
                </div>

                <div class="fa-map-zoom">
                    <button type="button" id="faZoomIn" title="Zoom in">+</button>
                    <button type="button" id="faZoomOut" title="Zoom out">&minus;</button>
                </div>

                <div id="faFieldMap"></div>
            </div>

            <!-- Color Legend -->
            <div class="fa-legend-grid" id="faLegendGrid"></div>

            <!-- Donut Chart + Breakdown List -->
            <div class="fa-donut-section">
                <div class="fa-donut-wrap">
                    <div id="faDonutSvgWrap"></div>
                    <div class="fa-donut-center">
                        <span class="fa-donut-total" id="faDonutTotal">142</span>
                        <span class="fa-donut-sub">Total</span>
                    </div>
                </div>
                <div class="fa-breakdown-list" id="faBreakdownList"></div>
            </div>
        </div>
    </div>
</div>

<script>
    window.addEventListener('DOMContentLoaded', function () {
        const faActivities = [
            { short: 'Land Prep',   label: 'Land Preparation', count: 15, color: '#16A34A' },
            { short: 'Planting',    label: 'Planting',         count: 18, color: '#2563EB' },
            { short: 'Fertilizer',  label: 'Fertilizer',       count: 32, color: '#A3C614' },
            { short: 'Herbicide',   label: 'Herbicide',        count: 20, color: '#EA8C15' },
            { short: 'Insecticide', label: 'Insecticide',      count: 16, color: '#DC3545' },
            { short: 'Molasses',    label: 'Molasses',         count: 10, color: '#8D5B5B' },
            { short: 'Irrigation',  label: 'Irrigation',       count: 12, color: '#2E7D6B' },
            { short: 'Cultivation', label: 'Cultivation',      count: 10, color: '#5A8F49' },
            { short: 'Harvesting',  label: 'Harvesting',       count: 9,  color: '#84B835' }
        ];

        const total = faActivities.reduce(function (s, a) { return s + a.count; }, 0);
        const totalEl = document.getElementById('faDonutTotal');
        if (totalEl) totalEl.textContent = total;

        // Render Legend
        const legendEl = document.getElementById('faLegendGrid');
        if (legendEl) {
            legendEl.innerHTML = faActivities.map(function (a) {
                return '<span class="fa-legend-item"><span class="fa-legend-dot" style="background-color:' + a.color + ';"></span><span>' + a.short + '</span></span>';
            }).join('');
        }

        // Render Donut SVG
        const donutWrap = document.getElementById('faDonutSvgWrap');
        if (donutWrap) {
            const R = 50, C = 2 * Math.PI * R;
            let offset = 0;
            let arcs = '';
            faActivities.forEach(function (a) {
                const len = total > 0 ? (a.count / total) * C : 0;
                arcs += '<circle cx="66" cy="66" r="' + R + '" fill="none" stroke="' + a.color + '" stroke-width="22" stroke-dasharray="' + len.toFixed(2) + ' ' + C.toFixed(2) + '" stroke-dashoffset="' + (-offset).toFixed(2) + '" transform="rotate(-90 66 66)" />';
                offset += len;
            });
            donutWrap.innerHTML = '<svg width="132" height="132" viewBox="0 0 132 132">' + arcs + '</svg>';
        }

        // Render Breakdown List
        const listEl = document.getElementById('faBreakdownList');
        if (listEl) {
            listEl.innerHTML = faActivities.map(function (a) {
                const pct = total > 0 ? Math.round((a.count / total) * 100) : 0;
                return '<div class="fa-breakdown-row">' +
                    '<span class="fa-breakdown-left"><span class="fa-legend-dot" style="background-color:' + a.color + ';"></span><span>' + a.label + '</span></span>' +
                    '<span class="fa-breakdown-val">' + a.count + ' <span class="fa-breakdown-pct">(' + pct + '%)</span></span>' +
                '</div>';
            }).join('');
        }

        // Render Leaflet Satellite Map
        if (!window.L) return;
        const mapEl = document.getElementById('faFieldMap');
        if (!mapEl) return;

        const fields = <?php echo json_encode($faMapFields, JSON_UNESCAPED_UNICODE); ?>;
        const farmsMeta = <?php echo json_encode($faFarmList, JSON_UNESCAPED_UNICODE); ?>;
        const map = L.map(mapEl, { zoomControl: false, attributionControl: false }).setView([10.6765, 122.9509], 13);

        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxNativeZoom: 17,
            maxZoom: 20
        }).addTo(map);

        const zi = document.getElementById('faZoomIn');
        const zo = document.getElementById('faZoomOut');
        if (zi) zi.addEventListener('click', function () { map.zoomIn(); });
        if (zo) zo.addEventListener('click', function () { map.zoomOut(); });

        const polyColors = ['#3C865A', '#2563EB', '#8D5B5B', '#16A34A', '#EA8C15'];
        const polyGroup = L.layerGroup().addTo(map);

        function renderFaMap(farmFilter) {
            polyGroup.clearLayers();
            const allBounds = [];

            const visible = (farmFilter && farmFilter !== 'all')
                ? fields.filter(function (f) { return (f.farmName || '') === farmFilter; })
                : fields;

            visible.forEach(function (f, idx) {
                let verts = [];
                try {
                    const parsed = f.mapVertex ? JSON.parse(f.mapVertex) : [];
                    if (Array.isArray(parsed)) verts = parsed;
                } catch (e) { verts = []; }

                if (verts.length >= 3) {
                    const poly = L.polygon(verts, {
                        color: '#FFFFFF',
                        weight: 1.5,
                        fillColor: polyColors[idx % polyColors.length],
                        fillOpacity: 0.45
                    }).addTo(polyGroup);
                    const bounds = poly.getBounds();
                    allBounds.push(bounds);

                    const lbl = (f.fieldNum || 'Field') + (f.fieldArea ? ('<span style="font-weight:400;font-size:10px;">' + Number(f.fieldArea).toFixed(1) + ' ha</span>') : '');
                    L.marker(bounds.getCenter(), {
                        interactive: false,
                        icon: L.divIcon({
                            className: '',
                            html: '<span class="fa-map-label">' + lbl + '</span>',
                            iconSize: [0, 0],
                            iconAnchor: [0, 0]
                        })
                    }).addTo(polyGroup);
                }
            });

            if (allBounds.length) {
                let combined = allBounds[0];
                for (let i = 1; i < allBounds.length; i++) {
                    combined = combined.extend(allBounds[i]);
                }
                map.fitBounds(combined, { padding: [22, 22], maxZoom: 16 });
            } else if (farmFilter && farmFilter !== 'all') {
                const fm = farmsMeta.find(function (x) { return x.farmName === farmFilter; });
                if (fm && fm.farmMap) {
                    try {
                        const c = JSON.parse(fm.farmMap);
                        if (c && c.lat && c.lng) map.setView([parseFloat(c.lat), parseFloat(c.lng)], 15);
                    } catch (e) {}
                }
            }
        }

        const filterRow = document.getElementById('faFarmFilterRow');
        if (filterRow) {
            filterRow.addEventListener('click', function (e) {
                const btn = e.target.closest('.fa-farm-pill');
                if (!btn) return;
                filterRow.querySelectorAll('.fa-farm-pill').forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                renderFaMap(btn.getAttribute('data-farm') || 'all');
            });
        }

        let faActivitiesData = [];
        let faInventoryMap   = {};
        let previewMap = null;
        let previewLayer = null;

        function renderInputUsageTable() {
            const tbody = document.getElementById('faInputUsageBody');
            if (!tbody) return;

            const farmVal = (document.getElementById('faFilterFarm') || {}).value || '';
            const cyVal   = (document.getElementById('faFilterCropYear') || {}).value || '';

            const usageRows = [];
            faActivitiesData.forEach(function (act) {
                if (farmVal && (act.farmName || '') !== farmVal) return;
                if (cyVal) {
                    let cy = '';
                    try { const cs = act.cropStage ? JSON.parse(act.cropStage) : {}; cy = cs.cropYear || ''; } catch (e) {}
                    if (cy !== cyVal) return;
                }
                let stocks = [];
                try {
                    const parsed = act.inputStocks ? JSON.parse(act.inputStocks) : [];
                    if (Array.isArray(parsed)) stocks = parsed;
                } catch (e) {}

                stocks.forEach(function (st) {
                    const inv = faInventoryMap[String(st.inventoryId)] || null;
                    const qty = Number(st.qty || 0);
                    const cost = inv ? qty * Number(inv.unitCost || 0) : 0;
                    usageRows.push({
                        date: act.activityDate,
                        itemName: inv ? (inv.itemName || 'Unknown Item') : ('Item #' + st.inventoryId),
                        itemCode: inv ? (inv.inventoryNumber || '') : '',
                        category: inv ? (inv.category || '') : '',
                        farmName: act.farmName || '—',
                        fieldNum: act.fieldNum ? ('Field ' + act.fieldNum) : '—',
                        activityType: act.activityType || '—',
                        qty: qty,
                        cost: cost,
                        leadBy: act.leadBy || '—'
                    });
                });
            });

            if (!usageRows.length) {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4" style="color: var(--theme-gray-text);">No input usage recorded yet.</td></tr>';
                return;
            }

            tbody.innerHTML = usageRows.map(function (u) {
                const sub = [u.itemCode, u.category].filter(Boolean).join(' • ');
                return (
                    '<tr>' +
                        '<td style="white-space:nowrap;">' + faEsc(faFormatDate(u.date)) + '</td>' +
                        '<td>' +
                            '<div class="fa-ff-farm">' + faEsc(u.itemName) + '</div>' +
                            (sub ? '<div style="font-size:11px; color:var(--theme-gray-text);">' + faEsc(sub) + '</div>' : '') +
                        '</td>' +
                        '<td>' +
                            '<div class="fa-ff-farm">' + faEsc(u.farmName) + '</div>' +
                            '<div style="font-size:11px; color:var(--theme-gray-text);">' + faEsc(u.fieldNum) + '</div>' +
                        '</td>' +
                        '<td>' + faEsc(u.activityType) + '</td>' +
                        '<td style="white-space:nowrap; font-weight:600;">' + u.qty.toLocaleString() + '</td>' +
                        '<td style="white-space:nowrap; font-weight:600; color:var(--theme-green);">&#8369;' + u.cost.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '</td>' +
                        '<td>' + faEsc(u.leadBy) + '</td>' +
                    '</tr>'
                );
            }).join('');
        }

        function getActColorByType(typeStr) {
            const t = String(typeStr || '').toLowerCase();
            if (t.indexOf('land') !== -1) return '#16A34A';
            if (t.indexOf('plant') !== -1) return '#2563EB';
            if (t.indexOf('fertil') !== -1) return '#A3C614';
            if (t.indexOf('herbic') !== -1) return '#EA8C15';
            if (t.indexOf('insect') !== -1) return '#DC3545';
            if (t.indexOf('molass') !== -1) return '#8D5B5B';
            if (t.indexOf('irrig') !== -1) return '#2E7D6B';
            if (t.indexOf('cultiv') !== -1) return '#5A8F49';
            if (t.indexOf('harvest') !== -1) return '#84B835';
            return '#3C865A';
        }

        function getFilteredPreviewFields() {
            const farmVal = (document.getElementById('faFilterFarm') || {}).value || '';
            const cyVal   = (document.getElementById('faFilterCropYear') || {}).value || '';
            return fields.filter(function (f) {
                if (farmVal && (f.farmName || '') !== farmVal) return false;
                if (cyVal) {
                    let cy = '';
                    try { const cs = f.cropStage ? JSON.parse(f.cropStage) : {}; cy = cs.cropYear || ''; } catch (e) {}
                    if (cy !== cyVal) return false;
                }
                return true;
            });
        }

        function renderPreviewMap(shouldFit) {
            if (!previewMap || !previewLayer) return;
            previewLayer.clearLayers();

            const list = getFilteredPreviewFields();
            const latestActByField = {};
            faActivitiesData.forEach(function (a) {
                const fid = String(a.fieldId || '');
                if (fid && !latestActByField[fid]) latestActByField[fid] = a;
            });

            const plotted = [];
            list.forEach(function (f) {
                let verts = [];
                try {
                    const p = f.mapVertex ? JSON.parse(f.mapVertex) : [];
                    if (Array.isArray(p) && p.length >= 3) verts = p;
                } catch (e) {}
                if (verts.length >= 3) {
                    const b = L.latLngBounds(verts);
                    plotted.push({ field: f, verts: verts, bounds: b, center: b.getCenter() });
                }
            });

            if (shouldFit && plotted.length) {
                let combined = plotted[0].bounds;
                for (let i = 1; i < plotted.length; i++) combined = combined.extend(plotted[i].bounds);
                previewMap.fitBounds(combined, { padding: [36, 36], maxZoom: 16 });
            }

            if (!plotted.length) return;

            // Screen-space collision clustering (same pattern as farm/map.php)
            const clusters = [];
            const THRESHOLD_PX = 48;
            plotted.forEach(function (item) {
                const pt = previewMap.latLngToContainerPoint(item.center);
                let placed = false;
                for (let i = 0; i < clusters.length; i++) {
                    const c = clusters[i];
                    const dx = pt.x - c.px.x;
                    const dy = pt.y - c.px.y;
                    if (Math.sqrt(dx * dx + dy * dy) < THRESHOLD_PX) {
                        c.items.push(item);
                        placed = true;
                        break;
                    }
                }
                if (!placed) clusters.push({ px: pt, items: [item] });
            });

            const distinctFarms = new Set(plotted.map(function (p) { return p.field.farmName || ''; }));
            const forceCluster = distinctFarms.size > 1 && previewMap.getZoom() <= 13;

            clusters.forEach(function (c) {
                if (c.items.length > 1 || (forceCluster && c.items.length >= 1)) {
                    const avgLat = c.items.reduce(function (s, it) { return s + it.center.lat; }, 0) / c.items.length;
                    const avgLng = c.items.reduce(function (s, it) { return s + it.center.lng; }, 0) / c.items.length;
                    const mk = L.marker([avgLat, avgLng], {
                        icon: L.divIcon({
                            className: '',
                            html: '<div class="fa-pm-cluster">' + c.items.length + '</div>',
                            iconSize: [34, 34],
                            iconAnchor: [17, 17]
                        })
                    }).addTo(previewLayer);
                    mk.on('click', function () {
                        let cb = c.items[0].bounds;
                        for (let k = 1; k < c.items.length; k++) cb = cb.extend(c.items[k].bounds);
                        previewMap.fitBounds(cb, { padding: [40, 40], maxZoom: 16 });
                    });
                    return;
                }

                // Single parcel visible: draw colored polygon + 2-line label + activity pin
                const it = c.items[0];
                const f = it.field;
                const act = latestActByField[String(f.fieldId)] || null;
                const col = act ? getActColorByType(act.activityType) : '#3C865A';

                L.polygon(it.verts, {
                    color: '#4ADE80',
                    weight: 2,
                    fillColor: col,
                    fillOpacity: 0.45
                }).addTo(previewLayer);

                const subTxt = act
                    ? act.activityType
                    : (f.fieldArea ? (Number(f.fieldArea).toFixed(1) + ' ha') : '');

                L.marker(it.center, {
                    interactive: false,
                    icon: L.divIcon({
                        className: '',
                        html: '<div class="fa-pm-poly-label"><span>' + faEsc(f.fieldNum || 'Field') + '</span>' + (subTxt ? '<span class="fa-pm-poly-sub">' + faEsc(subTxt) + '</span>' : '') + '</div>',
                        iconSize: [0, 0],
                        iconAnchor: [0, 0]
                    })
                }).addTo(previewLayer);

                if (act) {
                    const topLat = it.bounds.getNorth();
                    L.marker([topLat, it.center.lng], {
                        interactive: false,
                        icon: L.divIcon({
                            className: '',
                            html: '<div class="fa-pm-act-pin" style="background-color:' + col + ';"><i class="ph-fill ph-tractor"></i></div>',
                            iconSize: [26, 26],
                            iconAnchor: [13, 13]
                        })
                    }).addTo(previewLayer);
                }
            });
        }

        function initPreviewMap() {
            const pmEl = document.getElementById('faPreviewMap');
            if (!pmEl || typeof L === 'undefined') return;
            if (!previewMap) {
                previewMap = L.map(pmEl, { zoomControl: false, attributionControl: false }).setView([10.6765, 122.9509], 13);
                L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    maxNativeZoom: 17,
                    maxZoom: 20
                }).addTo(previewMap);
                previewLayer = L.layerGroup().addTo(previewMap);

                const pzi = document.getElementById('faPmZoomIn');
                const pzo = document.getElementById('faPmZoomOut');
                const pft = document.getElementById('faPmFitBtn');
                if (pzi) pzi.addEventListener('click', function () { previewMap.zoomIn(); });
                if (pzo) pzo.addEventListener('click', function () { previewMap.zoomOut(); });
                if (pft) pft.addEventListener('click', function () { renderPreviewMap(true); });

                previewMap.on('zoomend moveend', function () { renderPreviewMap(false); });
            }
            setTimeout(function () {
                previewMap.invalidateSize();
                renderPreviewMap(true);
            }, 120);
        }

        const tabsBar = document.getElementById('faTabsBar');
        if (tabsBar) {
            tabsBar.addEventListener('click', function (e) {
                const btn = e.target.closest('.fa-tab-btn');
                if (!btn) return;
                const tabKey = btn.getAttribute('data-tab');
                tabsBar.querySelectorAll('.fa-tab-btn').forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                document.querySelectorAll('.fa-tab-pane').forEach(function (pane) {
                    pane.classList.toggle('d-none', pane.getAttribute('data-pane') !== tabKey);
                });
                if (tabKey === 'preview-map') initPreviewMap();
            });
        }

        let faReportCategoryRows = [];

        function populateReportYearOptions() {
            // Crop Year picker (.js-crop-year-picker) handles year-range selection (e.g. 2026-2027)
        }

        function renderActivityReport() {
            const tbody = document.getElementById('faReportTableBody');
            const titleEl = document.getElementById('faReportTitle');
            const haEl = document.getElementById('faRepTotalHa');
            const costEl = document.getElementById('faRepTotalCost');
            const rateEl = document.getElementById('faRepCompRate');
            if (!tbody) return;

            const farmVal = (document.getElementById('faFilterFarm') || {}).value || '';
            const cyVal   = (document.getElementById('faFilterCropYear') || {}).value || '';
            const yrVal   = ((document.getElementById('faReportYearFilter') || {}).value || '').trim();

            if (titleEl) {
                const activeCy = yrVal || cyVal;
                titleEl.textContent = 'Activity Report Summary' + (activeCy ? (' (Crop Year ' + activeCy + ')') : '');
            }

            const filtered = faActivitiesData.filter(function (act) {
                if (farmVal && (act.farmName || '') !== farmVal) return false;
                const activeCy = yrVal || cyVal;
                if (activeCy) {
                    let cy = '';
                    try { const cs = act.cropStage ? JSON.parse(act.cropStage) : {}; cy = (cs.cropYear || '').trim(); } catch (e) {}
                    if (cy) {
                        if (cy !== activeCy) return false;
                    } else {
                        const y = parseInt(String(act.activityDate || act.dateAdded || '').slice(0, 4), 10);
                        const parts = activeCy.split('-').map(function (n) { return parseInt(n.trim(), 10); });
                        if (parts.length === 2 && !isNaN(y) && (y < parts[0] || y > parts[1])) return false;
                    }
                }
                return true;
            });

            let totalHa = 0, totalCost = 0, completedCount = 0;
            const byCat = {};

            filtered.forEach(function (act) {
                const cat = act.activityType || 'Other';
                const area = Number(act.areaCovered || 0);
                const isComp = String(act.status || '').toLowerCase() === 'completed';

                let actCost = 0;
                try {
                    const stocks = act.inputStocks ? JSON.parse(act.inputStocks) : [];
                    if (Array.isArray(stocks)) {
                        stocks.forEach(function (st) {
                            const inv = faInventoryMap[String(st.inventoryId)] || null;
                            if (inv) actCost += Number(st.qty || 0) * Number(inv.unitCost || 0);
                        });
                    }
                } catch (e) {}

                totalHa += area;
                totalCost += actCost;
                if (isComp) completedCount++;

                if (!byCat[cat]) byCat[cat] = { category: cat, sessions: 0, area: 0, cost: 0, completed: 0 };
                byCat[cat].sessions++;
                byCat[cat].area += area;
                byCat[cat].cost += actCost;
                if (isComp) byCat[cat].completed++;
            });

            const rate = filtered.length ? ((completedCount / filtered.length) * 100) : 0;
            if (haEl)   haEl.textContent = totalHa.toFixed(1) + ' ha';
            if (costEl) costEl.innerHTML = '&#8369; ' + totalCost.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            if (rateEl) rateEl.textContent = rate.toFixed(1) + '%';

            faReportCategoryRows = Object.values(byCat).sort(function (a, b) { return b.sessions - a.sessions; });

            if (!faReportCategoryRows.length) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4" style="color: var(--theme-gray-text);">No activity data for report yet.</td></tr>';
                return;
            }

            tbody.innerHTML = faReportCategoryRows.map(function (r) {
                const pct = r.sessions ? Math.round((r.completed / r.sessions) * 100) : 0;
                return (
                    '<tr>' +
                        '<td style="font-weight: 600;">' + faEsc(r.category) + '</td>' +
                        '<td>' + r.sessions + '</td>' +
                        '<td>' + r.area.toFixed(1) + ' ha</td>' +
                        '<td>&#8369; ' + r.cost.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '</td>' +
                        '<td style="color: #22C55E; font-weight: 600;">' + pct + '% Completed</td>' +
                    '</tr>'
                );
            }).join('');
        }

        const faReportYearEl = document.getElementById('faReportYearFilter');
        if (faReportYearEl) faReportYearEl.addEventListener('change', renderActivityReport);

        const faExportBtn = document.getElementById('faExportReportBtn');
        if (faExportBtn) {
            faExportBtn.addEventListener('click', function () {
                if (!faReportCategoryRows.length) {
                    if (typeof showAlert === 'function') showAlert('info', 'No Data', 'There is no activity report data to export.');
                    return;
                }
                const lines = ['Activity Category,Sessions,Area Covered (ha),Input Cost (PHP),Completion (%)'];
                faReportCategoryRows.forEach(function (r) {
                    const pct = r.sessions ? Math.round((r.completed / r.sessions) * 100) : 0;
                    lines.push('"' + r.category.replace(/"/g, '""') + '",' + r.sessions + ',' + r.area.toFixed(1) + ',' + r.cost.toFixed(2) + ',' + pct + '%');
                });
                const blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'activity-report' + (faReportYearEl && faReportYearEl.value ? ('-' + faReportYearEl.value) : '') + '.csv';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            });
        }

        const faFilterFarmEl = document.getElementById('faFilterFarm');
        const faFilterCyEl   = document.getElementById('faFilterCropYear');
        if (faFilterFarmEl) faFilterFarmEl.addEventListener('change', function () { renderPreviewMap(true); renderInputUsageTable(); renderActivityReport(); });
        if (faFilterCyEl)   faFilterCyEl.addEventListener('change', function () { renderPreviewMap(true); renderInputUsageTable(); renderActivityReport(); });

        function faEsc(str) {
            const d = document.createElement('div');
            d.textContent = str == null ? '' : String(str);
            return d.innerHTML;
        }

        function faTileUrl(lat, lng, z) {
            const latRad = lat * Math.PI / 180;
            const n = Math.pow(2, z);
            const x = Math.floor((lng + 180) / 360 * n);
            const y = Math.floor((1 - Math.log(Math.tan(latRad) + 1 / Math.cos(latRad)) / Math.PI) / 2 * n);
            return 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/' + z + '/' + y + '/' + x;
        }

        function faMiniPolySvg(verts, size) {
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

        function faFormatDate(str) {
            if (!str) return '—';
            const d = new Date(str + 'T00:00:00');
            if (isNaN(d.getTime())) return str;
            return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
        }

        const fieldMapLookup = {};
        fields.forEach(function (f) { fieldMapLookup[String(f.fieldId)] = f; });

        window.loadFieldActivities = function () {
            const tbody = document.getElementById('faActivityTableBody');
            if (!tbody) return;
            fetch('<?php echo WEB_ROOT; ?>field-activity/api/activity.php')
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    const rows = (res.status === 'success' && Array.isArray(res.data)) ? res.data : [];
                    faActivitiesData = rows;
                    faInventoryMap   = (res.inventoryMap && typeof res.inventoryMap === 'object') ? res.inventoryMap : {};
                    if (previewMap) renderPreviewMap(false);
                    renderInputUsageTable();
                    populateReportYearOptions();
                    renderActivityReport();
                    if (!rows.length) {
                        tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4" style="color: var(--theme-gray-text);">No activities recorded yet.</td></tr>';
                        return;
                    }

                    // Sort: In Progress -> Pending -> Completed
                    const order = { 'in progress': 0, 'pending': 1, 'completed': 2 };
                    rows.sort(function (a, b) {
                        const sa = order[String(a.status || '').toLowerCase()] ?? 1;
                        const sb = order[String(b.status || '').toLowerCase()] ?? 1;
                        if (sa !== sb) return sa - sb;
                        return String(b.activityDate || '').localeCompare(String(a.activityDate || ''));
                    });

                    tbody.innerHTML = rows.map(function (r) {
                        const fld = fieldMapLookup[String(r.fieldId)] || null;
                        let verts = [];
                        if (fld && fld.mapVertex) {
                            try {
                                const p = JSON.parse(fld.mapVertex);
                                if (Array.isArray(p) && p.length >= 3) verts = p;
                            } catch (e) {}
                        }

                        let thumbHtml = '<span class="fa-ff-thumb empty"><i class="ph ph-polygon"></i></span>';
                        if (verts.length >= 3) {
                            const cLat = verts.reduce(function (s, p) { return s + p[0]; }, 0) / verts.length;
                            const cLng = verts.reduce(function (s, p) { return s + p[1]; }, 0) / verts.length;
                            thumbHtml = '<span class="fa-ff-thumb"><img src="' + faTileUrl(cLat, cLng, 15) + '" alt="" loading="lazy">' + faMiniPolySvg(verts, 24) + '</span>';
                        }

                        const stRaw = r.status || 'Pending';
                        const stLower = stRaw.toLowerCase();
                        const stCls = stLower === 'completed' ? 'completed' : (stLower === 'in progress' ? 'in-progress' : 'pending');
                        const fieldLabel = r.fieldNum ? ('Field ' + r.fieldNum) : '—';
                        const areaLabel = r.areaCovered != null && r.areaCovered !== '' ? (Number(r.areaCovered).toFixed(1) + ' ha') : '—';

                        return (
                            '<tr>' +
                                '<td style="white-space:nowrap;">' + faEsc(faFormatDate(r.activityDate)) + '</td>' +
                                '<td>' +
                                    '<div class="fa-ff-farm">' + faEsc(r.farmName || '—') + '</div>' +
                                    '<div class="fa-ff-field-row">' + thumbHtml + '<span>' + faEsc(fieldLabel) + '</span></div>' +
                                '</td>' +
                                '<td>' + faEsc(r.activityType || '—') + '</td>' +
                                '<td style="white-space:nowrap;">' + faEsc(areaLabel) + '</td>' +
                                '<td><span class="fa-status-text ' + stCls + '">' + faEsc(stRaw) + '</span></td>' +
                                '<td>' + faEsc(r.leadBy || '—') + '</td>' +
                                '<td class="text-end">' +
                                    '<div class="dropdown">' +
                                        '<button type="button" class="fa-dots-btn" data-bs-toggle="dropdown" aria-expanded="false" title="Actions">' +
                                            '<i class="ph ph-dots-three"></i>' +
                                        '</button>' +
                                        '<ul class="dropdown-menu dropdown-menu-end fa-action-menu">' +
                                            '<li><button type="button" class="dropdown-item js-fa-view" data-id="' + r.activityId + '"><i class="ph ph-eye"></i><span>View</span></button></li>' +
                                            '<li><button type="button" class="dropdown-item"><i class="ph ph-pencil-simple"></i><span>Edit</span></button></li>' +
                                            '<li><button type="button" class="dropdown-item text-danger"><i class="ph ph-trash"></i><span>Delete</span></button></li>' +
                                        '</ul>' +
                                    '</div>' +
                                '</td>' +
                            '</tr>'
                        );
                    }).join('');
                })
                .catch(function () {
                    tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4" style="color: var(--theme-gray-text);">Unable to load activities.</td></tr>';
                });
        };

        const actTbodyEl = document.getElementById('faActivityTableBody');
        if (actTbodyEl) {
            actTbodyEl.addEventListener('click', function (e) {
                const vBtn = e.target.closest('.js-fa-view');
                if (!vBtn) return;
                const aid = vBtn.getAttribute('data-id');
                const row = faActivitiesData.find(function (x) { return String(x.activityId) === String(aid); });
                if (!row) return;

                const setTxt = function (id, val) {
                    const el = document.getElementById(id);
                    if (el) el.textContent = (val !== null && val !== undefined && String(val).trim() !== '') ? val : '—';
                };
                setTxt('vfaType', row.activityType);
                setTxt('vfaDate', faFormatDate(row.activityDate));
                setTxt('vfaFarm', row.farmName);
                setTxt('vfaField', row.fieldNum ? ('Field ' + row.fieldNum) : '—');
                setTxt('vfaArea', row.areaCovered != null && row.areaCovered !== '' ? (Number(row.areaCovered).toFixed(1) + ' ha') : '—');
                setTxt('vfaStatus', row.status || 'Pending');
                setTxt('vfaLead', row.leadBy);
                setTxt('vfaCrew', row.crewName);
                setTxt('vfaRemarks', row.remarks);

                let stockTxt = '—';
                try {
                    const stArr = row.inputStocks ? JSON.parse(row.inputStocks) : [];
                    if (Array.isArray(stArr) && stArr.length) {
                        stockTxt = stArr.map(function (s) {
                            const inv = faInventoryMap[String(s.inventoryId)];
                            return (inv ? inv.itemName : ('Item #' + s.inventoryId)) + ' (' + Number(s.qty || 0).toLocaleString() + ')';
                        }).join(', ');
                    }
                } catch (ex) {}
                setTxt('vfaStocks', stockTxt);

                let eqTxt = '—';
                try {
                    const eqArr = row.equipmentIds ? JSON.parse(row.equipmentIds) : [];
                    if (Array.isArray(eqArr) && eqArr.length) {
                        eqTxt = eqArr.map(function (eid) {
                            const inv = faInventoryMap[String(eid)];
                            return inv ? inv.itemName : ('Equipment #' + eid);
                        }).join(', ');
                    }
                } catch (ex) {}
                setTxt('vfaEquip', eqTxt);

                const mEl = document.getElementById('viewActivityModal');
                if (mEl && typeof bootstrap !== 'undefined') {
                    bootstrap.Modal.getOrCreateInstance(mEl).show();
                }
            });
        }

        window.loadFieldActivities();

        const firstPill = filterRow ? filterRow.querySelector('.fa-farm-pill.active') : null;
        renderFaMap(firstPill ? firstPill.getAttribute('data-farm') : 'all');
    });
</script>

<!-- Read-Only View Field Activity Modal -->
<div class="modal fade" id="viewActivityModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="background-color: var(--theme-white); color: var(--theme-black); border: 1px solid var(--theme-gray-border); border-radius: 12px;">
            <div class="modal-header py-2 px-3" style="border-color: var(--theme-gray-border);">
                <h6 class="modal-title fw-bold d-flex align-items-center gap-2">
                    <i class="ph-fill ph-tractor" style="color: var(--theme-green); font-size: 18px;"></i>
                    <span>Field Activity Details</span>
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div class="vfa-section-title">1. Activity &amp; Location</div>
                <div class="vfa-grid">
                    <div class="vfa-item"><span class="vfa-label">Activity Type</span><span class="vfa-value" id="vfaType">—</span></div>
                    <div class="vfa-item"><span class="vfa-label">Activity Date</span><span class="vfa-value" id="vfaDate">—</span></div>
                    <div class="vfa-item"><span class="vfa-label">Farm</span><span class="vfa-value" id="vfaFarm">—</span></div>
                    <div class="vfa-item"><span class="vfa-label">Field Block</span><span class="vfa-value" id="vfaField">—</span></div>
                    <div class="vfa-item"><span class="vfa-label">Area Covered</span><span class="vfa-value" id="vfaArea">—</span></div>
                    <div class="vfa-item"><span class="vfa-label">Status</span><span class="vfa-value" id="vfaStatus">—</span></div>
                </div>

                <div class="vfa-section-title">2. Consumables &amp; Machinery</div>
                <div class="vfa-grid">
                    <div class="vfa-item" style="grid-column: span 2;"><span class="vfa-label">Input Stock Used</span><span class="vfa-value" id="vfaStocks">—</span></div>
                    <div class="vfa-item" style="grid-column: span 2;"><span class="vfa-label">Assigned Equipment</span><span class="vfa-value" id="vfaEquip">—</span></div>
                </div>

                <div class="vfa-section-title">3. Crew &amp; Field Notes</div>
                <div class="vfa-grid mb-0">
                    <div class="vfa-item"><span class="vfa-label">Lead</span><span class="vfa-value" id="vfaLead">—</span></div>
                    <div class="vfa-item"><span class="vfa-label">Crew</span><span class="vfa-value" id="vfaCrew">—</span></div>
                    <div class="vfa-item" style="grid-column: span 2;"><span class="vfa-label">Remarks</span><span class="vfa-value" id="vfaRemarks">—</span></div>
                </div>
            </div>
            <div class="modal-footer py-2 px-3" style="border-color: var(--theme-gray-border);">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/modal/add-activity.php'; ?>
