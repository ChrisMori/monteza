<?php
$mapFields = [];
$farmNames = [];

if (isset($conn) && isset($_SESSION['user_id'])) {
    try {
        $stmtU = $conn->prepare("SELECT clientId FROM tblUser WHERE userId = :uid LIMIT 1");
        $stmtU->execute([':uid' => (int) $_SESSION['user_id']]);
        $uRow = $stmtU->fetch(PDO::FETCH_ASSOC);
        $mapClientId = isset($uRow['clientId']) && $uRow['clientId'] !== null ? (int) $uRow['clientId'] : 0;

        $stmtMap = $conn->prepare("
            SELECT
                f.fieldId,
                f.farmName,
                f.fieldNum,
                f.fieldLocation,
                f.fieldArea,
                f.fieldVariety,
                f.cropStage,
                f.datePlanted,
                f.estimatedHarvestDate AS dateHarvested,
                f.newPlant,
                f.fieldStatus,
                f.mapVertex,
                d.fieldManager,
                d.soilType,
                d.IrrigationStatus,
                d.farmLat,
                d.farmLong,
                d.farmAttachments
            FROM tblField f
            LEFT JOIN tblFieldDetails d ON d.fieldId = f.fieldId
            WHERE f.clientId = :clientId AND f.isDeleted = 0
            ORDER BY f.fieldId DESC
        ");
        $stmtMap->execute([':clientId' => $mapClientId]);
        $mapFields = $stmtMap->fetchAll(PDO::FETCH_ASSOC);

        foreach ($mapFields as $mf) {
            if (!empty($mf['farmName']) && !in_array($mf['farmName'], $farmNames, true)) {
                $farmNames[] = $mf['farmName'];
            }
        }
    } catch (PDOException $e) {
        $mapFields = [];
    }
}
?>

<style>
    .map-page-shell {
        height: calc(100vh - 109px);
        min-height: 460px;
        overflow: hidden;
    }

    .map-canvas-wrap {
        position: relative;
        width: 100%;
        height: 100%;
        min-height: 540px;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-white);
    }

    #farmMainMap {
        width: 100%;
        height: 100%;
        z-index: 1;
    }

    /* Top-Left Floating Controls (Stacked) */
    .map-float-controls {
        position: absolute;
        top: 12px;
        left: 12px;
        z-index: 500;
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 6px;
        width: 190px;
    }

    .map-float-select,
    .map-float-input {
        width: 100%;
        height: 34px;
        padding: 4px 12px;
        font-size: 12px;
        font-weight: 600;
        color: #FFFFFF;
        background-color: #202123;
        border: 1px solid #383B45;
        border-radius: 10px !important;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.22);
        outline: none;
    }

    .map-float-input {
        font-weight: 500;
    }

    .map-float-select:focus,
    .map-float-input:focus {
        border-color: var(--theme-green);
    }

    /* Top-Right Zoom Controls ([ + ] [ - ]) */
    .map-zoom-controls {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 500;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .map-zoom-btn {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid #383B45;
        background-color: #202123;
        color: #FFFFFF;
        font-size: 16px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.22);
        transition: all 0.15s ease;
    }

    .map-zoom-btn:hover {
        background-color: var(--theme-green);
        color: #FFFFFF;
        border-color: var(--theme-green);
    }

    /* Bottom-Left Map Legend */
    .map-legend-card {
        position: absolute;
        left: 12px;
        bottom: 12px;
        z-index: 500;
        background-color: #202123;
        border: 1px solid #383B45;
        border-radius: 12px;
        padding: 10px 14px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.22);
        min-width: 155px;
    }

    .map-legend-title {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #FFFFFF;
        margin-bottom: 6px;
    }

    .map-legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 500;
        color: #D1D5DB;
        margin-bottom: 4px;
    }

    /* Inverted: White floating controls in Dark Mode */
    :root[data-theme="dark"] .map-float-select,
    :root[data-theme="dark"] .map-float-input,
    :root[data-theme="dark"] .map-zoom-btn,
    :root[data-theme="dark"] .map-legend-card {
        background-color: #FFFFFF;
        color: #111827;
        border-color: #E5E7EB;
    }

    :root[data-theme="dark"] .map-legend-title {
        color: #111827;
    }

    :root[data-theme="dark"] .map-legend-item {
        color: #374151;
    }

    :root[data-theme="dark"] .map-float-input::placeholder {
        color: #6B7280 !important;
    }

    /* Select2 inside Top-Left Map Controls (Inverted Theme) */
    .map-float-controls .select2-container--default .select2-selection--single {
        height: 34px !important;
        background-color: #202123 !important;
        border: 1px solid #383B45 !important;
        border-radius: 10px !important;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.22);
    }

    .map-float-controls .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #FFFFFF !important;
        line-height: 32px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
    }

    .map-float-controls .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 32px !important;
    }

    :root[data-theme="dark"] .map-float-controls .select2-container--default .select2-selection--single {
        background-color: #FFFFFF !important;
        border-color: #E5E7EB !important;
    }

    :root[data-theme="dark"] .map-float-controls .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #111827 !important;
    }

    .map-legend-item:last-child {
        margin-bottom: 0;
    }

    .legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .legend-primary { background-color: var(--color-primary); }
    .legend-success { background-color: var(--color-success); }
    .legend-info    { background-color: var(--color-purple); }
    .legend-warning { background-color: var(--color-warning); }

    /* Right Column: Field Inspector Panel */
    .map-side-card {
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        border-radius: 12px;
        padding: 16px;
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow-y: auto;
    }

    .map-side-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--theme-black);
        margin-bottom: 2px;
    }

    .map-side-sub {
        font-size: 12px;
        color: var(--theme-gray-text);
        margin-bottom: 14px;
    }

    .map-side-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        padding-bottom: 12px;
        margin-bottom: 4px;
        border-bottom: 1px solid var(--theme-gray-border);
    }

    .map-insp-back-btn {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-gray-bg);
        color: var(--theme-black);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        cursor: pointer;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }

    .map-insp-back-btn:hover {
        border-color: var(--theme-green);
        color: var(--theme-green);
        background-color: var(--theme-green-light);
    }

    .map-list-wrap {
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 0;
    }

    .map-list-header {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--theme-green);
        padding-bottom: 8px;
        margin-bottom: 8px;
        border-bottom: 1px solid var(--theme-gray-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .map-list-scroll {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        padding-right: 2px;
    }

    .map-farm-group {
        margin-bottom: 12px;
    }

    .map-farm-group-title {
        font-size: 12px;
        font-weight: 700;
        color: var(--theme-black);
        padding: 4px 6px 6px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .map-farm-thumb {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        overflow: hidden;
        flex-shrink: 0;
        position: relative;
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-gray-border);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--theme-gray-text);
        font-size: 13px;
    }

    .map-farm-thumb img,
    .map-field-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .map-thumb-pin {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background-color: var(--theme-green);
        border: 1.5px solid #FFFFFF;
        box-shadow: 0 0 0 2px rgba(60, 134, 90, 0.35);
    }

    .map-field-thumb {
        width: 40px;
        height: 40px;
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

    .map-field-thumb .leaflet-container {
        width: 100%;
        height: 100%;
        pointer-events: none;
        background: var(--theme-gray-bg);
    }

    .map-field-thumb.empty {
        background-color: var(--theme-gray-bg);
        border: 1px dashed var(--theme-gray-border);
        color: var(--theme-gray-text);
        opacity: 0.65;
        font-size: 15px;
    }

    .map-field-list-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 8px 10px 8px 18px;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.14s ease, border-color 0.14s ease;
        border: 1px solid transparent;
        margin-bottom: 3px;
    }

    .map-field-list-item:hover {
        background-color: var(--theme-gray-bg);
        border-color: var(--theme-gray-border);
    }

    .map-field-list-name {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--theme-black);
    }

    .map-field-list-meta {
        font-size: 11px;
        color: var(--theme-gray-text);
    }

    .map-side-field-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--theme-black);
        line-height: 1.2;
    }

    .map-side-farm-name {
        font-size: 12.5px;
        color: var(--theme-gray-text);
        margin-top: 2px;
    }

    .map-status-pill {
        padding: 3px 10px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
        background-color: var(--color-success);
        color: #FFFFFF;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .map-status-pill.completed {
        background-color: var(--color-primary);
    }

    .map-photo-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
        padding: 12px 0;
        border-bottom: 1px solid var(--theme-gray-border);
        margin-bottom: 12px;
    }

    .map-photo-thumb {
        width: 100%;
        height: 92px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid var(--theme-gray-border);
        transition: transform 0.15s ease;
    }

    .map-photo-thumb:hover {
        transform: scale(1.02);
    }

    .map-photo-placeholder {
        width: 96px;
        height: 96px;
        border-radius: 10px;
        background-color: var(--theme-gray-bg);
        border: 1px dashed var(--theme-gray-border);
        color: var(--theme-gray-text);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        gap: 4px;
        opacity: 0.7;
    }

    .map-side-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: auto;
    }

    .btn-map-outline {
        width: 100%;
        padding: 9px 14px;
        border-radius: 10px;
        border: 1px solid var(--color-success);
        background-color: transparent;
        color: var(--theme-black);
        font-size: 13px;
        font-weight: 600;
        text-align: center;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .btn-map-outline:hover {
        background-color: var(--color-success);
        color: #FFFFFF;
    }

    /* Boundary Edit Panel */
    .edit-circle-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 10px;
    }

    .edit-circle-btn {
        width: 36px;
        height: 36px;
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

    .edit-circle-btn:hover {
        border-color: var(--color-primary);
        color: var(--color-primary);
    }

    .edit-circle-btn.active {
        background-color: var(--color-primary);
        border-color: var(--color-primary);
        color: #FFFFFF;
    }

    .edit-tools-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
        margin-bottom: 14px;
    }

    .edit-tool-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 12px 8px;
        border-radius: 12px;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-gray-bg);
        color: var(--theme-black);
        font-size: 11.5px;
        font-weight: 600;
        text-align: center;
        cursor: pointer;
        transition: all 0.16s ease;
    }

    .edit-tool-icon {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        color: var(--theme-black);
        transition: all 0.16s ease;
    }

    .edit-tool-btn:hover {
        border-color: var(--color-primary);
        transform: translateY(-1px);
    }

    .edit-tool-btn.active {
        background-color: var(--color-primary-soft);
        border-color: var(--color-primary);
        color: var(--color-primary);
    }

    .edit-tool-btn.active .edit-tool-icon {
        background-color: var(--color-primary);
        border-color: var(--color-primary);
        color: #FFFFFF;
    }

    .edit-tool-btn.danger:hover,
    .edit-tool-btn.danger.active {
        background-color: rgba(220, 38, 38, 0.12);
        border-color: #DC2626;
        color: #DC2626;
    }

    .edit-tool-btn.danger.active .edit-tool-icon {
        background-color: #DC2626;
        border-color: #DC2626;
        color: #FFFFFF;
    }

    .geom-box {
        margin: 8px 0 12px;
        padding: 10px 0;
        border-top: 1px solid var(--theme-gray-border);
        border-bottom: 1px solid var(--theme-gray-border);
    }

    .geom-title {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--theme-gray-text);
        margin-bottom: 8px;
    }

    .geom-stats-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
    }

    .geom-stat-card {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 10px;
        border-radius: 10px;
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-gray-border);
    }

    .geom-stat-icon {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background-color: var(--color-primary-soft);
        color: var(--color-primary);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .geom-stat-label {
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        color: var(--theme-gray-text);
        line-height: 1.2;
    }

    .geom-stat-val {
        font-size: 13px;
        font-weight: 700;
        color: var(--theme-black);
        line-height: 1.2;
    }

    .geom-guide-card {
        margin-top: auto;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 12px;
        border: none;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.14), rgba(124, 58, 237, 0.10));
        color: var(--theme-black);
        font-size: 11.5px;
        line-height: 1.4;
    }

    .geom-guide-icon {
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
        box-shadow: 0 3px 8px rgba(37, 99, 235, 0.3);
    }

    .geom-guide-title {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--color-primary);
        margin-bottom: 1px;
    }

    .geom-guide-text {
        font-size: 11.5px;
        font-weight: 500;
        color: var(--theme-black);
    }

    .boundary-vertex-icon {
        width: 12px !important;
        height: 12px !important;
        background-color: #FFFFFF;
        border: 2px solid #111827;
        border-radius: 2px;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.45);
    }

    .boundary-vertex-icon.delete-mode {
        border-color: #DC2626;
        background-color: #FEE2E2;
        cursor: pointer;
    }

    .edge-length-label {
        display: inline-block;
        background: none;
        border: none;
        color: #FFFFFF;
        font-size: 11px;
        font-weight: 400;
        white-space: nowrap;
        pointer-events: none;
        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.9), 0 0 6px rgba(0, 0, 0, 0.65);
        transform-origin: center center;
    }

    .parcel-center-badge {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        transform: translate(-50%, -50%);
        background-color: rgba(17, 24, 39, 0.82);
        color: #FFFFFF;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.25;
        text-align: center;
        white-space: nowrap;
        pointer-events: none;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
    }

    .parcel-center-area {
        font-size: 10.5px;
        font-weight: 400;
        color: rgba(255, 255, 255, 0.85);
    }

    .parcel-cluster-circle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        transform: translate(-50%, -50%);
        background-color: var(--theme-green);
        color: #FFFFFF;
        border: 2.5px solid #FFFFFF;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.4);
        transition: transform 0.15s ease;
    }

    .parcel-cluster-circle:hover {
        transform: translate(-50%, -50%) scale(1.1);
    }

    .parcel-center-badge.is-clickable {
        pointer-events: auto;
        cursor: pointer;
    }

    .map-farm-opt {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        max-width: 100%;
    }

    .map-farm-opt-name {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .map-farm-opt-badge {
        display: inline-flex;
        align-items: center;
        padding: 1px 7px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 600;
        background-color: var(--color-success-soft, rgba(60, 134, 90, 0.16));
        color: var(--theme-green);
        white-space: nowrap;
        flex-shrink: 0;
    }

    .select2-results__option--highlighted .map-farm-opt-badge {
        background-color: rgba(255, 255, 255, 0.22);
        color: #FFFFFF;
    }

    .map-detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid var(--theme-gray-border);
        font-size: 12.5px;
    }

    .map-detail-row:last-child {
        border-bottom: none;
    }

    .map-detail-label {
        color: var(--theme-gray-text);
        font-weight: 500;
    }

    .map-detail-value {
        color: var(--theme-black);
        font-weight: 600;
        text-align: right;
    }

    .map-empty-inspector {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: var(--theme-gray-text);
        opacity: 0.65;
        padding: 24px 12px;
        gap: 8px;
    }

    .map-empty-inspector i {
        font-size: 34px;
    }

    @media (max-width: 991px) {
        .map-page-shell {
            height: auto;
        }
        .map-canvas-wrap {
            height: 460px;
            min-height: 460px;
        }
    }
