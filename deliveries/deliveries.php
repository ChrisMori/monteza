<?php
$delClientId   = 0;
$delBatches    = [];
$delVarieties  = [];
$delCrews      = [];
$delEmployees  = [];
$delCropYears  = [];

if (isset($conn) && isset($_SESSION['user_id'])) {
    try {
        $stmtU = $conn->prepare("SELECT clientId FROM tblUser WHERE userId = :uid LIMIT 1");
        $stmtU->execute([':uid' => (int) $_SESSION['user_id']]);
        $uRow = $stmtU->fetch(PDO::FETCH_ASSOC);
        $delClientId = isset($uRow['clientId']) && $uRow['clientId'] !== null ? (int) $uRow['clientId'] : 0;

        // Harvest Batches for Linked Harvest Batch dropdown
        try {
            $stmtB = $conn->prepare("
                SELECT batchId, batchCode, farmName, fieldNum, variety, cropYear, millDestination
                FROM tblHarvestBatch
                WHERE clientId = :cid AND isDeleted = 0
                ORDER BY dateLogged DESC, batchId DESC
            ");
            $stmtB->execute([':cid' => $delClientId]);
            $delBatches = $stmtB->fetchAll(PDO::FETCH_ASSOC);
            foreach ($delBatches as $b) {
                $cy = trim((string) ($b['cropYear'] ?? ''));
                if ($cy !== '' && !in_array($cy, $delCropYears, true)) {
                    $delCropYears[] = $cy;
                }
            }
        } catch (PDOException $e) {
            $delBatches = [];
        }

        // Varieties
        try {
            $stmtV = $conn->prepare("
                SELECT varietyName
                FROM tblVariety
                WHERE (isDefault = 1 OR clientId = :cid) AND isDeleted = 0
                ORDER BY varietyName ASC
            ");
            $stmtV->execute([':cid' => $delClientId]);
            $delVarieties = $stmtV->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            $delVarieties = [];
        }

        // Crews for Field Leader / Crew Gang
        try {
            $stmtC = $conn->prepare("
                SELECT crewId, crewName
                FROM tblCrew
                WHERE clientId = :cid AND isDeleted = 0
                ORDER BY crewName ASC
            ");
            $stmtC->execute([':cid' => $delClientId]);
            $delCrews = $stmtC->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $delCrews = [];
        }

        // Employees for universal Employee Select2 (Verified By)
        try {
            $stmtE = $conn->prepare("
                SELECT e.employeeId, e.employeeNum, e.firstName, e.lastName, e.employeeImg, p.positionName
                FROM tblEmployee e
                LEFT JOIN tblPosition p ON p.positionId = e.positionId
                WHERE e.clientId = :cid AND e.isDeleted = 0
                ORDER BY e.firstName ASC, e.lastName ASC
            ");
            $stmtE->execute([':cid' => $delClientId]);
            $delEmployees = $stmtE->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $delEmployees = [];
        }

        // Crop years from tblHaulingTrip
        try {
            $stmtCy = $conn->prepare("
                SELECT DISTINCT cropYear
                FROM tblHaulingTrip
                WHERE clientId = :cid AND isDeleted = 0 AND cropYear IS NOT NULL AND cropYear != ''
            ");
            $stmtCy->execute([':cid' => $delClientId]);
            foreach ($stmtCy->fetchAll(PDO::FETCH_COLUMN) as $cy) {
                $cy = trim((string) $cy);
                if ($cy !== '' && !in_array($cy, $delCropYears, true)) {
                    $delCropYears[] = $cy;
                }
            }
        } catch (PDOException $e) {
            // Table may not exist yet
        }

        $curYear = (int) date('Y');
        $defaultCy = ($curYear - 1) . '-' . $curYear;
        if (!in_array($defaultCy, $delCropYears, true)) {
            $delCropYears[] = $defaultCy;
        }
        rsort($delCropYears);
    } catch (PDOException $e) {
        // Fallback
    }
}
?>

<style>
    .bg-danger-card {
        background-color: #DC2626;
        color: #FFFFFF;
    }

    .del-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .del-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--theme-black);
        margin-bottom: 2px;
    }

    .del-desc {
        font-size: 12.5px;
        color: var(--theme-gray-text);
    }

    .del-controls {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
        margin-left: auto;
    }

    .del-filter-select {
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

    .del-filter-select:focus {
        border-color: var(--theme-green);
    }

    .del-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 16px;
        align-items: start;
    }

    @media (max-width: 1100px) {
        .del-main-grid {
            grid-template-columns: 1fr;
        }
    }

    .del-card {
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        border-radius: 12px;
        padding: 16px 18px;
    }

    .del-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
        flex-wrap: wrap;
    }

    .del-card-title {
        font-size: 14.5px;
        font-weight: 700;
        color: var(--theme-black);
        margin: 0;
    }

    .del-search-wrap {
        position: relative;
        width: 240px;
        max-width: 100%;
    }

    .del-search-wrap i {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--theme-gray-text);
        font-size: 14px;
        pointer-events: none;
    }

    .del-search-input {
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

    .del-table-wrap {
        overflow-x: auto;
    }

    .del-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12.5px;
    }

    .del-table thead th {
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

    .del-table tbody td {
        padding: 11px 10px;
        border-bottom: 1px solid var(--theme-gray-border);
        color: var(--theme-black);
        vertical-align: middle;
        white-space: nowrap;
    }

    .del-table tbody tr:last-child td {
        border-bottom: none;
    }

    .del-table tbody tr:hover {
        background-color: var(--theme-gray-bg);
    }

    .del-sub {
        font-size: 11.5px;
        color: var(--theme-gray-text);
    }

    .del-right-col {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .del-mill-item {
        margin-bottom: 12px;
    }

    .del-mill-item:last-child {
        margin-bottom: 0;
    }

    .del-mill-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12.5px;
        margin-bottom: 5px;
        gap: 8px;
    }

    .del-mill-name {
        font-weight: 600;
        color: var(--theme-black);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .del-mill-val {
        font-weight: 700;
        color: var(--theme-green);
        flex-shrink: 0;
    }

    .del-progress {
        height: 7px;
        border-radius: 99px;
        background-color: var(--theme-gray-bg);
        overflow: hidden;
    }

    .del-progress-bar {
        height: 100%;
        border-radius: 99px;
        background-color: var(--theme-green);
        transition: width 0.3s ease;
    }

    .del-quick-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 9px 10px;
        border-radius: 8px;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-gray-bg);
        color: var(--theme-black);
        font-size: 12.5px;
        font-weight: 600;
        margin-bottom: 8px;
        cursor: pointer;
        width: 100%;
        text-align: left;
        transition: all 0.15s ease;
    }

    .del-quick-item:hover {
        border-color: var(--theme-green);
        color: var(--theme-green);
    }

    .del-btn-outline {
        width: 100%;
        margin-top: 6px;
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

    .del-btn-outline:hover {
        background-color: var(--theme-green);
        color: #FFFFFF;
    }

    .del-status-pill {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .del-st-verified    { background-color: rgba(60, 134, 90, 0.14); color: #2f6b47; }
    .del-st-transit     { background-color: rgba(37, 99, 235, 0.14); color: #1d4ed8; }
    .del-st-discrepancy { background-color: rgba(220, 38, 38, 0.14); color: #b91c1c; }
    .del-st-pending     { background-color: rgba(217, 119, 6, 0.14); color: #b45309; }

    :root[data-theme="dark"] .del-st-verified    { color: #6ee7b7; }
    :root[data-theme="dark"] .del-st-transit     { color: #93c5fd; }
    :root[data-theme="dark"] .del-st-discrepancy { color: #fca5a5; }
    :root[data-theme="dark"] .del-st-pending     { color: #fcd34d; }

    .del-action-btn {
        border: none;
        background: transparent;
        color: var(--theme-gray-text);
        padding: 4px 6px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 15px;
        transition: all 0.15s ease;
    }

    .del-action-btn:hover {
        background-color: var(--theme-gray-border);
        color: var(--theme-black);
    }

    .del-action-btn.delete:hover {
        color: #DC2626;
        background-color: rgba(220, 38, 38, 0.1);
    }

    .del-empty {
        text-align: center;
        padding: 32px 16px;
        color: var(--theme-gray-text);
        font-size: 13px;
    }
</style>

<!-- Header -->
<div class="del-header">
    <div>
        <div class="del-title">Hauling &amp; Deliveries</div>
        <div class="del-desc">Track haulage, scale tickets (trip receipts), and cane tonnage dispatched to the mills</div>
    </div>

    <div class="del-controls">
        <select id="delCropYearFilter" class="del-filter-select" aria-label="Filter by Crop Year">
            <option value="all">All Crop Years</option>
            <?php foreach ($delCropYears as $cy): ?>
                <option value="<?php echo htmlspecialchars($cy); ?>">Crop Year: <?php echo htmlspecialchars($cy); ?></option>
            <?php endforeach; ?>
        </select>

        <select id="delHaulerFilter" class="del-filter-select" aria-label="Filter by Hauler">
            <option value="all">All Haulers</option>
        </select>

        <button type="button" class="btn btn-success" id="btnOpenDispatchTrip">
            <i class="ph ph-plus"></i>
            <span>Dispatch Trip</span>
        </button>
    </div>
</div>

<!-- 4 KPI Cards -->
<div class="kpi-grid">
    <div class="kpi-card bg-success-card">
        <div class="kpi-content">
            <div class="kpi-title">Active Haulers &amp; Trucks</div>
            <div class="kpi-value" id="delKpiActive">0 Active Trips</div>
            <div class="kpi-sub" id="delKpiActiveSub">0 total trips dispatched</div>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-truck"></i>
        </div>
    </div>

    <div class="kpi-card bg-primary-card">
        <div class="kpi-content">
            <div class="kpi-title">Gross Tonnage (TC)</div>
            <div class="kpi-value" id="delKpiGross">0.0 TC</div>
            <div class="kpi-sub">Total dispatched &amp; weighed</div>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-scales"></i>
        </div>
    </div>

    <div class="kpi-card bg-warning-card">
        <div class="kpi-content">
            <div class="kpi-title">Scale Tickets Received</div>
            <div class="kpi-value" id="delKpiVerified">0 Tickets</div>
            <div class="kpi-sub">Verified at weighbridge</div>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-ticket"></i>
        </div>
    </div>

    <div class="kpi-card bg-danger-card">
        <div class="kpi-content">
            <div class="kpi-title">Transit Discrepancies</div>
            <div class="kpi-value" id="delKpiAlerts">0 Alerts</div>
            <div class="kpi-sub" id="delKpiAlertsSub">Cleared</div>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-warning-circle"></i>
        </div>
    </div>
</div>

<!-- Main 2-Column Content -->
<div class="del-main-grid">
    <!-- Left: Scale Ticket Logs & Hauling History -->
    <div class="del-card">
        <div class="del-card-head">
            <h2 class="del-card-title">Scale Ticket Logs &amp; Hauling History</h2>
            <div class="del-search-wrap">
                <i class="ph ph-magnifying-glass"></i>
                <input type="text" id="delSearchInput" class="del-search-input" placeholder="Search ticket, truck, or driver...">
            </div>
        </div>

        <div class="del-table-wrap">
            <table class="del-table">
                <thead>
                    <tr>
                        <th>Ticket &amp; Date</th>
                        <th>Hauler &amp; Truck</th>
                        <th>Trip Origin</th>
                        <th>Mill Destination</th>
                        <th>Gross Tons (TC)</th>
                        <th>Tare (TC)</th>
                        <th>Net Tons (TC)</th>
                        <th>Status</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody id="delTripsTableBody">
                    <tr>
                        <td colspan="9" class="del-empty">Loading hauling trips...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right: Deliveries by Sugar Mill & Quick Tracking Actions -->
    <div class="del-right-col">
        <div class="del-card">
            <div class="del-card-head">
                <h2 class="del-card-title">Deliveries by Sugar Mill</h2>
            </div>
            <div id="delMillBreakdown">
                <div class="del-empty" style="padding:16px 8px;">No mill deliveries yet.</div>
            </div>
        </div>

        <div class="del-card">
            <div class="del-card-head">
                <h2 class="del-card-title">Quick Tracking Actions</h2>
            </div>

            <button type="button" class="del-quick-item" id="btnQuickDispatch">
                <span><i class="ph ph-ticket me-2"></i>Digital Trip Ticket Creation</span>
                <i class="ph ph-arrow-up-right"></i>
            </button>

            <button type="button" class="del-quick-item" id="btnQuickWeighbridge">
                <span><i class="ph ph-scales me-2"></i>Weighbridge Integration Status</span>
                <i class="ph ph-check-circle" style="color:var(--theme-green);"></i>
            </button>

            <button type="button" class="del-quick-item" id="btnQuickPrint">
                <span><i class="ph ph-printer me-2"></i>Print Hauling Manifests</span>
                <i class="ph ph-arrow-up-right"></i>
            </button>

            <button type="button" class="del-btn-outline" id="btnOpenScaleVerification">
                <span>Log Scale Ticket Verification</span>
                <i class="ph ph-arrow-right"></i>
            </button>
        </div>
    </div>
</div>

<!-- Separate Modal Files -->
<?php include __DIR__ . '/modal/dispatch-trip.php'; ?>
<?php include __DIR__ . '/modal/scale-ticket-verification.php'; ?>

<script>
    window.DEL_API_TRIP      = '<?php echo WEB_ROOT; ?>deliveries/api/hauling-trip.php';
    window.delTripsCache     = [];
    window.delNextTicketNo   = '';

    function delFmtNum(n, dec) {
        const num = parseFloat(n) || 0;
        return num.toLocaleString('en-US', {
            minimumFractionDigits: dec,
            maximumFractionDigits: dec
        });
    }

    function delEsc(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function delFmtDate(dtStr) {
        if (!dtStr) return '—';
        const d = new Date(dtStr.replace(' ', 'T'));
        if (isNaN(d.getTime())) return dtStr;
        return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit' });
    }

    window.loadHaulingTrips = function () {
        const cropYear = document.getElementById('delCropYearFilter')?.value || 'all';
        const hauler   = document.getElementById('delHaulerFilter')?.value || 'all';
        const search   = document.getElementById('delSearchInput')?.value.trim() || '';

        const params = new URLSearchParams({ cropYear, hauler, search });

        fetch(window.DEL_API_TRIP + '?' + params.toString())
            .then(r => r.json())
            .then(res => {
                if (res.status !== 'success') {
                    showAlert('warning', 'Error', res.message || 'Failed to load hauling trips.');
                    return;
                }
                window.delTripsCache   = res.data || [];
                window.delNextTicketNo = res.nextTicketNo || '';

                renderDelKPIs(res.kpis || {});
                renderDelTripsTable(window.delTripsCache);
                renderDelMillBreakdown(res.millBreakdown || []);
                populateHaulerFilter(res.haulers || [], hauler);

                if (typeof window.populateVerifyTripDropdown === 'function') {
                    window.populateVerifyTripDropdown(window.delTripsCache);
                }
            })
            .catch(() => {
                document.getElementById('delTripsTableBody').innerHTML =
                    '<tr><td colspan="9" class="del-empty">Unable to load hauling trips.</td></tr>';
            });
    };

    function populateHaulerFilter(haulers, currentVal) {
        const sel = document.getElementById('delHaulerFilter');
        if (!sel) return;
        const opts = ['<option value="all">All Haulers</option>']
            .concat(haulers.map(h => `<option value="${delEsc(h)}">${delEsc(h)}</option>`));
        sel.innerHTML = opts.join('');
        sel.value = currentVal || 'all';
    }

    function renderDelKPIs(k) {
        document.getElementById('delKpiActive').textContent    = (k.activeTrips || 0) + ' Active Trips';
        document.getElementById('delKpiActiveSub').textContent = (k.totalTrips || 0) + ' total trips dispatched';
        document.getElementById('delKpiGross').textContent     = delFmtNum(k.grossTonnage, 1) + ' TC';
        document.getElementById('delKpiVerified').textContent  = (k.verifiedTickets || 0) + ' Tickets';
        const alerts = k.discrepancyAlerts || 0;
        document.getElementById('delKpiAlerts').textContent    = alerts + ' Alerts';
        document.getElementById('delKpiAlertsSub').textContent = alerts > 0 ? 'Requires review' : 'Cleared';
    }

    function renderDelTripsTable(rows) {
        const tbody = document.getElementById('delTripsTableBody');
        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="9" class="del-empty">No hauling trips found. Click <strong>+ Dispatch Trip</strong> to issue a trip ticket.</td></tr>';
            return;
        }

        tbody.innerHTML = rows.map(r => {
            const gross = r.verifiedGrossWeight !== null ? parseFloat(r.verifiedGrossWeight) : parseFloat(r.estGrossLoad);
            const tare  = r.verifiedTareWeight  !== null ? parseFloat(r.verifiedTareWeight)  : parseFloat(r.tareWeight);
            const net   = r.verifiedNetWeight   !== null ? parseFloat(r.verifiedNetWeight)   : parseFloat(r.estNetCane);

            const st = r.tripStatus || 'In Transit to Mill';
            let stCls = 'del-st-transit';
            if (st === 'Verified') stCls = 'del-st-verified';
            else if (st === 'Minor Discrepancy' || st === 'Major Mismatch') stCls = 'del-st-discrepancy';
            else if (st === 'Loading at Field') stCls = 'del-st-pending';

            return `
                <tr>
                    <td>
                        <div><strong>${delEsc(r.tripTicketNo)}</strong></div>
                        <div class="del-sub">${delEsc(delFmtDate(r.dispatchDateTime))}</div>
                    </td>
                    <td>
                        <div><strong>${delEsc(r.haulingContractor)}</strong></div>
                        <div class="del-sub">${delEsc(r.truckPlateNo || r.assignedDriver || '—')}</div>
                    </td>
                    <td>${delEsc(r.tripOrigin || '—')}</td>
                    <td>${delEsc(r.millDestination || '—')}</td>
                    <td>${delFmtNum(gross, 2)} TC</td>
                    <td>${delFmtNum(tare, 2)}</td>
                    <td><strong>${delFmtNum(net, 2)}</strong></td>
                    <td><span class="del-status-pill ${stCls}">${delEsc(st)}</span></td>
                    <td style="text-align:right;">
                        <button type="button" class="del-action-btn" title="Verify Scale Ticket" onclick="openScaleVerifyModal(${r.tripId})">
                            <i class="ph ph-check-square"></i>
                        </button>
                        <button type="button" class="del-action-btn" title="Edit Trip" onclick="openEditDispatchModal(${r.tripId})">
                            <i class="ph ph-pencil-simple"></i>
                        </button>
                        <button type="button" class="del-action-btn delete" title="Delete Trip" onclick="deleteHaulingTrip(${r.tripId}, '${delEsc(r.tripTicketNo)}')">
                            <i class="ph ph-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function renderDelMillBreakdown(items) {
        const container = document.getElementById('delMillBreakdown');
        if (!items.length) {
            container.innerHTML = '<div class="del-empty" style="padding:16px 8px;">No mill deliveries yet.</div>';
            return;
        }
        const maxTc = Math.max(...items.map(i => parseFloat(i.tonnage) || 0), 1);
        container.innerHTML = items.map(item => {
            const pct = Math.min(100, Math.round(((parseFloat(item.tonnage) || 0) / maxTc) * 100));
            return `
                <div class="del-mill-item">
                    <div class="del-mill-row">
                        <span class="del-mill-name" title="${delEsc(item.mill)}">${delEsc(item.mill)}</span>
                        <span class="del-mill-val">${delFmtNum(item.tonnage, 1)} TC</span>
                    </div>
                    <div class="del-progress">
                        <div class="del-progress-bar" style="width: ${pct}%;"></div>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.deleteHaulingTrip = function (tripId, ticketNo) {
        Swal.fire({
            icon: 'warning',
            title: 'Delete Hauling Trip?',
            text: 'Remove trip ticket ' + ticketNo + '?',
            showCancelButton: true,
            confirmButtonColor: '#DC2626',
            confirmButtonText: 'Yes, delete'
        }).then(result => {
            if (!result.isConfirmed) return;
            const fd = new FormData();
            fd.append('action', 'delete');
            fd.append('tripId', tripId);
            fetch(window.DEL_API_TRIP, { method: 'POST', body: fd })
                .then(r => r.json())
                .then(res => {
                    if (res.status === 'success') {
                        showAlert('success', 'Deleted', res.message);
                        window.loadHaulingTrips();
                    } else {
                        showAlert('warning', 'Error', res.message || 'Failed to delete trip.');
                    }
                });
        });
    };

    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('delCropYearFilter').addEventListener('change', window.loadHaulingTrips);
        document.getElementById('delHaulerFilter').addEventListener('change', window.loadHaulingTrips);

        let delTimer = null;
        document.getElementById('delSearchInput').addEventListener('input', function () {
            clearTimeout(delTimer);
            delTimer = setTimeout(window.loadHaulingTrips, 250);
        });

        document.getElementById('btnOpenDispatchTrip').addEventListener('click', function () {
            if (typeof window.openAddDispatchModal === 'function') window.openAddDispatchModal();
        });
        document.getElementById('btnQuickDispatch').addEventListener('click', function () {
            if (typeof window.openAddDispatchModal === 'function') window.openAddDispatchModal();
        });
        document.getElementById('btnOpenScaleVerification').addEventListener('click', function () {
            if (typeof window.openScaleVerifyModal === 'function') window.openScaleVerifyModal(0);
        });
        document.getElementById('btnQuickWeighbridge').addEventListener('click', function () {
            showAlert('info', 'Weighbridge Integration', 'Digital weighbridge verification is active and ready for scale ticket logging.');
        });
        document.getElementById('btnQuickPrint').addEventListener('click', function () {
            window.print();
        });

        window.loadHaulingTrips();
    });
</script>
