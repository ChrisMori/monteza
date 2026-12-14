<!-- Field Record Modal -->
<style>
    #fieldRecordModal .modal-content {
        background-color: var(--theme-white);
        color: var(--theme-black);
        border: 1px solid var(--theme-gray-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .fr-modal-top {
        padding: 18px 20px 0;
        border-bottom: 1px solid var(--theme-gray-border);
        background-color: var(--theme-white);
    }

    .fr-modal-title-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 4px;
    }

    .fr-modal-title {
        font-size: 19px;
        font-weight: 700;
        color: var(--theme-black);
        line-height: 1.25;
    }

    .fr-modal-sub {
        font-size: 13px;
        color: var(--theme-gray-text);
        margin-bottom: 14px;
    }

    .fr-nav-tabs {
        display: flex;
        gap: 8px;
        border-bottom: none;
    }

    .fr-tab-btn {
        padding: 9px 22px;
        border: 1px solid var(--theme-gray-border);
        border-bottom: none;
        border-radius: 8px 8px 0 0;
        background-color: var(--theme-gray-bg);
        color: var(--theme-gray-text);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .fr-tab-btn:hover {
        color: var(--theme-black);
    }

    .fr-tab-btn.active {
        background-color: var(--theme-green);
        border-color: var(--theme-green);
        color: #FFFFFF;
    }

    .fr-section {
        margin-bottom: 18px;
    }

    .fr-section:last-child {
        margin-bottom: 0;
    }

    .fr-section-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--theme-black);
        margin-bottom: 10px;
    }

    .fr-stats-row {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px 20px;
    }

    .fr-stat-label {
        font-size: 12px;
        color: var(--theme-gray-text);
        margin-bottom: 2px;
    }

    .fr-stat-val {
        font-size: 14px;
        font-weight: 700;
        color: var(--theme-black);
    }

    .fr-attr-list {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .fr-attr-row {
        display: grid;
        grid-template-columns: 145px minmax(0, 1fr);
        gap: 10px;
        font-size: 13px;
        line-height: 1.4;
    }

    .fr-summary-split {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr);
        gap: 20px;
        align-items: start;
    }

    .fr-summary-right {
        border-left: 1px solid var(--theme-gray-border);
        padding-left: 20px;
    }

    .fr-chart-wrap {
        width: 100%;
        margin-bottom: 12px;
    }

    .fr-chart-svg {
        width: 100%;
        height: auto;
        display: block;
    }

    .fr-history-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11.5px;
    }

    .fr-history-table th {
        text-align: left;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: var(--theme-gray-text);
        padding: 6px 4px;
        border-bottom: 1px solid var(--theme-gray-border);
        white-space: nowrap;
    }

    .fr-history-table td {
        padding: 6px 4px;
        color: var(--theme-black);
        border-bottom: 1px solid var(--theme-gray-border);
        white-space: nowrap;
    }

    .fr-history-table tr:last-child td {
        border-bottom: none;
    }

    .fr-act-status {
        margin-bottom: 16px;
    }

    .fr-act-status-label {
        font-size: 12px;
        color: var(--theme-gray-text);
        margin-bottom: 2px;
    }

    .fr-act-status-val {
        font-size: 14px;
        font-weight: 700;
        color: var(--theme-green);
    }

    .fr-act-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12.5px;
    }

    .fr-act-table th {
        text-align: left;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: var(--theme-gray-text);
        padding: 8px 10px;
        border-bottom: 1px solid var(--theme-gray-border);
        white-space: nowrap;
    }

    .fr-act-table td {
        padding: 9px 10px;
        color: var(--theme-black);
        border-bottom: 1px solid var(--theme-gray-border);
        white-space: nowrap;
    }

    .fr-act-table tr:last-child td {
        border-bottom: none;
    }

    .fr-docs-layout {
        display: flex;
        align-items: flex-start;
        gap: 20px;
        flex-wrap: wrap;
    }

    .fr-photos-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
        flex: 1;
        min-width: 240px;
    }

    .fr-photo-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
    }

    .fr-photo-card img {
        width: 100%;
        aspect-ratio: 4 / 3;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid var(--theme-gray-border);
        cursor: zoom-in;
    }

    .fr-photo-caption {
        font-size: 11px;
        color: var(--theme-gray-text);
        text-align: center;
    }

    .fr-doc-links {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 190px;
    }

    .fr-doc-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        font-weight: 500;
        color: var(--theme-green);
        text-decoration: none !important;
        cursor: pointer;
    }

    .fr-doc-link:hover {
        opacity: 0.8;
        text-decoration: none !important;
    }

    @media (max-width: 768px) {
        .fr-summary-split {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .fr-summary-right {
            border-left: none;
            border-top: 1px solid var(--theme-gray-border);
            padding-left: 0;
            padding-top: 16px;
        }
    }

    .fr-attr-label {
        color: var(--theme-gray-text);
    }

    .fr-attr-val {
        color: var(--theme-black);
        font-weight: 500;
        word-break: break-word;
    }

    .fr-map-snippet-wrap {
        position: relative;
        width: 100%;
        height: 210px;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-gray-bg);
    }

    .fr-map-snippet-canvas {
        width: 100%;
        height: 100%;
    }

    .fr-map-snippet-loader {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: var(--theme-gray-bg);
        z-index: 500;
        transition: opacity 0.2s ease;
    }

    .fr-map-snippet-loader.hidden {
        opacity: 0;
        pointer-events: none;
    }

    .fr-map-snippet-spinner {
        width: 22px;
        height: 22px;
        border: 2.5px solid var(--theme-gray-border);
        border-top-color: var(--theme-green);
        border-radius: 50%;
        animation: frSpin 0.7s linear infinite;
    }

    @keyframes frSpin {
        to { transform: rotate(360deg); }
    }

    .fr-map-snippet-empty {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        font-size: 11.5px;
        color: var(--theme-gray-text);
        background-color: var(--theme-gray-bg);
        z-index: 501;
    }

    @media (max-width: 600px) {
        .fr-stats-row {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .fr-attr-row {
            grid-template-columns: 130px minmax(0, 1fr);
        }
    }
</style>

<div class="modal fade" id="fieldRecordModal" tabindex="-1" aria-labelledby="fieldRecordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="fr-modal-top">
                <div class="fr-modal-title-row">
                    <div class="fr-modal-title" id="fieldRecordModalLabel">Field Record: <span id="frFieldTitle">—</span></div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="fr-modal-sub" id="frFieldSubtitle">—</div>

                <div class="fr-nav-tabs" role="tablist">
                    <button type="button" class="fr-tab-btn active" id="frTabSummaryBtn" data-fr-tab="summary">Summary</button>
                    <button type="button" class="fr-tab-btn" id="frTabActivitiesBtn" data-fr-tab="activities">Activities &amp; Inputs</button>
                </div>
            </div>

            <div class="modal-body p-4">
                <!-- Tab 1: Summary (Text Label & Title Only) -->
                <div id="frPaneSummary" data-fr-pane="summary">
                    <!-- Header Stats -->
                    <div class="fr-section">
                        <div class="fr-section-title">Header Stats</div>
                        <div class="fr-stats-row">
                            <div>
                                <div class="fr-stat-label">Est. Yield:</div>
                                <div class="fr-stat-val" id="frSumEstYield">--</div>
                            </div>
                            <div>
                                <div class="fr-stat-label">Actual Yield:</div>
                                <div class="fr-stat-val" id="frSumActualYield">--</div>
                            </div>
                            <div>
                                <div class="fr-stat-label">LKG Result:</div>
                                <div class="fr-stat-val" id="frSumLkg">--</div>
                            </div>
                        </div>
                    </div>

                    <!-- Two-Column Split: Key Attributes (Left) + Parcel Map Snippet (Right) -->
                    <div class="fr-summary-split fr-section">
                        <!-- Key Attributes -->
                        <div>
                            <div class="fr-section-title">Key Attributes</div>
                            <div class="fr-attr-list">
                                <div class="fr-attr-row">
                                    <span class="fr-attr-label">Farm:</span>
                                    <span class="fr-attr-val" id="frSumFarm">—</span>
                                </div>
                                <div class="fr-attr-row">
                                    <span class="fr-attr-label">Manager:</span>
                                    <span class="fr-attr-val" id="frSumManager">—</span>
                                </div>
                                <div class="fr-attr-row">
                                    <span class="fr-attr-label">Variety:</span>
                                    <span class="fr-attr-val" id="frSumVariety">—</span>
                                </div>
                                <div class="fr-attr-row">
                                    <span class="fr-attr-label">Planting Date:</span>
                                    <span class="fr-attr-val" id="frSumPlanted">—</span>
                                </div>
                                <div class="fr-attr-row">
                                    <span class="fr-attr-label">Harvest Date (Est.):</span>
                                    <span class="fr-attr-val" id="frSumHarvested">—</span>
                                </div>
                                <div class="fr-attr-row">
                                    <span class="fr-attr-label">Soil Type:</span>
                                    <span class="fr-attr-val" id="frSumSoil">—</span>
                                </div>
                                <div class="fr-attr-row">
                                    <span class="fr-attr-label">Irrigation:</span>
                                    <span class="fr-attr-val" id="frSumIrrigation">—</span>
                                </div>
                                <div class="fr-attr-row">
                                    <span class="fr-attr-label">GPS:</span>
                                    <span class="fr-attr-val" id="frSumGps">—</span>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Parcel Map Snippet -->
                        <div class="fr-summary-right">
                            <div class="fr-section-title">Parcel Map Snippet</div>
                            <div class="fr-map-snippet-wrap">
                                <div class="fr-map-snippet-canvas" id="frSnippetMap"></div>
                                <div class="fr-map-snippet-loader" id="frSnippetLoader">
                                    <div class="fr-map-snippet-spinner"></div>
                                </div>
                                <div class="fr-map-snippet-empty d-none" id="frSnippetEmpty">
                                    <i class="ph ph-polygon" style="font-size: 22px; opacity: 0.6;"></i>
                                    <span>No boundary saved</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Full-Width Yield History Graph -->
                    <div class="fr-section" style="border-top: 1px solid var(--theme-gray-border); padding-top: 16px;">
                        <div class="fr-section-title">Yield History</div>
                        <div class="fr-chart-wrap" id="frYieldChartWrap"></div>
                    </div>
                </div>

                <!-- Tab 2: Activities & Inputs -->
                <div id="frPaneActivities" class="d-none" data-fr-pane="activities">
                    <!-- Single Status -->
                    <div class="fr-act-status">
                        <div class="fr-act-status-label">Status:</div>
                        <div class="fr-act-status-val" id="frActStatusVal">—</div>
                    </div>

                    <!-- Activities & Inputs Table -->
                    <div class="fr-section">
                        <div style="overflow-x: auto;">
                            <table class="fr-act-table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Activity / Input</th>
                                        <th>Quantity</th>
                                        <th>Cost (&#8369;)</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody id="frActivitiesBody"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Documents & Photos -->
                    <div class="fr-section">
                        <div class="fr-section-title">Documents &amp; Photos</div>
                        <div class="fr-docs-layout">
                            <div class="fr-photos-grid" id="frActPhotosGrid"></div>
                            <div class="fr-doc-links">
                                <a href="javascript:void(0)" class="fr-doc-link"><i class="ph ph-file-pdf"></i><span>Soil Analysis Report (2026)</span></a>
                                <a href="javascript:void(0)" class="fr-doc-link"><i class="ph ph-file-pdf"></i><span>Farm Plan Map (PDF)</span></a>
                                <a href="javascript:void(0)" class="fr-doc-link"><i class="ph ph-file-pdf"></i><span>Fertilizer Recommendation (PDF)</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const tabBtns = document.querySelectorAll('#fieldRecordModal [data-fr-tab]');
        const panes   = document.querySelectorAll('#fieldRecordModal [data-fr-pane]');
        let currentRecordField = null;
        let frSnippetMapInstance = null;

        function destroySnippetMap() {
            if (frSnippetMapInstance) {
                frSnippetMapInstance.remove();
                frSnippetMapInstance = null;
            }
        }

        function renderSnippetMap(field) {
            destroySnippetMap();
            const mapEl    = document.getElementById('frSnippetMap');
            const loaderEl = document.getElementById('frSnippetLoader');
            const emptyEl  = document.getElementById('frSnippetEmpty');
            if (!mapEl || !window.L) return;

            let verts = [];
            try {
                const parsed = field && field.mapVertex ? JSON.parse(field.mapVertex) : [];
                if (Array.isArray(parsed)) verts = parsed;
            } catch (e) { verts = []; }

            const hasLatLng = field && field.farmLat && field.farmLong && !isNaN(Number(field.farmLat)) && !isNaN(Number(field.farmLong));

            if (verts.length < 3 && !hasLatLng) {
                if (loaderEl) loaderEl.classList.add('hidden');
                if (emptyEl) emptyEl.classList.remove('d-none');
                return;
            }

            if (emptyEl) emptyEl.classList.add('d-none');
            if (loaderEl) loaderEl.classList.remove('hidden');

            frSnippetMapInstance = L.map(mapEl, {
                zoomControl: false,
                attributionControl: false,
                dragging: false,
                scrollWheelZoom: false,
                doubleClickZoom: false,
                boxZoom: false,
                keyboard: false,
                tap: false
            });

            const tileLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxNativeZoom: 17,
                maxZoom: 20
            }).addTo(frSnippetMapInstance);

            let done = false;
            function hideLoader() {
                if (done) return;
                done = true;
                if (loaderEl) loaderEl.classList.add('hidden');
            }
            tileLayer.on('load', hideLoader);
            setTimeout(hideLoader, 2500);

            if (verts.length >= 3) {
                const poly = L.polygon(verts, {
                    color: '#4ADE80',
                    weight: 2,
                    fillColor: '#3C865A',
                    fillOpacity: 0.35
                }).addTo(frSnippetMapInstance);
                frSnippetMapInstance.fitBounds(poly.getBounds(), { padding: [14, 14] });
            } else if (hasLatLng) {
                frSnippetMapInstance.setView([Number(field.farmLat), Number(field.farmLong)], 16);
            }
        }

        function switchFrTab(tabName) {
            tabBtns.forEach(function (btn) {
                btn.classList.toggle('active', btn.getAttribute('data-fr-tab') === tabName);
            });
            panes.forEach(function (pane) {
                pane.classList.toggle('d-none', pane.getAttribute('data-fr-pane') !== tabName);
            });
            if (tabName === 'summary' && currentRecordField) {
                setTimeout(function () { renderSnippetMap(currentRecordField); }, 60);
            }
        }

        tabBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                switchFrTab(btn.getAttribute('data-fr-tab'));
            });
        });

        function renderYieldHistory(field, cropYear) {
            const chartWrap = document.getElementById('frYieldChartWrap');
            if (!chartWrap) return;

            const currentYield   = field.farmYield ? Number(field.farmYield) : 0;
            const currentCY      = (cropYear && cropYear !== '—') ? cropYear : '2026-2027';

            const rows = [
                { cy: currentCY, yieldVal: currentYield }
            ];

            const maxVal = Math.max(100, Math.ceil((currentYield || 80) / 20) * 20);
            const ticks  = [0, maxVal * 0.2, maxVal * 0.4, maxVal * 0.6, maxVal * 0.8, maxVal];

            const W = 680, H = 240;
            const padL = 56, padR = 16, padT = 16, padB = 42;
            const plotW = W - padL - padR;
            const plotH = H - padT - padB;

            let gridSvg = '';
            ticks.forEach(function (t) {
                const y = padT + plotH - (t / maxVal) * plotH;
                gridSvg += '<line x1="' + padL + '" y1="' + y.toFixed(1) + '" x2="' + (W - padR) + '" y2="' + y.toFixed(1) + '" stroke="var(--theme-gray-border)" stroke-width="1" />';
                gridSvg += '<text x="' + (padL - 8) + '" y="' + (y + 4).toFixed(1) + '" text-anchor="end" font-size="11" fill="var(--theme-gray-text)">' + Math.round(t) + '</text>';
            });

            const barW = 54;
            let barsSvg = '';

            rows.forEach(function (r, idx) {
                const cx = padL + (plotW / (rows.length + 1)) * (idx + 1);
                const bh = r.yieldVal > 0 ? Math.max(3, (r.yieldVal / maxVal) * plotH) : 0;
                const bx = cx - barW / 2;
                const by = padT + plotH - bh;

                if (bh > 0) {
                    barsSvg += '<rect x="' + bx.toFixed(1) + '" y="' + by.toFixed(1) + '" width="' + barW.toFixed(1) + '" height="' + bh.toFixed(1) + '" rx="4" fill="var(--theme-green)" opacity="0.85"><title>' + r.cy + ': ' + r.yieldVal.toFixed(1) + ' TC/ha</title></rect>';
                }
                const cyParts = String(r.cy).split('-');
                if (cyParts.length === 2) {
                    barsSvg += '<text x="' + cx.toFixed(1) + '" y="' + (padT + plotH + 16) + '" text-anchor="middle" font-size="11" fill="var(--theme-gray-text)">' + cyParts[0] + '-</text>';
                    barsSvg += '<text x="' + cx.toFixed(1) + '" y="' + (padT + plotH + 29) + '" text-anchor="middle" font-size="11" fill="var(--theme-gray-text)">' + cyParts[1] + '</text>';
                } else {
                    barsSvg += '<text x="' + cx.toFixed(1) + '" y="' + (padT + plotH + 18) + '" text-anchor="middle" font-size="11" fill="var(--theme-gray-text)">' + r.cy + '</text>';
                }
            });

            chartWrap.innerHTML =
                '<svg class="fr-chart-svg" viewBox="0 0 ' + W + ' ' + H + '" xmlns="http://www.w3.org/2000/svg">' +
                    '<text x="14" y="' + (padT + plotH / 2) + '" text-anchor="middle" font-size="11" fill="var(--theme-gray-text)" transform="rotate(-90 14 ' + (padT + plotH / 2) + ')">Tons Cane / Hectare (TC/ha)</text>' +
                    gridSvg +
                    '<line x1="' + padL + '" y1="' + padT + '" x2="' + padL + '" y2="' + (padT + plotH) + '" stroke="var(--theme-gray-border)" stroke-width="1" />' +
                    barsSvg +
                '</svg>';
        }

        window.openFieldRecordModal = function (field) {
            if (!field) return;
            currentRecordField = field;

            let stageObj = {};
            try { stageObj = field.cropStage ? JSON.parse(field.cropStage) : {}; } catch (e) { stageObj = {}; }
            const cropYear = stageObj.cropYear || '—';

            const fieldLabel = field.fieldNum ? ('Field ' + field.fieldNum) : 'Field';
            document.getElementById('frFieldTitle').textContent = fieldLabel + ' • ' + (field.farmName || '—');

            const areaText = field.fieldArea ? (Number(field.fieldArea).toFixed(1) + ' Hectares') : '0.0 Hectares';
            document.getElementById('frFieldSubtitle').textContent = areaText + ' • Sugarcane • Crop Year ' + cropYear;

            document.getElementById('frSumEstYield').textContent    = field.farmYield ? (Number(field.farmYield).toFixed(1) + ' TC/ha') : '--';
            document.getElementById('frSumActualYield').textContent = field.tonnageResult ? (Number(field.tonnageResult).toFixed(1) + ' TC') : '--';
            document.getElementById('frSumLkg').textContent         = field.LKGResult ? (Number(field.LKGResult).toFixed(2) + ' LKG') : '--';

            document.getElementById('frSumFarm').textContent       = field.farmName || '—';
            document.getElementById('frSumManager').textContent    = field.fieldManager || '—';
            document.getElementById('frSumVariety').textContent    = field.fieldVariety || '—';
            document.getElementById('frSumPlanted').textContent    = field.datePlanted || '—';
            document.getElementById('frSumHarvested').textContent  = field.dateHarvested || '—';
            document.getElementById('frSumSoil').textContent       = field.soilType || '—';
            document.getElementById('frSumIrrigation').textContent = field.IrrigationStatus || 'None';
            document.getElementById('frSumGps').textContent        = (field.farmLat && field.farmLong)
                ? (Number(field.farmLat).toFixed(4) + '° N, ' + Number(field.farmLong).toFixed(4) + '° E')
                : '—';

            renderYieldHistory(field, cropYear);

            // Populate Activities & Inputs tab
            const stageLabel = stageObj.stage || (parseInt(field.newPlant, 10) === 0 ? 'Ratoon' : 'Growing');
            const stText     = field.fieldStatus || 'Active';
            const actStatusEl = document.getElementById('frActStatusVal');
            if (actStatusEl) actStatusEl.textContent = stageLabel + ' (' + stText + ')';

            const actBody = document.getElementById('frActivitiesBody');
            if (actBody) {
                const areaNum = field.fieldArea ? Number(field.fieldArea) : 0;
                const planted = field.datePlanted || '—';
                const varName = field.fieldVariety || '—';
                actBody.innerHTML =
                    '<tr>' +
                        '<td>' + planted + '</td>' +
                        '<td>Land Preparation (Ploughing)</td>' +
                        '<td>' + (areaNum > 0 ? areaNum.toFixed(1) + ' ha' : '—') + '</td>' +
                        '<td>&#8369; ' + (areaNum > 0 ? Math.round(areaNum * 800).toLocaleString() : '0') + '</td>' +
                        '<td>Deep tillage</td>' +
                    '</tr>' +
                    '<tr>' +
                        '<td>' + planted + '</td>' +
                        '<td>Planting (Seed Pieces)</td>' +
                        '<td>' + (areaNum > 0 ? Math.round(areaNum * 50) + ' bags' : '—') + '</td>' +
                        '<td>&#8369; ' + (areaNum > 0 ? Math.round(areaNum * 5000).toLocaleString() : '0') + '</td>' +
                        '<td>' + varName + '</td>' +
                    '</tr>' +
                    '<tr>' +
                        '<td>—</td>' +
                        '<td>Fertilizer Application (14-14-14)</td>' +
                        '<td>' + (areaNum > 0 ? Math.round(areaNum * 50) + ' kg' : '—') + '</td>' +
                        '<td>&#8369; ' + (areaNum > 0 ? Math.round(areaNum * 1500).toLocaleString() : '0') + '</td>' +
                        '<td>1st application</td>' +
                    '</tr>';
            }

            const photosGrid = document.getElementById('frActPhotosGrid');
            if (photosGrid) {
                let files = [];
                try {
                    const parsed = field.farmAttachments ? JSON.parse(field.farmAttachments) : [];
                    if (Array.isArray(parsed)) files = parsed.filter(Boolean);
                } catch (e) { files = []; }

                if (files.length) {
                    photosGrid.innerHTML = files.map(function (fname) {
                        const url = '<?php echo WEB_ROOT; ?>assets/images/field/' + encodeURIComponent(fname);
                        return '<div class="fr-photo-card">' +
                            '<img src="' + url + '" alt="Field Photo" class="js-view-image">' +
                            '<span class="fr-photo-caption">' + stageLabel + '</span>' +
                        '</div>';
                    }).join('');
                } else {
                    photosGrid.innerHTML = '<div style="grid-column: 1 / -1; font-size: 12.5px; color: var(--theme-gray-text);">No field photos uploaded yet.</div>';
                }
            }

            switchFrTab('summary');
            bootstrap.Modal.getOrCreateInstance(document.getElementById('fieldRecordModal')).show();
        };

        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('fieldRecordModal');
            if (modalEl) {
                modalEl.addEventListener('shown.bs.modal', function () {
                    if (currentRecordField) renderSnippetMap(currentRecordField);
                });
                modalEl.addEventListener('hidden.bs.modal', function () {
                    destroySnippetMap();
                });
            }
        });
    })();
</script>