</style>

<div class="row g-3 map-page-shell">
    <!-- Left Column: Leaflet OpenStreetMap -->
    <div class="col-lg-9 h-100">
        <div class="map-canvas-wrap">
            <!-- Top-Left Floating Controls -->
            <div class="map-float-controls">
                <select id="mapFilterFarm" class="map-float-select" aria-label="Farm">
                    <option value="all" selected>Farm: All</option>
                    <?php foreach ($mapFields as $mf): ?>
                        <option
                            value="<?php echo (int) $mf['fieldId']; ?>"
                            data-farm-name="<?php echo htmlspecialchars($mf['farmName'] ?? ''); ?>"
                            data-field-num="<?php echo htmlspecialchars($mf['fieldNum'] ?? ''); ?>"
                        ><?php echo htmlspecialchars(($mf['farmName'] ?: 'Farm') . (!empty($mf['fieldNum']) ? ' [' . $mf['fieldNum'] . ']' : '')); ?></option>
                    <?php endforeach; ?>
                </select>

                <select id="mapLayerSelect" class="map-float-select" aria-label="Layer">
                    <option value="satellite" selected>Layer: Satellite</option>
                    <option value="street">Layer: Street</option>
                </select>

                <input type="text" id="mapSearchField" class="map-float-input" placeholder="Search Field...">
            </div>

            <!-- Zoom In / Out ([ + ] [ - ]) -->
            <div class="map-zoom-controls">
                <button type="button" id="mapZoomInBtn" class="map-zoom-btn" title="Zoom in">+</button>
                <button type="button" id="mapZoomOutBtn" class="map-zoom-btn" title="Zoom out">&minus;</button>
            </div>

            <!-- Bottom-Left Map Legend -->
            <div class="map-legend-card">
                <div class="map-legend-title">Map Legend</div>
                <div class="map-legend-item">
                    <span class="legend-dot legend-primary"></span>
                    <span>Planting</span>
                </div>
                <div class="map-legend-item">
                    <span class="legend-dot legend-success"></span>
                    <span>Growing</span>
                </div>
                <div class="map-legend-item">
                    <span class="legend-dot legend-info"></span>
                    <span>Ratoon</span>
                </div>
                <div class="map-legend-item">
                    <span class="legend-dot legend-warning"></span>
                    <span>Harvesting</span>
                </div>
            </div>

            <!-- Leaflet Map Container -->
            <div id="farmMainMap"></div>
        </div>
    </div>

    <!-- Right Column: Selected Field Inspector -->
    <div class="col-lg-3 h-100">
        <div class="map-side-card">
            <div id="mapInspectorEmpty" class="map-list-wrap">
                <div class="map-list-header">
                    <span>Farms &amp; Fields</span>
                    <span id="mapListCount" style="font-size: 11px; color: var(--theme-gray-text); font-weight: 600;"></span>
                </div>
                <div id="mapInspectorList" class="map-list-scroll"></div>
            </div>

            <div id="mapInspectorBody" class="d-none d-flex flex-column h-100">
                <div class="map-side-header">
                    <div class="d-flex align-items-center gap-2" style="min-width: 0;">
                        <button type="button" class="map-insp-back-btn" id="btnInspectorBack" title="Back to list">
                            <i class="ph ph-arrow-left"></i>
                        </button>
                        <div style="min-width: 0;">
                            <div class="map-side-field-title text-truncate" id="inspFieldNum">—</div>
                            <div class="map-side-farm-name text-truncate" id="inspFarmName">—</div>
                        </div>
                    </div>
                    <span class="map-status-pill" id="inspStatus">Active</span>
                </div>

                <div class="map-detail-row">
                    <span class="map-detail-label">Area:</span>
                    <span class="map-detail-value" id="inspArea">—</span>
                </div>
                <div class="map-detail-row">
                    <span class="map-detail-label">Variety:</span>
                    <span class="map-detail-value" id="inspVariety">—</span>
                </div>
                <div class="map-detail-row">
                    <span class="map-detail-label">Stage:</span>
                    <span class="map-detail-value" id="inspStage">—</span>
                </div>
                <div class="map-detail-row">
                    <span class="map-detail-label">Manager:</span>
                    <span class="map-detail-value" id="inspManager">—</span>
                </div>
                <div class="map-detail-row">
                    <span class="map-detail-label">Est. Yield:</span>
                    <span class="map-detail-value" id="inspYield">—</span>
                </div>
                <div class="map-detail-row">
                    <span class="map-detail-label">GPS:</span>
                    <span class="map-detail-value" id="inspCoords">—</span>
                </div>

                <div class="map-photo-grid" id="inspPhotos"></div>

                <div class="map-side-actions">
                    <button type="button" class="btn-map-outline" id="btnEditBoundary">Edit Parcel Boundary</button>
                    <button type="button" class="btn-map-outline" id="btnOpenFieldRecord">Open Field Record</button>
                </div>
            </div>

            <!-- Boundary Edit Mode Panel -->
            <div id="mapBoundaryEditor" class="d-none d-flex flex-column h-100">
                <div class="map-side-header">
                    <div>
                        <div class="map-side-field-title" id="editFieldNum">—</div>
                        <div class="map-side-farm-name" id="editFarmName">—</div>
                    </div>
                    <span class="map-status-pill" id="editStatus">Active</span>
                </div>

                <div class="d-flex gap-2 my-2">
                    <button type="button" class="btn btn-gray flex-fill" id="btnCancelBoundaryEdit">Cancel</button>
                    <button type="button" class="btn btn-success flex-fill" id="btnSaveBoundaryEdit">Save</button>
                </div>

                <div class="geom-box">
                    <div class="geom-title">Geometry Status</div>
                    <div class="geom-stats-grid">
                        <div class="geom-stat-card">
                            <span class="geom-stat-icon"><i class="ph ph-polygon"></i></span>
                            <div>
                                <div class="geom-stat-label">Area</div>
                                <div class="geom-stat-val" id="geomAreaText">0.00 ha</div>
                            </div>
                        </div>
                        <div class="geom-stat-card">
                            <span class="geom-stat-icon"><i class="ph ph-ruler"></i></span>
                            <div>
                                <div class="geom-stat-label">Perimeter</div>
                                <div class="geom-stat-val" id="geomPerimeterText">0.00 km</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: var(--theme-gray-text); margin: 4px 0 8px;">Edit Tools</div>

                <div class="edit-circle-bar">
                    <div class="d-flex gap-2">
                        <button type="button" class="edit-circle-btn" id="toolUndoBtn" title="Undo">
                            <i class="ph ph-arrow-u-up-left"></i>
                        </button>
                        <button type="button" class="edit-circle-btn" id="toolRedoBtn" title="Redo">
                            <i class="ph ph-arrow-u-up-right"></i>
                        </button>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="edit-circle-btn active" id="toolMeasureBtn" data-tool="measure" title="Toggle Edge Measurements">
                            <i class="ph ph-ruler"></i>
                        </button>
                        <button type="button" class="edit-circle-btn" id="toolCenterBtn" title="Center on Parcel">
                            <i class="ph ph-crosshair-simple"></i>
                        </button>
                    </div>
                </div>

                <div class="edit-tools-grid">
                    <button type="button" class="edit-tool-btn active" id="toolAddBtn" data-tool="add">
                        <span class="edit-tool-icon"><i class="ph ph-plus"></i></span>
                        <span>Add Vertex</span>
                    </button>
                    <button type="button" class="edit-tool-btn" id="toolAdjustBtn" data-tool="adjust">
                        <span class="edit-tool-icon"><i class="ph ph-arrows-out-cardinal"></i></span>
                        <span>Adjust</span>
                    </button>
                    <button type="button" class="edit-tool-btn danger" id="toolDeleteBtn" data-tool="delete">
                        <span class="edit-tool-icon"><i class="ph ph-trash"></i></span>
                        <span>Delete Vertex</span>
                    </button>
                    <button type="button" class="edit-tool-btn danger" id="toolRedrawBtn" data-tool="redraw">
                        <span class="edit-tool-icon"><i class="ph ph-arrow-clockwise"></i></span>
                        <span>Redraw All</span>
                    </button>
                </div>

                <div class="geom-guide-card">
                    <span class="geom-guide-icon"><i class="ph ph-info"></i></span>
                    <div>
                        <div class="geom-guide-title">Boundary Guide</div>
                        <div class="geom-guide-text" id="geomDeltaText">Click on the map to place at least 3 corners (0 placed).</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    window.addEventListener('DOMContentLoaded', function () {
        if (!window.L) return;

        const fieldsData = <?php echo json_encode($mapFields, JSON_UNESCAPED_UNICODE); ?>;

        const map = L.map('farmMainMap', { zoomControl: false }).setView([10.6765, 122.9509], 11);

        const streetLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxNativeZoom: 19,
            maxZoom: 20,
            attribution: '&copy; OpenStreetMap contributors'
        });

        const satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxNativeZoom: 17,
            maxZoom: 20,
            attribution: '&copy; Esri World Imagery'
        });

        satelliteLayer.addTo(map);

        // Zoom buttons
        document.getElementById('mapZoomInBtn').addEventListener('click', function () {
            map.zoomIn();
        });
        document.getElementById('mapZoomOutBtn').addEventListener('click', function () {
            map.zoomOut();
        });

        // Initialize Select2 (no search bar) on top-left map dropdowns
        if (window.jQuery && $.fn && $.fn.select2) {
            function formatFarmOption(state) {
                if (!state.id || state.id === 'all') return state.text;
                const el = state.element;
                const farmName = el ? (el.getAttribute('data-farm-name') || state.text) : state.text;
                const fieldNum = el ? (el.getAttribute('data-field-num') || '') : '';
                const $wrap = $('<span class="map-farm-opt"></span>');
                $wrap.append($('<span class="map-farm-opt-name"></span>').text(farmName || 'Farm'));
                if (fieldNum) {
                    $wrap.append($('<span class="map-farm-opt-badge"></span>').text(fieldNum));
                }
                return $wrap;
            }

            $('#mapFilterFarm').select2({
                minimumResultsForSearch: Infinity,
                width: '100%',
                templateResult: formatFarmOption,
                templateSelection: formatFarmOption
            });

            $('#mapLayerSelect').select2({
                minimumResultsForSearch: Infinity,
                width: '100%'
            });

            $('#mapLayerSelect').on('change', function () {
                if ($(this).val() === 'satellite') {
                    if (map.hasLayer(streetLayer)) map.removeLayer(streetLayer);
                    if (!map.hasLayer(satelliteLayer)) satelliteLayer.addTo(map);
                } else {
                    if (map.hasLayer(satelliteLayer)) map.removeLayer(satelliteLayer);
                    if (!map.hasLayer(streetLayer)) streetLayer.addTo(map);
                }
            });

            $('#mapFilterFarm').on('change', function () {
                focusFarm($(this).val());
            });
        } else {
            document.getElementById('mapLayerSelect').addEventListener('change', function () {
                if (this.value === 'satellite') {
                    if (map.hasLayer(streetLayer)) map.removeLayer(streetLayer);
                    if (!map.hasLayer(satelliteLayer)) satelliteLayer.addTo(map);
                } else {
                    if (map.hasLayer(satelliteLayer)) map.removeLayer(satelliteLayer);
                    if (!map.hasLayer(streetLayer)) streetLayer.addTo(map);
                }
            });

            document.getElementById('mapFilterFarm').addEventListener('change', function () {
                focusFarm(this.value);
            });
        }

        function getStageLabel(field) {
            let stage = '';
            try {
                const parsed = field.cropStage ? JSON.parse(field.cropStage) : {};
                stage = parsed.stage || '';
            } catch (e) {
                stage = '';
            }
            if (stage) return stage;
            return parseInt(field.newPlant, 10) === 0 ? 'Ratoon' : 'Growing';
        }

        const FIELD_IMG_BASE = '<?php echo WEB_ROOT; ?>assets/images/field/';
        let activeField = null;

        function getStageColor(field) {
            const label = getStageLabel(field).toLowerCase();
            if (label.includes('harvest')) return '#D97706';
            if (label.includes('germination') || label.includes('plant')) return '#2563EB';
            if (label.includes('ratoon') || parseInt(field.newPlant, 10) === 0) return '#7C3AED';
            return '#3C865A';
        }

        function showInspector(field) {
            activeField = field;
            document.getElementById('mapBoundaryEditor').classList.add('d-none');
            document.getElementById('mapInspectorEmpty').classList.add('d-none');
            document.getElementById('mapInspectorBody').classList.remove('d-none');

            // Load saved mapVertex polygon for this field
            boundaryCoords = [];
            try {
                const parsedV = field.mapVertex ? JSON.parse(field.mapVertex) : [];
                if (Array.isArray(parsedV)) {
                    boundaryCoords = parsedV;
                }
            } catch (e) {
                boundaryCoords = [];
            }
            isEditingBoundary = false;
            renderBoundary();
            if (typeof renderAllFieldClusters === 'function') renderAllFieldClusters();

            document.getElementById('inspFieldNum').textContent = field.fieldNum ? ('Field ' + field.fieldNum) : 'Field';
            document.getElementById('inspFarmName').textContent = field.farmName || '—';

            const statusEl = document.getElementById('inspStatus');
            const st = field.fieldStatus || 'Active';
            statusEl.textContent = st;
            statusEl.classList.toggle('completed', st.toLowerCase() === 'completed' || st.toLowerCase() === 'harvested');

            document.getElementById('inspArea').textContent = field.fieldArea ? (Number(field.fieldArea).toFixed(1) + ' Hectares') : '—';
            document.getElementById('inspVariety').textContent = field.fieldVariety || '—';
            document.getElementById('inspStage').textContent = getStageLabel(field);
            document.getElementById('inspManager').textContent = field.fieldManager || '—';
            document.getElementById('inspYield').textContent = field.farmYield ? (Number(field.farmYield).toFixed(1) + ' TC/ha') : '—';
            document.getElementById('inspCoords').textContent = (field.farmLat && field.farmLong)
                ? (Number(field.farmLat).toFixed(4) + '° N, ' + Number(field.farmLong).toFixed(4) + '° E')
                : '—';

            const photosEl = document.getElementById('inspPhotos');
            let files = [];
            try { files = field.farmAttachments ? JSON.parse(field.farmAttachments) : []; } catch (e) { files = []; }

            if (Array.isArray(files) && files.length) {
                photosEl.innerHTML = files.slice(0, 4).map(function (fname) {
                    return '<img src="' + FIELD_IMG_BASE + encodeURIComponent(fname) + '" class="map-photo-thumb js-view-image" alt="Field Photo">';
                }).join('');
            } else {
                photosEl.innerHTML = '<div class="map-photo-placeholder"><i class="ph ph-image" style="font-size: 24px;"></i><span>No Photo</span></div>';
            }
        }

        function focusFarm(fieldIdVal) {
            if (!fieldIdVal || fieldIdVal === 'all') {
                map.flyTo([10.6765, 122.9509], 11, { duration: 1.0 });
                if (typeof renderAllFieldClusters === 'function') renderAllFieldClusters();
                return;
            }
            const match = fieldsData.find(function (f) {
                return String(f.fieldId) === String(fieldIdVal);
            });
            if (match) {
                const info = typeof getFieldCoords === 'function' ? getFieldCoords(match) : null;
                if (info && info.verts.length >= 3) {
                    map.fitBounds(info.verts, { padding: [50, 50], maxZoom: 17 });
                } else {
                    const lat = parseFloat(match.farmLat);
                    const lng = parseFloat(match.farmLong);
                    if (!isNaN(lat) && !isNaN(lng)) {
                        map.flyTo([lat, lng], 16, { duration: 1.2 });
                    }
                }
                showInspector(match);
            }
        }

        function latLngToSatTile(lat, lng, z) {
            const latRad = lat * Math.PI / 180;
            const n = Math.pow(2, z);
            const x = Math.floor((lng + 180) / 360 * n);
            const y = Math.floor((1 - Math.log(Math.tan(latRad) + 1 / Math.cos(latRad)) / Math.PI) / 2 * n);
            return 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/' + z + '/' + y + '/' + x;
        }

        let inspectorMiniMaps = [];

        function renderInspectorList() {
            const listEl = document.getElementById('mapInspectorList');
            const countEl = document.getElementById('mapListCount');
            if (!listEl) return;

            inspectorMiniMaps.forEach(function (m) {
                try { m.remove(); } catch (e) {}
            });
            inspectorMiniMaps = [];

            if (countEl) {
                countEl.textContent = fieldsData.length + (fieldsData.length === 1 ? ' field' : ' fields');
            }

            if (!fieldsData.length) {
                listEl.innerHTML = '<div class="map-empty-inspector"><i class="ph ph-map-pin-area"></i><span style="font-size: 12.5px;">No fields added yet.</span></div>';
                return;
            }

            const grouped = {};
            fieldsData.forEach(function (f) {
                const farm = (f.farmName && f.farmName.trim()) ? f.farmName.trim() : 'Unassigned Farm';
                if (!grouped[farm]) grouped[farm] = [];
                grouped[farm].push(f);
            });

            const polyTargets = [];

            listEl.innerHTML = Object.keys(grouped).sort().map(function (farmName) {
                const groupFields = grouped[farmName];
                // Pick coordinates for Farm thumbnail from first field in group that has lat/lng or vertex
                let farmLat = NaN, farmLng = NaN;
                for (let i = 0; i < groupFields.length; i++) {
                    const gf = groupFields[i];
                    const lt = parseFloat(gf.farmLat), lg = parseFloat(gf.farmLong);
                    if (!isNaN(lt) && !isNaN(lg)) { farmLat = lt; farmLng = lg; break; }
                    try {
                        const v = gf.mapVertex ? JSON.parse(gf.mapVertex) : [];
                        if (Array.isArray(v) && v.length >= 3) { farmLat = v[0][0]; farmLng = v[0][1]; break; }
                    } catch (e) {}
                }
                const farmThumbHtml = (!isNaN(farmLat) && !isNaN(farmLng))
                    ? '<span class="map-farm-thumb"><img src="' + latLngToSatTile(farmLat, farmLng, 13) + '" alt="" loading="lazy"><span class="map-thumb-pin"></span></span>'
                    : '<span class="map-farm-thumb"><i class="ph ph-map-pin"></i></span>';

                const itemsHtml = groupFields.map(function (f) {
                    const areaTxt = f.fieldArea ? (Number(f.fieldArea).toFixed(1) + ' ha') : '—';
                    const stageTxt = getStageLabel(f);

                    let verts = [];
                    try {
                        const parsed = f.mapVertex ? JSON.parse(f.mapVertex) : [];
                        if (Array.isArray(parsed) && parsed.length >= 3) verts = parsed;
                    } catch (e) {}

                    let fieldThumbHtml = '<span class="map-field-thumb empty" title="No boundary plotted"><i class="ph ph-polygon"></i></span>';
                    if (verts.length >= 3) {
                        const thumbId = 'inspListMap_' + f.fieldId;
                        polyTargets.push({ id: thumbId, verts: verts });
                        fieldThumbHtml = '<span class="map-field-thumb" id="' + thumbId + '" title="Boundary plotted"></span>';
                    }

                    return (
                        '<div class="map-field-list-item" data-field-id="' + f.fieldId + '">' +
                            '<div class="d-flex align-items-center gap-2" style="min-width:0; flex:1;">' +
                                fieldThumbHtml +
                                '<div style="min-width:0;">' +
                                    '<div class="map-field-list-name text-truncate">Field ' + String(f.fieldNum || '—').replace(/</g, '&lt;') + '</div>' +
                                    '<div class="map-field-list-meta text-truncate">' + areaTxt + (stageTxt && stageTxt !== '—' ? ' &bull; ' + String(stageTxt).replace(/</g, '&lt;') : '') + '</div>' +
                                '</div>' +
                            '</div>' +
                            '<i class="ph ph-caret-right" style="font-size: 13px; color: var(--theme-gray-text); flex-shrink:0;"></i>' +
                        '</div>'
                    );
                }).join('');

                return (
                    '<div class="map-farm-group">' +
                        '<div class="map-farm-group-title">' +
                            farmThumbHtml +
                            '<span class="text-truncate">' + farmName.replace(/</g, '&lt;') + '</span>' +
                        '</div>' +
                        itemsHtml +
                    '</div>'
                );
            }).join('');

            if (typeof L !== 'undefined' && polyTargets.length) {
                polyTargets.forEach(function (t) {
                    const el = document.getElementById(t.id);
                    if (!el) return;
                    const mini = L.map(el, {
                        zoomControl: false,
                        attributionControl: false,
                        dragging: false,
                        scrollWheelZoom: false,
                        doubleClickZoom: false,
                        boxZoom: false,
                        keyboard: false,
                        touchZoom: false
                    });
                    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                        maxNativeZoom: 17,
                        maxZoom: 20
                    }).addTo(mini);
                    const poly = L.polygon(t.verts, {
                        color: '#22D3EE',
                        weight: 1.5,
                        fillColor: '#3C865A',
                        fillOpacity: 0.45
                    }).addTo(mini);
                    mini.fitBounds(poly.getBounds(), { padding: [4, 4], maxZoom: 17 });
                    inspectorMiniMaps.push(mini);
                });
            }

            listEl.querySelectorAll('.map-field-list-item').forEach(function (item) {
                item.addEventListener('click', function () {
                    const fid = this.getAttribute('data-field-id');
                    if (fid) focusFarm(fid);
                });
            });
        }

        const btnInspectorBack = document.getElementById('btnInspectorBack');
        if (btnInspectorBack) {
            btnInspectorBack.addEventListener('click', function () {
                document.getElementById('mapInspectorBody').classList.add('d-none');
                document.getElementById('mapInspectorEmpty').classList.remove('d-none');
                selectedField = null;
                setTimeout(function () {
                    inspectorMiniMaps.forEach(function (m) { m.invalidateSize(); });
                }, 60);
            });
        }

        renderInspectorList();

        document.getElementById('mapSearchField').addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            if (!q) return;
            const match = fieldsData.find(function (f) {
                const hay = [f.fieldNum, f.farmName, f.fieldLocation, f.fieldVariety].join(' ').toLowerCase();
                return hay.includes(q) && f.farmLat && f.farmLong;
            });
            if (match) {
                const lat = parseFloat(match.farmLat);
                const lng = parseFloat(match.farmLong);
                if (!isNaN(lat) && !isNaN(lng)) {
                    map.flyTo([lat, lng], 16, { duration: 1.0 });
                }
                showInspector(match);
            }
        });
        let isEditingBoundary = false;
        let currentTool = 'add'; // 'adjust' | 'add' | 'delete' | 'measure'
        let boundaryCoords = []; // array of [lat, lng]
        let undoStack = [];
        let redoStack = [];
        let savedCoordsBackup = [];
        let boundaryPolygon = null;
        let vertexMarkers = [];
        let edgeLabelsLayer = null;
        let centerLabelMarker = null;
        let showEdgeMeasurements = true;

        const inspectorBody  = document.getElementById('mapInspectorBody');
        const boundaryEditor = document.getElementById('mapBoundaryEditor');
        const toolButtons    = document.querySelectorAll('.edit-tool-btn[data-tool]');
        const measureBtn     = document.getElementById('toolMeasureBtn');
        measureBtn.classList.add('active');

        function pushUndo() {
            undoStack.push(boundaryCoords.map(function (c) { return [c[0], c[1]]; }));
            if (undoStack.length > 30) undoStack.shift();
            redoStack = [];
        }

        function isPolygonTooSmall() {
            if (boundaryCoords.length < 3) return false;
            const bounds = L.latLngBounds(boundaryCoords);
            const nw = map.latLngToLayerPoint(bounds.getNorthWest());
            const se = map.latLngToLayerPoint(bounds.getSouthEast());
            const pxWidth = Math.abs(se.x - nw.x);
            const pxHeight = Math.abs(se.y - nw.y);
            return pxWidth < 75 || pxHeight < 55;
        }

        // ===== BOUNDARY COLLISION DETECTION =====
        function pointInPolygon(pt, poly) {
            const x = pt[0], y = pt[1];
            let inside = false;
            for (let i = 0, j = poly.length - 1; i < poly.length; j = i++) {
                const xi = poly[i][0], yi = poly[i][1];
                const xj = poly[j][0], yj = poly[j][1];
                const intersect = ((yi > y) !== (yj > y)) && (x < (xj - xi) * (y - yi) / ((yj - yi) || 1e-12) + xi);
                if (intersect) inside = !inside;
            }
            return inside;
        }

        function ccw(A, B, C) {
            return (C[1] - A[1]) * (B[0] - A[0]) > (B[1] - A[1]) * (C[0] - A[0]);
        }

        function segmentsIntersect(A, B, C, D) {
            return (ccw(A, C, D) !== ccw(B, C, D)) && (ccw(A, B, C) !== ccw(A, B, D));
        }

        function polygonsCollide(candidate, other) {
            if (!candidate.length || other.length < 3) return false;
            // 1. Any candidate vertex inside other polygon
            for (let i = 0; i < candidate.length; i++) {
                if (pointInPolygon(candidate[i], other)) return true;
            }
            // 2. If candidate has >= 3 vertices, check if any other vertex is inside candidate
            if (candidate.length >= 3) {
                for (let j = 0; j < other.length; j++) {
                    if (pointInPolygon(other[j], candidate)) return true;
                }
            }
            // 3. Any edge of candidate intersects any edge of other
            if (candidate.length >= 2) {
                const cEdges = candidate.length >= 3 ? candidate.length : candidate.length - 1;
                for (let i = 0; i < cEdges; i++) {
                    const a1 = candidate[i];
                    const a2 = candidate[(i + 1) % candidate.length];
                    for (let j = 0; j < other.length; j++) {
                        const b1 = other[j];
                        const b2 = other[(j + 1) % other.length];
                        if (segmentsIntersect(a1, a2, b1, b2)) return true;
                    }
                }
            }
            return false;
        }

        function findCollidingField(candidateCoords) {
            for (let i = 0; i < fieldsData.length; i++) {
                const f = fieldsData[i];
                if (activeField && String(f.fieldId) === String(activeField.fieldId)) continue;
                const info = typeof getFieldCoords === 'function' ? getFieldCoords(f) : null;
                if (!info || info.verts.length < 3) continue;
                if (polygonsCollide(candidateCoords, info.verts)) {
                    return f;
                }
            }
            return null;
        }

        function renderCenterLabel() {
            if (centerLabelMarker) {
                map.removeLayer(centerLabelMarker);
                centerLabelMarker = null;
            }
            if (boundaryCoords.length < 3 || !activeField) return;

            const center = L.latLngBounds(boundaryCoords).getCenter();
            const areaHa = computeAreaHectares(boundaryCoords);
            const fieldLabel = activeField.fieldNum ? ('Field ' + activeField.fieldNum) : 'Field';
            const tooSmall = !isEditingBoundary && isPolygonTooSmall();

            const badgeHtml = tooSmall
                ? '<span class="parcel-center-badge"><span>' + fieldLabel + '</span></span>'
                : '<span class="parcel-center-badge"><span>' + fieldLabel + '</span><span class="parcel-center-area">' + areaHa.toFixed(1) + ' ha</span></span>';

            const centerIcon = L.divIcon({
                className: '',
                html: badgeHtml,
                iconSize: [0, 0],
                iconAnchor: [0, 0]
            });

            centerLabelMarker = L.marker(center, { icon: centerIcon, interactive: false }).addTo(map);
        }

        function renderEdgeLabels() {
            if (edgeLabelsLayer) {
                map.removeLayer(edgeLabelsLayer);
                edgeLabelsLayer = null;
            }
            if (!showEdgeMeasurements || boundaryCoords.length < 2) return;
            if (!isEditingBoundary && isPolygonTooSmall()) return;

            edgeLabelsLayer = L.layerGroup().addTo(map);
            const count = boundaryCoords.length;
            const edges = count > 2 ? count : count - 1;

            for (let i = 0; i < edges; i++) {
                const p1 = boundaryCoords[i];
                const p2 = boundaryCoords[(i + 1) % count];
                const midLat = (p1[0] + p2[0]) / 2;
                const midLng = (p1[1] + p2[1]) / 2;
                const meters = map.distance(L.latLng(p1[0], p1[1]), L.latLng(p2[0], p2[1]));
                const text = meters >= 1000 ? (meters / 1000).toFixed(2) + ' km' : Math.round(meters) + ' m';

                const pt1 = map.latLngToLayerPoint(L.latLng(p1[0], p1[1]));
                const pt2 = map.latLngToLayerPoint(L.latLng(p2[0], p2[1]));
                let angle = Math.atan2(pt2.y - pt1.y, pt2.x - pt1.x) * (180 / Math.PI);
                if (angle > 90 || angle < -90) angle += 180;

                const labelIcon = L.divIcon({
                    className: '',
                    html: '<span class="edge-length-label" style="transform: translate(-50%, -115%) rotate(' + angle.toFixed(1) + 'deg);">' + text + '</span>',
                    iconSize: [0, 0],
                    iconAnchor: [0, 0]
                });
                L.marker([midLat, midLng], { icon: labelIcon, interactive: false }).addTo(edgeLabelsLayer);
            }
        }

        function setActiveTool(tool) {
            currentTool = tool;
            toolButtons.forEach(function (b) {
                if (b.getAttribute('data-tool') === 'measure') return;
                b.classList.toggle('active', b.getAttribute('data-tool') === tool);
            });
            document.getElementById('farmMainMap').style.cursor = (tool === 'add') ? 'crosshair' : '';
            renderBoundary();
        }

        // Spherical geodesic area in hectares
        function computeAreaHectares(latlngs) {
            if (latlngs.length < 3) return 0;
            const R = 6378137;
            let area = 0;
            for (let i = 0; i < latlngs.length; i++) {
                const p1 = latlngs[i];
                const p2 = latlngs[(i + 1) % latlngs.length];
                const lat1 = p1[0] * Math.PI / 180;
                const lat2 = p2[0] * Math.PI / 180;
                const dLon = (p2[1] - p1[1]) * Math.PI / 180;
                area += dLon * (2 + Math.sin(lat1) + Math.sin(lat2));
            }
            area = Math.abs(area * R * R / 2.0);
            return area / 10000; // m^2 to hectares
        }

        function computePerimeterKm(latlngs) {
            if (latlngs.length < 2) return 0;
            let dist = 0;
            for (let i = 0; i < latlngs.length; i++) {
                const p1 = L.latLng(latlngs[i][0], latlngs[i][1]);
                const p2 = L.latLng(latlngs[(i + 1) % latlngs.length][0], latlngs[(i + 1) % latlngs.length][1]);
                if (latlngs.length > 2 || i < latlngs.length - 1) {
                    dist += map.distance(p1, p2);
                }
            }
            return dist / 1000;
        }

        function updateGeometryStatus() {
            const areaHa = computeAreaHectares(boundaryCoords);
            const perimKm = computePerimeterKm(boundaryCoords);
            document.getElementById('geomAreaText').textContent = areaHa.toFixed(2) + ' ha';
            document.getElementById('geomPerimeterText').textContent = perimKm.toFixed(2) + ' km';

            const deltaEl = document.getElementById('geomDeltaText');
            if (boundaryCoords.length < 3) {
                deltaEl.textContent = 'Click on the map to place at least 3 corners (' + boundaryCoords.length + ' placed).';
            } else if (activeField && activeField.fieldArea) {
                const diff = areaHa - parseFloat(activeField.fieldArea);
                const sign = diff >= 0 ? '+' : '';
                deltaEl.textContent = 'Area Changed: ' + sign + diff.toFixed(2) + ' ha';
            } else {
                deltaEl.textContent = boundaryCoords.length + ' vertices placed.';
            }
        }

        function clearVertexMarkers() {
            vertexMarkers.forEach(function (m) { map.removeLayer(m); });
            vertexMarkers = [];
        }

        function renderBoundary() {
            clearVertexMarkers();
            if (boundaryPolygon) {
                map.removeLayer(boundaryPolygon);
                boundaryPolygon = null;
            }

            const fillColor = activeField ? getStageColor(activeField) : '#3C865A';
            const tooSmall = !isEditingBoundary && isPolygonTooSmall();

            if (boundaryCoords.length >= 2 && !tooSmall) {
                boundaryPolygon = L.polygon(boundaryCoords, {
                    color: '#22D3EE',
                    weight: 2.5,
                    fillColor: fillColor,
                    fillOpacity: 0.35
                }).addTo(map);
            }

            if (isEditingBoundary) {
                boundaryCoords.forEach(function (coord, idx) {
                    const icon = L.divIcon({
                        className: 'boundary-vertex-icon' + (currentTool === 'delete' ? ' delete-mode' : ''),
                        iconSize: [12, 12],
                        iconAnchor: [6, 6]
                    });

                    const m = L.marker(coord, {
                        icon: icon,
                        draggable: currentTool === 'adjust'
                    }).addTo(map);

                    let lastValidCoord = [coord[0], coord[1]];

                    m.on('dragstart', function () {
                        pushUndo();
                        lastValidCoord = [boundaryCoords[idx][0], boundaryCoords[idx][1]];
                    });

                    m.on('drag', function (ev) {
                        const pos = ev.target.getLatLng();
                        const candidate = boundaryCoords.map(function (c, i) {
                            return i === idx ? [pos.lat, pos.lng] : [c[0], c[1]];
                        });
                        if (findCollidingField(candidate)) {
                            ev.target.setLatLng(lastValidCoord);
                            return;
                        }
                        lastValidCoord = [pos.lat, pos.lng];
                        boundaryCoords[idx] = [pos.lat, pos.lng];
                        if (boundaryPolygon) boundaryPolygon.setLatLngs(boundaryCoords);
                        renderEdgeLabels();
                        renderCenterLabel();
                        updateGeometryStatus();
                    });

                    m.on('click', function (ev) {
                        L.DomEvent.stopPropagation(ev);
                        if (currentTool === 'delete') {
                            pushUndo();
                            boundaryCoords.splice(idx, 1);
                            renderBoundary();
                        }
                    });

                    vertexMarkers.push(m);
                });
            }

            renderEdgeLabels();
            renderCenterLabel();
            updateGeometryStatus();
        }

        map.on('click', function (e) {
            if (!isEditingBoundary || currentTool !== 'add') return;
            const candidate = boundaryCoords.concat([[e.latlng.lat, e.latlng.lng]]);
            const hit = findCollidingField(candidate);
            if (hit) {
                const lbl = hit.fieldNum ? ('Field ' + hit.fieldNum) : (hit.farmName || 'another field');
                if (typeof showAlert === 'function') {
                    showAlert('warning', 'Boundary Overlap', 'Cannot place vertex overlapping ' + lbl + '.');
                }
                return;
            }
            pushUndo();
            boundaryCoords.push([e.latlng.lat, e.latlng.lng]);
            renderBoundary();
        });

        document.getElementById('btnEditBoundary').addEventListener('click', function () {
            if (!activeField) return;
            isEditingBoundary = true;
            savedCoordsBackup = boundaryCoords.map(function (c) { return [c[0], c[1]]; });

            document.getElementById('editFieldNum').textContent = activeField.fieldNum ? ('Field ' + activeField.fieldNum) : 'Field';
            document.getElementById('editFarmName').textContent = activeField.farmName || '—';
            document.getElementById('editStatus').textContent = activeField.fieldStatus || 'Active';

            inspectorBody.classList.add('d-none');
            boundaryEditor.classList.remove('d-none');

            setActiveTool(boundaryCoords.length >= 3 ? 'adjust' : 'add');
        });

        document.getElementById('btnCancelBoundaryEdit').addEventListener('click', function () {
            isEditingBoundary = false;
            boundaryCoords = savedCoordsBackup.map(function (c) { return [c[0], c[1]]; });
            document.getElementById('farmMainMap').style.cursor = '';
            boundaryEditor.classList.add('d-none');
            inspectorBody.classList.remove('d-none');
            renderBoundary();
        });

        document.getElementById('btnSaveBoundaryEdit').addEventListener('click', function () {
            if (!activeField) return;
            const saveBtn = this;
            saveBtn.disabled = true;
            const origText = saveBtn.textContent;
            saveBtn.textContent = 'Saving...';

            const fd = new FormData();
            fd.append('fieldId', activeField.fieldId);
            fd.append('mapVertex', JSON.stringify(boundaryCoords));

            fetch('<?php echo WEB_ROOT; ?>farm/api/save-boundary.php', {
                method: 'POST',
                body: fd
            })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.status === 'success') {
                        activeField.mapVertex = JSON.stringify(boundaryCoords);
                        isEditingBoundary = false;
                        document.getElementById('farmMainMap').style.cursor = '';
                        boundaryEditor.classList.add('d-none');
                        inspectorBody.classList.remove('d-none');
                        renderBoundary();
                        showAlert('success', 'Saved', res.message);
                    } else {
                        showAlert('danger', 'Error', res.message || 'Failed to save boundary.');
                    }
                })
                .catch(function () {
                    showAlert('danger', 'Error', 'Something went wrong while saving boundary.');
                })
                .finally(function () {
                    saveBtn.disabled = false;
                    saveBtn.textContent = origText;
                });
        });

        document.getElementById('toolAdjustBtn').addEventListener('click', function () { setActiveTool('adjust'); });
        document.getElementById('toolAddBtn').addEventListener('click', function () { setActiveTool('add'); });
        document.getElementById('toolDeleteBtn').addEventListener('click', function () { setActiveTool('delete'); });
        document.getElementById('toolMeasureBtn').addEventListener('click', function () {
            showEdgeMeasurements = !showEdgeMeasurements;
            measureBtn.classList.toggle('active', showEdgeMeasurements);
            renderEdgeLabels();
        });
        document.getElementById('toolRedrawBtn').addEventListener('click', function () {
            pushUndo();
            boundaryCoords = [];
            setActiveTool('add');
        });
        document.getElementById('toolUndoBtn').addEventListener('click', function () {
            if (!undoStack.length) return;
            redoStack.push(boundaryCoords.map(function (c) { return [c[0], c[1]]; }));
            boundaryCoords = undoStack.pop();
            renderBoundary();
        });
        document.getElementById('toolRedoBtn').addEventListener('click', function () {
            if (!redoStack.length) return;
            undoStack.push(boundaryCoords.map(function (c) { return [c[0], c[1]]; }));
            boundaryCoords = redoStack.pop();
            renderBoundary();
        });
        document.getElementById('toolCenterBtn').addEventListener('click', function () {
            if (boundaryCoords.length >= 2) {
                map.fitBounds(boundaryCoords, { padding: [40, 40], maxZoom: 17 });
            } else if (activeField && activeField.farmLat && activeField.farmLong) {
                map.flyTo([parseFloat(activeField.farmLat), parseFloat(activeField.farmLong)], 16, { duration: 0.8 });
            }
        });

        document.getElementById('btnOpenFieldRecord').addEventListener('click', function () {
            if (activeField && typeof window.openFieldRecordModal === 'function') {
                window.openFieldRecordModal(activeField);
            }
        });

        let allFieldsLayer = L.layerGroup().addTo(map);

        function getFieldCoords(field) {
            if (field && field.mapVertex) {
                try {
                    const parsed = JSON.parse(field.mapVertex);
                    if (Array.isArray(parsed) && parsed.length >= 3) {
                        return { verts: parsed, center: L.latLngBounds(parsed).getCenter() };
                    }
                } catch (e) {}
            }
            return null;
        }

        function renderAllFieldClusters() {
            allFieldsLayer.clearLayers();

            const farmFilter = document.getElementById('mapFilterFarm') ? document.getElementById('mapFilterFarm').value : 'all';
            const visibleItems = [];

            fieldsData.forEach(function (field) {
                if (!isEditingBoundary && farmFilter && farmFilter !== 'all' && String(field.fieldId) !== String(farmFilter)) return;
                const info = getFieldCoords(field);
                if (!info) return;
                const pt = map.latLngToLayerPoint(info.center);
                visibleItems.push({ field: field, verts: info.verts, center: info.center, pt: pt });
            });

            // Group colliding items within 56px screen radius
            const CLUSTER_RADIUS = 56;
            const visited = new Array(visibleItems.length).fill(false);
            const clusters = [];

            for (let i = 0; i < visibleItems.length; i++) {
                if (visited[i]) continue;
                visited[i] = true;
                const group = [visibleItems[i]];
                for (let j = i + 1; j < visibleItems.length; j++) {
                    if (visited[j]) continue;
                    const dx = visibleItems[i].pt.x - visibleItems[j].pt.x;
                    const dy = visibleItems[i].pt.y - visibleItems[j].pt.y;
                    if (Math.hypot(dx, dy) < CLUSTER_RADIUS) {
                        visited[j] = true;
                        group.push(visibleItems[j]);
                    }
                }
                clusters.push(group);
            }

            clusters.forEach(function (group) {
                if (group.length > 1) {
                    // Hide activeField's individual center badge if it's part of a colliding cluster
                    if (activeField && centerLabelMarker && group.some(function (g) { return String(g.field.fieldId) === String(activeField.fieldId); })) {
                        map.removeLayer(centerLabelMarker);
                        centerLabelMarker = null;
                    }

                    let sumLat = 0, sumLng = 0;
                    group.forEach(function (g) {
                        sumLat += g.center.lat;
                        sumLng += g.center.lng;
                    });
                    const avgCenter = L.latLng(sumLat / group.length, sumLng / group.length);

                    const clusterIcon = L.divIcon({
                        className: '',
                        html: '<span class="parcel-cluster-circle" title="' + group.length + ' fields">' + group.length + '</span>',
                        iconSize: [0, 0],
                        iconAnchor: [0, 0]
                    });

                    const marker = L.marker(avgCenter, { icon: clusterIcon }).addTo(allFieldsLayer);
                    marker.on('click', function () {
                        const bounds = L.latLngBounds(group.map(function (g) { return g.center; }));
                        const sw = bounds.getSouthWest();
                        const ne = bounds.getNorthEast();
                        const sameSpot = map.distance(sw, ne) < 5;
                        if (!sameSpot && map.getZoom() < 18) {
                            map.fitBounds(bounds, { padding: [60, 60], maxZoom: 18 });
                        } else {
                            // Exact same position: cycle/open first field or show popup list
                            const html = group.map(function (g) {
                                const lbl = g.field.fieldNum ? ('Field ' + g.field.fieldNum) : (g.field.farmName || 'Field');
                                return '<div style="padding:3px 0;"><a href="#" class="js-cluster-pick" data-farm-id="' + g.field.fieldId + '" style="font-weight:600;color:#3C865A;text-decoration:none;">' + lbl + '</a>' + (g.field.farmName ? ' <span style="opacity:.7;font-size:11px;">(' + g.field.farmName + ')</span>' : '') + '</div>';
                            }).join('');
                            marker.bindPopup(html).openPopup();
                            setTimeout(function () {
                                document.querySelectorAll('.js-cluster-pick').forEach(function (a) {
                                    a.addEventListener('click', function (ev) {
                                        ev.preventDefault();
                                        const fid = this.getAttribute('data-farm-id');
                                        const picked = fieldsData.find(function (f) { return String(f.fieldId) === String(fid); });
                                        if (picked) {
                                            map.closePopup();
                                            showInspector(picked);
                                        }
                                    });
                                });
                            }, 50);
                        }
                    });
                } else {
                    const item = group[0];
                    // Skip activeField since renderBoundary() already renders it
                    if (activeField && String(item.field.fieldId) === String(activeField.fieldId)) return;

                    const fieldLabel = item.field.fieldNum ? ('Field ' + item.field.fieldNum) : 'Field';
                    let tooSmall = true;
                    let areaHa = item.field.fieldArea ? Number(item.field.fieldArea) : 0;

                    if (item.verts.length >= 3) {
                        const b = L.latLngBounds(item.verts);
                        const nw = map.latLngToLayerPoint(b.getNorthWest());
                        const se = map.latLngToLayerPoint(b.getSouthEast());
                        tooSmall = !isEditingBoundary && (Math.abs(se.x - nw.x) < 75 || Math.abs(se.y - nw.y) < 55);
                        areaHa = computeAreaHectares(item.verts);
                        if (!tooSmall) {
                            const poly = L.polygon(item.verts, {
                                color: isEditingBoundary ? '#F59E0B' : '#22D3EE',
                                weight: 2,
                                dashArray: isEditingBoundary ? '4 4' : null,
                                fillColor: getStageColor(item.field),
                                fillOpacity: isEditingBoundary ? 0.2 : 0.3
                            }).addTo(allFieldsLayer);
                            if (!isEditingBoundary) {
                                poly.on('click', function () { showInspector(item.field); });
                            }
                        }
                    }

                    const badgeHtml = tooSmall
                        ? '<span class="parcel-center-badge is-clickable"><span>' + fieldLabel + '</span></span>'
                        : '<span class="parcel-center-badge is-clickable"><span>' + fieldLabel + '</span><span class="parcel-center-area">' + areaHa.toFixed(1) + ' ha</span></span>';

                    const icon = L.divIcon({
                        className: '',
                        html: badgeHtml,
                        iconSize: [0, 0],
                        iconAnchor: [0, 0]
                    });
                    const m = L.marker(item.center, { icon: icon }).addTo(allFieldsLayer);
                    m.on('click', function () { showInspector(item.field); });
                }
            });
        }

        map.on('zoomend moveend', function () {
            if (boundaryCoords.length >= 2) {
                renderBoundary();
            }
            renderAllFieldClusters();
        });

        setTimeout(function () {
            map.invalidateSize();
            renderAllFieldClusters();
        }, 150);
    });
</script>

<?php include __DIR__ . '/modal/field-record.php'; ?>
