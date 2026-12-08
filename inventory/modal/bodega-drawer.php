<!-- Bodega Right-Side Offcanvas Drawer -->
<style>
    .bodega-item-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 12px;
        border: 1px solid var(--theme-gray-border);
        border-radius: 10px;
        background-color: var(--theme-white);
        margin-bottom: 8px;
    }

    .bodega-item-name {
        font-size: 13px;
        font-weight: 600;
        color: var(--theme-black);
        word-break: break-word;
    }

    .bodega-item-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
    }

    .bodega-icon-btn {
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
        transition: all 0.15s ease;
    }

    .bodega-icon-btn:hover {
        border-color: var(--theme-green);
        color: var(--theme-green);
    }

    .bodega-icon-btn.danger:hover {
        border-color: #DC2626;
        color: #DC2626;
        background-color: rgba(220, 38, 38, 0.1);
    }
</style>

<div class="offcanvas offcanvas-end" tabindex="-1" id="bodegaDrawer" aria-labelledby="bodegaDrawerLabel" style="width: 420px; background-color: var(--theme-white); color: var(--theme-black); border-left: 1px solid var(--theme-gray-border);">
    <div class="offcanvas-header" style="border-bottom: 1px solid var(--theme-gray-border);">
        <div class="d-flex align-items-center gap-2">
            <i class="ph-fill ph-warehouse" style="font-size: 18px; color: var(--theme-green);"></i>
            <h5 class="offcanvas-title" id="bodegaDrawerLabel" style="font-size: 16px; font-weight: 700;">Bodega</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body d-flex flex-column">
        <div class="d-flex justify-content-end mb-3">
            <button type="button" class="btn btn-success" id="btnOpenAddBodega">
                <i class="ph ph-plus"></i>
                <span>Add Bodega</span>
            </button>
        </div>

        <div id="bodegaListWrap" class="flex-grow-1 d-flex flex-column align-items-center justify-content-center text-center" style="font-size: 12.5px; color: var(--theme-gray-text); opacity: 0.7;">
            <i class="ph ph-warehouse" style="font-size: 32px; margin-bottom: 6px;"></i>
            <span>No bodegas added yet.</span>
        </div>
    </div>
</div>

