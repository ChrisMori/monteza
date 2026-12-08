<style>
    .crop-dash-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .crop-dash-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--theme-black);
        margin-bottom: 2px;
    }

    .crop-dash-desc {
        font-size: 12.5px;
        color: var(--theme-gray-text);
    }

    .crop-dash-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .crop-dash-select {
        height: 34px;
        padding: 4px 12px;
        font-size: 12.5px;
        font-weight: 500;
        color: var(--theme-black);
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        outline: none;
        cursor: pointer;
    }

    .crop-dash-select:focus {
        border-color: var(--theme-green);
    }

    .timeline-card {
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        border-radius: 12px;
        padding: 18px;
    }

    .timeline-title-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }

    .timeline-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--theme-black);
        margin-bottom: 0;
    }

    .timeline-nav-group {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .tl-nav-btn {
        width: 30px;
        height: 30px;
        padding: 0;
        border-radius: 50%;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-gray-bg);
        color: var(--theme-black);
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s ease;
    }

    .tl-nav-btn.tl-today-btn {
        width: auto;
        padding: 0 14px;
        border-radius: 30px;
        font-size: 12px;
    }

    .tl-nav-btn:hover {
        border-color: var(--theme-green);
        color: var(--theme-green);
    }

    .tl-range-label {
        font-size: 12px;
        font-weight: 700;
        color: var(--theme-black);
        padding: 0 8px;
        white-space: nowrap;
    }

    .timeline-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .timeline-tabs {
        display: inline-flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .timeline-tab-btn {
        padding: 6px 14px;
        border-radius: 8px;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-gray-bg);
        color: var(--theme-gray-text);
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .timeline-tab-btn:hover {
        color: var(--theme-black);
    }

    .timeline-tab-btn.active {
        background-color: var(--theme-green);
        border-color: var(--theme-green);
        color: #FFFFFF;
    }

    .timeline-legend {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        font-size: 11.5px;
        font-weight: 500;
        color: var(--theme-gray-text);
    }

    .tl-legend-item {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .tl-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }

    .timeline-scroll {
        width: 100%;
        overflow-x: auto;
        border: 1px solid var(--theme-gray-border);
        border-radius: 10px;
        scroll-behavior: smooth;
    }

    .timeline-grid {
        position: relative;
        width: max-content;
    }

    .timeline-head {
        display: flex;
        background-color: var(--theme-gray-bg);
        border-bottom: 1px solid var(--theme-gray-border);
    }

    .timeline-head-cell {
        width: 130px;
        min-width: 130px;
        padding: 10px 8px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--theme-gray-text);
        text-align: center;
        border-right: 1px solid var(--theme-gray-border);
        position: relative;
        flex-shrink: 0;
    }

    .timeline-head-cell:first-child {
        width: 200px;
        min-width: 200px;
        text-align: left;
        padding-left: 12px;
        position: sticky;
        left: 0;
        z-index: 11;
        background-color: var(--theme-gray-bg);
    }

    .timeline-head-cell:last-child {
        border-right: none;
    }

    .today-pill {
        display: inline-block;
        background-color: #DC2626;
        color: #FFFFFF;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 6px;
        white-space: nowrap;
    }

    .timeline-body {
        position: relative;
    }

    .timeline-today-line {
        position: absolute;
        top: 0;
        bottom: 0;
        width: 14px;
        margin-left: -7px;
        z-index: 3;
        cursor: pointer;
    }

    .timeline-today-line::before {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        left: 50%;
        border-left: 2px dashed rgba(220, 38, 38, 0.8);
    }

    .timeline-today-tooltip {
        position: absolute;
        top: 6px;
        left: 50%;
        transform: translateX(-50%);
        background-color: #DC2626;
        color: #FFFFFF;
        font-size: 10px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        white-space: nowrap;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.25);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.15s ease;
    }

    .timeline-today-line:hover .timeline-today-tooltip {
        opacity: 1;
    }

    .timeline-row {
        display: flex;
        border-bottom: 1px solid var(--theme-gray-border);
        min-height: 58px;
    }

    .timeline-row:last-child {
        border-bottom: none;
    }

    .timeline-field-cell {
        width: 200px;
        min-width: 200px;
        padding: 10px 12px;
        border-right: 1px solid var(--theme-gray-border);
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: sticky;
        left: 0;
        z-index: 10;
        background-color: var(--theme-white);
        flex-shrink: 0;
    }

    .timeline-field-name {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--theme-black);
        line-height: 1.3;
    }

    .timeline-field-meta {
        font-size: 11px;
        color: var(--theme-gray-text);
    }

    .timeline-track-cell {
        position: relative;
        display: flex;
        align-items: center;
    }

    .timeline-month-bg {
        width: 130px;
        min-width: 130px;
        height: 100%;
        border-right: 1px solid var(--theme-gray-border);
        flex-shrink: 0;
    }

    .timeline-month-bg:last-child {
        border-right: none;
    }

    .timeline-bar {
        position: absolute;
        height: 30px;
        border-radius: 7px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 10px;
        font-size: 11.5px;
        font-weight: 600;
        color: #FFFFFF;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        z-index: 2;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.16);
    }

    .bar-green  { background-color: #2E8B57; }
    .bar-growth { background-color: #4CAF50; }
    .bar-amber  { background-color: #C2881E; }
    .bar-purple { background-color: #8E3FA8; }
    .bar-blue   { background-color: #3B82F6; }
    .bar-cyan   { background-color: #0EA5B7; }
    .bar-danger { background: linear-gradient(90deg, #DC2626 0%, #4B5563 50%, #DC2626 100%); }

    /* Monthly Grid Pill Cells */
    .mg-cell {
        width: 150px;
        min-width: 150px;
        padding: 8px;
        border-right: 1px solid var(--theme-gray-border);
        display: flex;
        flex-direction: column;
        gap: 5px;
        flex-shrink: 0;
    }

    .mg-cell:last-child {
        border-right: none;
    }

    .mg-head-cell {
        width: 150px;
        min-width: 150px;
    }

    .mg-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        color: #FFFFFF;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 100%;
    }

    .cw-badge {
        position: absolute;
        height: 28px;
        padding: 0 10px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 700;
        color: #FFFFFF;
        white-space: nowrap;
        z-index: 2;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
    }

    .cw-badge-amber  { background-color: #C2881E; }
    .cw-badge-danger { background-color: #DC2626; }
    .cw-badge-blue   { background-color: #2563EB; }

    .bar-crimson { background-color: #991B1B; }
    .bar-slate   { background-color: #374151; }

    .cw-footer-note {
        padding: 10px 14px;
        text-align: center;
        font-size: 12px;
        font-weight: 500;
        color: var(--theme-gray-text);
        background-color: var(--theme-gray-bg);
        border-top: 1px solid var(--theme-gray-border);
    }

    .timeline-empty-pane {
        padding: 56px 16px;
        text-align: center;
        color: var(--theme-gray-text);
        opacity: 0.65;
    }

    .timeline-empty-pane i {
        font-size: 36px;
        display: block;
        margin-bottom: 8px;
    }

    .bpa-header {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
    }

    .bpa-header-icon {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background-color: var(--color-warning);
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .bpa-item {
        padding: 10px 12px;
        margin-bottom: 10px;
        border-radius: 10px;
        background-color: var(--theme-gray-bg);
        border: 1px solid var(--theme-gray-border);
    }

    .bpa-item:last-child {
        margin-bottom: 0;
    }

    .bpa-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        color: #FFFFFF;
        margin-bottom: 6px;
    }

    .bpa-pill.amber  { background-color: #C2881E; }
    .bpa-pill.danger { background-color: #DC2626; }
    .bpa-pill.blue   { background-color: #2563EB; }

    .bpa-text {
        font-size: 12px;
        color: var(--theme-gray-text);
        line-height: 1.45;
    }

    .bpa-text strong {
        color: var(--theme-black);
        font-weight: 600;
    }

    .quick-action-heading {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--theme-gray-text);
        margin-bottom: 8px;
        padding-left: 2px;
    }

    .quick-action-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .quick-action-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 12px;
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        color: var(--theme-black);
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .quick-action-left {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .quick-action-icon {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background-color: var(--color-primary);
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }

    .quick-action-row:hover {
        border-color: var(--color-primary);
        color: var(--color-primary);
        transform: translateY(-1px);
    }
</style>

<!-- Top Header -->
<div class="crop-dash-header">
    <div>
        <div class="crop-dash-title">Crop Calendar &amp; Agronomic Schedule</div>
        <div class="crop-dash-desc">Plan planting windows, fertilization schedules, ratoon transitions, and harvest timelines.</div>
    </div>

    <div class="crop-dash-actions">
        <select class="crop-dash-select" aria-label="Crop Year">
            <option value="2026-2027" selected>Crop Year: 2026-2027</option>
            <option value="2025-2026">Crop Year: 2025-2026</option>
            <option value="2024-2025">Crop Year: 2024-2025</option>
        </select>

        <select class="crop-dash-select" aria-label="All Farms">
            <option value="all" selected>All Farms</option>
            <option value="Riverside Farm">Riverside Farm</option>
            <option value="Talisay Estate">Talisay Estate</option>
            <option value="Bago Plantation">Bago Plantation</option>
        </select>

        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#scheduleOperationModal">
            <i class="ph ph-plus"></i>
            <span>Schedule Operation</span>
        </button>
    </div>
</div>

<!-- 4 KPI Cards -->
<div class="kpi-grid">
    <!-- Active Field Blocks -->
    <div class="kpi-card bg-success-card">
        <div class="kpi-content">
            <span class="kpi-title">Active Field Blocks</span>
            <span class="kpi-value">950.0 ha</span>
            <span class="kpi-sub">18 Blocks Tracked</span>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-squares-four"></i>
        </div>
    </div>

    <!-- Critical Window Alerts -->
    <div class="kpi-card bg-warning-card">
        <div class="kpi-content">
            <span class="kpi-title">Critical Window Alerts</span>
            <span class="kpi-value">4 Blocks</span>
            <span class="kpi-sub">Fertilization &amp; Weeding Due</span>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-warning-circle"></i>
        </div>
    </div>

    <!-- Peak Milling / Harvest Window -->
    <div class="kpi-card bg-primary-card">
        <div class="kpi-content">
            <span class="kpi-title">Peak Milling / Harvest Window</span>
            <span class="kpi-value">3 Blocks</span>
            <span class="kpi-sub">November &rarr; January Quota</span>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-calendar-check"></i>
        </div>
    </div>

    <!-- Ratoon Transition Due -->
    <div class="kpi-card bg-purple-card">
        <div class="kpi-content">
            <span class="kpi-title">Ratoon Transition Due</span>
            <span class="kpi-value">2 Blocks</span>
            <span class="kpi-sub">Stubble Shaving &lt; 14 Days</span>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-arrows-clockwise"></i>
        </div>
    </div>
</div>

<!-- Lower 2-Column Layout -->
<div class="row g-3">
    <!-- Left: Field Cycle Timeline -->
    <div class="col-lg-9">
        <div class="timeline-card">
            <div class="timeline-title-row">
                <div class="timeline-title">Field Cycle Timeline</div>
                <div class="timeline-nav-group">
                    <button type="button" class="tl-nav-btn" id="tlPrevMonth" title="Previous Month"><i class="ph ph-caret-left"></i></button>
                    <span class="tl-range-label" id="tlRangeLabel">DEC 2026</span>
                    <button type="button" class="tl-nav-btn" id="tlNextMonth" title="Next Month"><i class="ph ph-caret-right"></i></button>
                    <button type="button" class="tl-nav-btn tl-today-btn" id="tlTodayBtn" title="Jump to Today">Today</button>
                </div>
            </div>

            <div class="timeline-toolbar">
                <div class="timeline-tabs">
                    <button type="button" class="timeline-tab-btn active" data-tl-tab="timeline">Schedule Timeline</button>
                    <button type="button" class="timeline-tab-btn" data-tl-tab="monthly">Monthly Grid</button>
                    <button type="button" class="timeline-tab-btn" data-tl-tab="critical">Critical Windows</button>
                </div>

                <div class="timeline-legend">
                    <span class="tl-legend-item"><span class="tl-dot" style="background: #6B7280;"></span>Land Prep</span>
                    <span class="tl-legend-item"><span class="tl-dot" style="background: #EAB308;"></span>Planting</span>
                    <span class="tl-legend-item"><span class="tl-dot" style="background: #C2881E;"></span>Fertilizer</span>
                    <span class="tl-legend-item"><span class="tl-dot" style="background: #3B82F6;"></span>Weed/Pest</span>
                    <span class="tl-legend-item"><span class="tl-dot" style="background: #4CAF50;"></span>Growth</span>
                    <span class="tl-legend-item"><span class="tl-dot" style="background: #2E8B57;"></span>Harvest</span>
                    <span class="tl-legend-item"><span class="tl-dot" style="background: #8E3FA8;"></span>Ratoon</span>
                </div>
            </div>

            <!-- Tab 1: Schedule Timeline (Dynamic Infinite Calendar) -->
            <div data-tl-pane="timeline">
                <div class="timeline-scroll" id="tlScrollContainer">
                    <div class="timeline-grid">
                        <div class="timeline-head" id="tlHeadRow"></div>
                        <div class="timeline-body" id="tlBodyRows"></div>
                    </div>
                </div>
            </div>

            <!-- Tab 2: Monthly Grid (Stacked Pills per Month) -->
            <div class="d-none" data-tl-pane="monthly">
                <div class="timeline-scroll" id="mgScrollContainer">
                    <div class="timeline-grid">
                        <div class="timeline-head" id="mgHeadRow"></div>
                        <div class="timeline-body" id="mgBodyRows"></div>
                    </div>
                </div>
            </div>

            <!-- Tab 3: Critical Windows Only -->
            <div class="d-none" data-tl-pane="critical">
                <div class="timeline-scroll" id="cwScrollContainer">
                    <div class="timeline-grid">
                        <div class="timeline-head" id="cwHeadRow"></div>
                        <div class="timeline-body" id="cwBodyRows"></div>
                    </div>
                </div>
                <div class="cw-footer-note">
                    Showing 4 Critical Windows (63.5 ha Affected) &bull; Non-critical routine phases hidden
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Business Protection Alerts + Quick Actions & Sync -->
    <div class="col-lg-3 d-flex flex-column gap-3">
        <!-- Business Protection Alerts -->
        <div class="timeline-card">
            <div class="bpa-header">
                <span class="bpa-header-icon"><i class="ph-fill ph-warning"></i></span>
                <div class="timeline-title mb-0">Business Protection Alerts</div>
            </div>

            <div class="bpa-item amber">
                <span class="bpa-pill amber"><i class="ph ph-clock-countdown"></i><span>Fertilization Window Closing</span></span>
                <div class="bpa-text">
                    <strong>Riverside Field 02</strong> &bull; Apply Urea/14-14-14 within 5 days to prevent tiller loss
                </div>
            </div>

            <div class="bpa-item danger">
                <span class="bpa-pill danger"><i class="ph ph-warning"></i><span>Ratoon Delay Risk</span></span>
                <div class="bpa-text">
                    <strong>Sunrise Field 03</strong> &bull; Harvested Nov 18; shave &amp; irrigate within 7 days
                </div>
            </div>

            <div class="bpa-item blue">
                <span class="bpa-pill blue"><i class="ph ph-lock-simple"></i><span>Mill Quota Slot Locked</span></span>
                <div class="bpa-text">
                    <strong>Riverside Field 04</strong> &bull; VMC Quota #Q-114 active through Dec 10
                </div>
            </div>
        </div>

        <!-- Quick Actions & Sync (No Outer Card) -->
        <div>
            <div class="quick-action-heading">Quick Actions &amp; Sync</div>

            <div class="quick-action-list">
                <button type="button" class="quick-action-row">
                    <span class="quick-action-left">
                        <span class="quick-action-icon"><i class="ph ph-list-checks"></i></span>
                        <span>Auto-Generate Activity Tasks</span>
                    </span>
                    <i class="ph ph-arrow-right"></i>
                </button>
                <button type="button" class="quick-action-row">
                    <span class="quick-action-left">
                        <span class="quick-action-icon"><i class="ph ph-package"></i></span>
                        <span>Check Input Stock Availability</span>
                    </span>
                    <i class="ph ph-arrow-right"></i>
                </button>
                <button type="button" class="quick-action-row">
                    <span class="quick-action-left">
                        <span class="quick-action-icon"><i class="ph ph-cloud-rain"></i></span>
                        <span>Sync Weather &amp; Rainfall Forecast</span>
                    </span>
                    <i class="ph ph-arrow-right"></i>
                </button>
                <button type="button" class="quick-action-row">
                    <span class="quick-action-left">
                        <span class="quick-action-icon"><i class="ph ph-export"></i></span>
                        <span>Export Agronomic Master Plan</span>
                    </span>
                    <i class="ph ph-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const tabBtns = document.querySelectorAll('[data-tl-tab]');
        const panes   = document.querySelectorAll('[data-tl-pane]');

        tabBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const target = btn.getAttribute('data-tl-tab');
                tabBtns.forEach(function (b) { b.classList.toggle('active', b === btn); });
                panes.forEach(function (p) { p.classList.toggle('d-none', p.getAttribute('data-tl-pane') !== target); });
            });
        });

        // ===== HORIZONTALLY SCROLLABLE CALENDAR TIMELINE =====
        const MONTHS_SHORT = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'];
        const COL_WIDTH = 130;
        const PAST_MONTHS = 12;
        const FUTURE_MONTHS = 24;
        const TOTAL_MONTHS = PAST_MONTHS + FUTURE_MONTHS;

        const now = new Date();
        const originDate = new Date(now.getFullYear(), now.getMonth() - PAST_MONTHS, 1);
        const endDate    = new Date(now.getFullYear(), now.getMonth() + FUTURE_MONTHS, 1);
        const totalMs    = endDate.getTime() - originDate.getTime();
        const trackTotalPx = TOTAL_MONTHS * COL_WIDTH;

        const sampleSchedule = [
            {
                name: '1. Riverside • Field 04',
                meta: '(18.5 ha • Phil 8013)',
                bars: [
                    { label: 'Milling / Harvest', start: '2026-11-05', end: '2027-02-15', cls: 'bar-green' }
                ]
            },
            {
                name: '2. Riverside • Field 02',
                meta: '(18.5 ha • Phil 8013)',
                bars: [
                    { label: 'Basal Fertilization', start: '2026-11-10', end: '2026-12-28', cls: 'bar-amber' },
                    { label: 'Grand Growth', start: '2027-01-01', end: '2027-05-15', cls: 'bar-growth' }
                ]
            },
            {
                name: '3. Sunrise • Field 03',
                meta: '(15.0 ha • Phil 99-1793)',
                bars: [
                    { label: 'Ratoon Stubble Shaving', start: '2026-11-20', end: '2027-01-18', cls: 'bar-purple' },
                    { label: 'Top-Dress Fertilizer', start: '2027-01-20', end: '2027-03-10', cls: 'bar-blue' }
                ]
            },
            {
                name: '4. Greenfield • Field 01',
                meta: '(12.5 ha • Phil 8013)',
                bars: [
                    { label: 'Pre-Emergent Herbicide Due', start: '2026-11-15', end: '2027-01-25', cls: 'bar-danger' }
                ]
            },
            {
                name: '5. North Block • Field 05',
                meta: '(14.0 ha • VMC 84-524)',
                bars: [
                    { label: 'Furrow Irrigation & Cultivation', start: '2026-10-20', end: '2027-02-10', cls: 'bar-cyan' }
                ]
            },
            {
                name: '6. South Field • Field 02',
                meta: '(15.0 ha • Phil 8013)',
                bars: [
                    { label: 'Harvest & VMC Mill Quota', start: '2026-12-05', end: '2027-02-20', cls: 'bar-purple' }
                ]
            }
        ];

        const scrollEl    = document.getElementById('tlScrollContainer');
        const headRowEl   = document.getElementById('tlHeadRow');
        const bodyRowsEl  = document.getElementById('tlBodyRows');
        const mgScrollEl  = document.getElementById('mgScrollContainer');
        const mgHeadRowEl = document.getElementById('mgHeadRow');
        const mgBodyEl    = document.getElementById('mgBodyRows');
        const cwScrollEl  = document.getElementById('cwScrollContainer');
        const cwHeadRowEl = document.getElementById('cwHeadRow');
        const cwBodyEl    = document.getElementById('cwBodyRows');
        const rangeLabel  = document.getElementById('tlRangeLabel');
        const MG_COL_WIDTH = 150;
        let activeTab = 'timeline';

        function getActiveScroll() {
            if (activeTab === 'monthly') return { el: mgScrollEl, w: MG_COL_WIDTH };
            if (activeTab === 'critical') return { el: cwScrollEl, w: COL_WIDTH };
            return { el: scrollEl, w: COL_WIDTH };
        }

        function updateVisibleRangeLabel() {
            const ctx = getActiveScroll();
            const firstIdx = Math.max(0, Math.min(TOTAL_MONTHS - 1, Math.round(ctx.el.scrollLeft / ctx.w)));
            const visibleCols = Math.max(1, Math.floor((ctx.el.clientWidth - 200) / ctx.w));
            const lastIdx = Math.min(TOTAL_MONTHS - 1, firstIdx + visibleCols - 1);

            const d1 = new Date(originDate.getFullYear(), originDate.getMonth() + firstIdx, 1);
            const d2 = new Date(originDate.getFullYear(), originDate.getMonth() + lastIdx, 1);

            rangeLabel.textContent =
                MONTHS_SHORT[d1.getMonth()] + ' ' + d1.getFullYear() +
                ' – ' +
                MONTHS_SHORT[d2.getMonth()] + ' ' + d2.getFullYear();
        }

        function renderMonthlyGrid() {
            let headHtml = '<div class="timeline-head-cell">Field</div>';
            for (let i = 0; i < TOTAL_MONTHS; i++) {
                const d = new Date(originDate.getFullYear(), originDate.getMonth() + i, 1);
                const mLabel = MONTHS_SHORT[d.getMonth()] + ' ' + String(d.getFullYear()).slice(-2);
                headHtml += '<div class="timeline-head-cell mg-head-cell">' + mLabel + '</div>';
            }
            mgHeadRowEl.innerHTML = headHtml;

            const daysInCurrentMonth = new Date(now.getFullYear(), now.getMonth() + 1, 0).getDate();
            const dayFraction = (now.getDate() - 1) / daysInCurrentMonth;
            const todayPx = 200 + (PAST_MONTHS + dayFraction) * MG_COL_WIDTH;
            const todayBadgeText = 'TODAY (' + MONTHS_SHORT[now.getMonth()] + ' ' + now.getDate() + ')';
            const todayLineHtml =
                '<div class="timeline-today-line" style="left: ' + todayPx.toFixed(1) + 'px;">' +
                    '<span class="timeline-today-tooltip">' + todayBadgeText + '</span>' +
                '</div>';

            let rowsHtml = todayLineHtml;
            sampleSchedule.forEach(function (row) {
                let cellsHtml = '';
                for (let i = 0; i < TOTAL_MONTHS; i++) {
                    const mStart = new Date(originDate.getFullYear(), originDate.getMonth() + i, 1).getTime();
                    const mEnd   = new Date(originDate.getFullYear(), originDate.getMonth() + i + 1, 0, 23, 59, 59).getTime();

                    let pillsHtml = '';
                    row.bars.forEach(function (bar) {
                        const bStart = new Date(bar.start + 'T00:00:00').getTime();
                        const bEnd   = new Date(bar.end + 'T23:59:59').getTime();
                        if (bEnd >= mStart && bStart <= mEnd) {
                            pillsHtml += '<span class="mg-pill ' + bar.cls + '" title="' + bar.label + '">' + bar.label + '</span>';
                        }
                    });

                    cellsHtml += '<div class="mg-cell">' + pillsHtml + '</div>';
                }

                rowsHtml +=
                    '<div class="timeline-row">' +
                        '<div class="timeline-field-cell">' +
                            '<div class="timeline-field-name">' + row.name + '</div>' +
                            '<div class="timeline-field-meta">' + row.meta + '</div>' +
                        '</div>' +
                        '<div class="timeline-track-cell">' +
                            cellsHtml +
                        '</div>' +
                    '</div>';
            });

            mgBodyEl.innerHTML = rowsHtml;
        }

        function renderTimeline() {
            let headHtml = '<div class="timeline-head-cell">Phase</div>';
            for (let i = 0; i < TOTAL_MONTHS; i++) {
                const d = new Date(originDate.getFullYear(), originDate.getMonth() + i, 1);
                const mLabel = MONTHS_SHORT[d.getMonth()] + ' ' + String(d.getFullYear()).slice(-2);
                headHtml += '<div class="timeline-head-cell">' + mLabel + '</div>';
            }
            headRowEl.innerHTML = headHtml;

            const daysInCurrentMonth = new Date(now.getFullYear(), now.getMonth() + 1, 0).getDate();
            const dayFraction = (now.getDate() - 1) / daysInCurrentMonth;
            const todayPx = 200 + (PAST_MONTHS + dayFraction) * COL_WIDTH;
            const todayBadgeText = 'TODAY (' + MONTHS_SHORT[now.getMonth()] + ' ' + now.getDate() + ')';
            const todayLineHtml =
                '<div class="timeline-today-line" style="left: ' + todayPx.toFixed(1) + 'px;">' +
                    '<span class="timeline-today-tooltip">' + todayBadgeText + '</span>' +
                '</div>';

            const monthBgCells = '<div class="timeline-month-bg"></div>'.repeat(TOTAL_MONTHS);

            let rowsHtml = todayLineHtml;
            sampleSchedule.forEach(function (row) {
                let barsHtml = '';
                row.bars.forEach(function (bar) {
                    const bStart = new Date(bar.start + 'T00:00:00').getTime();
                    const bEnd   = new Date(bar.end + 'T23:59:59').getTime();

                    if (bEnd < originDate.getTime() || bStart > endDate.getTime()) return;

                    const clampedStart = Math.max(bStart, originDate.getTime());
                    const clampedEnd   = Math.min(bEnd, endDate.getTime());
                    const leftPx  = ((clampedStart - originDate.getTime()) / totalMs) * trackTotalPx;
                    const widthPx = Math.max(40, ((clampedEnd - clampedStart) / totalMs) * trackTotalPx);

                    barsHtml += '<div class="timeline-bar ' + bar.cls + '" style="left: ' + leftPx.toFixed(1) + 'px; width: ' + widthPx.toFixed(1) + 'px;" title="' + bar.label + ' (' + bar.start + ' to ' + bar.end + ')">' + bar.label + '</div>';
                });

                rowsHtml +=
                    '<div class="timeline-row">' +
                        '<div class="timeline-field-cell">' +
                            '<div class="timeline-field-name">' + row.name + '</div>' +
                            '<div class="timeline-field-meta">' + row.meta + '</div>' +
                        '</div>' +
                        '<div class="timeline-track-cell">' +
                            monthBgCells +
                            barsHtml +
                        '</div>' +
                    '</div>';
            });

            bodyRowsEl.innerHTML = rowsHtml;

            // Scroll to current month as default starting line
            scrollEl.scrollLeft = PAST_MONTHS * COL_WIDTH;
            updateVisibleRangeLabel();
        }

        const criticalSchedule = [
            {
                name: '1. Riverside • Field 02',
                meta: '(18.5 ha • Phil 8013)',
                badge: '5 Days Left',
                badgeCls: 'cw-badge-amber',
                label: 'Basal Fertilization Window Closing (Urea / 14-14-14)',
                barCls: 'bar-amber',
                start: '2026-12-01',
                end: '2027-04-28'
            },
            {
                name: '2. Sunrise • Field 03',
                meta: '(15.0 ha • Phil 99-1793)',
                badge: 'Urgent • <7 Days',
                badgeCls: 'cw-badge-danger',
                label: 'Stubble Shaving Pending',
                barCls: 'bar-slate',
                start: '2026-12-01',
                end: '2027-04-28'
            },
            {
                name: '3. Greenfield • Field 01',
                meta: '(12.5 ha • Phil 8013)',
                badge: 'Urgent • <7 Days',
                badgeCls: 'cw-badge-danger',
                label: 'Ratoon Stubble Shaving & Irrigation Cutoff',
                barCls: 'bar-crimson',
                start: '2026-12-01',
                end: '2027-04-28'
            },
            {
                name: '4. Greenfield • Field 01',
                meta: '(12.5 ha • Phil 8013)',
                badge: 'Due Soon',
                badgeCls: 'cw-badge-danger',
                label: 'Pre-Emergent Herbicide Application Due',
                barCls: 'bar-crimson',
                start: '2026-12-01',
                end: '2027-04-28'
            },
            {
                name: '5. Riverside • Field 04',
                meta: '(18.5 ha • Phil 8013)',
                badge: 'Quota Lock: Dec 10',
                badgeCls: 'cw-badge-blue',
                label: 'Peak Milling / VMC Quota #Q-114 Window',
                barCls: 'bar-cyan',
                start: '2026-12-01',
                end: '2027-04-28'
            }
        ];

        function renderCriticalWindows() {
            let headHtml = '<div class="timeline-head-cell">Phase</div>';
            for (let i = 0; i < TOTAL_MONTHS; i++) {
                const d = new Date(originDate.getFullYear(), originDate.getMonth() + i, 1);
                const mLabel = MONTHS_SHORT[d.getMonth()] + ' ' + String(d.getFullYear()).slice(-2);
                headHtml += '<div class="timeline-head-cell">' + mLabel + '</div>';
            }
            cwHeadRowEl.innerHTML = headHtml;

            const daysInCurrentMonth = new Date(now.getFullYear(), now.getMonth() + 1, 0).getDate();
            const dayFraction = (now.getDate() - 1) / daysInCurrentMonth;
            const todayPx = 200 + (PAST_MONTHS + dayFraction) * COL_WIDTH;
            const todayBadgeText = 'TODAY (' + MONTHS_SHORT[now.getMonth()] + ' ' + now.getDate() + ')';
            const todayLineHtml =
                '<div class="timeline-today-line" style="left: ' + todayPx.toFixed(1) + 'px;">' +
                    '<span class="timeline-today-tooltip">' + todayBadgeText + '</span>' +
                '</div>';

            const monthBgCells = '<div class="timeline-month-bg"></div>'.repeat(TOTAL_MONTHS);

            let rowsHtml = todayLineHtml;
            criticalSchedule.forEach(function (item) {
                const bStart = new Date(item.start + 'T00:00:00').getTime();
                const bEnd   = new Date(item.end + 'T23:59:59').getTime();
                const clampedStart = Math.max(bStart, originDate.getTime());
                const clampedEnd   = Math.min(bEnd, endDate.getTime());
                const leftPx  = ((clampedStart - originDate.getTime()) / totalMs) * trackTotalPx;
                const widthPx = Math.max(180, ((clampedEnd - clampedStart) / totalMs) * trackTotalPx);

                rowsHtml +=
                    '<div class="timeline-row">' +
                        '<div class="timeline-field-cell">' +
                            '<div class="timeline-field-name">' + item.name + '</div>' +
                            '<div class="timeline-field-meta">' + item.meta + '</div>' +
                        '</div>' +
                        '<div class="timeline-track-cell">' +
                            monthBgCells +
                            '<span class="cw-badge ' + item.badgeCls + '" style="left: ' + Math.max(8, leftPx - 122).toFixed(1) + 'px;">' + item.badge + '</span>' +
                            '<div class="timeline-bar ' + item.barCls + '" style="left: ' + leftPx.toFixed(1) + 'px; width: ' + widthPx.toFixed(1) + 'px;">' + item.label + '</div>' +
                        '</div>' +
                    '</div>';
            });

            cwBodyEl.innerHTML = rowsHtml;
        }

        scrollEl.addEventListener('scroll', updateVisibleRangeLabel);
        mgScrollEl.addEventListener('scroll', updateVisibleRangeLabel);
        cwScrollEl.addEventListener('scroll', updateVisibleRangeLabel);

        document.getElementById('tlPrevMonth').addEventListener('click', function () {
            const ctx = getActiveScroll();
            ctx.el.scrollLeft = Math.max(0, ctx.el.scrollLeft - ctx.w * 2);
        });
        document.getElementById('tlNextMonth').addEventListener('click', function () {
            const ctx = getActiveScroll();
            ctx.el.scrollLeft = ctx.el.scrollLeft + ctx.w * 2;
        });
        document.getElementById('tlTodayBtn').addEventListener('click', function () {
            const ctx = getActiveScroll();
            ctx.el.scrollLeft = PAST_MONTHS * ctx.w;
        });

        tabBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                activeTab = btn.getAttribute('data-tl-tab');
                if (activeTab === 'monthly' && mgScrollEl.scrollLeft === 0) {
                    mgScrollEl.scrollLeft = PAST_MONTHS * MG_COL_WIDTH;
                }
                if (activeTab === 'critical' && cwScrollEl.scrollLeft === 0) {
                    cwScrollEl.scrollLeft = (PAST_MONTHS - 1) * COL_WIDTH;
                }
                updateVisibleRangeLabel();
            });
        });

        renderTimeline();
        renderMonthlyGrid();
        renderCriticalWindows();
    })();
</script>

<?php include __DIR__ . '/modal/schedule-operation.php'; ?>
