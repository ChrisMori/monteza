<!-- Right-Side Drawers: Department, Position, Crew -->
<style>
    .hr-drawer {
        background-color: var(--theme-white);
        color: var(--theme-black);
        border-left: 1px solid var(--theme-gray-border);
        width: 380px !important;
        max-width: 100vw;
    }

    .hr-drawer .offcanvas-header {
        border-bottom: 1px solid var(--theme-gray-border);
        padding: 14px 18px;
    }

    .hr-drawer .offcanvas-title {
        font-size: 15px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--theme-black);
    }

    .hr-drawer .offcanvas-title i {
        color: var(--theme-green);
        font-size: 18px;
    }

    .hr-drawer .offcanvas-body {
        display: flex;
        flex-direction: column;
    }

    .hr-drawer-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 14px;
        flex: 1;
    }

    .hr-drawer-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 12px;
        border: 1px solid var(--theme-gray-border);
        border-radius: 10px;
        background-color: var(--theme-gray-bg);
    }

    .hr-drawer-item-title {
        font-size: 13px;
        font-weight: 600;
        color: var(--theme-black);
    }

    .hr-drawer-item-sub {
        font-size: 11.5px;
        color: var(--theme-gray-text);
    }

    .hr-drawer-item-actions {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .hr-drawer-icon-btn {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-white);
        color: var(--theme-gray-text);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .hr-drawer-icon-btn:hover {
        color: var(--theme-green);
        border-color: var(--theme-green);
    }

    .hr-drawer-icon-btn.delete:hover {
        color: #DC2626;
        border-color: #DC2626;
        background-color: #FEE2E2;
    }

    .hr-drawer-empty {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 24px 16px;
        opacity: 0.55;
        color: var(--theme-gray-text);
        gap: 8px;
    }

    .hr-drawer-empty i {
        font-size: 38px;
    }

    .hr-drawer-empty span {
        font-size: 13px;
        font-weight: 500;
    }

    .crew-members-box {
        max-height: 160px;
        overflow-y: auto;
        border: 1px solid var(--theme-gray-border);
        border-radius: 10px;
        padding: 8px 10px;
        background-color: var(--theme-gray-bg);
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .crew-member-option {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        color: var(--theme-black);
        cursor: pointer;
        margin: 0;
    }
</style>

<!-- Department Drawer -->
<div class="offcanvas offcanvas-end hr-drawer" tabindex="-1" id="departmentDrawer" aria-labelledby="departmentDrawerLabel">
    <div class="offcanvas-header">
        <h6 class="offcanvas-title" id="departmentDrawerLabel">
            <i class="ph ph-buildings"></i>
            <span>Departments</span>
        </h6>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="d-flex justify-content-end mb-2">
            <button type="button" class="btn btn-success" id="openAddDeptModalBtn">
                <i class="ph ph-plus"></i>
                <span>Add Department</span>
            </button>
        </div>

        <div class="hr-drawer-list" id="departmentList">
            <div class="hr-drawer-item-sub text-center py-3">Loading departments...</div>
        </div>
    </div>
</div>

<!-- Position Drawer -->
<div class="offcanvas offcanvas-end hr-drawer" tabindex="-1" id="positionDrawer" aria-labelledby="positionDrawerLabel">
    <div class="offcanvas-header">
        <h6 class="offcanvas-title" id="positionDrawerLabel">
            <i class="ph ph-briefcase"></i>
            <span>Positions</span>
        </h6>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="d-flex justify-content-end mb-2">
            <button type="button" class="btn btn-success" id="openAddPosModalBtn">
                <i class="ph ph-plus"></i>
                <span>Add Position</span>
            </button>
        </div>

        <div class="hr-drawer-list" id="positionList">
            <div class="hr-drawer-item-sub text-center py-3">Loading positions...</div>
        </div>
    </div>
</div>

<!-- Add Department Modal -->
<div class="modal fade" id="addDepartmentModal" tabindex="-1" aria-labelledby="addDepartmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color: var(--theme-white); color: var(--theme-black); border-radius: 12px; border: 1px solid var(--theme-gray-border);">
            <div class="modal-header py-2 px-3" style="border-color: var(--theme-gray-border);">
                <h6 class="modal-title fw-bold d-flex align-items-center gap-2" id="addDepartmentModalLabel">
                    <i class="ph ph-buildings" style="color: var(--theme-green); font-size: 18px;"></i>
                    <span id="deptModalTitleText">Add Department</span>
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <input type="hidden" id="editDepartmentId" value="">
                <div class="mb-0">
                    <label class="form-label" for="newDepartmentName" style="font-size: 12px; font-weight: 600;">Department Name</label>
                    <input type="text" class="form-control" id="newDepartmentName" placeholder="Enter department name">
                </div>
            </div>
            <div class="modal-footer py-2 px-3 d-flex justify-content-between" style="border-color: var(--theme-gray-border);">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="saveDepartmentBtn">Save</button>
            </div>
        </div>
    </div>
</div>

<!-- Add Position Modal -->
<div class="modal fade" id="addPositionModal" tabindex="-1" aria-labelledby="addPositionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color: var(--theme-white); color: var(--theme-black); border-radius: 12px; border: 1px solid var(--theme-gray-border);">
            <div class="modal-header py-2 px-3" style="border-color: var(--theme-gray-border);">
                <h6 class="modal-title fw-bold d-flex align-items-center gap-2" id="addPositionModalLabel">
                    <i class="ph ph-briefcase" style="color: var(--theme-green); font-size: 18px;"></i>
                    <span id="posModalTitleText">Add Position</span>
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <input type="hidden" id="editPositionId" value="">
                <div class="mb-2">
                    <label class="form-label" for="posDepartmentSelect" style="font-size: 12px; font-weight: 600;">Department (Optional)</label>
                    <select class="form-select" id="posDepartmentSelect">
                        <option value="">Select department</option>
                    </select>
                </div>
                <div class="mb-0">
                    <label class="form-label" for="newPositionName" style="font-size: 12px; font-weight: 600;">Position Title</label>
                    <input type="text" class="form-control" id="newPositionName" placeholder="Enter position title">
                </div>
            </div>
            <div class="modal-footer py-2 px-3 d-flex justify-content-between" style="border-color: var(--theme-gray-border);">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="savePositionBtn">Save</button>
            </div>
        </div>
    </div>
</div>

<!-- Crew Drawer -->
<div class="offcanvas offcanvas-end hr-drawer" tabindex="-1" id="crewDrawer" aria-labelledby="crewDrawerLabel">
    <div class="offcanvas-header">
        <h6 class="offcanvas-title" id="crewDrawerLabel">
            <i class="ph ph-users-four"></i>
            <span>Crews &amp; Gangs</span>
        </h6>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="d-flex justify-content-end mb-2">
            <button type="button" class="btn btn-success" id="openAddCrewModalBtn">
                <i class="ph ph-plus"></i>
                <span>Add Crew</span>
            </button>
        </div>

        <div class="hr-drawer-list" id="crewList">
            <div class="hr-drawer-item-sub text-center py-3">Loading crews...</div>
        </div>
    </div>
</div>

<!-- Add / Edit Crew Modal -->
<div class="modal fade" id="addCrewModal" tabindex="-1" aria-labelledby="addCrewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color: var(--theme-white); color: var(--theme-black); border-radius: 12px; border: 1px solid var(--theme-gray-border);">
            <div class="modal-header py-2 px-3" style="border-color: var(--theme-gray-border);">
                <h6 class="modal-title fw-bold d-flex align-items-center gap-2" id="addCrewModalLabel">
                    <i class="ph ph-users-four" style="color: var(--theme-green); font-size: 18px;"></i>
                    <span id="crewModalTitleText">Add Crew</span>
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <input type="hidden" id="editCrewId" value="">

                <div class="mb-2">
                    <label class="form-label" for="crewNameInput" style="font-size: 12px; font-weight: 600;">Crew &amp; Gang Name</label>
                    <input type="text" class="form-control" id="crewNameInput" placeholder="Enter crew &amp; gang name">
                </div>

                <div class="mb-2">
                    <label class="form-label" for="crewSupervisorSelect" style="font-size: 12px; font-weight: 600;">Supervisor</label>
                    <select class="form-select" id="crewSupervisorSelect">
                        <option value="">Select supervisor</option>
                    </select>
                </div>

                <div class="mb-2">
                    <label class="form-label" for="crewFarmSelect" style="font-size: 12px; font-weight: 600;">Farm Supervision</label>
                    <select class="form-select" id="crewFarmSelect">
                        <option value="">Select farm</option>
                    </select>
                </div>

                <div class="mb-0">
                    <label class="form-label" for="crewMembersSelect" style="font-size: 12px; font-weight: 600;">Members</label>
                    <select class="form-select" id="crewMembersSelect" multiple="multiple"></select>
                </div>
            </div>
            <div class="modal-footer py-2 px-3 d-flex justify-content-between" style="border-color: var(--theme-gray-border);">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="saveCrewBtn">Save</button>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const DEPT_API = '<?php echo WEB_ROOT; ?>human-resources/api/department.php';
        const POS_API  = '<?php echo WEB_ROOT; ?>human-resources/api/position.php';

        const deptListEl     = document.getElementById('departmentList');
        const newDeptInput   = document.getElementById('newDepartmentName');
        const editDeptId     = document.getElementById('editDepartmentId');
        const deptModalTitle = document.getElementById('deptModalTitleText');
        const saveDeptBtn    = document.getElementById('saveDepartmentBtn');
        const addDeptModalEl = document.getElementById('addDepartmentModal');
        const openAddDeptBtn = document.getElementById('openAddDeptModalBtn');

        const posListEl      = document.getElementById('positionList');
        const posDeptSelect  = document.getElementById('posDepartmentSelect');
        const newPosInput    = document.getElementById('newPositionName');
        const editPosId      = document.getElementById('editPositionId');
        const posModalTitle  = document.getElementById('posModalTitleText');
        const savePosBtn     = document.getElementById('savePositionBtn');
        const addPosModalEl  = document.getElementById('addPositionModal');
        const openAddPosBtn  = document.getElementById('openAddPosModalBtn');

        openAddDeptBtn.addEventListener('click', function () {
            editDeptId.value = '';
            newDeptInput.value = '';
            deptModalTitle.textContent = 'Add Department';
            saveDeptBtn.textContent = 'Save';
            bootstrap.Modal.getOrCreateInstance(addDeptModalEl).show();
        });

        openAddPosBtn.addEventListener('click', function () {
            editPosId.value = '';
            posDeptSelect.value = '';
            newPosInput.value = '';
            posModalTitle.textContent = 'Add Position';
            savePosBtn.textContent = 'Save';
            bootstrap.Modal.getOrCreateInstance(addPosModalEl).show();
        });

        const empDeptSelect  = document.getElementById('empDepartment');
        const empRoleSelect  = document.getElementById('empRole');

        let cachedDepartments = [];
        let cachedPositions   = [];

        function syncEmpRoleByDepartment() {
            if (!empRoleSelect || !empDeptSelect) return;
            const selectedDeptId = empDeptSelect.value;

            empRoleSelect.classList.remove('input-error');

            if (!selectedDeptId) {
                empRoleSelect.disabled = true;
                empRoleSelect.innerHTML = '<option value="" selected>Select department first</option>';
                return;
            }

            const filtered = cachedPositions.filter(function (p) {
                return String(p.departmentId) === String(selectedDeptId);
            });

            const cur = empRoleSelect.value;

            if (!filtered.length) {
                empRoleSelect.disabled = true;
                empRoleSelect.classList.add('input-error');
                empRoleSelect.innerHTML = '<option value="" selected>No position in this department</option>';
                return;
            }

            empRoleSelect.disabled = false;
            empRoleSelect.innerHTML = '<option value="">Select job role</option>';
            filtered.forEach(function (p) {
                const opt = document.createElement('option');
                opt.value = p.positionId;
                opt.textContent = p.positionName;
                empRoleSelect.appendChild(opt);
            });
            empRoleSelect.value = cur;
        }

        if (empDeptSelect) {
            empDeptSelect.addEventListener('change', syncEmpRoleByDepartment);
        }

        function escapeHtml(str) {
            const div = document.createElement('div');
            div.textContent = str == null ? '' : String(str);
            return div.innerHTML;
        }

        function syncDepartmentSelects() {
            if (posDeptSelect) {
                const cur = posDeptSelect.value;
                posDeptSelect.innerHTML = '<option value="">Select department</option>';
                cachedDepartments.forEach(function (d) {
                    const opt = document.createElement('option');
                    opt.value = d.departmentId;
                    opt.textContent = d.departmentName;
                    posDeptSelect.appendChild(opt);
                });
                posDeptSelect.value = cur;
            }

            if (empDeptSelect) {
                const cur = empDeptSelect.value;
                empDeptSelect.innerHTML = '<option value="">Select department</option>';
                cachedDepartments.forEach(function (d) {
                    const opt = document.createElement('option');
                    opt.value = d.departmentId;
                    opt.textContent = d.departmentName;
                    empDeptSelect.appendChild(opt);
                });
                empDeptSelect.value = cur;
            }
        }

        function loadDepartments() {
            fetch(DEPT_API)
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.status !== 'success') {
                        deptListEl.innerHTML = '<div class="hr-drawer-item-sub text-center py-3">' + escapeHtml(res.message || 'Failed to load.') + '</div>';
                        return;
                    }
                    cachedDepartments = res.data || [];
                    syncDepartmentSelects();

                    if (!cachedDepartments.length) {
                        deptListEl.innerHTML = '<div class="hr-drawer-empty"><i class="ph ph-buildings"></i><span>No departments added yet.</span></div>';
                        return;
                    }

                    deptListEl.innerHTML = cachedDepartments.map(function (d) {
                        const count = parseInt(d.positionCount, 10) || 0;
                        const countLabel = count > 0 ? (count + (count === 1 ? ' Position' : ' Positions')) : '-';
                        return (
                            '<div class="hr-drawer-item">' +
                                '<div>' +
                                    '<div class="hr-drawer-item-title">' + escapeHtml(d.departmentName) + '</div>' +
                                    '<div class="hr-drawer-item-sub">' + countLabel + '</div>' +
                                '</div>' +
                                '<div class="hr-drawer-item-actions">' +
                                    '<button type="button" class="hr-drawer-icon-btn dept-edit-btn" data-id="' + d.departmentId + '" data-name="' + escapeHtml(d.departmentName) + '" title="Edit"><i class="ph ph-pencil-simple"></i></button>' +
                                    '<button type="button" class="hr-drawer-icon-btn delete dept-del-btn" data-id="' + d.departmentId + '" data-name="' + escapeHtml(d.departmentName) + '" title="Delete"><i class="ph ph-trash"></i></button>' +
                                '</div>' +
                            '</div>'
                        );
                    }).join('');
                })
                .catch(function () {
                    deptListEl.innerHTML = '<div class="hr-drawer-item-sub text-center py-3">Error loading departments.</div>';
                });
        }

        function loadPositions() {
            fetch(POS_API)
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.status !== 'success') {
                        posListEl.innerHTML = '<div class="hr-drawer-item-sub text-center py-3">' + escapeHtml(res.message || 'Failed to load.') + '</div>';
                        return;
                    }
                    const positions = res.data || [];
                    cachedPositions = positions;
                    syncEmpRoleByDepartment();

                    if (!positions.length) {
                        posListEl.innerHTML = '<div class="hr-drawer-empty"><i class="ph ph-briefcase"></i><span>No positions added yet.</span></div>';
                        return;
                    }

                    posListEl.innerHTML = positions.map(function (p) {
                        return (
                            '<div class="hr-drawer-item">' +
                                '<div>' +
                                    '<div class="hr-drawer-item-title">' + escapeHtml(p.positionName) + '</div>' +
                                    '<div class="hr-drawer-item-sub">' + escapeHtml(p.departmentName || 'General') + '</div>' +
                                '</div>' +
                                '<div class="hr-drawer-item-actions">' +
                                    '<button type="button" class="hr-drawer-icon-btn pos-edit-btn" data-id="' + p.positionId + '" data-name="' + escapeHtml(p.positionName) + '" data-dept="' + (p.departmentId || '') + '" title="Edit"><i class="ph ph-pencil-simple"></i></button>' +
                                    '<button type="button" class="hr-drawer-icon-btn delete pos-del-btn" data-id="' + p.positionId + '" data-name="' + escapeHtml(p.positionName) + '" title="Delete"><i class="ph ph-trash"></i></button>' +
                                '</div>' +
                            '</div>'
                        );
                    }).join('');
                })
                .catch(function () {
                    posListEl.innerHTML = '<div class="hr-drawer-item-sub text-center py-3">Error loading positions.</div>';
                });
        }

        // Add / Edit Department (Modal Save)
        saveDeptBtn.addEventListener('click', function () {
            const name = newDeptInput.value.trim();
            if (!name) {
                showAlert('danger', 'Error', 'Please enter a department name.');
                return;
            }

            const id = editDeptId.value.trim();
            const fd = new FormData();
            fd.append('action', id ? 'edit' : 'add');
            if (id) fd.append('departmentId', id);
            fd.append('departmentName', name);

            fetch(DEPT_API, { method: 'POST', body: fd })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.status === 'success') {
                        editDeptId.value = '';
                        newDeptInput.value = '';
                        const modalInst = bootstrap.Modal.getInstance(addDeptModalEl);
                        if (modalInst) modalInst.hide();
                        loadDepartments();
                        loadPositions();
                        showAlert('success', 'Success', res.message);
                    } else {
                        showAlert('danger', 'Error', res.message);
                    }
                })
                .catch(function () {
                    showAlert('danger', 'Error', 'Could not save department.');
                });
        });

        // Edit / Delete Department
        deptListEl.addEventListener('click', function (e) {
            const editBtn = e.target.closest('.dept-edit-btn');
            const delBtn  = e.target.closest('.dept-del-btn');

            if (editBtn) {
                editDeptId.value = editBtn.getAttribute('data-id');
                newDeptInput.value = editBtn.getAttribute('data-name');
                deptModalTitle.textContent = 'Edit Department';
                saveDeptBtn.textContent = 'Update';
                bootstrap.Modal.getOrCreateInstance(addDeptModalEl).show();
            }

            if (delBtn) {
                const id = delBtn.getAttribute('data-id');
                const name = delBtn.getAttribute('data-name');
                Swal.fire({
                    icon: 'warning',
                    title: 'Remove Department?',
                    text: 'Remove "' + name + '"?',
                    showCancelButton: true,
                    confirmButtonColor: '#DC2626',
                    confirmButtonText: 'Yes, remove'
                }).then(function (result) {
                    if (!result.isConfirmed) return;
                    const fd = new FormData();
                    fd.append('action', 'delete');
                    fd.append('departmentId', id);

                    fetch(DEPT_API, { method: 'POST', body: fd })
                        .then(function (r) { return r.json(); })
                        .then(function (res) {
                            if (res.status === 'success') {
                                loadDepartments();
                                loadPositions();
                                showAlert('success', 'Removed', res.message);
                            } else {
                                showAlert('warning', 'Failed', res.message);
                            }
                        });
                });
            }
        });

        // Add / Edit Position (Modal Save)
        savePosBtn.addEventListener('click', function () {
            const name = newPosInput.value.trim();
            if (!name) {
                showAlert('danger', 'Error', 'Please enter a position title.');
                return;
            }

            const id = editPosId.value.trim();
            const fd = new FormData();
            fd.append('action', id ? 'edit' : 'add');
            if (id) fd.append('positionId', id);
            fd.append('positionName', name);
            fd.append('departmentId', posDeptSelect.value);

            fetch(POS_API, { method: 'POST', body: fd })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.status === 'success') {
                        editPosId.value = '';
                        newPosInput.value = '';
                        posDeptSelect.value = '';
                        const modalInst = bootstrap.Modal.getInstance(addPosModalEl);
                        if (modalInst) modalInst.hide();
                        loadPositions();
                        loadDepartments();
                        showAlert('success', 'Success', res.message);
                    } else {
                        showAlert('danger', 'Error', res.message);
                    }
                })
                .catch(function () {
                    showAlert('danger', 'Error', 'Could not save position.');
                });
        });

        // Edit / Delete Position
        posListEl.addEventListener('click', function (e) {
            const editBtn = e.target.closest('.pos-edit-btn');
            const delBtn  = e.target.closest('.pos-del-btn');

            if (editBtn) {
                editPosId.value = editBtn.getAttribute('data-id');
                newPosInput.value = editBtn.getAttribute('data-name');
                posDeptSelect.value = editBtn.getAttribute('data-dept') || '';
                posModalTitle.textContent = 'Edit Position';
                savePosBtn.textContent = 'Update';
                bootstrap.Modal.getOrCreateInstance(addPosModalEl).show();
            }

            if (delBtn) {
                const id = delBtn.getAttribute('data-id');
                const name = delBtn.getAttribute('data-name');
                Swal.fire({
                    icon: 'warning',
                    title: 'Remove Position?',
                    text: 'Remove "' + name + '"?',
                    showCancelButton: true,
                    confirmButtonColor: '#DC2626',
                    confirmButtonText: 'Yes, remove'
                }).then(function (result) {
                    if (!result.isConfirmed) return;
                    const fd = new FormData();
                    fd.append('action', 'delete');
                    fd.append('positionId', id);

                    fetch(POS_API, { method: 'POST', body: fd })
                        .then(function (r) { return r.json(); })
                        .then(function (res) {
                            if (res.status === 'success') {
                                loadPositions();
                                loadDepartments();
                                showAlert('success', 'Removed', res.message);
                            } else {
                                showAlert('warning', 'Failed', res.message);
                            }
                        });
                });
            }
        });

        // Initial load
        loadDepartments();
        loadPositions();

        // ===== CREW / GANG CRUD =====
        const CREW_API         = '<?php echo WEB_ROOT; ?>human-resources/api/crew.php';
        const crewListEl       = document.getElementById('crewList');
        const openAddCrewBtn   = document.getElementById('openAddCrewModalBtn');
        const addCrewModalEl   = document.getElementById('addCrewModal');
        const crewModalTitle   = document.getElementById('crewModalTitleText');
        const editCrewId       = document.getElementById('editCrewId');
        const crewNameInput    = document.getElementById('crewNameInput');
        const crewSupSelect    = document.getElementById('crewSupervisorSelect');
        const crewFarmSelect   = document.getElementById('crewFarmSelect');
        const crewMembersSel   = document.getElementById('crewMembersSelect');
        const saveCrewBtn      = document.getElementById('saveCrewBtn');
        const empGangSelect    = document.getElementById('empGang');

        let cachedCrews     = [];
        let cachedFarms     = [];
        let cachedEmployees = [];

        const CREW_EMP_IMG_BASE = '<?php echo WEB_ROOT; ?>assets/images/employee/';

        function formatEmployeeOption(state) {
            if (!state.id) return state.text;
            const emp = cachedEmployees.find(function (e) { return String(e.employeeId) === String(state.id); });
            if (!emp) return state.text;

            const fullName = emp.lastName + ', ' + emp.firstName;
            const initials = ((emp.firstName || '').charAt(0) + (emp.lastName || '').charAt(0)).toUpperCase() || 'EM';
            const avatarHtml = emp.IDPicture
                ? '<img src="' + escapeHtml(CREW_EMP_IMG_BASE + emp.IDPicture) + '" class="s2-emp-avatar" alt="">'
                : '<span class="s2-emp-avatar">' + escapeHtml(initials) + '</span>';

            const posHtml = emp.positionName
                ? '<span class="s2-emp-position">' + escapeHtml(emp.positionName) + '</span>'
                : '';

            return $(
                '<div class="s2-emp-option">' +
                    '<div class="s2-emp-left">' +
                        avatarHtml +
                        '<div>' +
                            '<div class="s2-emp-name">' + escapeHtml(fullName) + '</div>' +
                            '<div class="s2-emp-num">' + escapeHtml(emp.employeeNum || '') + '</div>' +
                        '</div>' +
                    '</div>' +
                    posHtml +
                '</div>'
            );
        }

        function formatEmployeeSelection(state) {
            if (!state.id) return state.text;
            const emp = cachedEmployees.find(function (e) { return String(e.employeeId) === String(state.id); });
            if (!emp) return state.text;

            const fullName = emp.lastName + ', ' + emp.firstName;
            const initials = ((emp.firstName || '').charAt(0) + (emp.lastName || '').charAt(0)).toUpperCase() || 'EM';
            const avatarHtml = emp.IDPicture
                ? '<img src="' + escapeHtml(CREW_EMP_IMG_BASE + emp.IDPicture) + '" class="s2-emp-selected-avatar" alt="">'
                : '<span class="s2-emp-selected-avatar">' + escapeHtml(initials) + '</span>';

            return $(
                '<span class="s2-emp-selected">' +
                    avatarHtml +
                    '<span>' + escapeHtml(fullName) + '</span>' +
                    '<span class="s2-emp-selected-sub">(' + escapeHtml(emp.employeeNum || '') + ')</span>' +
                '</span>'
            );
        }

        function initCrewSelect2() {
            if (window.jQuery && $.fn && $.fn.select2) {
                const $modal = $('#addCrewModal');
                if ($(crewSupSelect).hasClass('select2-hidden-accessible')) {
                    $(crewSupSelect).select2('destroy');
                }
                if ($(crewMembersSel).hasClass('select2-hidden-accessible')) {
                    $(crewMembersSel).select2('destroy');
                }

                $(crewSupSelect).select2({
                    dropdownParent: $modal,
                    placeholder: 'Select supervisor',
                    allowClear: true,
                    minimumResultsForSearch: 0,
                    templateResult: formatEmployeeOption,
                    templateSelection: formatEmployeeSelection,
                    width: '100%'
                });

                $(crewMembersSel).select2({
                    dropdownParent: $modal,
                    placeholder: 'Search & select members',
                    closeOnSelect: false,
                    templateResult: formatEmployeeOption,
                    templateSelection: formatEmployeeSelection,
                    width: '100%'
                });
            }
        }

        function renderMembersOptions(excludeSupId, selectedMemberIds) {
            const selectedSet = new Set((selectedMemberIds || []).map(String));
            if (excludeSupId) selectedSet.delete(String(excludeSupId));

            const grouped = {};
            cachedEmployees.forEach(function (e) {
                if (excludeSupId && String(e.employeeId) === String(excludeSupId)) return;
                const dept = e.departmentName || 'Unassigned';
                if (!grouped[dept]) grouped[dept] = [];
                grouped[dept].push(e);
            });

            if (window.jQuery && $.fn && $.fn.select2 && $(crewMembersSel).hasClass('select2-hidden-accessible')) {
                $(crewMembersSel).select2('destroy');
            }

            crewMembersSel.innerHTML = '';
            Object.keys(grouped).forEach(function (dept) {
                const optgroup = document.createElement('optgroup');
                optgroup.label = dept;
                grouped[dept].forEach(function (e) {
                    const opt = document.createElement('option');
                    opt.value = e.employeeId;
                    opt.textContent = e.lastName + ', ' + e.firstName + (e.nickName ? ' "' + e.nickName + '"' : '') + ' (' + e.employeeNum + ')';
                    if (selectedSet.has(String(e.employeeId))) {
                        opt.selected = true;
                    }
                    optgroup.appendChild(opt);
                });
                crewMembersSel.appendChild(optgroup);
            });

            if (window.jQuery && $.fn && $.fn.select2) {
                $(crewMembersSel).select2({
                    dropdownParent: $('#addCrewModal'),
                    placeholder: 'Search & select members',
                    closeOnSelect: false,
                    templateResult: formatEmployeeOption,
                    templateSelection: formatEmployeeSelection,
                    width: '100%'
                });
            }
        }

        function renderCrewFormOptions(selectedSupId, selectedMemberIds) {
            crewFarmSelect.innerHTML = '<option value="">Select farm</option>';
            cachedFarms.forEach(function (f) {
                const opt = document.createElement('option');
                opt.value = f.farmId;
                opt.textContent = f.farmName + (f.fieldNum ? ' (' + f.fieldNum + ')' : '');
                crewFarmSelect.appendChild(opt);
            });

            // Group employees by departmentName for Supervisor
            const grouped = {};
            cachedEmployees.forEach(function (e) {
                const dept = e.departmentName || 'Unassigned';
                if (!grouped[dept]) grouped[dept] = [];
                grouped[dept].push(e);
            });

            if (window.jQuery && $.fn && $.fn.select2 && $(crewSupSelect).hasClass('select2-hidden-accessible')) {
                $(crewSupSelect).select2('destroy');
            }

            crewSupSelect.innerHTML = '<option value=""></option>';
            Object.keys(grouped).forEach(function (dept) {
                const optgroup = document.createElement('optgroup');
                optgroup.label = dept;
                grouped[dept].forEach(function (e) {
                    const opt = document.createElement('option');
                    opt.value = e.employeeId;
                    opt.textContent = e.lastName + ', ' + e.firstName + ' (' + e.employeeNum + ')';
                    if (selectedSupId && String(e.employeeId) === String(selectedSupId)) {
                        opt.selected = true;
                    }
                    optgroup.appendChild(opt);
                });
                crewSupSelect.appendChild(optgroup);
            });

            if (window.jQuery && $.fn && $.fn.select2) {
                $(crewSupSelect).select2({
                    dropdownParent: $('#addCrewModal'),
                    placeholder: 'Select supervisor',
                    allowClear: true,
                    minimumResultsForSearch: 0,
                    templateResult: formatEmployeeOption,
                    templateSelection: formatEmployeeSelection,
                    width: '100%'
                });

                $(crewSupSelect).off('change.crewSup').on('change.crewSup', function () {
                    const currentMembers = $(crewMembersSel).val() || [];
                    renderMembersOptions($(this).val() || '', currentMembers);
                });
            }

            renderMembersOptions(selectedSupId || '', selectedMemberIds || []);
        }

        function loadCrews() {
            fetch(CREW_API)
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.status !== 'success') {
                        crewListEl.innerHTML = '<div class="hr-drawer-item-sub text-center py-3">' + escapeHtml(res.message || 'Failed to load.') + '</div>';
                        return;
                    }

                    cachedCrews     = res.data || [];
                    cachedFarms     = res.farms || [];
                    cachedEmployees = res.employees || [];

                    if (empGangSelect) {
                        const cur = empGangSelect.value;
                        empGangSelect.innerHTML = '<option value="">Select crew / gang</option>';
                        cachedCrews.forEach(function (c) {
                            const opt = document.createElement('option');
                            opt.value = c.crewId;
                            opt.textContent = c.crewName;
                            empGangSelect.appendChild(opt);
                        });
                        empGangSelect.value = cur;
                    }

                    if (!cachedCrews.length) {
                        crewListEl.innerHTML = '<div class="hr-drawer-empty"><i class="ph ph-users-four"></i><span>No crews added yet.</span></div>';
                        return;
                    }

                    crewListEl.innerHTML = cachedCrews.map(function (c) {
                        let membersArr = [];
                        try { membersArr = c.membersId ? JSON.parse(c.membersId) : []; } catch (e) { membersArr = []; }
                        const memberCount = Array.isArray(membersArr) ? membersArr.length : 0;
                        const farmHtml = c.farmName
                            ? escapeHtml(c.farmName)
                            : '<span style="color: #DC2626; font-weight: 600;">No Farm</span>';
                        const memberHtml = memberCount > 0
                            ? escapeHtml(memberCount + (memberCount === 1 ? ' Member' : ' Members'))
                            : '-';
                        return (
                            '<div class="hr-drawer-item">' +
                                '<div>' +
                                    '<div class="hr-drawer-item-title">' + escapeHtml(c.crewName) + '</div>' +
                                    '<div class="hr-drawer-item-sub">' + farmHtml + ' &bull; ' + memberHtml + '</div>' +
                                '</div>' +
                                '<div class="hr-drawer-item-actions">' +
                                    '<button type="button" class="hr-drawer-icon-btn crew-edit-btn" data-id="' + c.crewId + '" title="Edit"><i class="ph ph-pencil-simple"></i></button>' +
                                    '<button type="button" class="hr-drawer-icon-btn delete crew-del-btn" data-id="' + c.crewId + '" data-name="' + escapeHtml(c.crewName) + '" title="Delete"><i class="ph ph-trash"></i></button>' +
                                '</div>' +
                            '</div>'
                        );
                    }).join('');
                })
                .catch(function () {
                    crewListEl.innerHTML = '<div class="hr-drawer-item-sub text-center py-3">Error loading crews.</div>';
                });
        }

        openAddCrewBtn.addEventListener('click', function () {
            editCrewId.value = '';
            crewNameInput.value = '';
            renderCrewFormOptions('', []);
            crewFarmSelect.value = '';
            crewModalTitle.textContent = 'Add Crew';
            saveCrewBtn.textContent = 'Save';
            bootstrap.Modal.getOrCreateInstance(addCrewModalEl).show();
        });

        saveCrewBtn.addEventListener('click', function () {
            const name = crewNameInput.value.trim();
            if (!name) {
                showAlert('danger', 'Error', 'Please enter a crew & gang name.');
                return;
            }

            const id = editCrewId.value.trim();
            const fd = new FormData();
            fd.append('action', id ? 'edit' : 'add');
            if (id) fd.append('crewId', id);
            fd.append('crewName', name);
            fd.append('supervisorId', $(crewSupSelect).val() || '');
            fd.append('farmId', crewFarmSelect.value);

            const selectedMembers = $(crewMembersSel).val() || [];
            selectedMembers.forEach(function (memberId) {
                fd.append('membersId[]', memberId);
            });

            fetch(CREW_API, { method: 'POST', body: fd })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.status === 'success') {
                        editCrewId.value = '';
                        crewNameInput.value = '';
                        const modalInst = bootstrap.Modal.getInstance(addCrewModalEl);
                        if (modalInst) modalInst.hide();
                        loadCrews();
                        showAlert('success', 'Success', res.message);
                    } else {
                        showAlert('danger', 'Error', res.message);
                    }
                })
                .catch(function () {
                    showAlert('danger', 'Error', 'Could not save crew.');
                });
        });

        crewListEl.addEventListener('click', function (e) {
            const editBtn = e.target.closest('.crew-edit-btn');
            const delBtn  = e.target.closest('.crew-del-btn');

            if (editBtn) {
                const id = editBtn.getAttribute('data-id');
                const crew = cachedCrews.find(function (c) { return String(c.crewId) === String(id); });
                if (!crew) return;

                let membersArr = [];
                try { membersArr = crew.membersId ? JSON.parse(crew.membersId) : []; } catch (err) { membersArr = []; }

                editCrewId.value = crew.crewId;
                crewNameInput.value = crew.crewName || '';
                renderCrewFormOptions(crew.supervisorId || '', membersArr);
                crewFarmSelect.value = crew.farmId || '';
                crewModalTitle.textContent = 'Edit Crew';
                saveCrewBtn.textContent = 'Update';
                bootstrap.Modal.getOrCreateInstance(addCrewModalEl).show();
            }

            if (delBtn) {
                const id = delBtn.getAttribute('data-id');
                const name = delBtn.getAttribute('data-name');
                Swal.fire({
                    icon: 'warning',
                    title: 'Remove Crew?',
                    text: 'Remove "' + name + '"?',
                    showCancelButton: true,
                    confirmButtonColor: '#DC2626',
                    confirmButtonText: 'Yes, remove'
                }).then(function (result) {
                    if (!result.isConfirmed) return;
                    const fd = new FormData();
                    fd.append('action', 'delete');
                    fd.append('crewId', id);

                    fetch(CREW_API, { method: 'POST', body: fd })
                        .then(function (r) { return r.json(); })
                        .then(function (res) {
                            if (res.status === 'success') {
                                loadCrews();
                                showAlert('success', 'Removed', res.message);
                            } else {
                                showAlert('warning', 'Failed', res.message);
                            }
                        });
                });
            }
        });

        loadCrews();
    })();
</script>
