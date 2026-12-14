<style>
    #viewFieldModal .modal-content {
        background-color: var(--theme-white);
        color: var(--theme-black);
        border: 1px solid var(--theme-gray-border);
        border-radius: 12px;
    }

    #viewFieldModal .modal-header,
    #viewFieldModal .modal-footer {
        border-color: var(--theme-gray-border);
    }

    .vf-header-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .vf-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--theme-black);
        margin: 0;
        line-height: 1.2;
    }

    .vf-subtitle {
        font-size: 12px;
        color: var(--theme-gray-text);
        margin-top: 2px;
    }

    .vf-section {
        margin-bottom: 18px;
    }

    .vf-section:last-child {
        margin-bottom: 0;
    }

    .vf-section-title {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--theme-green);
        padding-bottom: 6px;
        margin-bottom: 12px;
        border-bottom: 1px solid var(--theme-gray-border);
    }

    .vf-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px 16px;
    }

    .vf-item {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }

    .vf-item.vf-span-full {
        grid-column: 1 / -1;
    }

    .vf-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: var(--theme-gray-text);
    }

    .vf-value {
        font-size: 13px;
        font-weight: 600;
        color: var(--theme-black);
        word-break: break-word;
        line-height: 1.4;
    }

    .vf-value.vf-muted {
        color: var(--theme-gray-text);
        font-weight: 400;
    }

    .vf-value.vf-danger {
        color: #DC2626;
        font-weight: 700;
    }

    .vf-remarks-box {
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-gray-border);
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 13px;
        color: var(--theme-black);
        line-height: 1.5;
        white-space: pre-wrap;
        word-break: break-word;
    }

    .vf-attachments-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
    }

    .vf-attachment-thumb {
        width: 100%;
        aspect-ratio: 4 / 3;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-gray-bg);
    }

    .vf-attachment-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        cursor: zoom-in;
        transition: transform 0.15s ease;
    }

    .vf-attachment-thumb img:hover {
        transform: scale(1.04);
    }

    .vf-location-layout {
        display: flex;
        align-items: flex-start;
        gap: 16px;
    }

    .vf-map-box {
        position: relative;
        width: 180px;
        height: 180px;
        flex-shrink: 0;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-gray-bg);
    }

    .vf-map-canvas {
        width: 100%;
        height: 100%;
    }

    .vf-map-loader {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: var(--theme-gray-bg);
        z-index: 500;
        transition: opacity 0.2s ease;
    }

    .vf-map-loader.hidden {
        opacity: 0;
        pointer-events: none;
    }

    .vf-map-spinner {
        width: 24px;
        height: 24px;
        border: 2.5px solid var(--theme-gray-border);
        border-top-color: var(--theme-green);
        border-radius: 50%;
        animation: vfSpin 0.7s linear infinite;
    }

    @keyframes vfSpin {
        to { transform: rotate(360deg); }
    }

    .vf-map-empty {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        color: var(--theme-gray-text);
        font-size: 11.5px;
        text-align: center;
        padding: 10px;
        z-index: 501;
        background-color: var(--theme-gray-bg);
    }

    .vf-location-info {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    @media (max-width: 640px) {
        .vf-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px 12px;
        }

        .vf-attachments-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .vf-location-layout {
            flex-direction: column;
        }

        .vf-map-box {
            width: 100%;
            height: 180px;
        }
    }
</style>

