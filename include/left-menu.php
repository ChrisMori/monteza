<?php
$displayName = !empty($userFullName) ? trim($userFullName) : 'User Name';
$displayPosition = !empty($userPosition) ? $userPosition : 'Farm Administrator';
$activePage = $currentPage ?? 'Dashboard';

// Build initials for the centered circle icon
$nameParts = preg_split('/\s+/', $displayName);
$initials = '';
foreach (array_slice($nameParts, 0, 2) as $part) {
    $initials .= strtoupper(substr($part, 0, 1));
}
if ($initials === '') {
    $initials = 'U';
}
?>
<style>
    :root {
        --theme-green: #3C865A;
        --theme-green-dark: #2f6b47;
        --theme-green-light: #eaf4ee;
        --theme-white: #FFFFFF;
        --theme-black: #000000;
        --theme-gray-bg: #F4F5F7;
        --theme-gray-border: #E5E7EB;
        --theme-gray-text: #6B7280;
    }

    :root[data-theme="dark"] {
        --theme-white: #2A2C34;
        --theme-black: #F3F4F6;
        --theme-gray-bg: #202123;
        --theme-gray-border: #383B45;
        --theme-gray-text: #9CA3AF;
        --theme-green-light: rgba(60, 134, 90, 0.22);
    }

    :root[data-theme="dark"] .left-sidebar {
        background-color: #2A2C34;
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        background-color: var(--theme-gray-bg);
        color: var(--theme-black);
    }

    .app-shell {
        display: flex;
        min-height: 100vh;
        width: 100%;
    }

    .left-sidebar {
        position: sticky;
        top: 0;
        height: 100vh;
        overflow-y: auto;
        width: 235px;
        min-width: 235px;
        background-color: var(--theme-white);
        border-right: 1px solid var(--theme-gray-border);
        display: flex;
        flex-direction: column;
        padding: 16px 12px;
    }

    .sidebar-logo {
        display: flex;
        align-items: center;
        justify-content: center;
        margin: -16px -12px 12px;
        padding: 0;
        height: 61px;
        overflow: hidden;
        background-color: #FFFFFF;
        border-bottom: 1px solid var(--theme-gray-border);
        text-decoration: none;
        flex-shrink: 0;
    }

    .sidebar-logo-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .sidebar-logo-mark {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        background-color: rgba(255, 255, 255, 0.18);
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .sidebar-logo-text {
        font-size: 16px;
        font-weight: 700;
        color: #FFFFFF;
        letter-spacing: -0.02em;
    }

    .sidebar-profile {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 16px 8px;
        border-bottom: 1px solid var(--theme-gray-border);
    }

    .profile-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: var(--theme-green-light);
        color: var(--theme-green);
        border: 2px solid var(--theme-green);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .profile-name {
        font-size: 13px;
        font-weight: 600;
        color: var(--theme-black);
        margin-bottom: 2px;
    }

    .profile-position {
        font-size: 11px;
        font-weight: 500;
        color: var(--theme-gray-text);
    }

    .sidebar-nav {
        display: flex;
        flex-direction: column;
        gap: 4px;
        margin-top: 14px;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        color: var(--theme-gray-text);
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .sidebar-link:hover {
        background-color: var(--theme-gray-bg);
        color: var(--theme-black);
    }

    .sidebar-link.active {
        background-color: var(--theme-green);
        color: #FFFFFF;
    }

    .sidebar-link i {
        font-size: 17px;
        line-height: 1;
        flex-shrink: 0;
    }

    .sidebar-dropdown-toggle {
        justify-content: space-between;
    }

    .sidebar-dropdown-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .sidebar-caret {
        font-size: 13px !important;
        transition: transform 0.2s ease;
    }

    .sidebar-dropdown.open .sidebar-caret {
        transform: rotate(180deg);
    }

    .sidebar-submenu {
        display: none;
        flex-direction: column;
        gap: 2px;
        padding-left: 26px;
        margin-top: 2px;
    }

    .sidebar-dropdown.open .sidebar-submenu {
        display: flex;
    }

    .sidebar-sublink {
        display: block;
        padding: 7px 10px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 12.5px;
        font-weight: 500;
        color: var(--theme-gray-text);
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .sidebar-sublink:hover {
        background-color: var(--theme-gray-bg);
        color: var(--theme-black);
    }

    .sidebar-sublink.active {
        background-color: var(--theme-green);
        color: #FFFFFF;
        font-weight: 600;
    }

    .sidebar-footer {
        margin-top: auto;
        padding-top: 14px;
        border-top: 1px solid var(--theme-gray-border);
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .sidebar-btn {
        width: 100%;
        background: none;
        border: none;
        cursor: pointer;
        text-align: left;
        font-family: inherit;
    }

    .sidebar-link-logout:hover {
        background-color: #FEE2E2;
        color: #DC2626;
    }

    .app-main {
        flex: 1;
        min-width: 0;
        padding: 24px;
        background-color: var(--theme-gray-bg);
    }

    .mobile-header {
        display: none;
    }

    .sidebar-backdrop {
        display: none;
    }

    @media (max-width: 768px) {
        .app-shell {
            flex-direction: column;
        }

        .mobile-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            background-color: var(--theme-white);
            border-bottom: 1px solid var(--theme-gray-border);
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .mobile-menu-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: var(--theme-green);
            color: #FFFFFF;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 14px;
            flex-shrink: 0;
        }

        .mobile-page-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--theme-black);
        }

        .left-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1000;
            transform: translateX(-100%);
            transition: transform 0.25s ease;
            overflow-y: auto;
        }

        .left-sidebar.open {
            transform: translateX(0);
        }

        .sidebar-backdrop.open {
            display: block;
            position: fixed;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.45);
            z-index: 999;
        }

        .app-main {
            padding: 16px;
        }
    }
