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

    .fr-summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }

    .fr-summary-item {
        padding: 10px 12px;
        border-radius: 10px;
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-gray-border);
    }

    .fr-summary-label {
        font-size: 10.5px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--theme-gray-text);
        margin-bottom: 3px;
    }

    .fr-summary-val {
        font-size: 13px;
        font-weight: 700;
        color: var(--theme-black);
    }

    @media (max-width: 768px) {
        .fr-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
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

            <div class="modal-body p-3">
                <!-- Tab 1: Summary -->
                <div id="frPaneSummary" data-fr-pane="summary">
                    <div class="fr-summary-grid">
                        <div class="fr-summary-item">
                            <div class="fr-summary-label">Area</div>
                            <div class="fr-summary-val" id="frSumArea">—</div>
                        </div>
                        <div class="fr-summary-item">
                            <div class="fr-summary-label">Variety</div>
                            <div class="fr-summary-val" id="frSumVariety">—</div>
                        </div>
                        <div class="fr-summary-item">
                            <div class="fr-summary-label">Crop Stage</div>
                            <div class="fr-summary-val" id="frSumStage">—</div>
                        </div>
                        <div class="fr-summary-item">
                            <div class="fr-summary-label">Farm Manager</div>
                            <div class="fr-summary-val" id="frSumManager">—</div>
                        </div>
                        <div class="fr-summary-item">
                            <div class="fr-summary-label">Soil &amp; Irrigation</div>
                            <div class="fr-summary-val" id="frSumSoil">—</div>
                        </div>
                        <div class="fr-summary-item">
                            <div class="fr-summary-label">Est. Yield / LKG</div>
                            <div class="fr-summary-val" id="frSumYield">—</div>
                        </div>
                        <div class="fr-summary-item">
                            <div class="fr-summary-label">Date Planted</div>
                            <div class="fr-summary-val" id="frSumPlanted">—</div>
                        </div>
                        <div class="fr-summary-item">
                            <div class="fr-summary-label">Date Harvested</div>
                            <div class="fr-summary-val" id="frSumHarvested">—</div>
                        </div>
                        <div class="fr-summary-item">
                            <div class="fr-summary-label">Status</div>
                            <div class="fr-summary-val" id="frSumStatus">—</div>
                        </div>
                    </div>
                </div>

                <!-- Tab 2: Activities & Inputs -->
                <div id="frPaneActivities" class="d-none" data-fr-pane="activities">
                    <div class="text-center py-5" style="color: var(--theme-gray-text); opacity: 0.7;">
                        <i class="ph ph-clipboard-text" style="font-size: 36px; display: block; margin-bottom: 6px;"></i>
                        <div style="font-size: 13px; font-weight: 600;">No activities or inputs logged yet.</div>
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

        function switchFrTab(tabName) {
            tabBtns.forEach(function (btn) {
                btn.classList.toggle('active', btn.getAttribute('data-fr-tab') === tabName);
            });
            panes.forEach(function (pane) {
                pane.classList.toggle('d-none', pane.getAttribute('data-fr-pane') !== tabName);
            });
        }

        tabBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                switchFrTab(btn.getAttribute('data-fr-tab'));
            });
        });

        window.openFieldRecordModal = function (field) {
            if (!field) return;

            let stageObj = {};
            try { stageObj = field.cropStage ? JSON.parse(field.cropStage) : {}; } catch (e) { stageObj = {}; }
            const stageLabel = stageObj.stage || (parseInt(field.newPlant, 10) === 0 ? 'Ratoon' : 'Growing');
            const cropYear   = stageObj.cropYear || '—';

            const fieldLabel = field.fieldNum ? ('Field ' + field.fieldNum) : 'Field';
            document.getElementById('frFieldTitle').textContent = fieldLabel + ' • ' + (field.farmName || '—');

            const areaText = field.fieldArea ? (Number(field.fieldArea).toFixed(1) + ' Hectares') : '0.0 Hectares';
            document.getElementById('frFieldSubtitle').textContent = areaText + ' • Sugarcane • Crop Year ' + cropYear;

            document.getElementById('frSumArea').textContent      = areaText;
            document.getElementById('frSumVariety').textContent   = field.fieldVariety || '—';
            document.getElementById('frSumStage').textContent     = stageLabel;
            document.getElementById('frSumManager').textContent   = field.farmManager || '—';
            document.getElementById('frSumSoil').textContent      = [field.soilType || '—', field.IrrigationStatus || 'None'].join(' • ');
            document.getElementById('frSumYield').textContent     = (field.farmYield ? Number(field.farmYield).toFixed(1) + ' TC/ha' : '—') + ' / ' + (field.LKGResult ? Number(field.LKGResult).toFixed(2) + ' LKG' : '—');
            document.getElementById('frSumPlanted').textContent   = field.datePlanted || '—';
            document.getElementById('frSumHarvested').textContent = field.dateHarvested || '—';
            document.getElementById('frSumStatus').textContent    = field.fieldStatus || 'Active';

            switchFrTab('summary');
            bootstrap.Modal.getOrCreateInstance(document.getElementById('fieldRecordModal')).show();
        };
    })();
</script>
