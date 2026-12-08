<?php
$invLocations = [];
$invFarms     = [];
$invBodegas   = [];
if (isset($conn) && isset($_SESSION['user_id'])) {
    try {
        $stmtU = $conn->prepare("SELECT clientId FROM tblUser WHERE userId = :uid LIMIT 1");
        $stmtU->execute([':uid' => (int) $_SESSION['user_id']]);
        $uRow = $stmtU->fetch(PDO::FETCH_ASSOC);
        $invClientId = isset($uRow['clientId']) && $uRow['clientId'] !== null ? (int) $uRow['clientId'] : 0;

        $stmtLoc = $conn->prepare("
            SELECT DISTINCT farmName
            FROM tblFarm
            WHERE clientId = :clientId AND isDeleted = 0 AND farmName IS NOT NULL AND farmName != ''
            ORDER BY farmName ASC
        ");
        $stmtLoc->execute([':clientId' => $invClientId]);
        $invLocations = $stmtLoc->fetchAll(PDO::FETCH_COLUMN);

        $stmtFarms = $conn->prepare("
            SELECT farmId, farmName, fieldNum
            FROM tblFarm
            WHERE clientId = :clientId AND isDeleted = 0
            ORDER BY farmName ASC, fieldNum ASC
        ");
        $stmtFarms->execute([':clientId' => $invClientId]);
        $invFarms = $stmtFarms->fetchAll(PDO::FETCH_ASSOC);

        try {
            $stmtBod = $conn->prepare("
                SELECT bodegaId, bodegaName
                FROM tblBodega
                WHERE clientId = :clientId AND isDeleted = 0
                ORDER BY bodegaName ASC
            ");
            $stmtBod->execute([':clientId' => $invClientId]);
            $invBodegas = $stmtBod->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $invBodegas = [];
        }
    } catch (PDOException $e) {
        $invLocations = [];
        $invFarms     = [];
        $invBodegas   = [];
    }
}
?>
<style>
    .inv-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .inv-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--theme-black);
        margin-bottom: 2px;
    }

    .inv-desc {
        font-size: 12.5px;
        color: var(--theme-gray-text);
    }

    .inv-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .inv-select {
        height: 34px;
        padding: 4px 12px;
        font-size: 12.5px;
        font-weight: 500;
        color: var(--theme-black);
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        border-radius: 10px;
        outline: none;
        cursor: pointer;
    }

    .inv-select:focus {
        border-color: var(--theme-green);
    }

    .inv-panel-card {
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        border-radius: 12px;
        padding: 16px 18px;
    }

    .inv-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }

    .inv-panel-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--theme-black);
    }

    .inv-search-wrap {
        position: relative;
        width: 240px;
        max-width: 100%;
    }

    .inv-search-wrap i {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--theme-gray-text);
        font-size: 14px;
        pointer-events: none;
    }

    .inv-search-input {
        width: 100%;
        height: 32px;
        padding: 4px 12px 4px 32px;
        font-size: 12px;
        color: var(--theme-black);
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-gray-border);
        border-radius: 10px;
        outline: none;
    }

    .inv-search-input:focus {
        border-color: var(--theme-green);
    }

    .inv-cat-pills {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .inv-cat-pill {
        padding: 5px 12px;
        border-radius: 999px;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-gray-bg);
        color: var(--theme-gray-text);
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .inv-cat-pill:hover {
        border-color: var(--theme-green);
        color: var(--theme-black);
    }

    .inv-cat-pill.active {
        background-color: var(--theme-green);
        border-color: var(--theme-green);
        color: #FFFFFF;
    }

    .inv-table-wrap {
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        border-radius: 10px;
        overflow-x: auto;
        max-height: 540px;
        overflow-y: auto;
    }

    .inv-item-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .inv-row-cat-icon {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .inv-row-cat-icon.cat-fleet { background-color: rgba(37, 99, 235, 0.14); color: #2563EB; }
    .inv-row-cat-icon.cat-impl  { background-color: rgba(60, 134, 90, 0.14); color: #3C865A; }
    .inv-row-cat-icon.cat-parts { background-color: rgba(217, 119, 6, 0.14); color: #D97706; }
    .inv-row-cat-icon.cat-stock { background-color: rgba(124, 58, 237, 0.14); color: #7C3AED; }

    .inv-table-footer {
        padding: 8px 12px;
        font-size: 11.5px;
        color: var(--theme-gray-text);
        text-align: center;
        background-color: var(--theme-gray-bg);
        border-top: 1px solid var(--theme-gray-border);
    }

    .inv-donut-wrap {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-top: 12px;
    }

    .inv-donut-svg {
        width: 156px;
        height: 156px;
        flex-shrink: 0;
    }

    .inv-donut-legend {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 9px;
        min-width: 0;
    }

    .inv-legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        color: var(--theme-black);
        line-height: 1.3;
    }

    .inv-legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .inv-maint-list {
        display: flex;
        flex-direction: column;
        margin-top: 10px;
    }

    .inv-maint-item {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid var(--theme-gray-border);
        font-size: 12.5px;
        line-height: 1.4;
    }

    .inv-maint-badge {
        display: inline-flex;
        align-items: center;
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .inv-maint-badge.b-maint { background-color: rgba(217, 119, 6, 0.14); color: #D97706; }
    .inv-maint-badge.b-low   { background-color: rgba(220, 38, 38, 0.14); color: #DC2626; }
    .inv-maint-badge.b-audit { background-color: rgba(37, 99, 235, 0.14); color: #2563EB; }

    .inv-maint-tabs {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
        margin-top: 10px;
    }

    .inv-maint-tab {
        padding: 3px 10px;
        border-radius: 999px;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-gray-bg);
        color: var(--theme-gray-text);
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .inv-maint-tab.active {
        background-color: var(--theme-green);
        border-color: var(--theme-green);
        color: #FFFFFF;
    }

    .inv-maint-item:last-child {
        border-bottom: none;
    }

    .inv-maint-title {
        font-weight: 600;
        color: var(--theme-black);
    }

    .inv-maint-sub {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--color-warning);
    }

    .inv-maint-sub.muted {
        color: var(--theme-gray-text);
        font-weight: 500;
    }

    .inv-audit-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 10px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--color-primary);
        text-decoration: none;
    }

    .inv-audit-link:hover {
        opacity: 0.8;
    }

    .inv-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12.5px;
    }

    .inv-table thead th {
        background-color: var(--theme-gray-bg);
        color: var(--theme-gray-text);
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 10px 12px;
        border-bottom: 1px solid var(--theme-gray-border);
        white-space: nowrap;
    }

    .inv-table tbody td {
        padding: 11px 12px;
        border-bottom: 1px solid var(--theme-gray-border);
        color: var(--theme-black);
        vertical-align: middle;
    }

    .inv-table tbody tr:last-child td {
        border-bottom: none;
    }

    .inv-table tbody tr:hover {
        background-color: var(--theme-gray-bg);
    }

    .inv-status-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .inv-status-pill.st-green  { background-color: var(--color-success-soft); color: var(--color-success); }
    .inv-status-pill.st-amber  { background-color: var(--color-warning-soft); color: var(--color-warning); }
    .inv-status-pill.st-blue   { background-color: var(--color-primary-soft); color: var(--color-primary); }
    .inv-status-pill.st-red    { background-color: rgba(220, 38, 38, 0.14); color: #DC2626; }
</style>

<!-- Header -->
<div class="inv-header">
    <div>
        <div class="inv-title">Inventory &amp; Asset Management</div>
        <div class="inv-desc">Track fertilizers, agrochemicals, farm equipment, and warehouse stock levels.</div>
    </div>

    <div class="inv-actions">
        <button type="button" class="btn btn-outline" id="btnStockTransfer" data-bs-toggle="modal" data-bs-target="#transferStockModal">
            <i class="ph ph-arrows-left-right"></i>
            <span>Transfer</span>
        </button>

        <button type="button" class="btn" id="btnStockAudit" data-bs-toggle="modal" data-bs-target="#auditStockModal" style="background-color: var(--color-warning); color: #FFFFFF; border-color: var(--color-warning);">
            <i class="ph ph-clipboard-text"></i>
            <span>Audit</span>
        </button>

        <button type="button" class="btn btn-success" id="btnAddStock" data-bs-toggle="modal" data-bs-target="#addAssetStockModal">
            <i class="ph ph-plus"></i>
            <span>Add</span>
        </button>

        <span style="width: 1px; height: 22px; background-color: var(--theme-gray-border); margin: 0 2px;"></span>

        <button type="button" class="btn btn-gray" id="btnBodegaDrawer" data-bs-toggle="offcanvas" data-bs-target="#bodegaDrawer" aria-controls="bodegaDrawer">
            <i class="ph ph-warehouse"></i>
            <span>Bodega</span>
        </button>
    </div>
</div>

<!-- 4 KPI Cards -->
<div class="kpi-grid">
    <!-- Total Asset & Stock Value -->
    <div class="kpi-card bg-success-card">
        <div class="kpi-content">
            <span class="kpi-title">Total Asset &amp; Stock Value</span>
            <span class="kpi-value" id="invKpiValue">&#8369; 0</span>
            <span class="kpi-sub kpi-trend-up" id="invKpiValueSub">0 Items Tracked</span>
        </div>
        <div class="kpi-icon">
            <i class="ph-fill ph-coins"></i>
        </div>
    </div>

    <!-- Active Fleet & Equipment -->
    <div class="kpi-card bg-primary-card">
        <div class="kpi-content">
            <span class="kpi-title">Active Fleet &amp; Equipment</span>
            <span class="kpi-value" id="invKpiFleet">0 Units</span>
            <span class="kpi-sub" id="invKpiFleetSub">0 Operational &bull; 0 Maintenance</span>
        </div>
        <div class="kpi-icon">
            <i class="ph-fill ph-tractor"></i>
        </div>
    </div>

    <!-- Spare Parts & Tools -->
    <div class="kpi-card bg-warning-card">
        <div class="kpi-content">
            <span class="kpi-title">Spare Parts &amp; Tools</span>
            <span class="kpi-value" id="invKpiParts">0 SKUs</span>
            <span class="kpi-sub" id="invKpiPartsSub">0 Low Stock Reorder</span>
        </div>
        <div class="kpi-icon">
            <i class="ph-fill ph-wrench"></i>
        </div>
    </div>

    <!-- Warehouse Storage Capacity -->
    <div class="kpi-card bg-purple-card">
        <div class="kpi-content">
            <span class="kpi-title">Warehouse Stock</span>
            <span class="kpi-value" id="invKpiStock">0 Items</span>
            <span class="kpi-sub" id="invKpiStockSub"><?php echo count($invBodegas); ?> <?php echo count($invBodegas) === 1 ? 'Bodega' : 'Bodegas'; ?> Active</span>
        </div>
        <div class="kpi-icon">
            <i class="ph-fill ph-warehouse"></i>
        </div>
    </div>
</div>

<!-- 2-Column Content: Left (Master Registry) + Right (Empty for now) -->
<div class="row g-3">
    <!-- Left Column: Master Inventory & Equipment Registry -->
    <div class="col-lg-8">
        <div class="inv-panel-head">
            <div>
                <div class="inv-panel-title">Master Inventory &amp; Equipment Registry</div>
                <div class="inv-desc">Complete registry of registered fleet, implements, spare parts, and warehouse stock.</div>
            </div>
            <div class="inv-search-wrap">
                <i class="ph ph-magnifying-glass"></i>
                <input type="text" class="inv-search-input" id="invSearchInput" placeholder="Search asset ID, plate no., model, or serial...">
            </div>
        </div>

        <div class="inv-cat-pills" id="invCatPills">
            <button type="button" class="inv-cat-pill active" data-cat="all">All (<span id="invAllCount">0</span>)</button>
            <button type="button" class="inv-cat-pill" data-cat="Tractors & Fleet">Tractors &amp; Fleet</button>
            <button type="button" class="inv-cat-pill" data-cat="Implements">Implements</button>
            <button type="button" class="inv-cat-pill" data-cat="Spare Parts">Spare Parts</button>
            <button type="button" class="inv-cat-pill" data-cat="Warehouse Stock">Warehouse Stock</button>
        </div>

        <div class="inv-table-wrap" id="invTableScrollWrap">
            <table class="inv-table">
                <thead>
                    <tr>
                        <th>Asset ID / Name</th>
                        <th>Category</th>
                        <th>Assigned Location</th>
                        <th>Condition / Qty</th>
                        <th>Book Value</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="invTableBody">
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 32px; color: var(--theme-gray-text); opacity: 0.7;">
                            <i class="ph ph-package" style="font-size: 30px; display: block; margin-bottom: 6px;"></i>
                            Loading inventory...
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="inv-table-footer d-none" id="invTableFooter"></div>
        </div>
    </div>

    <!-- Right Column: Value Donut & Scheduled Maintenance -->
    <div class="col-lg-4 d-flex flex-column gap-3">
        <!-- Inventory Value by Category -->
        <div class="inv-panel-card">
            <div class="inv-panel-title">Inventory Value by Category</div>
            <div class="inv-donut-wrap">
                <div id="invDonutChartWrap"></div>
                <div class="inv-donut-legend" id="invDonutLegend"></div>
            </div>
        </div>

        <!-- Scheduled Maintenance & Audits -->
        <div class="inv-panel-card">
            <div class="inv-panel-title">Scheduled Maintenance &amp; Audits</div>
            <div class="inv-maint-tabs" id="invMaintTabs">
                <button type="button" class="inv-maint-tab active" data-mtype="all">All</button>
                <button type="button" class="inv-maint-tab" data-mtype="maintenance">Maintenance</button>
                <button type="button" class="inv-maint-tab" data-mtype="low_stock">Low Stock</button>
                <button type="button" class="inv-maint-tab" data-mtype="audit">Audit</button>
            </div>
            <div class="inv-maint-list" id="invMaintList">
                <div class="inv-maint-item">
                    <div class="inv-maint-sub muted">No scheduled maintenance yet.</div>
                </div>
            </div>
            <a href="javascript:void(0)" class="inv-audit-link" id="invViewAuditLogLink">
                <span>View Asset Depreciation &amp; Audit Log</span>
                <i class="ph ph-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<script>
    (function () {
        const INV_API     = '<?php echo WEB_ROOT; ?>inventory/api/inventory.php';
        let invRowsData   = [];
        let filteredRows  = [];
        let activeCat     = 'all';
        let visibleCount  = 10;

        const scrollWrap  = document.getElementById('invTableScrollWrap');
        const footerEl    = document.getElementById('invTableFooter');
        const tbody       = document.getElementById('invTableBody');
        const searchInput = document.getElementById('invSearchInput');
        const locFilter   = document.getElementById('invFilterLocation');
        const catPills    = document.querySelectorAll('#invCatPills .inv-cat-pill');

        const catIconMap = {
            'Tractors & Fleet': { cls: 'cat-fleet', icon: 'ph-fill ph-tractor' },
            'Implements':       { cls: 'cat-impl',  icon: 'ph-fill ph-gear-six' },
            'Spare Parts':      { cls: 'cat-parts', icon: 'ph-fill ph-wrench' },
            'Warehouse Stock':  { cls: 'cat-stock', icon: 'ph-fill ph-package' }
        };

        function escHtml(str) {
            const d = document.createElement('div');
            d.textContent = str == null ? '' : String(str);
            return d.innerHTML;
        }

        function getStatusClass(st) {
            const s = (st || '').toLowerCase();
            if (s.includes('out') || s.includes('decomm')) return 'st-red';
            if (s.includes('maint') || s.includes('repair') || s.includes('low')) return 'st-amber';
            if (s.includes('idle') || s.includes('order') || s.includes('expir') || s.includes('in use')) return 'st-blue';
            return 'st-green';
        }

        function updateKpis(rows) {
            let totalVal = 0, fleetTotal = 0, fleetOp = 0, fleetMaint = 0, partsCount = 0, partsLow = 0, stockCount = 0;
            rows.forEach(function (r) {
                const qty  = Number(r.quantity || 0);
                const cost = Number(r.unitCost || 0);
                const val  = (r.category === 'Tractors & Fleet' || r.category === 'Implements') ? cost : (qty * cost);
                totalVal += val;

                const stLow = (r.status || '').toLowerCase();
                if (r.category === 'Tractors & Fleet' || r.category === 'Implements') {
                    fleetTotal++;
                    if (stLow.includes('maint') || stLow.includes('repair')) fleetMaint++;
                    else fleetOp++;
                } else if (r.category === 'Spare Parts') {
                    partsCount++;
                    if (stLow.includes('low') || (r.reorderPoint !== null && qty <= Number(r.reorderPoint))) partsLow++;
                } else if (r.category === 'Warehouse Stock') {
                    stockCount++;
                }
            });

            document.getElementById('invAllCount').textContent     = rows.length;
            document.getElementById('invKpiValue').textContent     = '₱ ' + Math.round(totalVal).toLocaleString();
            document.getElementById('invKpiValueSub').textContent  = rows.length + (rows.length === 1 ? ' Item Tracked' : ' Items Tracked');
            document.getElementById('invKpiFleet').textContent     = fleetTotal + (fleetTotal === 1 ? ' Unit' : ' Units');
            document.getElementById('invKpiFleetSub').textContent  = fleetOp + ' Operational • ' + fleetMaint + ' Maintenance';
            document.getElementById('invKpiParts').textContent     = partsCount + (partsCount === 1 ? ' SKU' : ' SKUs');
            document.getElementById('invKpiPartsSub').textContent  = partsLow + ' Low Stock Reorder';
            document.getElementById('invKpiStock').textContent     = stockCount + (stockCount === 1 ? ' Item' : ' Items');

            renderDonutChart(rows);
            renderMaintList(rows);
        }

        function renderDonutChart(rows) {
            const chartWrap = document.getElementById('invDonutChartWrap');
            const legendEl  = document.getElementById('invDonutLegend');
            if (!chartWrap || !legendEl) return;

            const cats = [
                { key: 'Tractors & Fleet', label: 'Tractors & Fleet', color: '#2563EB', val: 0 },
                { key: 'Warehouse Stock',  label: 'Warehouse Stock',  color: '#7C3AED', val: 0 },
                { key: 'Implements',       label: 'Implements',       color: '#3C865A', val: 0 },
                { key: 'Spare Parts',      label: 'Spare Parts',      color: '#D97706', val: 0 }
            ];

            let total = 0;
            rows.forEach(function (r) {
                const qty  = Number(r.quantity || 0);
                const cost = Number(r.unitCost || 0);
                const v    = (r.category === 'Tractors & Fleet' || r.category === 'Implements') ? cost : (qty * cost);
                const c    = cats.find(function (x) { return x.key === r.category; });
                if (c) c.val += v;
                total += v;
            });

            const R = 48, C = 2 * Math.PI * R;
            let offset = 0;
            let arcsSvg = '';

            if (total > 0) {
                cats.forEach(function (c) {
                    const frac = c.val / total;
                    if (frac <= 0) return;
                    const len = frac * C;
                    arcsSvg += '<circle cx="64" cy="64" r="' + R + '" fill="none" stroke="' + c.color + '" stroke-width="18" stroke-dasharray="' + len.toFixed(2) + ' ' + C.toFixed(2) + '" stroke-dashoffset="' + (-offset).toFixed(2) + '" transform="rotate(-90 64 64)" />';
                    offset += len;
                });
            } else {
                arcsSvg = '<circle cx="64" cy="64" r="' + R + '" fill="none" stroke="var(--theme-gray-border)" stroke-width="18" />';
            }

            chartWrap.innerHTML = '<svg class="inv-donut-svg" viewBox="0 0 128 128">' + arcsSvg + '</svg>';

            legendEl.innerHTML = cats.map(function (c) {
                const pct = total > 0 ? Math.round((c.val / total) * 100) : 0;
                return '<div class="inv-legend-item">' +
                    '<span class="inv-legend-dot" style="background-color:' + c.color + ';"></span>' +
                    '<span>' + escHtml(c.label) + ' <strong>' + pct + '%</strong></span>' +
                '</div>';
            }).join('');
        }

        let activeMaintType = 'all';

        document.querySelectorAll('#invMaintTabs .inv-maint-tab').forEach(function (tab) {
            tab.addEventListener('click', function () {
                document.querySelectorAll('#invMaintTabs .inv-maint-tab').forEach(function (t) { t.classList.remove('active'); });
                tab.classList.add('active');
                activeMaintType = tab.getAttribute('data-mtype') || 'all';
                renderMaintList(invRowsData);
            });
        });

        function renderMaintList(rows) {
            const listEl = document.getElementById('invMaintList');
            if (!listEl) return;

            const alerts = [];
            rows.forEach(function (r) {
                let extra = {};
                try { extra = r.extraDetails ? JSON.parse(r.extraDetails) : {}; } catch (e) { extra = {}; }
                const stLow = (r.status || '').toLowerCase();

                if (stLow.includes('maint') || stLow.includes('repair')) {
                    alerts.push({ type: 'maintenance', badge: 'Maintenance', bCls: 'b-maint', title: r.itemName + ' (' + r.inventoryNumber + ')', sub: r.status, muted: false });
                } else if (extra.nextServiceTrigger) {
                    alerts.push({ type: 'audit', badge: 'Audit / Service', bCls: 'b-audit', title: r.itemName + ' (' + r.inventoryNumber + ')', sub: 'Next Service: ' + extra.nextServiceTrigger, muted: false });
                } else if (stLow.includes('low') || (r.reorderPoint !== null && Number(r.quantity || 0) <= Number(r.reorderPoint))) {
                    alerts.push({ type: 'low_stock', badge: 'Low Stock', bCls: 'b-low', title: r.itemName + ' (' + r.inventoryNumber + ')', sub: 'Qty: ' + Number(r.quantity || 0).toLocaleString() + ' • Reorder at ' + (r.reorderPoint || 0), muted: false });
                }
            });

            const shown = activeMaintType === 'all'
                ? alerts
                : alerts.filter(function (a) { return a.type === activeMaintType; });

            if (!shown.length) {
                listEl.innerHTML = '<div class="inv-maint-item"><div class="inv-maint-sub muted">No items in this category.</div></div>';
                return;
            }

            listEl.innerHTML = shown.slice(0, 6).map(function (a) {
                return '<div class="inv-maint-item">' +
                    '<div style="min-width:0;">' +
                        '<div class="inv-maint-title">' + escHtml(a.title) + '</div>' +
                        '<div class="inv-maint-sub' + (a.muted ? ' muted' : '') + '">' + escHtml(a.sub) + '</div>' +
                    '</div>' +
                    '<span class="inv-maint-badge ' + a.bCls + '">' + escHtml(a.badge) + '</span>' +
                '</div>';
            }).join('');
        }

        function renderTable(resetLimit) {
            if (resetLimit) {
                visibleCount = 10;
                if (scrollWrap) scrollWrap.scrollTop = 0;
            }

            const q   = (searchInput ? searchInput.value.trim().toLowerCase() : '');
            const loc = (locFilter ? locFilter.value : 'all');

            filteredRows = invRowsData.filter(function (r) {
                if (activeCat !== 'all' && r.category !== activeCat) return false;
                const locName = r.locationType === 'bodega'
                    ? (r.bodegaName || '')
                    : (r.farmName || '');
                if (loc !== 'all' && locName !== loc) return false;
                if (q) {
                    const hay = [r.inventoryNumber, r.itemName, r.codeNumber, r.category, locName, r.status].join(' ').toLowerCase();
                    if (!hay.includes(q)) return false;
                }
                return true;
            });

            if (!filteredRows.length) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 32px; color: var(--theme-gray-text); opacity: 0.7;"><i class="ph ph-package" style="font-size: 30px; display: block; margin-bottom: 6px;"></i>No inventory items found.</td></tr>';
                if (footerEl) footerEl.classList.add('d-none');
                return;
            }

            const slice = filteredRows.slice(0, visibleCount);
            tbody.innerHTML = slice.map(function (r) {
                let extra = {};
                try { extra = r.extraDetails ? JSON.parse(r.extraDetails) : {}; } catch (e) { extra = {}; }

                const locDisplay = r.locationType === 'bodega'
                    ? (r.bodegaName || '—')
                    : (r.farmName ? (r.farmName + (r.fieldNum ? ' (' + r.fieldNum + ')' : '')) : '—');

                let condQty = '—';
                if (r.category === 'Tractors & Fleet') {
                    condQty = extra.currentMeter || '1 Unit';
                } else if (r.category === 'Implements') {
                    condQty = extra.compatibleTractor || '1 Unit';
                } else {
                    const qNum = Number(r.quantity || 0);
                    condQty = qNum.toLocaleString() + (r.reorderPoint !== null ? ' (Min: ' + r.reorderPoint + ')' : '');
                }

                const qty  = Number(r.quantity || 0);
                const cost = Number(r.unitCost || 0);
                const bookVal = (r.category === 'Tractors & Fleet' || r.category === 'Implements') ? cost : (qty * cost);
                const stText = r.status || 'Active';
                const cMeta  = catIconMap[r.category] || { cls: 'cat-stock', icon: 'ph-fill ph-package' };

                return '<tr>' +
                    '<td>' +
                        '<div class="inv-item-cell">' +
                            '<span class="inv-row-cat-icon ' + cMeta.cls + '" title="' + escHtml(r.category) + '"><i class="' + cMeta.icon + '"></i></span>' +
                            '<div>' +
                                '<strong>' + escHtml(r.inventoryNumber) + '</strong> &bull; ' + escHtml(r.itemName) +
                                (r.codeNumber ? '<div style="font-size:11px;color:var(--theme-gray-text);">' + escHtml(r.codeNumber) + '</div>' : '') +
                            '</div>' +
                        '</div>' +
                    '</td>' +
                    '<td>' + escHtml(r.category) + '</td>' +
                    '<td>' + escHtml(locDisplay) + '</td>' +
                    '<td>' + escHtml(condQty) + '</td>' +
                    '<td style="white-space:nowrap;">&#8369; ' + Math.round(bookVal).toLocaleString() + '</td>' +
                    '<td><span class="inv-status-pill ' + getStatusClass(stText) + '">' + escHtml(stText) + '</span></td>' +
                '</tr>';
            }).join('');

            if (footerEl) {
                footerEl.classList.remove('d-none');
                if (filteredRows.length > slice.length) {
                    footerEl.textContent = 'Showing ' + slice.length + ' of ' + filteredRows.length + ' items — scroll down to load 10 more';
                } else {
                    footerEl.textContent = 'Showing all ' + filteredRows.length + (filteredRows.length === 1 ? ' item' : ' items');
                }
            }
        }

        if (scrollWrap) {
            scrollWrap.addEventListener('scroll', function () {
                if (visibleCount >= filteredRows.length) return;
                if (scrollWrap.scrollTop + scrollWrap.clientHeight >= scrollWrap.scrollHeight - 24) {
                    visibleCount = Math.min(filteredRows.length, visibleCount + 10);
                    renderTable(false);
                }
            });
        }

        function loadInventory() {
            fetch(INV_API)
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.status === 'success') {
                        invRowsData = res.data || [];
                        updateKpis(invRowsData);
                        renderTable(true);
                    }
                })
                .catch(function () {});
        }

        window.loadInventory = loadInventory;

        catPills.forEach(function (btn) {
            btn.addEventListener('click', function () {
                catPills.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                activeCat = btn.getAttribute('data-cat') || 'all';
                renderTable(true);
            });
        });

        if (searchInput) searchInput.addEventListener('input', function () { renderTable(true); });
        if (locFilter) locFilter.addEventListener('change', function () { renderTable(true); });

        document.addEventListener('DOMContentLoaded', loadInventory);
    })();
</script>

<?php include __DIR__ . '/modal/add-asset-stock.php'; ?>
<?php include __DIR__ . '/modal/transfer-modal.php'; ?>
<?php include __DIR__ . '/modal/audit-modal.php'; ?>
<?php include __DIR__ . '/modal/bodega-drawer.php'; ?>