</style>

<div id="sidebarBackdrop" class="sidebar-backdrop"></div>

<aside id="leftSidebar" class="left-sidebar">
    <!-- Logo Horizontal -->
    <a href="<?php echo WEB_ROOT; ?>" class="sidebar-logo">
        <img src="<?php echo WEB_ROOT; ?>assets/images/logo/horizontal.jpeg" alt="Monteza" class="sidebar-logo-img">
    </a>

    <!-- Navigation -->
    <nav class="sidebar-nav">
        <a href="<?php echo WEB_ROOT; ?>" class="sidebar-link <?php echo ($activePage === 'Dashboard') ? 'active' : ''; ?>">
            <i class="ph ph-squares-four"></i>
            <span>Dashboard</span>
        </a>

        <?php $isFarmOpen = in_array($activePage, ['Farm Management', 'Farm', 'Field', 'Map'], true); ?>
        <div class="sidebar-dropdown <?php echo $isFarmOpen ? 'open' : ''; ?>" id="farmDropdown">
            <button type="button" class="sidebar-link sidebar-btn sidebar-dropdown-toggle" id="farmDropdownBtn">
                <span class="sidebar-dropdown-left">
                    <i class="ph ph-plant"></i>
                    <span>Farm Management</span>
                </span>
                <i class="ph ph-caret-down sidebar-caret"></i>
            </button>
            <div class="sidebar-submenu">
                <a href="<?php echo WEB_ROOT; ?>farm/" class="sidebar-sublink <?php echo ($activePage === 'Farm') ? 'active' : ''; ?>">Farm</a>
                <a href="<?php echo WEB_ROOT; ?>farm/?field" class="sidebar-sublink <?php echo ($activePage === 'Field') ? 'active' : ''; ?>">Field</a>
                <a href="<?php echo WEB_ROOT; ?>farm/?map" class="sidebar-sublink <?php echo ($activePage === 'Map') ? 'active' : ''; ?>">Map</a>
            </div>
        </div>

        <?php $isHrOpen = in_array($activePage, ['Human Resources', 'Employee', 'Attendance', 'Payroll'], true); ?>
        <div class="sidebar-dropdown <?php echo $isHrOpen ? 'open' : ''; ?>" id="hrDropdown">
            <button type="button" class="sidebar-link sidebar-btn sidebar-dropdown-toggle" id="hrDropdownBtn">
                <span class="sidebar-dropdown-left">
                    <i class="ph ph-users-three"></i>
                    <span>Human Resources</span>
                </span>
                <i class="ph ph-caret-down sidebar-caret"></i>
            </button>
            <div class="sidebar-submenu">
                <a href="<?php echo WEB_ROOT; ?>human-resources/" class="sidebar-sublink <?php echo ($activePage === 'Employee') ? 'active' : ''; ?>">Employee</a>
                <a href="<?php echo WEB_ROOT; ?>human-resources/?attendance" class="sidebar-sublink <?php echo ($activePage === 'Attendance') ? 'active' : ''; ?>">Attendance</a>
                <a href="<?php echo WEB_ROOT; ?>human-resources/?payroll" class="sidebar-sublink <?php echo ($activePage === 'Payroll') ? 'active' : ''; ?>">Payroll</a>
            </div>
        </div>

        <a href="<?php echo WEB_ROOT; ?>crop-calendar/" class="sidebar-link <?php echo ($activePage === 'Crop Calendar') ? 'active' : ''; ?>">
            <i class="ph ph-calendar-dots"></i>
            <span>Crop Calendar</span>
        </a>

        <a href="<?php echo WEB_ROOT; ?>inventory/" class="sidebar-link <?php echo ($activePage === 'Inventory') ? 'active' : ''; ?>">
            <i class="ph ph-package"></i>
            <span>Inventory</span>
        </a>

        <a href="<?php echo WEB_ROOT; ?>field-activity/" class="sidebar-link <?php echo ($activePage === 'Field Activity') ? 'active' : ''; ?>">
            <i class="ph ph-clipboard-text"></i>
            <span>Field Activity</span>
        </a>

        <a href="<?php echo WEB_ROOT; ?>production/" class="sidebar-link <?php echo ($activePage === 'Production') ? 'active' : ''; ?>">
            <i class="ph ph-factory"></i>
            <span>Production</span>
        </a>

        <a href="<?php echo WEB_ROOT; ?>deliveries/" class="sidebar-link <?php echo ($activePage === 'Deliveries') ? 'active' : ''; ?>">
            <i class="ph ph-truck"></i>
            <span>Deliveries</span>
        </a>
    </nav>

    <!-- Bottom Footer Actions -->
    <div class="sidebar-footer">
        <a href="<?php echo WEB_ROOT; ?>settings" class="sidebar-link <?php echo ($activePage === 'Settings') ? 'active' : ''; ?>">
            <i class="ph ph-gear"></i>
            <span>Settings</span>
        </a>

        <a href="<?php echo WEB_ROOT; ?>?logout" class="sidebar-link sidebar-link-logout">
            <i class="ph ph-sign-out"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>

<script>
    (function () {
        const sidebar = document.getElementById('leftSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');

        function closeDrawer() {
            sidebar.classList.remove('open');
            backdrop.classList.remove('open');
        }

        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('mobileMenuBtn');
            if (btn) {
                btn.addEventListener('click', function () {
                    sidebar.classList.toggle('open');
                    backdrop.classList.toggle('open');
                });
            }
        });

        backdrop.addEventListener('click', closeDrawer);

        const farmDropdown = document.getElementById('farmDropdown');
        const farmDropdownBtn = document.getElementById('farmDropdownBtn');
        farmDropdownBtn.addEventListener('click', function () {
            farmDropdown.classList.toggle('open');
        });

        const hrDropdown = document.getElementById('hrDropdown');
        const hrDropdownBtn = document.getElementById('hrDropdownBtn');
        hrDropdownBtn.addEventListener('click', function () {
            hrDropdown.classList.toggle('open');
        });
    })();
</script>
