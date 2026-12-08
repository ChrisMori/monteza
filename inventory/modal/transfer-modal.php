<?php
$trEmployees = [];
if (isset($conn) && isset($_SESSION['user_id'])) {
    try {
        $stmtU = $conn->prepare("SELECT clientId FROM tblUser WHERE userId = :uid LIMIT 1");
        $stmtU->execute([':uid' => (int) $_SESSION['user_id']]);
        $uRow = $stmtU->fetch(PDO::FETCH_ASSOC);
        $trClientId = isset($uRow['clientId']) && $uRow['clientId'] !== null ? (int) $uRow['clientId'] : 0;

        $stmtEmp = $conn->prepare("
            SELECT e.employeeId, e.employeeNum, e.firstName, e.lastName, ed.IDPicture, d.departmentName, p.positionName
            FROM tblEmployee e
            LEFT JOIN tblEmployeeDetails ed ON ed.employeeId = e.employeeId AND ed.isDeleted = 0
            LEFT JOIN tblDepartment d ON d.departmentId = e.departmentId AND d.isDeleted = 0
            LEFT JOIN tblPosition p ON p.positionId = e.positionId AND p.isDeleted = 0
            WHERE e.clientId = :clientId AND e.isDeleted = 0
            ORDER BY COALESCE(d.departmentName, 'Unassigned') ASC, e.lastName ASC, e.firstName ASC
        ");
        $stmtEmp->execute([':clientId' => $trClientId]);
        $trEmployees = $stmtEmp->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $trEmployees = [];
    }
}
?>
<!-- Transfer Asset / Stock Modal -->
<style>
    .tr-item-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 8px;
        padding: 8px 12px;
        border-radius: 10px;
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-gray-border);
        font-size: 12px;
        color: var(--theme-gray-text);
    }

    .tr-item-summary strong {
        color: var(--theme-black);
    }

    .tr-disabled-section {
        opacity: 0.45;
        pointer-events: none;
        user-select: none;
        transition: opacity 0.2s ease;
    }
