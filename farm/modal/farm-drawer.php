<!-- Farm Right-Side Offcanvas Drawer & Add/Edit Farm Modal -->
<style>
    .farm-drawer-item {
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

    .farm-drawer-thumb {
        width: 58px;
        height: 58px;
        border-radius: 8px;
        overflow: hidden;
        flex-shrink: 0;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-gray-bg);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--theme-gray-text);
        position: relative;
    }

    .farm-drawer-thumb .leaflet-container {
        width: 100%;
        height: 100%;
        background: var(--theme-gray-bg);
    }

    .farm-drawer-pin-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background-color: var(--theme-green);
        border: 2px solid #FFFFFF;
        box-shadow: 0 0 0 3px rgba(60, 134, 90, 0.35), 0 2px 5px rgba(0, 0, 0, 0.45);
    }

    .farm-drawer-name {
        font-size: 13px;
        font-weight: 600;
        color: var(--theme-black);
    }

    .farm-drawer-loc {
        font-size: 11px;
        color: var(--theme-gray-text);
    }

    .farm-drawer-icon-btn {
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

    .farm-drawer-icon-btn:hover {
        border-color: var(--theme-green);
        color: var(--theme-green);
    }

    .farm-drawer-icon-btn.danger:hover {
        border-color: #DC2626;
        color: #DC2626;
        background-color: rgba(220, 38, 38, 0.1);
    }

    .fm-map-box {
        position: relative;
        width: 100%;
        height: 270px;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid var(--theme-gray-border);
    }

    #fmFarmMap {
        width: 100%;
        height: 100%;
    }

    .fm-map-layer-toggle {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 500;
        display: inline-flex;
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
    }

    .fm-map-layer-toggle button {
        border: none;
        background: transparent;
        color: var(--theme-black);
        padding: 5px 10px;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
    }

    .fm-map-layer-toggle button.active {
        background-color: var(--theme-green);
        color: #FFFFFF;
    }

    .fm-map-float-pill {
        position: absolute;
        left: 12px;
        right: 12px;
        bottom: 12px;
        z-index: 500;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 7px 12px;
        border-radius: 999px;
        background-color: var(--theme-white);
        color: var(--theme-black);
        border: 1px solid var(--theme-gray-border);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.18);
        font-size: 12px;
        font-weight: 500;
        pointer-events: none;
    }

    .fm-map-float-left {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-width: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .fm-map-float-left i {
        color: var(--theme-green);
        font-size: 15px;
        flex-shrink: 0;
    }

    .fm-coords-pill {
        padding: 3px 10px;
        border-radius: 999px;
        background-color: var(--color-success-soft, rgba(60, 134, 90, 0.16));
        color: var(--theme-green);
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
    }
</style>

<!-- Farm Drawer -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="farmDrawer" aria-labelledby="farmDrawerLabel" style="width: 420px; background-color: var(--theme-white); color: var(--theme-black); border-left: 1px solid var(--theme-gray-border);">
    <div class="offcanvas-header" style="border-bottom: 1px solid var(--theme-gray-border);">
        <div class="d-flex align-items-center gap-2">
            <i class="ph-fill ph-plant" style="font-size: 18px; color: var(--theme-green);"></i>
            <h5 class="offcanvas-title" id="farmDrawerLabel" style="font-size: 16px; font-weight: 700;">Farm</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body d-flex flex-column">
        <div class="d-flex justify-content-end mb-3">
            <button type="button" class="btn btn-success" id="btnOpenAddFarmMaster">
                <i class="ph ph-plus"></i>
                <span>Add Farm</span>
            </button>
        </div>

        <div id="farmDrawerListWrap" class="flex-grow-1 d-flex flex-column align-items-center justify-content-center text-center" style="font-size: 12.5px; color: var(--theme-gray-text); opacity: 0.7;">
            <i class="ph ph-plant" style="font-size: 32px; margin-bottom: 6px;"></i>
            <span>No farms added yet.</span>
        </div>
    </div>
</div>

<!-- Add / Edit Farm Modal (Static) -->
<div class="modal fade" id="addFarmMasterModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="addFarmMasterModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="background-color: var(--theme-white); color: var(--theme-black); border: 1px solid var(--theme-gray-border); border-radius: 12px;">
            <div class="modal-header" style="border-color: var(--theme-gray-border);">
                <h5 class="modal-title" id="addFarmMasterModalLabel" style="font-size: 16px; font-weight: 700;">Add Farm</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="addFarmMasterForm">
                <input type="hidden" id="fmEditFarmId" name="farmId" value="">
                <input type="hidden" id="fmFarmLocation" name="farmLocation" value="">
                <input type="hidden" id="fmFarmLat" name="farmLat" value="">
                <input type="hidden" id="fmFarmLng" name="farmLng" value="">

                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-12">
                            <label class="form-label" for="fmFarmName">Farm Name</label>
                            <input type="text" class="form-control" id="fmFarmName" name="farmName" placeholder="Enter farm name" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="fmRegion">Region</label>
                            <select class="form-select" id="fmRegion">
                                <option value="">Select region</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="fmProvince">Province</label>
                            <select class="form-select" id="fmProvince" disabled>
                                <option value="">Select province</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="fmCity">City / Municipality</label>
                            <select class="form-select" id="fmCity" disabled>
                                <option value="">Select city / municipality</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="fmBarangay">Barangay</label>
                            <select class="form-select" id="fmBarangay" disabled>
                                <option value="">Select barangay</option>
                            </select>
                        </div>
                    </div>

                    <div class="fm-map-box">
                        <div class="fm-map-layer-toggle">
                            <button type="button" id="fmLayerStreet" class="active">Street</button>
                            <button type="button" id="fmLayerSat">Satellite</button>
                        </div>
                        <div id="fmFarmMap"></div>
                        <div class="fm-map-float-pill">
                            <span class="fm-map-float-left">
                                <i class="ph ph-map-pin"></i>
                                <span>Click anywhere on the map to pin the farm's exact location.</span>
                            </span>
                            <span id="fmCoordsBadge" class="fm-coords-pill d-none"></span>
                        </div>
                    </div>
                </div>

                <div class="modal-footer justify-content-between" style="border-color: var(--theme-gray-border);">
                    <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="fmSaveBtn">Save Farm</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const FARM_MASTER_API = '<?php echo WEB_ROOT; ?>farm/api/farm-list.php';
        const PH_JSON_BASE    = '<?php echo WEB_ROOT; ?>assets/json/ph-json/';

        const drawerEl   = document.getElementById('farmDrawer');
        const listWrap   = document.getElementById('farmDrawerListWrap');
        const modalEl    = document.getElementById('addFarmMasterModal');
        const formEl     = document.getElementById('addFarmMasterForm');
        const openAddBtn = document.getElementById('btnOpenAddFarmMaster');
        const modalTitle = document.getElementById('addFarmMasterModalLabel');
        const saveBtn    = document.getElementById('fmSaveBtn');

        const editIdInp  = document.getElementById('fmEditFarmId');
        const nameInp    = document.getElementById('fmFarmName');
        const locHidden  = document.getElementById('fmFarmLocation');
        const latHidden  = document.getElementById('fmFarmLat');
        const lngHidden  = document.getElementById('fmFarmLng');
        const coordsLbl  = document.getElementById('fmCoordsBadge');

        let fmMap = null, fmMarker = null, fmStreet = null, fmSat = null;
        let phRegions = [], phProvinces = [], phCities = [], phBarangays = [];
        let phLoaded = false;

        function escHtml(str) {
            const d = document.createElement('div');
            d.textContent = str == null ? '' : String(str);
            return d.innerHTML;
        }

        function loadPhJson() {
            if (phLoaded) return Promise.resolve();
            return Promise.all([
                fetch(PH_JSON_BASE + 'region.json').then(function (r) { return r.json(); }),
                fetch(PH_JSON_BASE + 'province.json').then(function (r) { return r.json(); }),
                fetch(PH_JSON_BASE + 'city.json').then(function (r) { return r.json(); }),
                fetch(PH_JSON_BASE + 'barangay.json').then(function (r) { return r.json(); })
            ]).then(function (res) {
                phRegions   = res[0] || [];
                phProvinces = res[1] || [];
                phCities    = res[2] || [];
                phBarangays = res[3] || [];
                phLoaded = true;

                const $reg = $('#fmRegion');
                $reg.empty().append('<option value="">Select region</option>');
                phRegions.forEach(function (r) {
                    $reg.append($('<option></option>').val(r.region_code).text(r.region_name));
                });
            }).catch(function () {});
        }

        function initFmSelect2() {
            if (!window.jQuery || !$.fn || !$.fn.select2) return;
            ['#fmRegion', '#fmProvince', '#fmCity', '#fmBarangay'].forEach(function (sel) {
                const $s = $(sel);
                if ($s.hasClass('select2-hidden-accessible')) $s.select2('destroy');
                $s.select2({
                    dropdownParent: $('#addFarmMasterModal'),
                    width: '100%'
                });
            });
        }

        let fmGeoTimer = null;
        function geocodeFmLocation(query, zoomLvl) {
            if (!query || !fmMap) return;
            if (fmGeoTimer) clearTimeout(fmGeoTimer);
            fmGeoTimer = setTimeout(function () {
                fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(query + ', Philippines'))
                    .then(function (r) { return r.json(); })
                    .then(function (results) {
                        if (Array.isArray(results) && results.length > 0) {
                            const lat = parseFloat(results[0].lat);
                            const lng = parseFloat(results[0].lon);
                            if (!isNaN(lat) && !isNaN(lng)) {
                                setFmPin(lat, lng, false);
                                fmMap.flyTo([lat, lng], zoomLvl || 13, { duration: 0.9 });
                            }
                        }
                    })
                    .catch(function () {});
            }, 350);
        }

        function syncFmLocationString(triggerGeocode) {
            const brgy = $('#fmBarangay option:selected').val() ? $('#fmBarangay option:selected').text() : '';
            const city = $('#fmCity option:selected').val() ? $('#fmCity option:selected').text() : '';
            const prov = $('#fmProvince option:selected').val() ? $('#fmProvince option:selected').text() : '';
            const reg  = $('#fmRegion option:selected').val() ? $('#fmRegion option:selected').text() : '';
            const parts = [brgy, city, prov, reg].filter(Boolean);
            if (parts.length) {
                locHidden.value = parts.join(', ');
                if (triggerGeocode) {
                    const qParts = [brgy, city, prov].filter(Boolean);
                    const q = qParts.length ? qParts.join(', ') : reg;
                    const z = brgy ? 15 : (city ? 13 : (prov ? 10 : 8));
                    geocodeFmLocation(q, z);
                }
            }
        }

        $('#fmRegion').on('change', function () {
            const code = $(this).val();
            const $prov = $('#fmProvince');
            $prov.empty().append('<option value="">Select province</option>').prop('disabled', !code);
            $('#fmCity').empty().append('<option value="">Select city / municipality</option>').prop('disabled', true);
            $('#fmBarangay').empty().append('<option value="">Select barangay</option>').prop('disabled', true);
            if (code) {
                phProvinces.filter(function (p) { return p.region_code === code; }).forEach(function (p) {
                    $prov.append($('<option></option>').val(p.province_code).text(p.province_name));
                });
            }
            initFmSelect2();
            syncFmLocationString(true);
        });

        $('#fmProvince').on('change', function () {
            const code = $(this).val();
            const $city = $('#fmCity');
            $city.empty().append('<option value="">Select city / municipality</option>').prop('disabled', !code);
            $('#fmBarangay').empty().append('<option value="">Select barangay</option>').prop('disabled', true);
            if (code) {
                phCities.filter(function (c) { return c.province_code === code; }).forEach(function (c) {
                    $city.append($('<option></option>').val(c.city_code).text(c.city_name));
                });
            }
            initFmSelect2();
            syncFmLocationString(true);
        });

        $('#fmCity').on('change', function () {
            const code = $(this).val();
            const $brgy = $('#fmBarangay');
            $brgy.empty().append('<option value="">Select barangay</option>').prop('disabled', !code);
            if (code) {
                phBarangays.filter(function (b) { return b.city_code === code; }).forEach(function (b) {
                    $brgy.append($('<option></option>').val(b.brgy_code).text(b.brgy_name));
                });
            }
            initFmSelect2();
            syncFmLocationString(true);
        });

        $('#fmBarangay').on('change', function () {
            syncFmLocationString(true);
        });

        function setFmPin(lat, lng, pan) {
            latHidden.value = Number(lat).toFixed(6);
            lngHidden.value = Number(lng).toFixed(6);
            if (coordsLbl) {
                coordsLbl.textContent = Number(lat).toFixed(6) + ', ' + Number(lng).toFixed(6);
                coordsLbl.classList.remove('d-none');
            }
            if (!fmMap) return;
            if (fmMarker) fmMarker.setLatLng([lat, lng]);
            else fmMarker = L.marker([lat, lng]).addTo(fmMap);
            if (pan) fmMap.setView([lat, lng], 15);
        }

        function initFmMap() {
            if (!window.L) return;
            if (!fmMap) {
                fmMap = L.map('fmFarmMap').setView([10.6765, 122.9509], 11);
                fmStreet = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxNativeZoom: 19, maxZoom: 20 });
                fmSat    = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxNativeZoom: 17, maxZoom: 20 });
                fmStreet.addTo(fmMap);

                fmMap.on('click', function (e) {
                    setFmPin(e.latlng.lat, e.latlng.lng, false);
                });

                document.getElementById('fmLayerStreet').addEventListener('click', function () {
                    this.classList.add('active');
                    document.getElementById('fmLayerSat').classList.remove('active');
                    if (fmMap.hasLayer(fmSat)) fmMap.removeLayer(fmSat);
                    if (!fmMap.hasLayer(fmStreet)) fmStreet.addTo(fmMap);
                });

                document.getElementById('fmLayerSat').addEventListener('click', function () {
                    this.classList.add('active');
                    document.getElementById('fmLayerStreet').classList.remove('active');
                    if (fmMap.hasLayer(fmStreet)) fmMap.removeLayer(fmStreet);
                    if (!fmMap.hasLayer(fmSat)) fmSat.addTo(fmMap);
                });
            }
            setTimeout(function () {
                fmMap.invalidateSize();
                if (latHidden.value && lngHidden.value) {
                    setFmPin(parseFloat(latHidden.value), parseFloat(lngHidden.value), true);
                } else if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function (pos) {
                        if (!latHidden.value) setFmPin(pos.coords.latitude, pos.coords.longitude, true);
                    }, function () {});
                }
            }, 150);
        }

        let drawerMiniMaps = [];

        function clearDrawerMiniMaps() {
            drawerMiniMaps.forEach(function (m) {
                try { m.remove(); } catch (e) {}
            });
            drawerMiniMaps = [];
        }

        function renderFarms(rows) {
            if (!listWrap) return;
            clearDrawerMiniMaps();

            if (!rows || !rows.length) {
                listWrap.className = 'flex-grow-1 d-flex flex-column align-items-center justify-content-center text-center';
                listWrap.style.opacity = '0.7';
                listWrap.innerHTML = '<i class="ph ph-plant" style="font-size: 32px; margin-bottom: 6px;"></i><span>No farms added yet.</span>';
                return;
            }
            listWrap.className = 'flex-grow-1';
            listWrap.style.opacity = '1';

            const mapTargets = [];
            listWrap.innerHTML = rows.map(function (r) {
                let lat = null, lng = null;
                try {
                    const m = JSON.parse(r.farmMap || '{}');
                    if (m && m.lat != null && m.lng != null && m.lat !== '' && m.lng !== '') {
                        lat = parseFloat(m.lat);
                        lng = parseFloat(m.lng);
                    }
                } catch (ex) {}

                const hasCoords = lat !== null && lng !== null && !isNaN(lat) && !isNaN(lng);
                const thumbId = 'fmMiniMap_' + r.farmId;
                if (hasCoords) mapTargets.push({ id: thumbId, lat: lat, lng: lng });

                const displayLoc = (function (loc) {
                    if (!loc) return '';
                    const parts = String(loc).split(',').map(function (s) { return s.trim(); }).filter(Boolean);
                    if (parts.length > 1) {
                        const last = parts[parts.length - 1];
                        if (parts.length >= 4 || /\b(region|ncr|car|barmm|armm|visayas|mindanao|luzon|calabarzon|mimaropa|soccsksargen)\b/i.test(last)) {
                            parts.pop();
                        }
                    }
                    return parts.join(', ');
                })(r.farmLocation);

                return '<div class="farm-drawer-item">' +
                    '<div class="d-flex align-items-center gap-2" style="min-width:0; flex:1;">' +
                        '<div class="farm-drawer-thumb" id="' + thumbId + '">' +
                            (hasCoords ? '' : '<i class="ph ph-map-pin" style="font-size: 18px; opacity: 0.55;"></i>') +
                        '</div>' +
                        '<div style="min-width:0;">' +
                            '<div class="farm-drawer-name text-truncate">' + escHtml(r.farmName) + '</div>' +
                            (displayLoc ? '<div class="farm-drawer-loc" style="line-height:1.35;">' + escHtml(displayLoc) + '</div>' : '') +
                        '</div>' +
                    '</div>' +
                    '<div class="d-flex align-items-center gap-1 flex-shrink-0">' +
                        '<button type="button" class="farm-drawer-icon-btn js-edit-fm" data-id="' + r.farmId + '" data-name="' + escHtml(r.farmName) + '" data-loc="' + escHtml(r.farmLocation || '') + '" data-map="' + escHtml(r.farmMap || '') + '" title="Edit"><i class="ph ph-pencil-simple"></i></button>' +
                        '<button type="button" class="farm-drawer-icon-btn danger js-del-fm" data-id="' + r.farmId + '" data-name="' + escHtml(r.farmName) + '" title="Delete"><i class="ph ph-trash"></i></button>' +
                    '</div>' +
                '</div>';
            }).join('');

            if (typeof L !== 'undefined' && mapTargets.length) {
                const pinIcon = L.divIcon({
                    className: '',
                    html: '<div class="farm-drawer-pin-dot"></div>',
                    iconSize: [12, 12],
                    iconAnchor: [6, 6]
                });
                mapTargets.forEach(function (t) {
                    const el = document.getElementById(t.id);
                    if (!el) return;
                    const mini = L.map(el, {
                        center: [t.lat, t.lng],
                        zoom: 14,
                        zoomControl: false,
                        attributionControl: false,
                        dragging: false,
                        scrollWheelZoom: false,
                        doubleClickZoom: false,
                        boxZoom: false,
                        keyboard: false,
                        touchZoom: false
                    });
                    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                        maxNativeZoom: 17,
                        maxZoom: 20
                    }).addTo(mini);
                    L.marker([t.lat, t.lng], { icon: pinIcon, interactive: false }).addTo(mini);
                    drawerMiniMaps.push(mini);
                });
                setTimeout(function () {
                    drawerMiniMaps.forEach(function (m) { m.invalidateSize(); });
                }, 220);
            }
        }

        function loadFarms() {
            fetch(FARM_MASTER_API)
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.status === 'success') renderFarms(res.data || []);
                })
                .catch(function () {});
        }

        if (drawerEl) {
            drawerEl.addEventListener('show.bs.offcanvas', loadFarms);
            drawerEl.addEventListener('shown.bs.offcanvas', function () {
                drawerMiniMaps.forEach(function (m) { m.invalidateSize(); });
            });
        }

        if (openAddBtn) {
            openAddBtn.addEventListener('click', function () {
                formEl.reset();
                editIdInp.value = '';
                locHidden.value = '';
                latHidden.value = '';
                lngHidden.value = '';
                if (coordsLbl) coordsLbl.classList.add('d-none');
                if (fmMarker && fmMap) { fmMap.removeLayer(fmMarker); fmMarker = null; }
                modalTitle.textContent = 'Add Farm';
                saveBtn.textContent = 'Save Farm';
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            });
        }

        modalEl.addEventListener('shown.bs.modal', function () {
            loadPhJson().then(function () {
                initFmSelect2();
                initFmMap();
            });
        });

        if (listWrap) {
            listWrap.addEventListener('click', function (e) {
                const editBtn = e.target.closest('.js-edit-fm');
                if (editBtn) {
                    formEl.reset();
                    editIdInp.value = editBtn.getAttribute('data-id') || '';
                    nameInp.value   = editBtn.getAttribute('data-name') || '';
                    locHidden.value = editBtn.getAttribute('data-loc') || '';
                    let mapObj = {};
                    try { mapObj = JSON.parse(editBtn.getAttribute('data-map') || '{}'); } catch (ex) { mapObj = {}; }
                    latHidden.value = mapObj.lat != null ? mapObj.lat : '';
                    lngHidden.value = mapObj.lng != null ? mapObj.lng : '';
                    modalTitle.textContent = 'Edit Farm';
                    saveBtn.textContent = 'Update Farm';
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    return;
                }

                const delBtn = e.target.closest('.js-del-fm');
                if (delBtn) {
                    const id   = delBtn.getAttribute('data-id');
                    const name = delBtn.getAttribute('data-name') || 'this farm';
                    Swal.fire({
                        icon: 'warning',
                        title: 'Delete Farm?',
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
                        fd.append('farmId', id);
                        fetch(FARM_MASTER_API, { method: 'POST', body: fd })
                            .then(function (r) { return r.json(); })
                            .then(function (res) {
                                if (res.status === 'success') {
                                    loadFarms();
                                    showAlert('success', 'Deleted', res.message);
                                } else {
                                    showAlert('warning', 'Failed', res.message || 'Failed to delete farm.');
                                }
                            });
                    });
                }
            });
        }

        if (formEl) {
            formEl.addEventListener('submit', function (e) {
                e.preventDefault();
                const isEdit = editIdInp.value !== '';
                const fd = new FormData(formEl);
                fd.append('action', isEdit ? 'edit' : 'add');

                fetch(FARM_MASTER_API, { method: 'POST', body: fd })
                    .then(function (r) { return r.json(); })
                    .then(function (res) {
                        if (res.status === 'success') {
                            bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                            loadFarms();
                            showAlert('success', isEdit ? 'Updated' : 'Saved', res.message);
                        } else {
                            showAlert('warning', 'Notice', res.message || 'Failed to save farm.');
                        }
                    })
                    .catch(function () {
                        showAlert('warning', 'Error', 'Something went wrong while saving.');
                    });
            });
        }
    });
</script>
