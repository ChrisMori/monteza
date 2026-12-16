<?php
// Modal: Deliveries & Scale Tickets Log (production/modal/deliveries-scale-tickets.php)
?>
<style>
    #deliveriesScaleTicketsModal .modal-content {
        background-color: var(--theme-white);
        color: var(--theme-black);
        border: 1px solid var(--theme-gray-border);
        border-radius: 14px;
    }

    #deliveriesScaleTicketsModal .modal-header {
        border-bottom: 1px solid var(--theme-gray-border);
        padding: 16px 22px;
    }

    #deliveriesScaleTicketsModal .modal-body {
        padding: 18px 22px;
    }

    #deliveriesScaleTicketsModal .modal-footer {
        border-top: 1px solid var(--theme-gray-border);
        padding: 14px 22px;
    }

    .dst-kpi-strip {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }

    @media (max-width: 768px) {
        .dst-kpi-strip {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    .dst-kpi-item {
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-gray-border);
        border-radius: 10px;
        padding: 10px 14px;
    }

    .dst-kpi-label {
        font-size: 11px;
        font-weight: 600;
        color: var(--theme-gray-text);
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .dst-kpi-val {
        font-size: 16px;
        font-weight: 700;
        color: var(--theme-black);
        margin-top: 2px;
    }

    .dst-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }

    .dst-status-badge {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .dst-status-verified {
        background-color: rgba(60, 134, 90, 0.14);
        color: #2f6b47;
    }

    .dst-status-pending {
        background-color: rgba(217, 119, 6, 0.14);
        color: #b45309;
    }

    .dst-status-rejected {
        background-color: rgba(220, 38, 38, 0.14);
        color: #b91c1c;
    }

    :root[data-theme="dark"] .dst-status-verified { color: #6ee7b7; }
    :root[data-theme="dark"] .dst-status-pending  { color: #fcd34d; }
    :root[data-theme="dark"] .dst-status-rejected { color: #fca5a5; }
</style>

<div class="modal fade" id="deliveriesScaleTicketsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold" style="font-size:16px;">Deliveries &amp; Scale Tickets Log</h5>
                    <div style="font-size:12px; color:var(--theme-gray-text);">Detailed view of all cane deliveries to sugar centrals.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <!-- Summary Strip -->
                <div class="dst-kpi-strip">
                    <div class="dst-kpi-item">
                        <div class="dst-kpi-label">Total Deliveries</div>
                        <div class="dst-kpi-val" id="dstTotalDeliveries">0</div>
                    </div>
                    <div class="dst-kpi-item">
                        <div class="dst-kpi-label">Total Gross Cane Weight</div>
                        <div class="dst-kpi-val" id="dstTotalGross">0.0 TC</div>
                    </div>
                    <div class="dst-kpi-item">
                        <div class="dst-kpi-label">Total Net Cane Weight</div>
                        <div class="dst-kpi-val" id="dstTotalNet" style="color:var(--theme-green);">0.0 TC</div>
                    </div>
                    <div class="dst-kpi-item">
                        <div class="dst-kpi-label">Average Truck Weight</div>
                        <div class="dst-kpi-val" id="dstAvgTruck">0.0 TC</div>
                    </div>
                </div>

                <!-- Filter Bar -->
                <div class="dst-toolbar">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <select id="dstBatchFilter" class="prod-filter-select" style="height:34px; font-size:12.5px;">
                            <option value="0">All Harvest Batches</option>
                        </select>
                        <select id="dstStatusFilter" class="prod-filter-select" style="height:34px; font-size:12.5px; min-width:130px;">
                            <option value="all">All Statuses</option>
                            <option value="Verified">Verified</option>
                            <option value="Pending">Pending</option>
                            <option value="Rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="prod-search-wrap">
                        <i class="ph ph-magnifying-glass"></i>
                        <input type="text" id="dstSearchInput" class="prod-search-input" placeholder="Search ticket #, truck, mill...">
                    </div>
                </div>

                <!-- Table -->
                <div class="prod-table-wrap">
                    <table class="prod-table">
                        <thead>
                            <tr>
                                <th>Scale Ticket #</th>
                                <th>Date &amp; Time</th>
                                <th>Batch / Field</th>
                                <th>Truck / Hauler</th>
                                <th>Gross Weight (TC)</th>
                                <th>Deductions (TC)</th>
                                <th>Net Weight (TC)</th>
                                <th>Destination</th>
                                <th>Status</th>
                                <th style="text-align:right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="dstTableBody">
                            <tr>
                                <td colspan="10" class="prod-empty">Loading deliveries...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Back</button>
                <button type="button" class="prod-btn-primary" id="btnOpenLogNewDelivery">
                    <i class="ph ph-plus"></i>
                    <span>Log New Delivery</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    window.prodDeliveriesCache  = [];
    window.prodNextTicketNum    = '';

    window.populateDeliveryBatchDropdown = function (batches) {
        const filterSel = document.getElementById('dstBatchFilter');
        const formSel   = document.getElementById('delBatchId');
        const curFilter = filterSel ? filterSel.value : '0';

        const optsHtml = (batches || []).map(b => {
            const label = [b.batchCode, b.farmName, b.fieldNum ? ('Field ' + b.fieldNum) : ''].filter(Boolean).join(' - ');
            return `<option value="${b.batchId}" data-variety="${prodEsc(b.variety || '')}" data-area="${prodEsc(b.areaCut || '0')}" data-dest="${prodEsc(b.millDestination || '')}">${prodEsc(label)}</option>`;
        }).join('');

        if (filterSel) {
            filterSel.innerHTML = '<option value="0">All Harvest Batches</option>' + optsHtml;
            filterSel.value = curFilter || '0';
        }
        if (formSel) {
            formSel.innerHTML = '<option value="">Select Harvest Batch</option>' + optsHtml;
        }
    };

    window.loadDeliveriesLog = function () {
        const batchId = document.getElementById('dstBatchFilter')?.value || '0';
        const status  = document.getElementById('dstStatusFilter')?.value || 'all';
        const search  = document.getElementById('dstSearchInput')?.value.trim() || '';

        const params = new URLSearchParams({ batchId, status, search });
        fetch(window.PROD_API_DELIVERY + '?' + params.toString())
            .then(r => r.json())
            .then(res => {
                if (res.status !== 'success') return;
                window.prodDeliveriesCache = res.data || [];
                window.prodNextTicketNum   = res.nextTicketNum || '';

                const s = res.summary || {};
                document.getElementById('dstTotalDeliveries').textContent = prodFmtNum(s.totalDeliveries, 0);
                document.getElementById('dstTotalGross').textContent      = prodFmtNum(s.totalGrossWeight, 1) + ' TC';
                document.getElementById('dstTotalNet').textContent        = prodFmtNum(s.totalNetWeight, 1) + ' TC';
                document.getElementById('dstAvgTruck').textContent        = prodFmtNum(s.avgTruckWeight, 1) + ' TC';

                renderDeliveriesTable(window.prodDeliveriesCache);
            });
    };

    function renderDeliveriesTable(rows) {
        const tbody = document.getElementById('dstTableBody');
        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="10" class="prod-empty">No cane deliveries recorded yet. Click <strong>+ Log New Delivery</strong> to add one.</td></tr>';
            return;
        }

        tbody.innerHTML = rows.map(r => {
            const statusCls = r.deliveryStatus === 'Verified'
                ? 'dst-status-verified'
                : (r.deliveryStatus === 'Rejected' ? 'dst-status-rejected' : 'dst-status-pending');

            const batchField = [r.batchCode, r.farmName, r.fieldNum ? ('Field ' + r.fieldNum) : ''].filter(Boolean).join(' - ');
            const dt = r.deliveryDateTime ? new Date(r.deliveryDateTime.replace(' ', 'T')) : null;
            const dtFmt = dt && !isNaN(dt.getTime())
                ? dt.toLocaleDateString('en-US', { month: 'short', day: '2-digit' }) + ', ' + dt.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })
                : (r.deliveryDateTime || '—');

            return `
                <tr>
                    <td><strong>${prodEsc(r.scaleTicketNum)}</strong></td>
                    <td>${prodEsc(dtFmt)}</td>
                    <td>${prodEsc(batchField || '—')}</td>
                    <td>${prodEsc(r.truckHauler || '—')}</td>
                    <td>${prodFmtNum(r.grossWeight, 1)} TC</td>
                    <td>${prodFmtNum(r.deductions, 1)} TC</td>
                    <td><strong>${prodFmtNum(r.netWeight, 1)} TC</strong></td>
                    <td>${prodEsc(r.destination || '—')}</td>
                    <td><span class="dst-status-badge ${statusCls}">${prodEsc(r.deliveryStatus)}</span></td>
                    <td style="text-align:right;">
                        <button type="button" class="prod-action-btn" title="Edit Delivery" onclick="openEditDeliveryModal(${r.deliveryId})">
                            <i class="ph ph-pencil-simple"></i>
                        </button>
                        <button type="button" class="prod-action-btn delete" title="Delete Delivery" onclick="deleteCaneDelivery(${r.deliveryId}, '${prodEsc(r.scaleTicketNum)}')">
                            <i class="ph ph-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        }).join('');
    }

    window.openDeliveriesModal = function (batchId) {
        const filterSel = document.getElementById('dstBatchFilter');
        if (filterSel) {
            filterSel.value = batchId ? String(batchId) : '0';
        }
        window.loadDeliveriesLog();
        bootstrap.Modal.getOrCreateInstance(document.getElementById('deliveriesScaleTicketsModal')).show();
    };

    window.deleteCaneDelivery = function (deliveryId, ticketNum) {
        Swal.fire({
            icon: 'warning',
            title: 'Delete Delivery?',
            text: 'Remove scale ticket ' + ticketNum + '?',
            showCancelButton: true,
            confirmButtonColor: '#DC2626',
            confirmButtonText: 'Yes, delete'
        }).then(result => {
            if (!result.isConfirmed) return;
            const fd = new FormData();
            fd.append('action', 'delete');
            fd.append('deliveryId', deliveryId);
            fetch(window.PROD_API_DELIVERY, { method: 'POST', body: fd })
                .then(r => r.json())
                .then(res => {
                    if (res.status === 'success') {
                        showAlert('success', 'Deleted', res.message);
                        window.loadDeliveriesLog();
                    } else {
                        showAlert('warning', 'Error', res.message || 'Failed to delete delivery.');
                    }
                });
        });
    };

    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('dstBatchFilter').addEventListener('change', window.loadDeliveriesLog);
        document.getElementById('dstStatusFilter').addEventListener('change', window.loadDeliveriesLog);

        let dstTimer = null;
        document.getElementById('dstSearchInput').addEventListener('input', function () {
            clearTimeout(dstTimer);
            dstTimer = setTimeout(window.loadDeliveriesLog, 250);
        });

        document.getElementById('btnOpenLogNewDelivery').addEventListener('click', function () {
            const currentBatch = document.getElementById('dstBatchFilter').value || '';
            if (typeof window.openAddDeliveryModal === 'function') {
                window.openAddDeliveryModal(currentBatch !== '0' ? currentBatch : '');
            }
        });
    });
</script>