<!-- View Field Full Details Modal -->
<div class="modal fade" id="viewFieldModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="viewFieldModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="vf-header-wrap">
                    <div>
                        <h5 class="vf-title" id="viewFieldModalLabel">Field Details</h5>
                        <div class="vf-subtitle" id="vfSubtitle">—</div>
                    </div>
                    <span class="status-badge status-active" id="vfStatusBadge">Active</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <!-- Section 1: Agronomic & Field Details -->
                <div class="vf-section">
                    <div class="vf-section-title">
                        <i class="ph ph-plant"></i>
                        <span>Agronomic &amp; Field Details</span>
                    </div>
                    <div class="vf-grid">
                        <div class="vf-item">
                            <span class="vf-label">Farm Name</span>
                            <span class="vf-value" id="vfFarmName">—</span>
                        </div>
                        <div class="vf-item">
                            <span class="vf-label">Field No.</span>
                            <span class="vf-value" id="vfFieldNum">—</span>
                        </div>
                        <div class="vf-item">
                            <span class="vf-label">Area (ha)</span>
                            <span class="vf-value" id="vfFieldArea">—</span>
                        </div>
                        <div class="vf-item">
                            <span class="vf-label">Crop Type</span>
                            <span class="vf-value" id="vfCropType">—</span>
                        </div>
                        <div class="vf-item">
                            <span class="vf-label">Variety</span>
                            <span class="vf-value" id="vfVariety">—</span>
                        </div>
                        <div class="vf-item">
                            <span class="vf-label">Plant Type</span>
                            <span class="vf-value" id="vfPlantType">—</span>
                        </div>
                        <div class="vf-item">
                            <span class="vf-label">Crop Stage</span>
                            <span class="vf-value" id="vfCropStage">—</span>
                        </div>
                        <div class="vf-item">
                            <span class="vf-label">Crop Year</span>
                            <span class="vf-value" id="vfCropYear">—</span>
                        </div>
                        <div class="vf-item">
                            <span class="vf-label">Status</span>
                            <span class="vf-value" id="vfStatusText">—</span>
                        </div>
                        <div class="vf-item">
                            <span class="vf-label">Date Planted</span>
                            <span class="vf-value" id="vfDatePlanted">—</span>
                        </div>
                        <div class="vf-item">
                            <span class="vf-label">Date Harvested</span>
                            <span class="vf-value" id="vfDateHarvested">—</span>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Technical & Yield Details -->
                <div class="vf-section">
                    <div class="vf-section-title">
                        <i class="ph ph-chart-bar"></i>
                        <span>Technical &amp; Yield Details</span>
                    </div>
                    <div class="vf-grid">
                        <div class="vf-item">
                            <span class="vf-label">Field Manager</span>
                            <span class="vf-value" id="vfFarmManager">—</span>
                        </div>
                        <div class="vf-item">
                            <span class="vf-label">Soil Type</span>
                            <span class="vf-value" id="vfSoilType">—</span>
                        </div>
                        <div class="vf-item">
                            <span class="vf-label">Irrigation Status</span>
                            <span class="vf-value" id="vfIrrigation">—</span>
                        </div>
                        <div class="vf-item">
                            <span class="vf-label">Est. Yield (TC/ha)</span>
                            <span class="vf-value" id="vfYield">—</span>
                        </div>
                        <div class="vf-item">
                            <span class="vf-label">Tonnage Result</span>
                            <span class="vf-value" id="vfTonnage">—</span>
                        </div>
                        <div class="vf-item">
                            <span class="vf-label">LKG Result</span>
                            <span class="vf-value" id="vfLkg">—</span>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Attachments & Remarks -->
                <div class="vf-section">
                    <div class="vf-section-title">
                        <i class="ph ph-images"></i>
                        <span>Attachments &amp; Remarks</span>
                    </div>
                    <div class="vf-item" style="margin-bottom: 12px;">
                        <span class="vf-label" style="margin-bottom: 6px;">Field Photos</span>
                        <div id="vfAttachmentsWrap"></div>
                    </div>
                    <div class="vf-item">
                        <span class="vf-label" style="margin-bottom: 6px;">Remarks / Observation</span>
                        <div class="vf-remarks-box" id="vfRemarks">No remarks recorded.</div>
                    </div>
                </div>

                <!-- Section 4: Location & Boundary -->
                <div class="vf-section">
                    <div class="vf-section-title">
                        <i class="ph ph-map-pin"></i>
                        <span>Location &amp; Boundary</span>
                    </div>
                    <div class="vf-location-layout">
                        <div class="vf-map-box">
                            <div class="vf-map-canvas" id="vfVertexMap"></div>
                            <div class="vf-map-loader" id="vfMapLoader">
                                <div class="vf-map-spinner"></div>
                            </div>
                            <div class="vf-map-empty d-none" id="vfMapEmpty">
                                <i class="ph ph-polygon" style="font-size: 24px; opacity: 0.6;"></i>
                                <span>No boundary or GPS saved</span>
                            </div>
                        </div>
                        <div class="vf-location-info">
                            <div class="vf-item">
                                <span class="vf-label">Longitude</span>
                                <span class="vf-value" id="vfLongitude">—</span>
                            </div>
                            <div class="vf-item">
                                <span class="vf-label">Latitude</span>
                                <span class="vf-value" id="vfLatitude">—</span>
                            </div>
                            <div class="vf-item">
                                <span class="vf-label">Location</span>
                                <span class="vf-value" id="vfLocation">—</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success" id="vfEditBtn" title="Edit Field" aria-label="Edit Field" style="width: 34px; height: 34px; padding: 0; display: inline-flex; align-items: center; justify-content: center;">
                    <i class="ph ph-pencil-simple" style="font-size: 16px;"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        let currentViewedField = null;
        let vfMapInstance = null;
        const IMAGE_BASE = '<?php echo WEB_ROOT; ?>assets/images/field/';

        function destroyVfMap() {
            if (vfMapInstance) {
                vfMapInstance.remove();
                vfMapInstance = null;
            }
        }

        function parseVertices(raw) {
            if (!raw) return [];
            try {
                const parsed = typeof raw === 'string' ? JSON.parse(raw) : raw;
                if (!Array.isArray(parsed)) return [];
                const pts = [];
                parsed.forEach(function (p) {
                    if (Array.isArray(p) && p.length >= 2) {
                        const lat = Number(p[0]), lng = Number(p[1]);
                        if (!isNaN(lat) && !isNaN(lng)) pts.push([lat, lng]);
                    } else if (p && typeof p === 'object' && p.lat != null && p.lng != null) {
                        const lat = Number(p.lat), lng = Number(p.lng);
                        if (!isNaN(lat) && !isNaN(lng)) pts.push([lat, lng]);
                    }
                });
                return pts;
            } catch (e) {
                return [];
            }
        }

        function renderVfMap(field) {
            destroyVfMap();
            const mapEl    = document.getElementById('vfVertexMap');
            const loaderEl = document.getElementById('vfMapLoader');
            const emptyEl  = document.getElementById('vfMapEmpty');
            if (!mapEl || !window.L) return;

            const verts = parseVertices(field ? field.mapVertex : null);
            const hasLatLng = field && field.farmLat !== null && field.farmLat !== '' && field.farmLong !== null && field.farmLong !== '' && !isNaN(Number(field.farmLat)) && !isNaN(Number(field.farmLong));

            if (verts.length < 3 && !hasLatLng) {
                if (loaderEl) loaderEl.classList.add('hidden');
                if (emptyEl) emptyEl.classList.remove('d-none');
                return;
            }

            if (emptyEl) emptyEl.classList.add('d-none');
            if (loaderEl) loaderEl.classList.remove('hidden');

            vfMapInstance = L.map(mapEl, {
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
                maxZoom: 19
            }).addTo(vfMapInstance);

            let revealed = false;
            function hideLoader() {
                if (revealed) return;
                revealed = true;
                if (loaderEl) loaderEl.classList.add('hidden');
            }

            tileLayer.on('load', hideLoader);
            setTimeout(hideLoader, 2500);

            if (verts.length >= 3) {
                const poly = L.polygon(verts, {
                    color: '#FFFFFF',
                    weight: 2,
                    fillColor: '#3C865A',
                    fillOpacity: 0.45
                }).addTo(vfMapInstance);
                vfMapInstance.fitBounds(poly.getBounds(), { padding: [14, 14] });
            } else if (hasLatLng) {
                vfMapInstance.setView([Number(field.farmLat), Number(field.farmLong)], 16);
            }
        }

        function setText(id, val, emptyText) {
            const el = document.getElementById(id);
            if (!el) return;
            const hasVal = val !== null && val !== undefined && String(val).trim() !== '';
            el.textContent = hasVal ? String(val) : (emptyText || '—');
            el.classList.toggle('vf-muted', !hasVal);
            el.classList.remove('vf-danger');
        }

        window.openViewFieldModal = function (field) {
            if (!field) return;
            currentViewedField = field;

            let stageData = {};
            try { stageData = field.cropStage ? JSON.parse(field.cropStage) : {}; } catch (e) { stageData = {}; }

            const statusVal = field.fieldStatus || 'Active';
            const isCompleted = statusVal.toLowerCase() === 'completed' || statusVal.toLowerCase() === 'harvested';

            const titleEl = document.getElementById('viewFieldModalLabel');
            const subEl   = document.getElementById('vfSubtitle');
            const badgeEl = document.getElementById('vfStatusBadge');

            if (titleEl) titleEl.textContent = field.fieldNum ? ('Field ' + field.fieldNum) : 'Field Details';
            if (subEl) subEl.textContent = field.farmName || '—';
            if (badgeEl) {
                badgeEl.textContent = statusVal;
                badgeEl.className = 'status-badge ' + (isCompleted ? 'status-completed' : 'status-active');
            }

            setText('vfFarmName', field.farmName);
            setText('vfFieldNum', field.fieldNum);
            setText('vfFieldArea', field.fieldArea !== null && field.fieldArea !== '' ? Number(field.fieldArea).toFixed(2) + ' ha' : '');

            const cropEl = document.getElementById('vfCropType');
            if (cropEl) {
                if (field.cropTypeName && String(field.cropTypeName).trim() !== '') {
                    cropEl.textContent = field.cropTypeName;
                    cropEl.classList.remove('vf-danger', 'vf-muted');
                } else {
                    cropEl.textContent = 'NO CROP';
                    cropEl.classList.remove('vf-muted');
                    cropEl.classList.add('vf-danger');
                }
            }

            setText('vfVariety', field.fieldVariety);
            setText('vfPlantType', parseInt(field.newPlant, 10) === 1 ? 'Plant Cane' : 'Ratoon');
            setText('vfCropStage', stageData.stage || '');
            setText('vfCropYear', stageData.cropYear || '');
            setText('vfStatusText', statusVal);
            setText('vfDatePlanted', field.datePlanted);
            setText('vfDateHarvested', field.dateHarvested);

            setText('vfFarmManager', field.fieldManager);
            setText('vfSoilType', field.soilType);
            setText('vfIrrigation', field.IrrigationStatus || 'None');
            setText('vfYield', field.farmYield !== null && field.farmYield !== '' ? Number(field.farmYield).toFixed(2) + ' TC/ha' : '');
            setText('vfTonnage', field.tonnageResult !== null && field.tonnageResult !== '' ? Number(field.tonnageResult).toFixed(2) + ' TC' : '');
            setText('vfLkg', field.LKGResult !== null && field.LKGResult !== '' ? Number(field.LKGResult).toFixed(2) + ' LKG' : '');

            setText('vfLongitude', field.farmLong !== null && field.farmLong !== '' ? Number(field.farmLong).toFixed(6) : '');
            setText('vfLatitude', field.farmLat !== null && field.farmLat !== '' ? Number(field.farmLat).toFixed(6) : '');
            setText('vfLocation', field.fieldLocation);

            // Attachments
            const attWrap = document.getElementById('vfAttachmentsWrap');
            if (attWrap) {
                let files = [];
                try {
                    const parsed = field.farmAttachments ? JSON.parse(field.farmAttachments) : [];
                    if (Array.isArray(parsed)) files = parsed.filter(Boolean);
                } catch (e) { files = []; }

                if (files.length) {
                    attWrap.innerHTML = '<div class="vf-attachments-grid">' + files.map(function (fname) {
                        const url = IMAGE_BASE + encodeURIComponent(fname);
                        return '<div class="vf-attachment-thumb"><img src="' + url + '" alt="Field photo" class="js-view-image"></div>';
                    }).join('') + '</div>';
                } else {
                    attWrap.innerHTML = '<span class="vf-value vf-muted">No attachments uploaded.</span>';
                }
            }

            // Remarks
            const remEl = document.getElementById('vfRemarks');
            if (remEl) {
                const rem = (field.remarksObservation || '').trim();
                remEl.textContent = rem || 'No remarks recorded.';
                remEl.classList.toggle('vf-muted', !rem);
            }

            const modalEl = document.getElementById('viewFieldModal');
            if (modalEl && window.bootstrap) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        };

        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('viewFieldModal');
            if (modalEl) {
                modalEl.addEventListener('shown.bs.modal', function () {
                    renderVfMap(currentViewedField);
                });
                modalEl.addEventListener('hidden.bs.modal', function () {
                    destroyVfMap();
                });
            }

            const editBtn = document.getElementById('vfEditBtn');
            if (editBtn) {
                editBtn.addEventListener('click', function () {
                    const field = currentViewedField;
                    if (modalEl && window.bootstrap) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                    }
                    if (field && typeof window.openEditFieldModal === 'function') {
                        setTimeout(function () {
                            window.openEditFieldModal(field);
                        }, 180);
                    }
                });
            }
        });
    })();
</script>
