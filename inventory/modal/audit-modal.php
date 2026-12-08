<!-- Stock Audit Modal -->
<style>
    .aud-metric-readout {
        height: 38px;
        display: flex;
        align-items: center;
        font-size: 14px;
        font-weight: 700;
        color: var(--theme-black);
    }

    .aud-variance-pill {
        height: 38px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0 12px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 700;
        background-color: rgba(245, 158, 11, 0.14);
        color: #F59E0B;
        border: 1px solid rgba(245, 158, 11, 0.45);
        width: 100%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .aud-variance-pill.var-neg {
        background-color: rgba(245, 158, 11, 0.18);
        border-color: rgba(245, 158, 11, 0.6);
        color: #F59E0B;
    }

    .aud-variance-pill.var-pos {
        background-color: rgba(60, 134, 90, 0.14);
        border-color: rgba(60, 134, 90, 0.45);
        color: var(--theme-green);
    }
</style>
<div class="modal fade" id="auditStockModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="auditStockModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="background-color: var(--theme-white); color: var(--theme-black); border: 1px solid var(--theme-gray-border); border-radius: 12px;">
            <div class="modal-header" style="border-color: var(--theme-gray-border);">
                <h5 class="modal-title" id="auditStockModalLabel" style="font-size: 16px; font-weight: 700;">Stock Audit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="auditStockForm">
                <div class="modal-body">
                    <!-- 1. Select Warehouse & Stock Item -->
                    <div class="inv-modal-section-title">1. Select Warehouse &amp; Stock Item</div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Location Type</label>
                            <div class="inv-loc-toggle">
                                <input type="radio" name="audLocType" id="audLocTypeFarm" value="farm">
                                <label for="audLocTypeFarm"><i class="ph ph-plant"></i><span>Farm</span></label>
                                <input type="radio" name="audLocType" id="audLocTypeBodega" value="bodega" checked>
                                <label for="audLocTypeBodega"><i class="ph ph-warehouse"></i><span>Bodega</span></label>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label" for="audLocationSelect" id="audLocSelectLabel">Select Bodega</label>
                            <select class="form-select" id="audLocationSelect">
                                <option value="all" selected>All Bodegas</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="audItemSelect">Select Stock Item</label>
                            <select class="form-select" id="audItemSelect" name="inventoryId" required>
                                <option value="" selected>Select stock item</option>
                            </select>
                        </div>
                    </div>

                    <!-- Sections 2 & 3 (Disabled until an item is selected) -->
                    <div id="audDependentSections" class="tr-disabled-section">
                        <!-- 2. System vs. Physical Count Reconciliation -->
                        <div class="inv-modal-section-title">2. System vs. Physical Count Reconciliation</div>
                        <div class="row g-2 mb-3 align-items-end">
                            <div class="col-md-3 col-6">
                                <label class="form-label">System Book Qty</label>
                                <div class="aud-metric-readout" id="audSystemQty">—</div>
                            </div>
                            <div class="col-md-4 col-6">
                                <label class="form-label" for="audActualQty">Actual Physical Count</label>
                                <input type="number" class="form-control" id="audActualQty" name="actualQuantity" min="0" step="0.01" placeholder="Enter actual count" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">Computed Variance</label>
                                <div class="aud-variance-pill" id="audVariance">0 (0.00% &bull; &#8369; 0)</div>
                            </div>
                        </div>

                        <!-- 3. Variance Reason & Audit Sign-Off -->
                        <div class="inv-modal-section-title">3. Variance Reason &amp; Audit Sign-Off</div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label" for="audVarianceCause">Variance Cause</label>
                                <select class="form-select js-select2-others" id="audVarianceCause" name="varianceCause" data-other-name="customVarianceCause" data-other-placeholder="Enter variance cause">
                                    <option value="" selected>Select cause</option>
                                    <option value="Damaged / Torn During Handling">Damaged / Torn During Handling</option>
                                    <option value="Spoilage / Moisture">Spoilage / Moisture</option>
                                    <option value="Unrecorded Issuance">Unrecorded Issuance</option>
                                    <option value="Counting Error">Counting Error</option>
                                    <option value="Theft / Loss">Theft / Loss</option>
                                    <option value="Surplus Found">Surplus Found</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="audDate">Audit Date</label>
                                <input type="date" class="form-control" id="audDate" name="auditDate" value="<?php echo date('Y-m-d'); ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="audInspectedBy">Inspected By</label>
                                <select class="form-select" id="audInspectedBy" name="inspectedBy">
                                    <option value=""></option>
                                    <?php
                                    foreach ($groupedTrEmp ?? [] as $deptName => $emps):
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
                            <div class="col-12">
                                <label class="form-label" for="audNotes">Audit Remarks</label>
                                <textarea class="form-control" id="audNotes" name="auditNotes" rows="3" placeholder="Enter audit remarks or reconciliation notes"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer justify-content-between" style="border-color: var(--theme-gray-border);">
                    <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" id="audSubmitBtn" disabled style="background-color: var(--color-warning); color: #FFFFFF; border-color: var(--color-warning);">
                        <i class="ph ph-clipboard-text"></i> Save Audit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const AUD_API   = '<?php echo WEB_ROOT; ?>inventory/api/inventory.php';
        const modalEl   = document.getElementById('auditStockModal');
        const formEl    = document.getElementById('auditStockForm');
        const depWrap   = document.getElementById('audDependentSections');
        const sysQtyEl  = document.getElementById('audSystemQty');
        const actQtyEl  = document.getElementById('audActualQty');
        const varEl     = document.getElementById('audVariance');
        const submitBtn = document.getElementById('audSubmitBtn');
        if (!modalEl) return;

        const audFarms   = <?php echo json_encode($invFarms ?? [], JSON_UNESCAPED_UNICODE); ?>;
        const audBodegas = <?php echo json_encode($invBodegas ?? [], JSON_UNESCAPED_UNICODE); ?>;
        let audItemsCache = [];
        let currentSysQty = 0;
        let currentUnitCost = 0;

        const audCatMeta = {
            'Tractors & Fleet': { cls: 'cat-fleet', icon: 'ph-fill ph-tractor' },
            'Implements':       { cls: 'cat-impl',  icon: 'ph-fill ph-gear-six' },
            'Spare Parts':      { cls: 'cat-parts', icon: 'ph-fill ph-wrench' },
            'Warehouse Stock':  { cls: 'cat-stock', icon: 'ph-fill ph-package' }
        };

        function setAuditEnabled(enabled) {
            if (depWrap) {
                depWrap.classList.toggle('tr-disabled-section', !enabled);
                depWrap.querySelectorAll('input, select, textarea').forEach(function (el) {
                    if (el.id === 'audSystemQty' || el.id === 'audVariance') return;
                    el.disabled = !enabled;
                });
            }
            if (submitBtn) submitBtn.disabled = !enabled;
        }

        function updateVariance() {
            const actual = parseFloat(actQtyEl.value);
            varEl.classList.remove('var-neg', 'var-pos');
            if (isNaN(actual)) {
                varEl.textContent = '0 (0.00% • ₱ 0)';
                return;
            }
            const diff = actual - currentSysQty;
            const pct  = currentSysQty > 0 ? ((diff / currentSysQty) * 100) : 0;
            const peso = Math.abs(diff) * currentUnitCost;
            const sign = diff > 0 ? '+' : '';

            varEl.textContent = sign + diff.toFixed(2).replace(/\.00$/, '') + ' (' + sign + pct.toFixed(2) + '% • ₱ ' + Math.round(peso).toLocaleString() + ')';
            if (diff < 0) varEl.classList.add('var-neg');
            else if (diff > 0) varEl.classList.add('var-pos');
        }

        function populateAuditLocations(type) {
            const $sel  = $('#audLocationSelect');
            const lblEl = document.getElementById('audLocSelectLabel');
            if (!$sel.length) return;
            if ($sel.hasClass('select2-hidden-accessible')) $sel.select2('destroy');
            $sel.empty();

            if (type === 'bodega') {
                if (lblEl) lblEl.textContent = 'Select Bodega';
                $sel.append('<option value="all" selected>All Bodegas</option>');
                audBodegas.forEach(function (b) {
                    $sel.append($('<option></option>').val(b.bodegaId).text(b.bodegaName));
                });
            } else {
                if (lblEl) lblEl.textContent = 'Select Farm';
                $sel.append('<option value="all" selected>All Farms</option>');
                audFarms.forEach(function (fm) {
                    $sel.append(
                        $('<option></option>')
                            .val(fm.farmId)
                            .text((fm.farmName || 'Farm') + (fm.fieldNum ? ' (' + fm.fieldNum + ')' : ''))
                    );
                });
            }

            $sel.select2({
                dropdownParent: $('#auditStockModal'),
                width: '100%'
            });
            renderAuditItemsDropdown();
        }

        function renderAuditItemsDropdown() {
            const locType = (document.querySelector('input[name="audLocType"]:checked') || {}).value || 'bodega';
            const locId   = $('#audLocationSelect').val() || 'all';
            const $sel    = $('#audItemSelect');
            if ($sel.hasClass('select2-hidden-accessible')) $sel.select2('destroy');
            $sel.empty().append('<option value="" selected>Select stock item</option>');

            const filtered = audItemsCache.filter(function (item) {
                if (item.locationType !== locType) return false;
                if (locId !== 'all' && String(item.mainId) !== String(locId)) return false;
                return true;
            });

            const grouped = {};
            filtered.forEach(function (item) {
                const cat = item.category || 'Uncategorized';
                if (!grouped[cat]) grouped[cat] = [];
                grouped[cat].push(item);
            });

            Object.keys(grouped).forEach(function (catName) {
                const $grp = $('<optgroup></optgroup>').attr('label', catName);
                grouped[catName].forEach(function (item) {
                    const qtyLbl = (item.category === 'Tractors & Fleet' || item.category === 'Implements')
                        ? '1 Unit'
                        : Number(item.quantity || 0).toLocaleString();
                    const locTxt = item.locationType === 'bodega'
                        ? (item.bodegaName || 'Bodega')
                        : (item.farmName ? (item.farmName + (item.fieldNum ? ' (' + item.fieldNum + ')' : '')) : 'Farm');
                    $grp.append(
                        $('<option></option>')
                            .val(item.inventoryId)
                            .attr('data-name', item.itemName || '')
                            .attr('data-num', item.inventoryNumber || '')
                            .attr('data-qty', qtyLbl)
                            .attr('data-cat', item.category || '')
                            .attr('data-loc', locTxt)
                            .text(item.itemName + ' (' + qtyLbl + ')')
                    );
                });
                $sel.append($grp);
            });

            $sel.select2({
                dropdownParent: $('#auditStockModal'),
                placeholder: 'Select stock item',
                allowClear: true,
                templateResult: function (state) {
                    if (!state.id || !state.element) return state.text;
                    const ds = state.element.dataset || {};
                    if (!ds.name) return state.text;
                    const meta = audCatMeta[ds.cat] || { cls: 'cat-stock', icon: 'ph-fill ph-package' };
                    return $(
                        '<div class="s2-emp-option">' +
                            '<div class="s2-emp-left">' +
                                '<span class="inv-row-cat-icon ' + meta.cls + '" style="width:28px;height:28px;font-size:14px;"><i class="' + meta.icon + '"></i></span>' +
                                '<div><div class="s2-emp-name"></div><div class="s2-emp-num"></div></div>' +
                            '</div>' +
                            (ds.loc ? '<span class="s2-emp-position"></span>' : '') +
                        '</div>'
                    ).each(function () {
                        $(this).find('.s2-emp-name').text(ds.name);
                        $(this).find('.s2-emp-num').text((ds.num || '') + (ds.qty ? ' • ' + ds.qty : ''));
                        if (ds.loc) $(this).find('.s2-emp-position').text(ds.loc);
                    });
                },
                templateSelection: function (state) {
                    if (!state.id || !state.element) return state.text;
                    const ds = state.element.dataset || {};
                    if (!ds.name) return state.text;
                    const meta = audCatMeta[ds.cat] || { cls: 'cat-stock', icon: 'ph-fill ph-package' };
                    return $(
                        '<span class="s2-emp-selected">' +
                            '<span class="inv-row-cat-icon ' + meta.cls + '" style="width:20px;height:20px;font-size:11px;border-radius:5px;"><i class="' + meta.icon + '"></i></span>' +
                            '<span class="js-aud-sel-name"></span>' +
                            (ds.qty ? '<span class="s2-emp-selected-sub">(' + ds.qty + ')</span>' : '') +
                        '</span>'
                    ).each(function () {
                        $(this).find('.js-aud-sel-name').text(ds.name);
                    });
                },
                width: '100%'
            });

            setAuditEnabled(false);
        }

        function loadAuditItems() {
            fetch(AUD_API)
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.status === 'success') {
                        audItemsCache = res.data || [];
                        renderAuditItemsDropdown();
                    }
                })
                .catch(function () {});
        }

        document.querySelectorAll('input[name="audLocType"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                populateAuditLocations(this.value);
            });
        });

        $('#audLocationSelect').on('change', renderAuditItemsDropdown);

        $('#audItemSelect').on('change', function () {
            const id = $(this).val();
            const item = audItemsCache.find(function (x) { return String(x.inventoryId) === String(id); });
            if (!item) {
                sysQtyEl.textContent = '—';
                actQtyEl.value = '';
                varEl.textContent = '0 (0.00% • ₱ 0)';
                varEl.classList.remove('var-neg', 'var-pos');
                setAuditEnabled(false);
                return;
            }
            currentSysQty        = Number(item.quantity || 0);
            currentUnitCost      = Number(item.unitCost || 0);
            sysQtyEl.textContent = currentSysQty.toLocaleString();
            actQtyEl.value       = currentSysQty;
            updateVariance();
            setAuditEnabled(true);
        });

        if (actQtyEl) actQtyEl.addEventListener('input', updateVariance);

        modalEl.addEventListener('shown.bs.modal', function () {
            setAuditEnabled(false);
            const checkedType = document.querySelector('input[name="audLocType"]:checked');
            populateAuditLocations(checkedType ? checkedType.value : 'bodega');
            loadAuditItems();

            if (typeof window.initSelect2Others === 'function') {
                window.initSelect2Others('#audVarianceCause', {
                    dropdownParent: $('#auditStockModal'),
                    placeholder: 'Select cause'
                });
            }
            if (typeof window.initEmployeeSelect2 === 'function') {
                window.initEmployeeSelect2('#audInspectedBy', {
                    dropdownParent: $('#auditStockModal'),
                    placeholder: 'Select inspector'
                });
            }
        });

        modalEl.addEventListener('hidden.bs.modal', function () {
            formEl.reset();
            sysQtyEl.textContent = '—';
            varEl.textContent    = '0 (0.00% • ₱ 0)';
            varEl.classList.remove('var-neg', 'var-pos');
            if (typeof window.resetSelect2Others === 'function') window.resetSelect2Others(modalEl);
            setAuditEnabled(false);
        });

        formEl.addEventListener('submit', function (e) {
            e.preventDefault();
            const fd = new FormData(formEl);
            fd.append('action', 'audit');

            submitBtn.disabled = true;
            submitBtn.textContent = 'Saving...';

            fetch(AUD_API, { method: 'POST', body: fd })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.status === 'success') {
                        bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                        if (typeof window.loadInventory === 'function') window.loadInventory();
                        if (typeof showAlert === 'function') {
                            showAlert('success', 'Audit Saved', res.message || 'Stock audit saved.');
                        }
                    } else if (typeof showAlert === 'function') {
                        showAlert('warning', 'Notice', res.message || 'Audit failed.');
                    }
                })
                .catch(function () {
                    if (typeof showAlert === 'function') {
                        showAlert('warning', 'Error', 'Something went wrong while saving audit.');
                    }
                })
                .finally(function () {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="ph ph-clipboard-text"></i> Save Audit';
                });
        });
    });
</script>
