<?php
$prodClientId  = 0;
$prodFarmList  = [];
$prodFieldList = [];
$prodVarieties = [];
$prodCropYears = [];

if (isset($conn) && isset($_SESSION['user_id'])) {
    try {
        $stmtU = $conn->prepare("SELECT clientId FROM tblUser WHERE userId = :uid LIMIT 1");
        $stmtU->execute([':uid' => (int) $_SESSION['user_id']]);
        $uRow = $stmtU->fetch(PDO::FETCH_ASSOC);
        $prodClientId = isset($uRow['clientId']) && $uRow['clientId'] !== null ? (int) $uRow['clientId'] : 0;

        // Farms for universal farm dropdown
        $stmtFarms = $conn->prepare("
            SELECT farmId, farmName
            FROM tblFarm
            WHERE clientId = :cid AND isDeleted = 0
            ORDER BY farmName ASC
        ");
        $stmtFarms->execute([':cid' => $prodClientId]);
        $prodFarmList = $stmtFarms->fetchAll(PDO::FETCH_ASSOC);

        // Fields for Source Farm & Field Block dropdown
        $stmtFields = $conn->prepare("
            SELECT fieldId, farmName, fieldNum, fieldArea, fieldVariety, cropStage
            FROM tblField
            WHERE clientId = :cid AND isDeleted = 0
            ORDER BY farmName ASC, fieldNum ASC
        ");
        $stmtFields->execute([':cid' => $prodClientId]);
        $prodFieldList = $stmtFields->fetchAll(PDO::FETCH_ASSOC);

        foreach ($prodFieldList as $pf) {
            if (!empty($pf['cropStage'])) {
                $cs = json_decode($pf['cropStage'], true);
                if (is_array($cs) && !empty($cs['cropYear'])) {
                    $cy = trim((string) $cs['cropYear']);
                    if ($cy !== '' && !in_array($cy, $prodCropYears, true)) {
                        $prodCropYears[] = $cy;
                    }
                }
            }
        }

        // Varieties
        $stmtVar = $conn->prepare("
            SELECT varietyName
            FROM tblVariety
            WHERE (isDefault = 1 OR clientId = :cid) AND isDeleted = 0
            ORDER BY varietyName ASC
        ");
        $stmtVar->execute([':cid' => $prodClientId]);
        $prodVarieties = $stmtVar->fetchAll(PDO::FETCH_COLUMN);

        // Also include distinct crop years from tblHarvestBatch if table exists
        try {
            $stmtCy = $conn->prepare("
                SELECT DISTINCT cropYear
                FROM tblHarvestBatch
                WHERE clientId = :cid AND isDeleted = 0 AND cropYear IS NOT NULL AND cropYear != ''
            ");
            $stmtCy->execute([':cid' => $prodClientId]);
            foreach ($stmtCy->fetchAll(PDO::FETCH_COLUMN) as $cy) {
                $cy = trim((string) $cy);
                if ($cy !== '' && !in_array($cy, $prodCropYears, true)) {
                    $prodCropYears[] = $cy;
                }
            }
        } catch (PDOException $e) {
            // tblHarvestBatch may not exist yet
        }

        $curYear = (int) date('Y');
        $defaultCy = ($curYear - 1) . '-' . $curYear;
        if (!in_array($defaultCy, $prodCropYears, true)) {
            $prodCropYears[] = $defaultCy;
        }
        rsort($prodCropYears);
    } catch (PDOException $e) {
        // Fallback empty arrays
    }
}
?>

<style>
    .prod-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .prod-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--theme-black);
        margin-bottom: 2px;
    }

    .prod-desc {
        font-size: 12.5px;
        color: var(--theme-gray-text);
    }

    .prod-controls {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
        margin-left: auto;
    }

    .prod-filter-select {
        height: 34px;
        padding: 4px 12px;
        border-radius: 10px;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-white);
        color: var(--theme-black);
        font-size: 12.5px;
        font-weight: 500;
        outline: none;
        cursor: pointer;
    }

    .prod-filter-select:focus {
        border-color: var(--theme-green);
    }

    .prod-btn-primary {
        height: 36px;
        padding: 0 14px;
        border-radius: 8px;
        border: none;
        background-color: var(--theme-green);
        color: #FFFFFF;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }

    .prod-btn-primary:hover {
        background-color: var(--theme-green-dark);
    }

    .prod-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 16px;
        align-items: start;
    }

    @media (max-width: 1100px) {
        .prod-main-grid {
            grid-template-columns: 1fr;
        }
    }

    .prod-card {
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        border-radius: 12px;
        padding: 16px 18px;
    }

    .prod-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
        flex-wrap: wrap;
    }

    .prod-card-title {
        font-size: 14.5px;
        font-weight: 700;
        color: var(--theme-black);
        margin: 0;
    }

    .prod-search-wrap {
        position: relative;
        width: 240px;
        max-width: 100%;
    }

    .prod-search-wrap i {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--theme-gray-text);
        font-size: 14px;
        pointer-events: none;
    }

    .prod-search-input {
        width: 100%;
        height: 34px;
        padding: 0 10px 0 32px;
        border-radius: 8px;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-gray-bg);
        color: var(--theme-black);
        font-size: 12.5px;
        outline: none;
    }

    .prod-table-wrap {
        overflow-x: auto;
    }

    .prod-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12.5px;
    }

    .prod-table thead th {
        text-align: left;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--theme-gray-text);
        padding: 10px 10px;
        border-bottom: 1px solid var(--theme-gray-border);
        white-space: nowrap;
    }

    .prod-table tbody td {
        padding: 11px 10px;
        border-bottom: 1px solid var(--theme-gray-border);
        color: var(--theme-black);
        vertical-align: middle;
        white-space: nowrap;
    }

    .prod-table tbody tr:last-child td {
        border-bottom: none;
    }

    .prod-table tbody tr:hover {
        background-color: var(--theme-gray-bg);
    }

    .prod-batch-code {
        font-weight: 700;
        color: var(--theme-black);
    }

    .prod-batch-date {
        font-size: 11.5px;
        color: var(--theme-gray-text);
    }

    .prod-variety-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 11.5px;
        font-weight: 600;
        background-color: var(--theme-green-light);
        color: var(--theme-green);
    }

    .prod-right-col {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .prod-variety-item {
        margin-bottom: 12px;
    }

    .prod-variety-item:last-child {
        margin-bottom: 0;
    }

    .prod-variety-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12.5px;
        margin-bottom: 5px;
    }

    .prod-variety-name {
        font-weight: 600;
        color: var(--theme-black);
    }

    .prod-variety-val {
        font-weight: 700;
        color: var(--theme-green);
    }

    .prod-progress {
        height: 7px;
        border-radius: 99px;
        background-color: var(--theme-gray-bg);
        overflow: hidden;
    }

    .prod-progress-bar {
        height: 100%;
        border-radius: 99px;
        background-color: var(--theme-green);
        transition: width 0.3s ease;
    }

    .prod-summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px dashed var(--theme-gray-border);
        font-size: 13px;
    }

    .prod-summary-row:last-of-type {
        border-bottom: none;
    }

    .prod-summary-label {
        color: var(--theme-gray-text);
        font-weight: 500;
    }

    .prod-summary-val {
        font-weight: 700;
        color: var(--theme-black);
    }

    .prod-btn-outline {
        width: 100%;
        margin-top: 12px;
        height: 36px;
        border-radius: 8px;
        border: 1px solid var(--theme-green);
        background-color: var(--theme-green-light);
        color: var(--theme-green);
        font-size: 12.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .prod-btn-outline:hover {
        background-color: var(--theme-green);
        color: #FFFFFF;
    }

    .prod-action-btn {
        border: none;
        background: transparent;
        color: var(--theme-gray-text);
        padding: 4px 6px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 15px;
        transition: all 0.15s ease;
    }

    .prod-action-btn:hover {
        background-color: var(--theme-gray-border);
        color: var(--theme-black);
    }

    .prod-action-btn.delete:hover {
        color: #DC2626;
        background-color: rgba(220, 38, 38, 0.1);
    }

    .prod-empty {
        text-align: center;
        padding: 32px 16px;
        color: var(--theme-gray-text);
        font-size: 13px;
    }
</style>

<!-- Header -->
<div class="prod-header">
    <div>
        <div class="prod-title">Harvest &amp; Production</div>
        <div class="prod-desc">Monitor cane tonnage (TC), sugar recovery (LKG/TC), mill quedan splits, and field yield performance</div>
    </div>

    <div class="prod-controls">
        <select id="prodCropYearFilter" class="prod-filter-select" aria-label="Filter by Crop Year">
            <option value="all">All Crop Years</option>
            <?php foreach ($prodCropYears as $cy): ?>
                <option value="<?php echo htmlspecialchars($cy); ?>">Crop Year: <?php echo htmlspecialchars($cy); ?></option>
            <?php endforeach; ?>
        </select>

        <select id="prodFarmFilter" class="prod-filter-select" aria-label="Filter by Farm">
            <option value="all">All Farms</option>
            <?php foreach ($prodFarmList as $farm): ?>
                <option value="<?php echo htmlspecialchars($farm['farmName']); ?>">
                    <?php echo htmlspecialchars($farm['farmName']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="button" class="btn btn-success" id="btnOpenLogBatch">
            <i class="ph ph-plus"></i>
            <span>Log Harvest Batch</span>
        </button>
    </div>
</div>

    <!-- KPI Cards -->
    <div class="kpi-grid">
        <div class="kpi-card bg-success-card">
            <div class="kpi-content">
                <div class="kpi-title">Total Cane Harvested</div>
                <div class="kpi-value" id="kpiTotalCane">0.0 TC</div>
                <div class="kpi-sub" id="kpiTotalCaneSub">0 harvest batches logged</div>
            </div>
            <div class="kpi-icon">
                <i class="ph ph-plant"></i>
            </div>
        </div>

        <div class="kpi-card bg-primary-card">
            <div class="kpi-content">
                <div class="kpi-title">Average Yield</div>
                <div class="kpi-value" id="kpiAvgYield">0.0 TC / ha</div>
                <div class="kpi-sub" id="kpiAvgYieldSub">Across 0.00 ha harvested</div>
            </div>
            <div class="kpi-icon">
                <i class="ph ph-chart-line-up"></i>
            </div>
        </div>

        <div class="kpi-card bg-warning-card">
            <div class="kpi-content">
                <div class="kpi-title">Avg. Sugar Recovery</div>
                <div class="kpi-value" id="kpiAvgRecovery">0.00 LKG / TC</div>
                <div class="kpi-sub" id="kpiAvgRecoverySub">Weighted mill average</div>
            </div>
            <div class="kpi-icon">
                <i class="ph ph-drop"></i>
            </div>
        </div>

        <div class="kpi-card bg-purple-card">
            <div class="kpi-content">
                <div class="kpi-title">Planter Net Quedan (70%)</div>
                <div class="kpi-value" id="kpiPlanterQuedan">0.0 LKG</div>
                <div class="kpi-sub" id="kpiPlanterQuedanSub">Mill Share (30%): 0.0 LKG</div>
            </div>
            <div class="kpi-icon">
                <i class="ph ph-receipt"></i>
            </div>
        </div>
    </div>

    <!-- Main 2-Column Content -->
    <div class="prod-main-grid">
        <!-- Left: Harvest & Milling Batch Logs -->
        <div class="prod-card">
            <div class="prod-card-head">
                <h2 class="prod-card-title">Harvest &amp; Milling Batch Logs</h2>
                <div class="prod-search-wrap">
                    <i class="ph ph-magnifying-glass"></i>
                    <input type="text" id="prodBatchSearch" class="prod-search-input" placeholder="Search batch, field, variety...">
                </div>
            </div>

            <div class="prod-table-wrap">
                <table class="prod-table">
                    <thead>
                        <tr>
                            <th>Batch / Date</th>
                            <th>Farm &amp; Field</th>
                            <th>Variety</th>
                            <th>Area (ha)</th>
                            <th>Gross Tons (TC)</th>
                            <th>LKG / TC</th>
                            <th>Total LKG</th>
                            <th>Mill Destination</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="prodBatchTableBody">
                        <tr>
                            <td colspan="9" class="prod-empty">Loading harvest batches...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right: Variety Breakdown & Milling Summary -->
        <div class="prod-right-col">
            <div class="prod-card">
                <div class="prod-card-head">
                    <h2 class="prod-card-title">Yield by Sugarcane Variety (TC/ha)</h2>
                </div>
                <div id="prodVarietyBreakdown">
                    <div class="prod-empty" style="padding:16px 8px;">No variety data yet.</div>
                </div>
            </div>

            <div class="prod-card">
                <div class="prod-card-head">
                    <h2 class="prod-card-title">Milling &amp; Quedan Summary</h2>
                </div>
                <div class="prod-summary-row">
                    <span class="prod-summary-label">Planter Share (70%)</span>
                    <span class="prod-summary-val" id="sumPlanterShare">0.0 LKG</span>
                </div>
                <div class="prod-summary-row">
                    <span class="prod-summary-label">Sugar Central Share (30%)</span>
                    <span class="prod-summary-val" id="sumCentralShare">0.0 LKG</span>
                </div>
                <div class="prod-summary-row">
                    <span class="prod-summary-label">Molasses Produced</span>
                    <span class="prod-summary-val" id="sumMolasses">0.0 Tons</span>
                </div>
                <button type="button" class="prod-btn-outline" id="btnViewDeliveries">
                    <span>View Deliveries &amp; Scale Tickets</span>
                    <i class="ph ph-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>

<!-- Separate Modal Files -->
<?php include __DIR__ . '/modal/log-harvest-batch.php'; ?>
<?php include __DIR__ . '/modal/deliveries-scale-tickets.php'; ?>
<?php include __DIR__ . '/modal/log-new-delivery.php'; ?>

<script>
    window.PROD_API_BATCH    = '<?php echo WEB_ROOT; ?>production/api/harvest-batch.php';
    window.PROD_API_DELIVERY = '<?php echo WEB_ROOT; ?>production/api/delivery.php';
    window.prodBatchesCache  = [];
    window.prodNextBatchCode = '';

    function prodFmtNum(n, dec) {
        const num = parseFloat(n) || 0;
        return num.toLocaleString('en-US', {
            minimumFractionDigits: dec,
            maximumFractionDigits: dec
        });
    }

    function prodEsc(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function prodFmtDateShort(dateStr) {
        if (!dateStr) return '—';
        const d = new Date(dateStr + 'T00:00:00');
        if (isNaN(d.getTime())) return dateStr;
        return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
    }

    window.loadProductionBatches = function () {
        const cropYear = document.getElementById('prodCropYearFilter')?.value || 'all';
        const farmName = document.getElementById('prodFarmFilter')?.value || 'all';
        const search   = document.getElementById('prodBatchSearch')?.value.trim() || '';

        const params = new URLSearchParams({ cropYear, farmName, search });

        fetch(window.PROD_API_BATCH + '?' + params.toString())
            .then(r => r.json())
            .then(res => {
                if (res.status !== 'success') {
                    showAlert('warning', 'Error', res.message || 'Failed to load harvest batches.');
                    return;
                }
                window.prodBatchesCache  = res.data || [];
                window.prodNextBatchCode = res.nextBatchCode || '';

                renderProductionKPIs(res.kpis || {});
                renderBatchTable(window.prodBatchesCache);
                renderVarietyBreakdown(res.varietyBreakdown || []);

                if (typeof window.populateDeliveryBatchDropdown === 'function') {
                    window.populateDeliveryBatchDropdown(window.prodBatchesCache);
                }
            })
            .catch(() => {
                document.getElementById('prodBatchTableBody').innerHTML =
                    '<tr><td colspan="9" class="prod-empty">Unable to load harvest batches.</td></tr>';
            });
    };

    function renderProductionKPIs(k) {
        document.getElementById('kpiTotalCane').textContent       = prodFmtNum(k.totalCaneHarvested, 1) + ' TC';
        document.getElementById('kpiTotalCaneSub').textContent    = (k.batchCount || 0) + ' harvest batch(es) logged';
        document.getElementById('kpiAvgYield').textContent        = prodFmtNum(k.avgYield, 1) + ' TC / ha';
        document.getElementById('kpiAvgYieldSub').textContent     = 'Across ' + prodFmtNum(k.totalArea, 2) + ' ha harvested';
        document.getElementById('kpiAvgRecovery').textContent     = prodFmtNum(k.avgSugarRecovery, 2) + ' LKG / TC';
        document.getElementById('kpiPlanterQuedan').textContent   = prodFmtNum(k.planterNetQuedan, 1) + ' LKG';
        document.getElementById('kpiPlanterQuedanSub').textContent = 'Mill Share (30%): ' + prodFmtNum(k.centralShareQuedan, 1) + ' LKG';

        document.getElementById('sumPlanterShare').textContent = prodFmtNum(k.planterNetQuedan, 1) + ' LKG';
        document.getElementById('sumCentralShare').textContent = prodFmtNum(k.centralShareQuedan, 1) + ' LKG';
        document.getElementById('sumMolasses').textContent     = prodFmtNum(k.molassesProduced, 1) + ' Tons';
    }

    function renderBatchTable(rows) {
        const tbody = document.getElementById('prodBatchTableBody');
        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="9" class="prod-empty">No harvest batches found. Click <strong>+ Log Harvest Batch</strong> to record one.</td></tr>';
            return;
        }

        tbody.innerHTML = rows.map(r => {
            const tc = parseFloat(r.scaleTicketTonnage) > 0 ? parseFloat(r.scaleTicketTonnage) : parseFloat(r.estimatedTonnage);
            const farmField = [r.farmName, r.fieldNum ? ('Field ' + r.fieldNum) : ''].filter(Boolean).join(' - ');
            return `
                <tr>
                    <td>
                        <div class="prod-batch-code">${prodEsc(r.batchCode)}</div>
                        <div class="prod-batch-date">${prodEsc(prodFmtDateShort(r.dateLogged))}</div>
                    </td>
                    <td>${prodEsc(farmField || '—')}</td>
                    <td><span class="prod-variety-badge">${prodEsc(r.variety || '—')}</span></td>
                    <td>${prodFmtNum(r.areaCut, 2)}</td>
                    <td><strong>${prodFmtNum(tc, 1)} TC</strong></td>
                    <td>${prodFmtNum(r.millRecovery, 2)}</td>
                    <td><strong>${prodFmtNum(r.totalSugarProduced, 1)}</strong></td>
                    <td>${prodEsc(r.millDestination || '—')}</td>
                    <td style="text-align:right;">
                        <button type="button" class="prod-action-btn" title="View Deliveries" onclick="openDeliveriesModal(${r.batchId})">
                            <i class="ph ph-truck"></i>
                        </button>
                        <button type="button" class="prod-action-btn" title="Edit Batch" onclick="openEditBatchModal(${r.batchId})">
                            <i class="ph ph-pencil-simple"></i>
                        </button>
                        <button type="button" class="prod-action-btn delete" title="Delete Batch" onclick="deleteHarvestBatch(${r.batchId}, '${prodEsc(r.batchCode)}')">
                            <i class="ph ph-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function renderVarietyBreakdown(items) {
        const container = document.getElementById('prodVarietyBreakdown');
        if (!items.length) {
            container.innerHTML = '<div class="prod-empty" style="padding:16px 8px;">No variety yield data yet.</div>';
            return;
        }
        const maxYield = Math.max(...items.map(i => parseFloat(i.yield) || 0), 1);
        container.innerHTML = items.map(item => {
            const pct = Math.min(100, Math.round(((parseFloat(item.yield) || 0) / maxYield) * 100));
            return `
                <div class="prod-variety-item">
                    <div class="prod-variety-row">
                        <span class="prod-variety-name">${prodEsc(item.variety)}</span>
                        <span class="prod-variety-val">${prodFmtNum(item.yield, 1)} TC/ha</span>
                    </div>
                    <div class="prod-progress">
                        <div class="prod-progress-bar" style="width: ${pct}%;"></div>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.deleteHarvestBatch = function (batchId, batchCode) {
        Swal.fire({
            icon: 'warning',
            title: 'Delete Harvest Batch?',
            text: 'Are you sure you want to delete batch ' + batchCode + '?',
            showCancelButton: true,
            confirmButtonColor: '#DC2626',
            confirmButtonText: 'Yes, delete'
        }).then(result => {
            if (!result.isConfirmed) return;
            const fd = new FormData();
            fd.append('action', 'delete');
            fd.append('batchId', batchId);
            fetch(window.PROD_API_BATCH, { method: 'POST', body: fd })
                .then(r => r.json())
                .then(res => {
                    if (res.status === 'success') {
                        showAlert('success', 'Deleted', res.message);
                        window.loadProductionBatches();
                    } else {
                        showAlert('warning', 'Error', res.message || 'Failed to delete batch.');
                    }
                });
        });
    };

    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('prodCropYearFilter').addEventListener('change', window.loadProductionBatches);
        document.getElementById('prodFarmFilter').addEventListener('change', window.loadProductionBatches);

        let searchTimer = null;
        document.getElementById('prodBatchSearch').addEventListener('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(window.loadProductionBatches, 250);
        });

        document.getElementById('btnOpenLogBatch').addEventListener('click', function () {
            if (typeof window.openAddBatchModal === 'function') {
                window.openAddBatchModal();
            }
        });

        document.getElementById('btnViewDeliveries').addEventListener('click', function () {
            if (typeof window.openDeliveriesModal === 'function') {
                window.openDeliveriesModal(0);
            }
        });

        window.loadProductionBatches();
    });
</script>