<!-- Add / Edit Bodega Modal -->
<div class="modal fade" id="addBodegaModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="addBodegaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color: var(--theme-white); color: var(--theme-black); border: 1px solid var(--theme-gray-border); border-radius: 12px;">
            <div class="modal-header" style="border-color: var(--theme-gray-border);">
                <h5 class="modal-title" id="addBodegaModalLabel" style="font-size: 16px; font-weight: 700;">Add Bodega</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addBodegaForm">
                <input type="hidden" id="bodegaEditId" name="bodegaId" value="">
                <div class="modal-body">
                    <label class="form-label" for="bodegaName" style="font-size: 11.5px; font-weight: 600;">Bodega Name</label>
                    <input type="text" class="form-control" id="bodegaName" name="bodegaName" placeholder="Enter bodega name" required>
                </div>
                <div class="modal-footer justify-content-between" style="border-color: var(--theme-gray-border);">
                    <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="bodegaSaveBtn">Save Bodega</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const BODEGA_API = '<?php echo WEB_ROOT; ?>inventory/api/bodega.php';
        const drawerEl   = document.getElementById('bodegaDrawer');
        const listWrap   = document.getElementById('bodegaListWrap');
        const modalEl    = document.getElementById('addBodegaModal');
        const form       = document.getElementById('addBodegaForm');
        const nameInput  = document.getElementById('bodegaName');
        const editIdInp  = document.getElementById('bodegaEditId');
        const modalTitle = document.getElementById('addBodegaModalLabel');
        const saveBtn    = document.getElementById('bodegaSaveBtn');
        const openAddBtn = document.getElementById('btnOpenAddBodega');

        function escHtml(str) {
            const d = document.createElement('div');
            d.textContent = str == null ? '' : String(str);
            return d.innerHTML;
        }

        function renderBodegas(rows) {
            if (!listWrap) return;
            if (!rows || !rows.length) {
                listWrap.className = 'flex-grow-1 d-flex flex-column align-items-center justify-content-center text-center';
                listWrap.style.opacity = '0.7';
                listWrap.innerHTML = '<i class="ph ph-warehouse" style="font-size: 32px; margin-bottom: 6px;"></i><span>No bodegas added yet.</span>';
                return;
            }

            listWrap.className = 'flex-grow-1';
            listWrap.style.opacity = '1';
            listWrap.innerHTML = rows.map(function (r) {
                return '<div class="bodega-item-row">' +
                    '<div class="d-flex align-items-center gap-2 min-w-0">' +
                        '<i class="ph-fill ph-warehouse" style="color: var(--theme-green); font-size: 16px; flex-shrink: 0;"></i>' +
                        '<span class="bodega-item-name">' + escHtml(r.bodegaName) + '</span>' +
                    '</div>' +
                    '<div class="bodega-item-actions">' +
                        '<button type="button" class="bodega-icon-btn js-edit-bodega" data-id="' + r.bodegaId + '" data-name="' + escHtml(r.bodegaName) + '" title="Edit"><i class="ph ph-pencil-simple"></i></button>' +
                        '<button type="button" class="bodega-icon-btn danger js-del-bodega" data-id="' + r.bodegaId + '" data-name="' + escHtml(r.bodegaName) + '" title="Delete"><i class="ph ph-trash"></i></button>' +
                    '</div>' +
                '</div>';
            }).join('');
        }

        function loadBodegas() {
            fetch(BODEGA_API)
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.status === 'success') {
                        renderBodegas(res.data || []);
                    }
                })
                .catch(function () {});
        }

        if (drawerEl) {
            drawerEl.addEventListener('show.bs.offcanvas', loadBodegas);
        }

        if (openAddBtn) {
            openAddBtn.addEventListener('click', function () {
                editIdInp.value = '';
                nameInput.value = '';
                modalTitle.textContent = 'Add Bodega';
                saveBtn.textContent = 'Save Bodega';
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            });
        }

        if (listWrap) {
            listWrap.addEventListener('click', function (e) {
                const editBtn = e.target.closest('.js-edit-bodega');
                if (editBtn) {
                    editIdInp.value = editBtn.getAttribute('data-id') || '';
                    nameInput.value = editBtn.getAttribute('data-name') || '';
                    modalTitle.textContent = 'Edit Bodega';
                    saveBtn.textContent = 'Update Bodega';
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    return;
                }

                const delBtn = e.target.closest('.js-del-bodega');
                if (delBtn) {
                    const id   = delBtn.getAttribute('data-id');
                    const name = delBtn.getAttribute('data-name') || 'this bodega';
                    Swal.fire({
                        icon: 'warning',
                        title: 'Delete Bodega?',
                        text: name,
                        showCancelButton: true,
                        cancelButtonText: 'Cancel',
                        confirmButtonText: 'Delete',
                        confirmButtonColor: '#DC2626',
                        reverseButtons: true
                    }).then(function (result) {
                        if (!result.isConfirmed) return;
                        const fd = new FormData();
                        fd.append('action', 'delete');
                        fd.append('bodegaId', id);
                        fetch(BODEGA_API, { method: 'POST', body: fd })
                            .then(function (r) { return r.json(); })
                            .then(function (res) {
                                if (res.status === 'success') {
                                    loadBodegas();
                                    showAlert('success', 'Deleted', res.message);
                                } else {
                                    showAlert('warning', 'Failed', res.message || 'Failed to delete bodega.');
                                }
                            });
                    });
                }
            });
        }

        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const isEdit = editIdInp.value !== '';
                const fd = new FormData();
                fd.append('action', isEdit ? 'edit' : 'add');
                if (isEdit) fd.append('bodegaId', editIdInp.value);
                fd.append('bodegaName', nameInput.value.trim());

                fetch(BODEGA_API, { method: 'POST', body: fd })
                    .then(function (r) { return r.json(); })
                    .then(function (res) {
                        if (res.status === 'success') {
                            bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                            form.reset();
                            loadBodegas();
                            showAlert('success', isEdit ? 'Updated' : 'Saved', res.message);
                        } else {
                            showAlert('warning', 'Notice', res.message || 'Failed to save bodega.');
                        }
                    })
                    .catch(function () {
                        showAlert('warning', 'Error', 'Something went wrong while saving.');
                    });
            });
        }
    });
</script>
