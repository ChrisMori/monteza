<!-- Add Asset / Stock Modal (2-Step Wizard) -->
<style>
    #addAssetStockModal .modal-content {
        background-color: var(--theme-white);
        color: var(--theme-black);
        border: 1px solid var(--theme-gray-border);
        border-radius: 12px;
    }

    #addAssetStockModal .modal-header,
    #addAssetStockModal .modal-footer {
        border-color: var(--theme-gray-border);
    }

    #addAssetStockModal .form-label {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--theme-black);
        margin-bottom: 4px;
    }

    #addAssetStockModal .form-control,
    #addAssetStockModal .form-select {
        font-size: 12.5px;
        height: 36px;
        border-radius: 10px;
        background-color: var(--theme-white);
        color: var(--theme-black);
        border: 1px solid var(--theme-gray-border);
    }

    #addAssetStockModal textarea.form-control {
        height: auto;
    }

    #addAssetStockModal .form-control:focus,
    #addAssetStockModal .form-select:focus {
        border-color: var(--theme-green);
        box-shadow: 0 0 0 0.15rem rgba(60, 134, 90, 0.18);
    }

    .inv-stepper-bar {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 18px;
    }

    .inv-step-label {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 11px;
        font-weight: 600;
        color: var(--theme-gray-text);
    }

    .inv-stepper {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 0;
        margin-bottom: 0;
    }

    .inv-selected-tag {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid var(--cat-color, var(--theme-green));
        background-color: var(--cat-soft, rgba(60, 134, 90, 0.14));
        color: var(--cat-color, var(--theme-green));
        animation: s2OtherFadeIn 0.2s ease forwards;
    }

    .inv-selected-tag i {
        font-size: 15px;
    }

    .inv-selected-tag.cat-fleet { --cat-color: #2563EB; --cat-soft: rgba(37, 99, 235, 0.14); }
    .inv-selected-tag.cat-impl  { --cat-color: #3C865A; --cat-soft: rgba(60, 134, 90, 0.14); }
    .inv-selected-tag.cat-parts { --cat-color: #D97706; --cat-soft: rgba(217, 119, 6, 0.14); }
    .inv-selected-tag.cat-stock { --cat-color: #7C3AED; --cat-soft: rgba(124, 58, 237, 0.14); }

    .inv-step-node {
        width: 140px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        text-align: center;
    }

    .inv-step-circle {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: 2px solid var(--theme-gray-border);
        background-color: var(--theme-white);
        color: var(--theme-gray-text);
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .inv-step-label {
        font-size: 11px;
        font-weight: 600;
        color: var(--theme-gray-text);
    }

    .inv-step-node.active .inv-step-circle {
        border-color: var(--color-primary, #2563EB);
        background-color: var(--color-primary, #2563EB);
        color: #FFFFFF;
    }

    .inv-step-node.active .inv-step-label {
        color: var(--theme-black);
    }

    .inv-step-node.done .inv-step-circle {
        border-color: var(--theme-green);
        background-color: var(--theme-green);
        color: #FFFFFF;
    }

    .inv-step-line {
        width: 56px;
        height: 2px;
        margin: 0 8px 18px;
        background: linear-gradient(90deg, var(--theme-gray-border), var(--theme-gray-border));
        transition: background 0.2s ease;
    }

    .inv-step-line.done {
        background: linear-gradient(90deg, var(--theme-green), var(--color-primary, #2563EB));
    }

    .inv-cat-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .inv-cat-card {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px;
        border-radius: 12px;
        border: 1.5px solid var(--theme-gray-border);
        background-color: var(--theme-white);
        cursor: pointer;
        text-align: left;
        transition: border-color 0.15s ease, background-color 0.15s ease, transform 0.12s ease;
    }

    .inv-cat-card:hover {
        border-color: var(--cat-color, var(--theme-green));
        background-color: var(--theme-gray-bg);
    }

    .inv-cat-card.selected {
        border-color: var(--cat-color, var(--theme-green));
        background-color: var(--cat-soft, rgba(60, 134, 90, 0.12));
    }

    .inv-cat-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background-color: var(--cat-soft, rgba(60, 134, 90, 0.14));
        color: var(--cat-color, var(--theme-green));
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }

    .inv-cat-card.selected .inv-cat-icon {
        background-color: var(--cat-color, var(--theme-green));
        color: #FFFFFF;
    }

    .inv-cat-card.cat-fleet { --cat-color: #2563EB; --cat-soft: rgba(37, 99, 235, 0.14); }
    .inv-cat-card.cat-impl  { --cat-color: #3C865A; --cat-soft: rgba(60, 134, 90, 0.14); }
    .inv-cat-card.cat-parts { --cat-color: #D97706; --cat-soft: rgba(217, 119, 6, 0.14); }
    .inv-cat-card.cat-stock { --cat-color: #7C3AED; --cat-soft: rgba(124, 58, 237, 0.14); }

    .inv-cat-title {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--theme-black);
        margin-bottom: 2px;
    }

    .inv-cat-desc {
        font-size: 11.5px;
        color: var(--theme-gray-text);
        line-height: 1.35;
    }

    .inv-cat-check {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 18px;
        color: var(--cat-color, var(--theme-green));
        opacity: 0;
        transition: opacity 0.15s ease;
    }

    .inv-cat-card.selected .inv-cat-check {
        opacity: 1;
    }

    .inv-modal-section-title {
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--theme-green);
        padding-bottom: 6px;
        margin-bottom: 12px;
        border-bottom: 1px solid var(--theme-gray-border);
    }

    .inv-farm-opt {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        max-width: 100%;
    }

    .inv-farm-opt-badge {
        display: inline-flex;
        align-items: center;
        padding: 1px 7px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 600;
        background-color: var(--color-success-soft, rgba(60, 134, 90, 0.16));
        color: var(--theme-green);
        white-space: nowrap;
        flex-shrink: 0;
    }

    .select2-results__option--highlighted .inv-farm-opt-badge {
        background-color: rgba(255, 255, 255, 0.22);
        color: #FFFFFF;
    }

    .inv-loc-toggle {
        display: inline-flex;
        align-items: center;
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-gray-border);
        border-radius: 10px;
        padding: 3px;
        height: 38px;
        width: 100%;
    }

    .inv-loc-toggle input[type="radio"] {
        display: none;
    }

    .inv-loc-toggle label {
        flex: 1;
        height: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        font-size: 12px;
        font-weight: 600;
        color: var(--theme-gray-text);
        border-radius: 7px;
        cursor: pointer;
        margin: 0;
        transition: all 0.15s ease;
    }

    .inv-loc-toggle input[type="radio"]:checked + label {
        background-color: var(--theme-green);
        color: #FFFFFF;
    }

    @media (max-width: 600px) {
        .inv-cat-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="modal fade" id="addAssetStockModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="addAssetStockModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addAssetStockModalLabel" style="font-size: 16px; font-weight: 700;">Add Asset / Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="addAssetStockForm">
                <input type="hidden" id="invSelectedCategory" name="category" value="">

                <div class="modal-body">
                    <!-- 2-Step Stepper (Centered) -->
                    <div class="inv-stepper-bar">
                        <div class="inv-stepper">
                            <div class="inv-step-node active" data-inv-step="1">
                                <span class="inv-step-circle">1</span>
                                <span class="inv-step-label">Category</span>
                            </div>
                            <div class="inv-step-line" id="invStepLine1"></div>
                            <div class="inv-step-node" data-inv-step="2">
                                <span class="inv-step-circle">2</span>
                                <span class="inv-step-label" id="invStep2Label">Details</span>
                            </div>
                        </div>
                    </div>

                    <!-- Step 1: Select Category (4 Cards) -->
                    <div id="invStepPane1">
                        <div class="inv-modal-section-title">Select Category</div>
                        <div class="inv-cat-grid">
                            <button type="button" class="inv-cat-card cat-fleet" data-category="Tractors & Fleet">
                                <span class="inv-cat-icon"><i class="ph-fill ph-tractor"></i></span>
                                <div>
                                    <div class="inv-cat-title">Tractors &amp; Fleet</div>
                                    <div class="inv-cat-desc">Tractors, haulers, harvesters, and heavy farm vehicles.</div>
                                </div>
                                <i class="ph-fill ph-check-circle inv-cat-check"></i>
                            </button>

                            <button type="button" class="inv-cat-card cat-impl" data-category="Implements">
                                <span class="inv-cat-icon"><i class="ph-fill ph-gear-six"></i></span>
                                <div>
                                    <div class="inv-cat-title">Implements</div>
                                    <div class="inv-cat-desc">Ploughs, harrows, fertilizer spreaders, and attachments.</div>
                                </div>
                                <i class="ph-fill ph-check-circle inv-cat-check"></i>
                            </button>

                            <button type="button" class="inv-cat-card cat-parts" data-category="Spare Parts">
                                <span class="inv-cat-icon"><i class="ph-fill ph-wrench"></i></span>
                                <div>
                                    <div class="inv-cat-title">Spare Parts</div>
                                    <div class="inv-cat-desc">Filters, belts, bearings, blades, and workshop tools.</div>
                                </div>
                                <i class="ph-fill ph-check-circle inv-cat-check"></i>
                            </button>

                            <button type="button" class="inv-cat-card cat-stock" data-category="Warehouse Stock">
                                <span class="inv-cat-icon"><i class="ph-fill ph-package"></i></span>
                                <div>
                                    <div class="inv-cat-title">Warehouse Stock</div>
                                    <div class="inv-cat-desc">Fertilizers, agrochemicals, fuel, and farm consumables.</div>
                                </div>
                                <i class="ph-fill ph-check-circle inv-cat-check"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 2: Category-Specific Details -->
                    <div id="invStepPane2" class="d-none">
                        <!-- Tractors & Fleet -->
                        <div class="js-cat-pane d-none" data-cat-form="Tractors & Fleet">
                            <div class="inv-modal-section-title">1. Basic Identification</div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="fleetAssetName">Asset Name</label>
                                    <input type="text" class="form-control" id="fleetAssetName" name="assetName" placeholder="Enter asset name" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="fleetPlateSerial">Plate / Serial No.</label>
                                    <input type="text" class="form-control" id="fleetPlateSerial" name="plateSerialNo" placeholder="Enter plate / serial no.">
                                </div>
                            </div>

                            <div class="inv-modal-section-title">2. Location, Usage &amp; Value</div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Location Type</label>
                                    <div class="inv-loc-toggle">
                                        <input type="radio" name="fleetLocType" id="fleetLocTypeFarm" value="farm" checked>
                                        <label for="fleetLocTypeFarm"><i class="ph ph-plant"></i><span>Farm</span></label>
                                        <input type="radio" name="fleetLocType" id="fleetLocTypeBodega" value="bodega">
                                        <label for="fleetLocTypeBodega"><i class="ph ph-warehouse"></i><span>Bodega</span></label>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label" for="fleetAssignedFarm" id="fleetLocSelectLabel">Assigned Farm</label>
                                    <select class="form-select" id="fleetAssignedFarm" name="assignedFarm">
                                        <option value="" selected>Select farm</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="fleetCurrentMeter">Current Meter</label>
                                    <input type="text" class="form-control" id="fleetCurrentMeter" name="currentMeter" placeholder="Enter current meter">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="fleetAcquisitionValue">Acquisition Value (&#8369;)</label>
                                    <input type="number" class="form-control" id="fleetAcquisitionValue" name="acquisitionValue" min="0" step="0.01" placeholder="0.00">
                                </div>
                            </div>

                            <div class="inv-modal-section-title">3. Condition &amp; Maintenance Schedule</div>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label" for="fleetOpStatus">Operation Status</label>
                                    <select class="form-select" id="fleetOpStatus" name="operationStatus">
                                        <option value="" selected>Select status</option>
                                        <option value="Operational" data-icon="ph-fill ph-check-circle" data-color="#3C865A">Operational</option>
                                        <option value="Under Maintenance" data-icon="ph-fill ph-wrench" data-color="#D97706">Under Maintenance</option>
                                        <option value="Idle / Standby" data-icon="ph-fill ph-pause-circle" data-color="#2563EB">Idle / Standby</option>
                                        <option value="Decommissioned" data-icon="ph-fill ph-x-circle" data-color="#DC2626">Decommissioned</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="fleetNextService">Next Service / Reorder Trigger</label>
                                    <input type="text" class="form-control" id="fleetNextService" name="nextServiceTrigger" placeholder="Enter service hours / interval">
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="fleetSpecification">Specification</label>
                                    <textarea class="form-control" id="fleetSpecification" name="specification" rows="3" placeholder="Enter specification"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Implements -->
                        <div class="js-cat-pane d-none" data-cat-form="Implements">
                            <div class="inv-modal-section-title">1. Basic Identification</div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="implNameModel">Implement Name</label>
                                    <input type="text" class="form-control" id="implNameModel" name="implementName" placeholder="Enter implement name" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="implSerialTag">Serial No.</label>
                                    <input type="text" class="form-control" id="implSerialTag" name="implementSerial" placeholder="Enter serial no.">
                                </div>
                            </div>

                            <div class="inv-modal-section-title">2. Compatibility, Location &amp; Value</div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Location Type</label>
                                    <div class="inv-loc-toggle">
                                        <input type="radio" name="implLocType" id="implLocTypeFarm" value="farm" checked>
                                        <label for="implLocTypeFarm"><i class="ph ph-plant"></i><span>Farm</span></label>
                                        <input type="radio" name="implLocType" id="implLocTypeBodega" value="bodega">
                                        <label for="implLocTypeBodega"><i class="ph ph-warehouse"></i><span>Bodega</span></label>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label" for="implAssignedFarm" id="implLocSelectLabel">Assigned Farm</label>
                                    <select class="form-select" id="implAssignedFarm" name="implementFarm">
                                        <option value="" selected>Select farm</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="implHitch">Compatible Tractor</label>
                                    <select class="form-select js-select2-others" id="implHitch" name="implementHitch" data-other-name="customImplementHitch" data-other-placeholder="Enter compatible tractor">
                                        <option value="" selected>Select compatible tractor</option>
                                        <option value="45–60 HP • Cat I 3-Point Hitch">45–60 HP • Cat I 3-Point Hitch</option>
                                        <option value="75–90 HP • Cat II 3-Point Hitch">75–90 HP • Cat II 3-Point Hitch</option>
                                        <option value="100–130 HP • Cat II/III 3-Point Hitch">100–130 HP • Cat II/III 3-Point Hitch</option>
                                        <option value="Drawbar / Towed">Drawbar / Towed</option>
                                        <option value="Universal PTO">Universal PTO</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="implBookValue">Acquisition Value (&#8369;)</label>
                                    <input type="number" class="form-control" id="implBookValue" name="implementValue" min="0" step="0.01" placeholder="0.00">
                                </div>
                            </div>

                            <div class="inv-modal-section-title">3. Condition &amp; Maintenance Schedule</div>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label" for="implOpStatus">Operational Status</label>
                                    <select class="form-select" id="implOpStatus" name="implementStatus">
                                        <option value="" selected>Select status</option>
                                        <option value="Ready / Available" data-icon="ph-fill ph-check-circle" data-color="#3C865A">Ready / Available</option>
                                        <option value="In Use" data-icon="ph-fill ph-play-circle" data-color="#2563EB">In Use</option>
                                        <option value="Under Repair" data-icon="ph-fill ph-wrench" data-color="#D97706">Under Repair</option>
                                        <option value="Decommissioned" data-icon="ph-fill ph-x-circle" data-color="#DC2626">Decommissioned</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="implTrigger">Inspection / Service Trigger</label>
                                    <input type="text" class="form-control" id="implTrigger" name="implementTrigger" placeholder="Enter service hours / interval">
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="implNotes">Specifications</label>
                                    <textarea class="form-control" id="implNotes" name="implementNotes" rows="3" placeholder="Enter specifications"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Spare Parts -->
                        <div class="js-cat-pane d-none" data-cat-form="Spare Parts">
                            <div class="inv-modal-section-title">1. Basic Identification</div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="partNameDesc">Part Name</label>
                                    <input type="text" class="form-control" id="partNameDesc" name="partName" placeholder="Enter part name" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="partOemNum">Part Number</label>
                                    <input type="text" class="form-control" id="partOemNum" name="partOemNumber" placeholder="Enter part number">
                                </div>
                            </div>

                            <div class="inv-modal-section-title">2. Compatibility, Stock &amp; Value</div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Location Type</label>
                                    <div class="inv-loc-toggle">
                                        <input type="radio" name="partLocType" id="partLocTypeFarm" value="farm" checked>
                                        <label for="partLocTypeFarm"><i class="ph ph-plant"></i><span>Farm</span></label>
                                        <input type="radio" name="partLocType" id="partLocTypeBodega" value="bodega">
                                        <label for="partLocTypeBodega"><i class="ph ph-warehouse"></i><span>Bodega</span></label>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label" for="partLocationBin" id="partLocSelectLabel">Assigned Farm</label>
                                    <select class="form-select" id="partLocationBin" name="partLocation">
                                        <option value="" selected>Select farm</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="partInitialQty">Initial Stock</label>
                                    <input type="number" class="form-control" id="partInitialQty" name="partQuantity" min="0" step="1" placeholder="Enter quantity" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="partUnitCost">Unit Cost (&#8369;)</label>
                                    <input type="number" class="form-control" id="partUnitCost" name="partUnitCost" min="0" step="0.01" placeholder="0.00">
                                </div>
                            </div>

                            <div class="inv-modal-section-title">3. Reorder Threshold &amp; Compatibility</div>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label" for="partStockStatus">Status</label>
                                    <select class="form-select" id="partStockStatus" name="partStatus">
                                        <option value="" selected>Select status</option>
                                        <option value="In Stock" data-icon="ph-fill ph-check-circle" data-color="#3C865A">In Stock</option>
                                        <option value="Low Stock" data-icon="ph-fill ph-warning-circle" data-color="#D97706">Low Stock</option>
                                        <option value="On Order" data-icon="ph-fill ph-clock" data-color="#2563EB">On Order</option>
                                        <option value="Out of Stock" data-icon="ph-fill ph-x-circle" data-color="#DC2626">Out of Stock</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="partReorderPoint">Reorder Alert</label>
                                    <input type="number" class="form-control" id="partReorderPoint" name="partReorderPoint" min="0" step="1" placeholder="Enter minimum quantity">
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="partCompatNotes">Notes</label>
                                    <textarea class="form-control" id="partCompatNotes" name="partNotes" rows="3" placeholder="Enter notes"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Warehouse Stock -->
                        <div class="js-cat-pane d-none" data-cat-form="Warehouse Stock">
                            <div class="inv-modal-section-title">1. Basic Identification</div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="whMaterialName">Item Name</label>
                                    <input type="text" class="form-control" id="whMaterialName" name="materialName" placeholder="Enter item name" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="whBatchNo">Batch No.</label>
                                    <input type="text" class="form-control" id="whBatchNo" name="batchRegNo" placeholder="Enter batch no.">
                                </div>
                            </div>

                            <div class="inv-modal-section-title">2. Storage, Quantity &amp; Value</div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Location Type</label>
                                    <div class="inv-loc-toggle">
                                        <input type="radio" name="whLocType" id="whLocTypeFarm" value="farm">
                                        <label for="whLocTypeFarm"><i class="ph ph-plant"></i><span>Farm</span></label>
                                        <input type="radio" name="whLocType" id="whLocTypeBodega" value="bodega" checked>
                                        <label for="whLocTypeBodega"><i class="ph ph-warehouse"></i><span>Bodega</span></label>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label" for="whAssignedLocation" id="whLocSelectLabel">Assigned Bodega</label>
                                    <select class="form-select" id="whAssignedLocation" name="warehouseLocation">
                                        <option value="" selected>Select bodega</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="whCurrentStock">Current Stock</label>
                                    <input type="text" class="form-control" id="whCurrentStock" name="currentStock" placeholder="Enter current stock" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="whUnitCost">Unit Cost (&#8369;)</label>
                                    <input type="number" class="form-control" id="whUnitCost" name="warehouseUnitCost" min="0" step="0.01" placeholder="0.00">
                                </div>
                            </div>

                            <div class="inv-modal-section-title">3. Reorder, Expiry &amp; Compliance</div>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label" for="whStockStatus">Status</label>
                                    <select class="form-select" id="whStockStatus" name="warehouseStatus">
                                        <option value="" selected>Select status</option>
                                        <option value="In Stock" data-icon="ph-fill ph-check-circle" data-color="#3C865A">In Stock</option>
                                        <option value="Low Stock" data-icon="ph-fill ph-warning-circle" data-color="#D97706">Low Stock</option>
                                        <option value="Expiring Soon" data-icon="ph-fill ph-clock" data-color="#2563EB">Expiring Soon</option>
                                        <option value="Out of Stock" data-icon="ph-fill ph-x-circle" data-color="#DC2626">Out of Stock</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="whReorderExpiry">Reorder Alert</label>
                                    <input type="number" class="form-control" id="whReorderExpiry" name="reorderExpiryAlert" min="0" step="1" placeholder="Enter minimum quantity">
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="whSupplierNotes">Notes</label>
                                    <textarea class="form-control" id="whSupplierNotes" name="supplierNotes" rows="3" placeholder="Enter notes"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-gray d-none" id="invPrevBtn">Previous</button>
                        <button type="button" class="btn btn-success" id="invNextBtn">Next</button>
                        <button type="submit" class="btn btn-success d-none" id="invSaveBtn">Save Asset / Stock</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalEl   = document.getElementById('addAssetStockModal');
        if (!modalEl) return;

        let currentStep = 1;
        const pane1     = document.getElementById('invStepPane1');
        const pane2     = document.getElementById('invStepPane2');
        const stepNodes = modalEl.querySelectorAll('.inv-step-node');
        const stepLine  = document.getElementById('invStepLine1');
        const prevBtn   = document.getElementById('invPrevBtn');
        const nextBtn   = document.getElementById('invNextBtn');
        const saveBtn   = document.getElementById('invSaveBtn');
        const catCards  = modalEl.querySelectorAll('.inv-cat-card');
        const catInput  = document.getElementById('invSelectedCategory');
        const step2Title = document.getElementById('invStep2Title');

        const invFarmsList   = <?php echo json_encode($invFarms ?? [], JSON_UNESCAPED_UNICODE); ?>;
        const invBodegasList = <?php echo json_encode($invBodegas ?? [], JSON_UNESCAPED_UNICODE); ?>;

        function populateLocationSelect(selectId, labelId, type) {
            const $locSel = $('#' + selectId);
            const lblEl   = document.getElementById(labelId);
            if (!$locSel.length) return;

            if ($locSel.hasClass('select2-hidden-accessible')) $locSel.select2('destroy');
            $locSel.empty();

            if (type === 'bodega') {
                if (lblEl) lblEl.textContent = 'Assigned Bodega';
                $locSel.append('<option value="" selected>Select bodega</option>');
                invBodegasList.forEach(function (b) {
                    $locSel.append($('<option></option>').val(b.bodegaId).text(b.bodegaName));
                });
                $locSel.select2({
                    dropdownParent: $('#addAssetStockModal'),
                    placeholder: 'Select bodega',
                    allowClear: true,
                    width: '100%'
                });
            } else {
                if (lblEl) lblEl.textContent = 'Assigned Farm';
                $locSel.append('<option value="" selected>Select farm</option>');
                invFarmsList.forEach(function (fm) {
                    const $opt = $('<option></option>')
                        .val(fm.farmId)
                        .attr('data-farm-name', fm.farmName || '')
                        .attr('data-field-num', fm.fieldNum || '')
                        .text((fm.farmName || 'Farm') + (fm.fieldNum ? ' [' + fm.fieldNum + ']' : ''));
                    $locSel.append($opt);
                });
                $locSel.select2({
                    dropdownParent: $('#addAssetStockModal'),
                    placeholder: 'Select farm',
                    allowClear: true,
                    templateResult: function (state) {
                        if (!state.id || !state.element) return state.text;
                        const farmName = state.element.getAttribute('data-farm-name') || state.text;
                        const fieldNum = state.element.getAttribute('data-field-num') || '';
                        const $wrap = $('<span class="inv-farm-opt"></span>');
                        $wrap.append($('<span></span>').text(farmName || 'Farm'));
                        if (fieldNum) $wrap.append($('<span class="inv-farm-opt-badge"></span>').text(fieldNum));
                        return $wrap;
                    },
                    templateSelection: function (state) {
                        if (!state.id || !state.element) return state.text;
                        const farmName = state.element.getAttribute('data-farm-name') || state.text;
                        const fieldNum = state.element.getAttribute('data-field-num') || '';
                        const $wrap = $('<span class="inv-farm-opt"></span>');
                        $wrap.append($('<span></span>').text(farmName || 'Farm'));
                        if (fieldNum) $wrap.append($('<span class="inv-farm-opt-badge"></span>').text(fieldNum));
                        return $wrap;
                    },
                    width: '100%'
                });
            }
        }

        document.querySelectorAll('input[name="fleetLocType"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                populateLocationSelect('fleetAssignedFarm', 'fleetLocSelectLabel', this.value);
            });
        });

        document.querySelectorAll('input[name="implLocType"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                populateLocationSelect('implAssignedFarm', 'implLocSelectLabel', this.value);
            });
        });

        document.querySelectorAll('input[name="partLocType"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                populateLocationSelect('partLocationBin', 'partLocSelectLabel', this.value);
            });
        });

        document.querySelectorAll('input[name="whLocType"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                populateLocationSelect('whAssignedLocation', 'whLocSelectLabel', this.value);
            });
        });

        function initFleetSelect2() {
            if (!window.jQuery || !$.fn || !$.fn.select2) return;

            const checkedType = document.querySelector('input[name="fleetLocType"]:checked');
            populateLocationSelect('fleetAssignedFarm', 'fleetLocSelectLabel', checkedType ? checkedType.value : 'farm');

            function formatStatusOpt(state) {
                if (!state.id || !state.element) return state.text;
                const icon  = state.element.getAttribute('data-icon') || '';
                const color = state.element.getAttribute('data-color') || 'currentColor';
                if (!icon) return state.text;
                return $('<span style="display:inline-flex;align-items:center;gap:7px;"><i class="' + icon + '" style="color:' + color + ';font-size:15px;"></i><span>' + state.text + '</span></span>');
            }

            const $status = $('#fleetOpStatus');
            if ($status.length) {
                if ($status.hasClass('select2-hidden-accessible')) $status.select2('destroy');
                $status.select2({
                    dropdownParent: $('#addAssetStockModal'),
                    placeholder: 'Select status',
                    allowClear: true,
                    minimumResultsForSearch: Infinity,
                    templateResult: formatStatusOpt,
                    templateSelection: formatStatusOpt,
                    width: '100%'
                });
            }
        }

        function initImplementsSelect2() {
            if (!window.jQuery || !$.fn || !$.fn.select2) return;

            const checkedType = document.querySelector('input[name="implLocType"]:checked');
            populateLocationSelect('implAssignedFarm', 'implLocSelectLabel', checkedType ? checkedType.value : 'farm');

            function formatStatusOpt(state) {
                if (!state.id || !state.element) return state.text;
                const icon  = state.element.getAttribute('data-icon') || '';
                const color = state.element.getAttribute('data-color') || 'currentColor';
                if (!icon) return state.text;
                return $('<span style="display:inline-flex;align-items:center;gap:7px;"><i class="' + icon + '" style="color:' + color + ';font-size:15px;"></i><span>' + state.text + '</span></span>');
            }

            const $hitch = $('#implHitch');
            if ($hitch.length) {
                if (typeof window.initSelect2Others === 'function') {
                    window.initSelect2Others($hitch, {
                        dropdownParent: $('#addAssetStockModal'),
                        placeholder: 'Select compatible tractor'
                    });
                } else {
                    if ($hitch.hasClass('select2-hidden-accessible')) $hitch.select2('destroy');
                    $hitch.select2({
                        dropdownParent: $('#addAssetStockModal'),
                        placeholder: 'Select compatible tractor',
                        allowClear: true,
                        width: '100%'
                    });
                }
            }

            const $status = $('#implOpStatus');
            if ($status.length) {
                if ($status.hasClass('select2-hidden-accessible')) $status.select2('destroy');
                $status.select2({
                    dropdownParent: $('#addAssetStockModal'),
                    placeholder: 'Select status',
                    allowClear: true,
                    minimumResultsForSearch: Infinity,
                    templateResult: formatStatusOpt,
                    templateSelection: formatStatusOpt,
                    width: '100%'
                });
            }
        }

        function initSparePartsSelect2() {
            if (!window.jQuery || !$.fn || !$.fn.select2) return;

            const checkedType = document.querySelector('input[name="partLocType"]:checked');
            populateLocationSelect('partLocationBin', 'partLocSelectLabel', checkedType ? checkedType.value : 'farm');

            function formatStatusOpt(state) {
                if (!state.id || !state.element) return state.text;
                const icon  = state.element.getAttribute('data-icon') || '';
                const color = state.element.getAttribute('data-color') || 'currentColor';
                if (!icon) return state.text;
                return $('<span style="display:inline-flex;align-items:center;gap:7px;"><i class="' + icon + '" style="color:' + color + ';font-size:15px;"></i><span>' + state.text + '</span></span>');
            }

            const $status = $('#partStockStatus');
            if ($status.length) {
                if ($status.hasClass('select2-hidden-accessible')) $status.select2('destroy');
                $status.select2({
                    dropdownParent: $('#addAssetStockModal'),
                    placeholder: 'Select status',
                    allowClear: true,
                    minimumResultsForSearch: Infinity,
                    templateResult: formatStatusOpt,
                    templateSelection: formatStatusOpt,
                    width: '100%'
                });
            }
        }

        function initWarehouseSelect2() {
            if (!window.jQuery || !$.fn || !$.fn.select2) return;

            const checkedType = document.querySelector('input[name="whLocType"]:checked');
            populateLocationSelect('whAssignedLocation', 'whLocSelectLabel', checkedType ? checkedType.value : 'bodega');

            function formatStatusOpt(state) {
                if (!state.id || !state.element) return state.text;
                const icon  = state.element.getAttribute('data-icon') || '';
                const color = state.element.getAttribute('data-color') || 'currentColor';
                if (!icon) return state.text;
                return $('<span style="display:inline-flex;align-items:center;gap:7px;"><i class="' + icon + '" style="color:' + color + ';font-size:15px;"></i><span>' + state.text + '</span></span>');
            }

            const $status = $('#whStockStatus');
            if ($status.length) {
                if ($status.hasClass('select2-hidden-accessible')) $status.select2('destroy');
                $status.select2({
                    dropdownParent: $('#addAssetStockModal'),
                    placeholder: 'Select status',
                    allowClear: true,
                    minimumResultsForSearch: Infinity,
                    templateResult: formatStatusOpt,
                    templateSelection: formatStatusOpt,
                    width: '100%'
                });
            }
        }

        function showStep(step) {
            currentStep = step;
            pane1.classList.toggle('d-none', step !== 1);
            pane2.classList.toggle('d-none', step !== 2);

            stepNodes.forEach(function (node) {
                const n = parseInt(node.getAttribute('data-inv-step'), 10);
                node.classList.toggle('active', n === step);
                node.classList.toggle('done', n < step);
            });
            if (stepLine) stepLine.classList.toggle('done', step > 1);

            if (step === 1) {
                prevBtn.classList.add('d-none');
                nextBtn.classList.remove('d-none');
                saveBtn.classList.add('d-none');
            } else {
                prevBtn.classList.remove('d-none');
                nextBtn.classList.add('d-none');
                saveBtn.classList.remove('d-none');

                // Show only the matching category pane and disable hidden inputs
                const cat = catInput.value || '';
                const panes = modalEl.querySelectorAll('.js-cat-pane');
                let matched = false;
                panes.forEach(function (p) {
                    if (p.getAttribute('data-cat-form') === cat) matched = true;
                });
                panes.forEach(function (p) {
                    const key = p.getAttribute('data-cat-form');
                    const isActive = matched ? (key === cat) : (key === 'default');
                    p.classList.toggle('d-none', !isActive);
                    p.querySelectorAll('input, select, textarea').forEach(function (el) {
                        el.disabled = !isActive;
                    });
                });
                if (step2Title) step2Title.textContent = (cat || 'Item') + ' Details';
                if (cat === 'Tractors & Fleet') {
                    initFleetSelect2();
                } else if (cat === 'Implements') {
                    initImplementsSelect2();
                } else if (cat === 'Spare Parts') {
                    initSparePartsSelect2();
                } else if (cat === 'Warehouse Stock') {
                    initWarehouseSelect2();
                }
            }
        }

        const step2LabelEl = document.getElementById('invStep2Label');

        const catMetaMap = {
            'Tractors & Fleet': { color: '#2563EB', icon: 'ph-fill ph-tractor' },
            'Implements':       { color: '#3C865A', icon: 'ph-fill ph-gear-six' },
            'Spare Parts':      { color: '#D97706', icon: 'ph-fill ph-wrench' },
            'Warehouse Stock':  { color: '#7C3AED', icon: 'ph-fill ph-package' }
        };

        function updateSelectedCatTag(cat) {
            if (!step2LabelEl) return;
            const meta = catMetaMap[cat];
            if (!meta) {
                step2LabelEl.innerHTML = 'Details';
                return;
            }
            step2LabelEl.innerHTML = '<i class="' + meta.icon + '" style="color:' + meta.color + ';font-size:13px;"></i><span>' + cat + '</span>';
        }

        catCards.forEach(function (card) {
            card.addEventListener('click', function () {
                catCards.forEach(function (c) { c.classList.remove('selected'); });
                card.classList.add('selected');
                const chosen = card.getAttribute('data-category') || '';
                catInput.value = chosen;
                updateSelectedCatTag(chosen);
            });
        });

        nextBtn.addEventListener('click', function () {
            if (!catInput.value) {
                if (typeof showAlert === 'function') {
                    showAlert('warning', 'Select Category', 'Please choose one of the four categories first.');
                }
                return;
            }
            showStep(2);
        });

        prevBtn.addEventListener('click', function () {
            if (currentStep === 2) {
                showStep(1);
            }
        });

        modalEl.addEventListener('hidden.bs.modal', function () {
            document.getElementById('addAssetStockForm').reset();
            catInput.value = '';
            catCards.forEach(function (c) { c.classList.remove('selected'); });
            updateSelectedCatTag('');
            if (typeof window.resetSelect2Others === 'function') window.resetSelect2Others(modalEl);
            showStep(1);
        });

        document.getElementById('addAssetStockForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const formEl = this;
            const fd = new FormData(formEl);
            fd.append('action', 'add');

            saveBtn.disabled = true;
            saveBtn.textContent = 'Saving...';

            fetch('<?php echo WEB_ROOT; ?>inventory/api/inventory.php', {
                method: 'POST',
                body: fd
            })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.status === 'success') {
                        bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                        if (typeof window.loadInventory === 'function') window.loadInventory();
                        if (typeof showAlert === 'function') {
                            showAlert('success', 'Saved', res.message || 'Item saved successfully.');
                        }
                    } else if (typeof showAlert === 'function') {
                        showAlert('warning', 'Notice', res.message || 'Failed to save item.');
                    }
                })
                .catch(function () {
                    if (typeof showAlert === 'function') {
                        showAlert('warning', 'Error', 'Something went wrong while saving.');
                    }
                })
                .finally(function () {
                    saveBtn.disabled = false;
                    saveBtn.textContent = 'Save Asset / Stock';
                });
        });
    });
</script>
