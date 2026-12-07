<style>
    .hr-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .hr-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--theme-black);
        margin-bottom: 2px;
    }

    .hr-desc {
        font-size: 12.5px;
        color: var(--theme-gray-text);
    }

    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }

    .hr-header-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .section-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--theme-black);
        margin-bottom: 2px;
    }

    .section-desc {
        font-size: 12.5px;
        color: var(--theme-gray-text);
    }

    .table-card {
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        border-radius: 10px;
        overflow: hidden;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .emp-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12.5px;
        text-align: left;
    }

    .emp-table thead th {
        background-color: var(--theme-gray-bg);
        color: var(--theme-gray-text);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 11px 12px;
        border-bottom: 1px solid var(--theme-gray-border);
        border-right: 1px solid var(--theme-gray-border);
        white-space: nowrap;
    }

    .emp-table thead th:last-child {
        border-right: none;
    }

    .emp-table tbody td {
        padding: 12px;
        border-bottom: 1px solid var(--theme-gray-border);
        border-right: 1px solid var(--theme-gray-border);
        color: var(--theme-black);
        vertical-align: middle;
        white-space: nowrap;
    }

    .emp-table tbody td:last-child {
        border-right: none;
    }

    .emp-table tbody tr:last-child td {
        border-bottom: none;
    }

    .emp-table tbody tr:hover {
        background-color: var(--theme-gray-bg);
    }

    .emp-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .emp-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: var(--theme-green-light);
        color: var(--theme-green);
        border: 1.5px solid var(--theme-green);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .emp-name {
        font-weight: 600;
        color: var(--theme-black);
        line-height: 1.3;
    }

    .emp-phone {
        font-size: 11.5px;
        color: var(--theme-gray-text);
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        min-width: 78px;
    }

    .status-active {
        background-color: var(--color-success-soft);
        color: var(--color-success);
    }

    .status-warning {
        background-color: var(--color-warning-soft);
        color: var(--color-warning);
    }

    .action-dropdown {
        position: relative;
        display: inline-flex;
        justify-content: center;
    }

    .action-circle-btn {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-white);
        color: var(--theme-gray-text);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }

    .action-circle-btn:hover {
        background-color: var(--theme-gray-bg);
        color: var(--theme-black);
        border-color: var(--theme-green);
    }

    .action-menu {
        display: none;
        position: fixed;
        min-width: 135px;
        background-color: var(--theme-white);
        border: 1px solid var(--theme-gray-border);
        border-radius: 8px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        padding: 4px;
        z-index: 1200;
    }

    .action-menu.open {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .action-menu-item {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        padding: 7px 10px;
        border: none;
        background: none;
        border-radius: 6px;
        font-size: 12.5px;
        font-weight: 500;
        color: var(--theme-black);
        cursor: pointer;
        text-align: left;
        font-family: inherit;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .action-menu-item:hover {
        background-color: var(--theme-gray-bg);
    }

    .action-menu-item.delete:hover {
        background-color: #FEE2E2;
        color: #DC2626;
    }

    @media (max-width: 600px) {
        .hr-title {
            font-size: 15px;
        }

        .section-title {
            font-size: 14px;
        }
    }
</style>

<!-- Top Header -->
<div class="hr-header">
    <div>
        <div class="hr-title">Employee Directory &amp; Crew Roster</div>
        <div class="hr-desc">Manage farm workers, crew assignments, pay structures, and compliance records.</div>
    </div>
    <div class="hr-header-actions">
        <button type="button" class="btn btn-gray" data-bs-toggle="offcanvas" data-bs-target="#departmentDrawer" aria-controls="departmentDrawer">
            <i class="ph ph-buildings"></i>
            <span>Department</span>
        </button>
        <button type="button" class="btn btn-gray" data-bs-toggle="offcanvas" data-bs-target="#positionDrawer" aria-controls="positionDrawer">
            <i class="ph ph-briefcase"></i>
            <span>Position</span>
        </button>
        <button type="button" class="btn btn-gray" data-bs-toggle="offcanvas" data-bs-target="#crewDrawer" aria-controls="crewDrawer">
            <i class="ph ph-users-four"></i>
            <span>Crew</span>
        </button>
    </div>
</div>

<!-- 4 KPI Cards -->
<div class="kpi-grid">
    <!-- Total Active Workforce -->
    <div class="kpi-card bg-success-card">
        <div class="kpi-content">
            <span class="kpi-title">Total Active Workforce</span>
            <span class="kpi-value">142 Workers</span>
            <span class="kpi-sub">12 Fields</span>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-users-three"></i>
        </div>
    </div>

    <!-- Field & Harvest Crew -->
    <div class="kpi-card bg-primary-card">
        <div class="kpi-content">
            <span class="kpi-title">Field &amp; Harvest Crew</span>
            <span class="kpi-value">118 Workers</span>
            <span class="kpi-sub">Pakyaw &amp; Arawan</span>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-plant"></i>
        </div>
    </div>

    <!-- Equipment & Drivers -->
    <div class="kpi-card bg-purple-card">
        <div class="kpi-content">
            <span class="kpi-title">Equipment &amp; Drivers</span>
            <span class="kpi-value">16 Operators</span>
            <span class="kpi-sub">Licensed Fleet</span>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-truck"></i>
        </div>
    </div>

    <!-- Incomplete Details -->
    <div class="kpi-card bg-warning-card">
        <div class="kpi-content">
            <span class="kpi-title">Incomplete Details</span>
            <span class="kpi-value">4 Workers</span>
            <span class="kpi-sub">Missing Details</span>
        </div>
        <div class="kpi-icon">
            <i class="ph ph-warning-circle"></i>
        </div>
    </div>
</div>

<!-- Employee List Header -->
<div class="section-header">
    <div>
        <div class="section-title">Employee List</div>
        <div class="section-desc">Complete roster of active workers, assigned gangs, pay structures, and farm locations.</div>
    </div>
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
        <i class="ph ph-plus"></i>
        <span>Add Employee</span>
    </button>
</div>

<!-- Employee Table -->
<div class="table-card">
    <div class="table-responsive">
        <table class="emp-table">
            <thead>
                <tr>
                    <th>Employee Details</th>
                    <th>Role &amp; Assigned Gang</th>
                    <th>Pay Structure</th>
                    <th>Farm Location</th>
                    <th>Status</th>
                    <th style="text-align: center;">Action</th>
                </tr>
            </thead>
            <tbody id="employeeTableBody">
                <tr>
                    <td colspan="6" style="text-align: center; padding: 28px; color: var(--theme-gray-text);">Loading employees...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/modal/employee.php'; ?>
<?php include __DIR__ . '/modal/hr-drawers.php'; ?>

<script>
    (function () {
        const EMP_API = '<?php echo WEB_ROOT; ?>human-resources/api/employee.php';
        const EMP_IMG_BASE = '<?php echo WEB_ROOT; ?>assets/images/employee/';
        const tbody = document.getElementById('employeeTableBody');

        function escapeHtml(str) {
            const div = document.createElement('div');
            div.textContent = str == null ? '' : String(str);
            return div.innerHTML;
        }

        function closeAllActionMenus() {
            document.querySelectorAll('.action-menu.open').forEach(function (menu) {
                menu.classList.remove('open');
            });
        }

        function formatPayStructure(emp) {
            const type = emp.compensationType || 'Daily';
            const rate = emp.payRate ? ('₱' + Number(emp.payRate).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })) : '';
            if (type === 'Monthly') {
                return rate ? ('Monthly (' + rate + ')') : 'Monthly Salary';
            }
            if (type === 'Pakyaw') {
                return rate ? ('Pakyaw (' + rate + ')') : 'Pakyaw / Task Basis';
            }
            return rate ? ('Daily (' + rate + ')') : 'Daily';
        }

        function getInitials(emp) {
            if (emp.nickName && emp.nickName.trim() !== '') {
                return emp.nickName.trim().slice(0, 5).toUpperCase();
            }
            const f = (emp.firstName || '').charAt(0);
            const l = (emp.lastName || '').charAt(0);
            return (f + l).toUpperCase() || 'EM';
        }

        function loadEmployees() {
            fetch(EMP_API)
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.status !== 'success') {
                        tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 28px; color: var(--theme-gray-text);">' + escapeHtml(res.message || 'Failed to load employees.') + '</td></tr>';
                        return;
                    }

                    const rows = res.data || [];
                    if (!rows.length) {
                        tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 36px; color: var(--theme-gray-text); opacity: 0.7;"><i class="ph ph-users-three" style="font-size: 32px; display: block; margin-bottom: 6px;"></i>No employees registered yet.</td></tr>';
                        return;
                    }

                    tbody.innerHTML = rows.map(function (emp) {
                        const firstAndNick = [emp.firstName, emp.nickName ? ('"' + emp.nickName + '"') : ''].filter(Boolean).join(' ');
                        const nameParts = [emp.lastName, firstAndNick, emp.middleName].filter(Boolean);
                        const fullName = nameParts.join(', ');
                        const avatarHtml = emp.IDPicture
                            ? '<img src="' + escapeHtml(EMP_IMG_BASE + emp.IDPicture) + '" alt="' + escapeHtml(fullName) + '" class="emp-avatar" style="object-fit: cover; padding: 0;">'
                            : '<span class="emp-avatar">' + escapeHtml(getInitials(emp)) + '</span>';

                        const roleText = [emp.positionName || 'Unassigned', emp.departmentName || ''].filter(Boolean).join(' • ');
                        const farmText = emp.farmName || '—';
                        const statusText = emp.employmentStatus || 'Regular';
                        const statusClass = (!emp.SSSNum) ? 'status-warning' : 'status-active';
                        const statusLabel = (!emp.SSSNum) ? 'Missing SSS' : statusText;

                        return (
                            '<tr>' +
                                '<td>' +
                                    '<div class="emp-info">' +
                                        avatarHtml +
                                        '<div>' +
                                            '<div class="emp-name">' + escapeHtml(fullName) + '</div>' +
                                            '<div class="emp-phone">' + escapeHtml(emp.employeeNum || '—') + '</div>' +
                                        '</div>' +
                                    '</div>' +
                                '</td>' +
                                '<td>' + escapeHtml(roleText) + '</td>' +
                                '<td>' + escapeHtml(formatPayStructure(emp)) + '</td>' +
                                '<td>' + escapeHtml(farmText) + '</td>' +
                                '<td><span class="status-badge ' + statusClass + '">' + escapeHtml(statusLabel) + '</span></td>' +
                                '<td style="text-align: center;">' +
                                    '<div class="action-dropdown">' +
                                        '<button type="button" class="action-circle-btn" aria-label="Actions"><i class="ph ph-dots-three"></i></button>' +
                                        '<div class="action-menu">' +
                                            '<button type="button" class="action-menu-item"><i class="ph ph-eye"></i><span>View Profile</span></button>' +
                                            '<button type="button" class="action-menu-item"><i class="ph ph-pencil-simple"></i><span>Edit</span></button>' +
                                            '<button type="button" class="action-menu-item delete"><i class="ph ph-trash"></i><span>Delete</span></button>' +
                                        '</div>' +
                                    '</div>' +
                                '</td>' +
                            '</tr>'
                        );
                    }).join('');
                })
                .catch(function () {
                    tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 28px; color: var(--theme-gray-text);">Error loading employees.</td></tr>';
                });
        }

        window.loadEmployees = loadEmployees;

        // Delegated action menu click for dynamically loaded rows
        tbody.addEventListener('click', function (e) {
            const btn = e.target.closest('.action-circle-btn');
            if (!btn) return;
            e.stopPropagation();
            const menu = btn.nextElementSibling;
            const isOpen = menu.classList.contains('open');
            closeAllActionMenus();

            if (!isOpen) {
                const rect = btn.getBoundingClientRect();
                menu.classList.add('open');
                const menuWidth = menu.offsetWidth || 135;
                const menuHeight = menu.offsetHeight || 110;
                const top = (rect.bottom + menuHeight + 6 > window.innerHeight)
                    ? rect.top - menuHeight - 6
                    : rect.bottom + 6;
                const left = Math.max(8, rect.right - menuWidth);
                menu.style.top = top + 'px';
                menu.style.left = left + 'px';
            }
        });

        document.addEventListener('click', closeAllActionMenus);
        window.addEventListener('scroll', closeAllActionMenus, true);

        loadEmployees();
    })();
</script>
