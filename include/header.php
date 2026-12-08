<?php
$hdrName     = 'Account';
$hdrPosition = 'Member';
$hdrAvatar   = '';
$hdrInitials = 'AC';

if (isset($conn) && isset($_SESSION['user_id'])) {
    try {
        $uid = (int) $_SESSION['user_id'];
        // Try tblEmployee linked by userId first, then fallback to tblClient / tblUser
        $stmtEmp = $conn->prepare("
            SELECT e.firstName, e.lastName, ed.IDPicture, p.positionName
            FROM tblUser u
            LEFT JOIN tblEmployee e ON (
                (e.emailAddress IS NOT NULL AND e.emailAddress = u.userEmail)
                OR (e.mobileNumber IS NOT NULL AND e.mobileNumber = u.userContact)
            ) AND e.isDeleted = 0
            LEFT JOIN tblEmployeeDetails ed ON ed.employeeId = e.employeeId AND ed.isDeleted = 0
            LEFT JOIN tblPosition p ON p.positionId = e.positionId AND p.isDeleted = 0
            LEFT JOIN tblClient c ON c.clientId = u.clientId AND c.isDeleted = 0
            WHERE u.userId = :uid
            LIMIT 1
        ");
        $stmtEmp->execute([':uid' => $uid]);
        $empRow = $stmtEmp->fetch(PDO::FETCH_ASSOC);

        if ($empRow && (!empty($empRow['firstName']) || !empty($empRow['lastName']))) {
            $hdrName     = trim(($empRow['firstName'] ?? '') . ' ' . ($empRow['lastName'] ?? ''));
            $hdrPosition = !empty($empRow['positionName']) ? $empRow['positionName'] : 'Employee';
            $hdrAvatar   = !empty($empRow['IDPicture']) ? $empRow['IDPicture'] : '';
        } else {
            $stmtCli = $conn->prepare("
                SELECT c.firstName, c.lastName, u.userEmail
                FROM tblUser u
                LEFT JOIN tblClient c ON c.clientId = u.clientId AND c.isDeleted = 0
                WHERE u.userId = :uid
                LIMIT 1
            ");
            $stmtCli->execute([':uid' => $uid]);
            $cliRow = $stmtCli->fetch(PDO::FETCH_ASSOC);
            if ($cliRow) {
                $full = trim(($cliRow['firstName'] ?? '') . ' ' . ($cliRow['lastName'] ?? ''));
                $hdrName     = $full !== '' ? $full : ($cliRow['userEmail'] ?? 'Account');
                $hdrPosition = 'Administrator';
            }
        }

        $parts = preg_split('/\s+/', trim($hdrName));
        if (count($parts) >= 2) {
            $hdrInitials = strtoupper(substr($parts[0], 0, 1) . substr($parts[count($parts) - 1], 0, 1));
        } elseif (!empty($parts[0])) {
            $hdrInitials = strtoupper(substr($parts[0], 0, 2));
        }
    } catch (PDOException $e) {
        // keep defaults
    }
}
?>
<style>
    .app-topbar {
        position: sticky;
        top: 0;
        z-index: 900;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 24px;
        background-color: var(--theme-white);
        border-bottom: 1px solid var(--theme-gray-border);
        flex-shrink: 0;
    }

    .app-topbar-left {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .hdr-mobile-menu-btn {
        display: none;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: none;
        background-color: var(--theme-green);
        color: #FFFFFF;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        cursor: pointer;
        flex-shrink: 0;
    }

    .app-topbar-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--theme-black);
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .app-topbar-right {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    .hdr-icon-btn {
        position: relative;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: 1px solid var(--theme-gray-border);
        background-color: var(--theme-white);
        color: var(--theme-black);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .hdr-icon-btn:hover {
        background-color: var(--theme-gray-bg);
        border-color: var(--theme-green);
        color: var(--theme-green);
    }

    .hdr-bell-dot {
        position: absolute;
        top: 7px;
        right: 8px;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background-color: #DC2626;
        border: 1.5px solid var(--theme-white);
    }

    .hdr-profile {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-left: 10px;
        border-left: 1px solid var(--theme-gray-border);
        cursor: pointer;
    }

    .hdr-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        background-color: var(--theme-green);
        color: #FFFFFF;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border: 1px solid var(--theme-gray-border);
    }

    .hdr-profile-meta {
        display: flex;
        flex-direction: column;
        line-height: 1.25;
        min-width: 0;
    }

    .hdr-profile-name {
        font-size: 13px;
        font-weight: 700;
        color: var(--theme-black);
        white-space: nowrap;
    }

    .hdr-profile-pos {
        font-size: 11px;
        color: var(--theme-gray-text);
        white-space: nowrap;
    }

    @media (max-width: 991px) {
        .app-topbar {
            padding: 10px 16px;
        }
        .hdr-mobile-menu-btn {
            display: inline-flex;
        }
    }

    @media (max-width: 600px) {
        .hdr-profile-meta {
            display: none;
        }
        .hdr-profile {
            padding-left: 6px;
        }
    }
</style>

<header class="app-topbar">
    <div class="app-topbar-left">
        <button type="button" id="mobileMenuBtn" class="hdr-mobile-menu-btn" aria-label="Open menu">
            <i class="ph ph-list"></i>
        </button>
        <h1 class="app-topbar-title"><?php echo htmlspecialchars($pageTitle ?? $currentPage ?? 'Dashboard'); ?></h1>
    </div>

    <div class="app-topbar-right">
        <!-- Notification Bell -->
        <button type="button" class="hdr-icon-btn" id="hdrNotifBtn" title="Notifications" aria-label="Notifications" data-bs-toggle="offcanvas" data-bs-target="#notificationDrawer" aria-controls="notificationDrawer">
            <i class="ph ph-bell"></i>
            <span class="hdr-bell-dot"></span>
        </button>

        <!-- Light / Dark Mode Toggle -->
        <button type="button" class="hdr-icon-btn" id="themeToggleBtn" title="Toggle Dark Mode" aria-label="Toggle Dark Mode">
            <i id="themeToggleIcon" class="ph ph-moon"></i>
        </button>

        <!-- Profile -->
        <div class="hdr-profile" id="hdrProfileBtn" role="button" tabindex="0" data-bs-toggle="offcanvas" data-bs-target="#profileDrawer" aria-controls="profileDrawer">
            <?php if ($hdrAvatar !== ''): ?>
                <img src="<?php echo WEB_ROOT; ?>assets/images/employee/<?php echo rawurlencode($hdrAvatar); ?>" alt="<?php echo htmlspecialchars($hdrName); ?>" class="hdr-avatar">
            <?php else: ?>
                <span class="hdr-avatar"><?php echo htmlspecialchars($hdrInitials); ?></span>
            <?php endif; ?>
            <div class="hdr-profile-meta">
                <span class="hdr-profile-name"><?php echo htmlspecialchars($hdrName); ?></span>
                <span class="hdr-profile-pos"><?php echo htmlspecialchars($hdrPosition); ?></span>
            </div>
        </div>
    </div>
</header>

<?php include __DIR__ . '/drawer/notification/notification.php'; ?>
<?php include __DIR__ . '/drawer/profile/profile.php'; ?>

<script>
    (function () {
        const root = document.documentElement;
        const btn  = document.getElementById('themeToggleBtn');
        const icon = document.getElementById('themeToggleIcon');

        function applyTheme(mode) {
            if (mode === 'dark') {
                root.setAttribute('data-theme', 'dark');
                if (icon) icon.className = 'ph ph-sun';
                if (btn) btn.title = 'Switch to Light Mode';
            } else {
                root.removeAttribute('data-theme');
                if (icon) icon.className = 'ph ph-moon';
                if (btn) btn.title = 'Switch to Dark Mode';
            }
        }

        const savedTheme = localStorage.getItem('themeMode') || 'light';
        applyTheme(savedTheme);

        if (btn) {
            btn.addEventListener('click', function () {
                const nextTheme = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                localStorage.setItem('themeMode', nextTheme);
                applyTheme(nextTheme);
            });
        }
    })();
</script>