</style>
<div class="modal fade" id="transferStockModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="transferStockModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="background-color: var(--theme-white); color: var(--theme-black); border: 1px solid var(--theme-gray-border); border-radius: 12px;">
            <div class="modal-header" style="border-color: var(--theme-gray-border);">
                <h5 class="modal-title" id="transferStockModalLabel" style="font-size: 16px; font-weight: 700;">Transfer Asset / Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="transferStockForm">
                <div class="modal-body">
                    <!-- 1. Select Asset or Stock Item -->
                    <div class="inv-modal-section-title">1. Select Asset or Stock Item</div>
                    <div class="mb-3">
                        <label class="form-label" for="trItemSelect">Select Item</label>
                        <select class="form-select" id="trItemSelect" name="inventoryId" required>
                            <option value="" selected>Select item</option>
                        </select>
                        <div class="tr-item-summary d-none" id="trItemSummary">
                            <span>Category: <strong id="trSumCat">—</strong></span>
                            <span>Available: <strong id="trSumAvail">—</strong></span>
                            <span>Status: <strong id="trSumStatus">—</strong></span>
                        </div>
                    </div>

                    <!-- Sections 2 & 3 (Disabled until an item is selected) -->
                    <div id="trDependentSections" class="tr-disabled-section">
                    <!-- 2. Transfer Route & Quantity -->
                    <div class="inv-modal-section-title">2. Transfer Route &amp; Quantity</div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">From Location</label>
                            <div class="aud-metric-readout" id="trFromLocation" style="font-size: 13px;">—</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Destination Type</label>
                            <div class="inv-loc-toggle">
                                <input type="radio" name="toLocationType" id="trDestTypeFarm" value="farm" checked>
                                <label for="trDestTypeFarm"><i class="ph ph-plant"></i><span>Farm</span></label>
                                <input type="radio" name="toLocationType" id="trDestTypeBodega" value="bodega">
                                <label for="trDestTypeBodega"><i class="ph ph-warehouse"></i><span>Bodega</span></label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="trToDestination" id="trDestSelectLabel">To Destination</label>
                            <select class="form-select" id="trToDestination" name="toMainId" required>
                                <option value="" selected>Select destination</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="trQtyMeter">Transfer Quantity</label>
                            <input type="text" class="form-control" id="trQtyMeter" name="transferQtyMeter" placeholder="Enter transfer quantity or meter reading">
                        </div>
                    </div>

                    <!-- 3. Custody & Dispatch Notes -->
                    <div class="inv-modal-section-title">3. Custody &amp; Dispatch Notes</div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label" for="trReceivingManager">Receiving Farm Manager</label>
                            <select class="form-select" id="trReceivingManager" name="receivingManager">
                                <option value=""></option>
                                <?php
                                $groupedTrEmp = [];
                                foreach ($trEmployees as $emp) {
                                    $dept = $emp['departmentName'] ?: 'Unassigned';
                                    $groupedTrEmp[$dept][] = $emp;
                                }
                                foreach ($groupedTrEmp as $deptName => $emps):
                                ?>
                                    <optgroup label="<?php echo htmlspecialchars($deptName); ?>">
                                        <?php foreach ($emps as $emp):
                                            $empFull = trim($emp['firstName'] . ' ' . $emp['lastName']);
                                            $empDisplay = $emp['lastName'] . ', ' . $emp['firstName'];
                                            $empInitials = strtoupper(substr($emp['firstName'] ?? '', 0, 1) . substr($emp['lastName'] ?? '', 0, 1)) ?: 'EM';
                                        ?>
                                            <option
                                                value="<?php echo htmlspecialchars($empFull); ?>"
                                                data-name="<?php echo htmlspecialchars($empDisplay); ?>"
                                                data-num="<?php echo htmlspecialchars($emp['employeeNum'] ?? ''); ?>"
                                                data-pos="<?php echo htmlspecialchars($emp['positionName'] ?? ''); ?>"
                                                data-img="<?php echo htmlspecialchars($emp['IDPicture'] ?? ''); ?>"
                                                data-initials="<?php echo htmlspecialchars($empInitials); ?>"
                                            ><?php echo htmlspecialchars($empDisplay . ' (' . ($emp['employeeNum'] ?? '') . ')'); ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="trDate">Transfer Date</label>
                            <input type="date" class="form-control" id="trDate" name="transferDate" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="trReasonNotes">Transfer Notes</label>
                            <textarea class="form-control" id="trReasonNotes" name="transferNotes" rows="3" placeholder="Enter transfer reason or condition check notes"></textarea>
                        </div>
                    </div>
                    </div><!-- /#trDependentSections -->
                </div>

                <div class="modal-footer justify-content-between" style="border-color: var(--theme-gray-border);">
                    <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="trSubmitBtn" disabled>
                        <i class="ph ph-arrows-left-right"></i> Confirm Transfer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const TR_API      = '<?php echo WEB_ROOT; ?>inventory/api/inventory.php';
        const modalEl     = document.getElementById('transferStockModal');
        const formEl      = document.getElementById('transferStockForm');
        const depWrap     = document.getElementById('trDependentSections');
        const sumBar      = document.getElementById('trItemSummary');
        const sumCat      = document.getElementById('trSumCat');
        const sumAvail    = document.getElementById('trSumAvail');
        const sumStatus   = document.getElementById('trSumStatus');
        const fromInput   = document.getElementById('trFromLocation');
        const qtyInput    = document.getElementById('trQtyMeter');
        const submitBtn   = document.getElementById('trSubmitBtn');

        function setTransferEnabled(enabled) {
            if (depWrap) {
                depWrap.classList.toggle('tr-disabled-section', !enabled);
                depWrap.querySelectorAll('input, select, textarea').forEach(function (el) {
                    if (el.id === 'trFromLocation') return;
                    el.disabled = !enabled;
                });
            }
            if (submitBtn) submitBtn.disabled = !enabled;
            if (sumBar) sumBar.classList.toggle('d-none', !enabled);
        }

        if (!modalEl) return;

        const trFarms   = <?php echo json_encode($invFarms ?? [], JSON_UNESCAPED_UNICODE); ?>;
        const trBodegas = <?php echo json_encode($invBodegas ?? [], JSON_UNESCAPED_UNICODE); ?>;
        let trItemsCache = [];
        let currentTrItem = null;

        function populateDestSelect(type) {
            const $sel  = $('#trToDestination');
            const lblEl = document.getElementById('trDestSelectLabel');
            if (!$sel.length) return;
            if ($sel.hasClass('select2-hidden-accessible')) $sel.select2('destroy');
            $sel.empty();

            const curType = currentTrItem ? currentTrItem.locationType : '';
            const curId   = currentTrItem ? String(currentTrItem.mainId || '') : '';

            if (type === 'bodega') {
                if (lblEl) lblEl.textContent = 'To Bodega';
                $sel.append('<option value="" selected>Select bodega</option>');
                trBodegas.forEach(function (b) {
                    const isSame = (curType === 'bodega' && String(b.bodegaId) === curId);
                    const $opt = $('<option></option>')
                        .val(b.bodegaId)
                        .attr('data-current', isSame ? '1' : '0')
                        .text(b.bodegaName);
                    if (isSame) $opt.prop('disabled', true);
                    $sel.append($opt);
                });
                $sel.select2({
                    dropdownParent: $('#transferStockModal'),
                    placeholder: 'Select bodega',
                    allowClear: true,
                    templateResult: function (state) {
                        if (!state.id || !state.element) return state.text;
                        const isCur = state.element.getAttribute('data-current') === '1';
                        const $row = $('<span style="display:flex;align-items:center;justify-content:space-between;gap:8px;width:100%;"></span>');
                        $row.append($('<span></span>').text(state.text));
                        if (isCur) {
                            $row.append('<span class="inv-farm-opt-badge" style="background-color:var(--theme-gray-bg);color:var(--theme-gray-text);border:1px solid var(--theme-gray-border);">Selected</span>');
                        }
                        return $row;
                    },
                    width: '100%'
                });
            } else {
                if (lblEl) lblEl.textContent = 'To Farm';
                $sel.append('<option value="" selected>Select farm</option>');
                trFarms.forEach(function (fm) {
                    const isSame = (curType === 'farm' && String(fm.farmId) === curId);
                    const $opt = $('<option></option>')
                        .val(fm.farmId)
                        .attr('data-farm-name', fm.farmName || '')
                        .attr('data-field-num', fm.fieldNum || '')
                        .attr('data-current', isSame ? '1' : '0')
                        .text((fm.farmName || 'Farm') + (fm.fieldNum ? ' [' + fm.fieldNum + ']' : ''));
                    if (isSame) $opt.prop('disabled', true);
                    $sel.append($opt);
                });
                $sel.select2({
                    dropdownParent: $('#transferStockModal'),
                    placeholder: 'Select farm',
                    allowClear: true,
                    templateResult: function (state) {
                        if (!state.id || !state.element) return state.text;
                        const fn    = state.element.getAttribute('data-farm-name') || state.text;
                        const fd    = state.element.getAttribute('data-field-num') || '';
                        const isCur = state.element.getAttribute('data-current') === '1';
                        const $row  = $('<span style="display:flex;align-items:center;justify-content:space-between;gap:8px;width:100%;"></span>');
                        const $left = $('<span class="inv-farm-opt"></span>').append($('<span></span>').text(fn));
                        if (fd) $left.append($('<span class="inv-farm-opt-badge"></span>').text(fd));
                        $row.append($left);
                        if (isCur) {
                            $row.append('<span class="inv-farm-opt-badge" style="background-color:var(--theme-gray-bg);color:var(--theme-gray-text);border:1px solid var(--theme-gray-border);">Selected</span>');
                        }
                        return $row;
                    },
                    templateSelection: function (state) {
                        if (!state.id || !state.element) return state.text;
                        const fn = state.element.getAttribute('data-farm-name') || state.text;
                        const fd = state.element.getAttribute('data-field-num') || '';
                        const $w = $('<span class="inv-farm-opt"></span>').append($('<span></span>').text(fn));
                        if (fd) $w.append($('<span class="inv-farm-opt-badge"></span>').text(fd));
                        return $w;
                    },
                    width: '100%'
                });
            }
        }

        const trCatMeta = {
            'Tractors & Fleet': { cls: 'cat-fleet', icon: 'ph-fill ph-tractor' },
            'Implements':       { cls: 'cat-impl',  icon: 'ph-fill ph-gear-six' },
            'Spare Parts':      { cls: 'cat-parts', icon: 'ph-fill ph-wrench' },
            'Warehouse Stock':  { cls: 'cat-stock', icon: 'ph-fill ph-package' }
        };

        function formatTrItemOption(state) {
            if (!state.id || !state.element) return state.text;
            const ds = state.element.dataset || {};
            if (!ds.name) return state.text;
            const meta = trCatMeta[ds.cat] || { cls: 'cat-stock', icon: 'ph-fill ph-package' };

            return $(
                '<div class="s2-emp-option">' +
                    '<div class="s2-emp-left">' +
                        '<span class="inv-row-cat-icon ' + meta.cls + '" style="width:28px;height:28px;font-size:14px;"><i class="' + meta.icon + '"></i></span>' +
                        '<div>' +
                            '<div class="s2-emp-name"></div>' +
                            '<div class="s2-emp-num"></div>' +
                        '</div>' +
                    '</div>' +
                    (ds.loc ? '<span class="s2-emp-position"></span>' : '') +
                '</div>'
            ).each(function () {
                $(this).find('.s2-emp-name').text(ds.name);
                const sub = ds.qty ? ((ds.num || '') + ' • ' + ds.qty) : (ds.num || '');
                $(this).find('.s2-emp-num').text(sub);
                if (ds.loc) $(this).find('.s2-emp-position').text(ds.loc);
            });
        }

        function formatTrItemSelection(state) {
            if (!state.id || !state.element) return state.text;
            const ds = state.element.dataset || {};
            if (!ds.name) return state.text;
            const meta = trCatMeta[ds.cat] || { cls: 'cat-stock', icon: 'ph-fill ph-package' };

            return $(
                '<span class="s2-emp-selected">' +
                    '<span class="inv-row-cat-icon ' + meta.cls + '" style="width:20px;height:20px;font-size:11px;border-radius:5px;"><i class="' + meta.icon + '"></i></span>' +
                    '<span class="js-tr-sel-name"></span>' +
                    (ds.qty ? '<span class="s2-emp-selected-sub">(' + ds.qty + ')</span>' : '') +
                '</span>'
            ).each(function () {
                $(this).find('.js-tr-sel-name').text(ds.name);
            });
        }

        function populateItemsSelect() {
            fetch(TR_API)
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.status !== 'success') return;
                    trItemsCache = res.data || [];
                    const $sel = $('#trItemSelect');
                    if ($sel.hasClass('select2-hidden-accessible')) $sel.select2('destroy');
                    $sel.empty().append('<option value="" selected>Select item</option>');

                    // Group items by Category (matching Department optgroups in Employee Select2)
                    const grouped = {};
                    trItemsCache.forEach(function (item) {
                        const cat = item.category || 'Uncategorized';
                        if (!grouped[cat]) grouped[cat] = [];
                        grouped[cat].push(item);
                    });

                    Object.keys(grouped).forEach(function (catName) {
                        const $grp = $('<optgroup></optgroup>').attr('label', catName);
                        grouped[catName].forEach(function (item) {
                            const locText = item.locationType === 'bodega'
                                ? (item.bodegaName || 'Bodega')
                                : (item.farmName ? (item.farmName + (item.fieldNum ? ' (' + item.fieldNum + ')' : '')) : 'Farm');
                            const qtyLabel = (item.category === 'Tractors & Fleet' || item.category === 'Implements')
                                ? '1 Unit'
                                : Number(item.quantity || 0).toLocaleString();
                            $grp.append(
                                $('<option></option>')
                                    .val(item.inventoryId)
                                    .attr('data-name', item.itemName || '')
                                    .attr('data-num', item.inventoryNumber || '')
                                    .attr('data-qty', qtyLabel)
                                    .attr('data-cat', item.category || '')
                                    .attr('data-loc', locText)
                                    .text(item.itemName + ' (' + qtyLabel + ')')
                            );
                        });
                        $sel.append($grp);
                    });

                    $sel.select2({
                        dropdownParent: $('#transferStockModal'),
                        placeholder: 'Select item',
                        allowClear: true,
                        templateResult: formatTrItemOption,
                        templateSelection: formatTrItemSelection,
                        width: '100%'
                    });
                })
                .catch(function () {});
        }

        $('#trItemSelect').on('change', function () {
            const id = $(this).val();
            const item = trItemsCache.find(function (x) { return String(x.inventoryId) === String(id); });
            currentTrItem = item || null;
            if (!item) {
                fromInput.textContent = '—';
                qtyInput.value  = '';
                setTransferEnabled(false);
                return;
            }
            const checkedType = document.querySelector('input[name="toLocationType"]:checked');
            populateDestSelect(checkedType ? checkedType.value : 'farm');
            const locLabel = item.locationType === 'bodega'
                ? (item.bodegaName || 'Bodega')
                : (item.farmName ? (item.farmName + (item.fieldNum ? ' (' + item.fieldNum + ')' : '')) : 'Farm');

            let extra = {};
            try { extra = item.extraDetails ? JSON.parse(item.extraDetails) : {}; } catch (e) { extra = {}; }

            const availText = (item.category === 'Tractors & Fleet' || item.category === 'Implements')
                ? '1 Unit'
                : (Number(item.quantity || 0).toLocaleString() + ' Available');

            if (sumCat) sumCat.textContent       = item.category || '—';
            if (sumAvail) sumAvail.textContent   = availText;
            if (sumStatus) sumStatus.textContent = item.status || 'Active';

            fromInput.textContent = locLabel;
            qtyInput.value  = (item.category === 'Tractors & Fleet' && extra.currentMeter)
                ? ('1 Unit • ' + extra.currentMeter)
                : ((item.category === 'Tractors & Fleet' || item.category === 'Implements') ? '1 Unit' : Number(item.quantity || 0));

            setTransferEnabled(true);
        });

        document.querySelectorAll('input[name="toLocationType"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                populateDestSelect(this.value);
            });
        });

        modalEl.addEventListener('shown.bs.modal', function () {
            setTransferEnabled(false);
            populateItemsSelect();
            const checkedType = document.querySelector('input[name="toLocationType"]:checked');
            populateDestSelect(checkedType ? checkedType.value : 'farm');
            if (typeof window.initEmployeeSelect2 === 'function') {
                window.initEmployeeSelect2('#trReceivingManager', {
                    dropdownParent: $('#transferStockModal'),
                    placeholder: 'Select receiving manager'
                });
            }
        });

        modalEl.addEventListener('hidden.bs.modal', function () {
            formEl.reset();
            fromInput.textContent = '—';
            setTransferEnabled(false);
        });

        formEl.addEventListener('submit', function (e) {
            e.preventDefault();
            const fd = new FormData(formEl);
            fd.append('action', 'transfer');

            submitBtn.disabled = true;
            submitBtn.textContent = 'Transferring...';

            fetch(TR_API, { method: 'POST', body: fd })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.status === 'success') {
                        bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                        if (typeof window.loadInventory === 'function') window.loadInventory();
                        if (typeof showAlert === 'function') {
                            showAlert('success', 'Transferred', res.message || 'Item transferred successfully.');
                        }
                    } else if (typeof showAlert === 'function') {
                        showAlert('warning', 'Notice', res.message || 'Transfer failed.');
                    }
                })
                .catch(function () {
                    if (typeof showAlert === 'function') {
                        showAlert('warning', 'Error', 'Something went wrong during transfer.');
                    }
                })
                .finally(function () {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="ph ph-arrows-left-right"></i> Confirm Transfer';
                });
        });
    });
</script>
