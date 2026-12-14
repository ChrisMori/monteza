<?php
$lowStockItems = [];
if (isset($conn) && isset($_SESSION['user_id'])) {
    try {
        $stmtU = $conn->prepare("SELECT clientId FROM tblUser WHERE userId = :uid LIMIT 1");
        $stmtU->execute([':uid' => (int) $_SESSION['user_id']]);
        $uRow = $stmtU->fetch(PDO::FETCH_ASSOC);
        $saClientId = isset($uRow['clientId']) && $uRow['clientId'] !== null ? (int) $uRow['clientId'] : 0;

        $stmtLow = $conn->prepare("
            SELECT
                i.inventoryNumber,
                i.category,
                i.itemName,
                i.codeNumber,
                i.locationType,
                i.quantity,
                i.reorderPoint,
                i.status,
                f.farmName,
                f.fieldNum,
                b.bodegaName
            FROM tblInventory i
            LEFT JOIN tblField f ON i.locationType = 'farm' AND f.fieldId = i.mainId
            LEFT JOIN tblBodega b ON i.locationType = 'bodega' AND b.bodegaId = i.mainId
            WHERE i.clientId = :cid
              AND i.isDeleted = 0
              AND (
                  (i.reorderPoint IS NOT NULL AND i.quantity <= i.reorderPoint)
                  OR LOWER(COALESCE(i.status, '')) LIKE '%low%'
                  OR LOWER(COALESCE(i.status, '')) LIKE '%out%'
              )
            ORDER BY i.quantity ASC, i.inventoryId DESC
        ");
        $stmtLow->execute([':cid' => $saClientId]);
        $lowStockItems = $stmtLow->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $lowStockItems = [];
    }
}

$lowStockCount = count($lowStockItems);
if ($lowStockCount > 0):
?>
<style>
    .stock-alert-toast {
        position: fixed;
        right: 20px;
        bottom: 20px;
        width: 350px;
        max-width: calc(100vw - 32px);
        background-color: var(--theme-white);
        color: var(--theme-black);
        border: 1px solid rgba(245, 158, 11, 0.4);
        border-radius: 14px;
        box-shadow: 0 14px 34px rgba(0, 0, 0, 0.24), 0 0 0 1px rgba(245, 158, 11, 0.12);
        padding: 14px 16px;
        z-index: 1080;
        display: none;
        animation: saSlideUp 0.25s ease forwards;
    }

    .stock-alert-toast.show {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .stock-alert-toast.hiding {
        animation: saSlideDown 0.25s ease forwards;
        pointer-events: none;
    }

    .sa-icon-badge {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: rgba(245, 158, 11, 0.16);
        border: 1px solid rgba(245, 158, 11, 0.35);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 0 16px rgba(245, 158, 11, 0.22);
    }

    .sa-msg-icon {
        font-size: 26px;
        color: #F59E0B;
        display: inline-block;
        transform-origin: center;
        animation: saIconShake 2.2s ease-in-out infinite;
    }

    .sa-content {
        flex: 1;
        min-width: 0;
    }

    .sa-msg-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--theme-black);
        margin-bottom: 3px;
    }

    .sa-msg-body {
        font-size: 12px;
        color: var(--theme-gray-text);
        line-height: 1.45;
        margin-bottom: 10px;
    }

    .sa-msg-body strong {
        color: var(--theme-black);
    }

    .sa-msg-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
    }

    .sa-modal-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12.5px;
    }

    .sa-modal-table th {
        background-color: var(--theme-gray-bg);
        color: var(--theme-gray-text);
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 9px 10px;
        border-bottom: 1px solid var(--theme-gray-border);
        white-space: nowrap;
        text-align: left;
    }

    .sa-modal-table td {
        padding: 10px;
        border-bottom: 1px solid var(--theme-gray-border);
        color: var(--theme-black);
        vertical-align: middle;
    }

    .sa-modal-table tr:last-child td {
        border-bottom: none;
    }

    @keyframes saSlideUp {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes saSlideDown {
        from { opacity: 1; transform: translateY(0); }
        to   { opacity: 0; transform: translateY(28px); }
    }

    @keyframes saIconShake {
        0%, 60%, 100% { transform: rotate(0deg) scale(1); }
        65% { transform: rotate(-14deg) scale(1.1); }
        72% { transform: rotate(14deg) scale(1.1); }
        79% { transform: rotate(-10deg) scale(1.06); }
        86% { transform: rotate(10deg) scale(1.06); }
        93% { transform: rotate(-4deg) scale(1.02); }
    }
</style>

<!-- Compact Message Toast -->
<div class="stock-alert-toast" id="globalStockAlertToast" role="status" aria-live="polite">
    <div class="sa-icon-badge">
        <i class="ph-fill ph-warning-circle sa-msg-icon"></i>
    </div>
    <div class="sa-content">
        <div class="sa-msg-title">Low Stock Alert</div>
        <div class="sa-msg-body">
            You have <strong><?php echo $lowStockCount; ?> <?php echo $lowStockCount === 1 ? 'item' : 'items'; ?></strong> running low on stock that need reordering.
        </div>
        <div class="sa-msg-actions">
            <span role="button" tabindex="0" id="saDismissBtn" style="font-size: 12px; font-weight: 600; color: var(--theme-gray-text); text-decoration: underline; cursor: pointer; margin-right: 6px;">Dismiss</span>
            <button type="button" class="btn" id="saOpenModalBtn" style="height: 30px; padding: 0 14px; font-size: 12px; background-color: #D97706; color: #FFFFFF; border-color: #D97706;">Open</button>
        </div>
    </div>
</div>

<!-- Universal Low Stock Modal -->
<div class="modal fade" id="globalLowStockModal" tabindex="-1" aria-labelledby="globalLowStockModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="background-color: var(--theme-white); color: var(--theme-black); border: 1px solid var(--theme-gray-border); border-radius: 12px;">
            <div class="modal-header" style="border-color: var(--theme-gray-border);">
                <div class="d-flex align-items-center gap-2">
                    <i class="ph-fill ph-warning-circle" style="font-size: 20px; color: #D97706;"></i>
                    <h5 class="modal-title" id="globalLowStockModalLabel" style="font-size: 16px; font-weight: 700;">Low Stock Items (<?php echo $lowStockCount; ?>)</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-0">
                <div style="overflow-x: auto;">
                    <table class="sa-modal-table">
                        <thead>
                            <tr>
                                <th>Item / Code</th>
                                <th>Category</th>
                                <th>Location</th>
                                <th>Current Qty</th>
                                <th>Min. Reorder</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lowStockItems as $item):
                                $locText = ($item['locationType'] === 'bodega')
                                    ? ($item['bodegaName'] ?: 'Bodega')
                                    : ($item['farmName'] ? ($item['farmName'] . (!empty($item['fieldNum']) ? ' (' . $item['fieldNum'] . ')' : '')) : '—');
                            ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($item['inventoryNumber']); ?></strong> &bull; <?php echo htmlspecialchars($item['itemName']); ?>
                                        <?php if (!empty($item['codeNumber'])): ?>
                                            <div style="font-size: 11px; color: var(--theme-gray-text);"><?php echo htmlspecialchars($item['codeNumber']); ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($item['category']); ?></td>
                                    <td><?php echo htmlspecialchars($locText); ?></td>
                                    <td style="font-weight: 700; color: #DC2626;"><?php echo number_format((float) $item['quantity'], 0); ?></td>
                                    <td><?php echo $item['reorderPoint'] !== null ? (int) $item['reorderPoint'] : '—'; ?></td>
                                    <td>
                                        <span style="display:inline-flex;padding:2px 9px;border-radius:999px;font-size:11px;font-weight:600;background-color:rgba(220,38,38,0.14);color:#DC2626;">
                                            <?php echo htmlspecialchars($item['status'] ?: 'Low Stock'); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="modal-footer justify-content-between" style="border-color: var(--theme-gray-border);">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Close</button>
                <a href="<?php echo WEB_ROOT; ?>inventory/" class="btn btn-success">
                    <span>Go to Inventory</span>
                    <i class="ph ph-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const toast   = document.getElementById('globalStockAlertToast');
        const disBtn  = document.getElementById('saDismissBtn');
        const openBtn = document.getElementById('saOpenModalBtn');
        const modalEl = document.getElementById('globalLowStockModal');
        if (!toast) return;

        const SNOOZE_MS = 5 * 60 * 1000; // 5 minutes
        const storageKey = 'stockAlertDismissedUntil_u<?php echo (int) ($_SESSION['user_id'] ?? 0); ?>';
        let reappearTimer = null;

        function scheduleReappear(delayMs) {
            if (reappearTimer) clearTimeout(reappearTimer);
            reappearTimer = setTimeout(function () {
                localStorage.removeItem(storageKey);
                toast.classList.add('show');
            }, Math.max(0, delayMs));
        }

        const dismissedUntil = parseInt(localStorage.getItem(storageKey) || '0', 10);
        const now = Date.now();

        if (!dismissedUntil || now >= dismissedUntil) {
            localStorage.removeItem(storageKey);
            toast.classList.add('show');
        } else {
            scheduleReappear(dismissedUntil - now);
        }

        if (disBtn) {
            disBtn.addEventListener('click', function () {
                toast.classList.add('hiding');
                setTimeout(function () {
                    toast.classList.remove('show', 'hiding');
                }, 240);
                const until = Date.now() + SNOOZE_MS;
                localStorage.setItem(storageKey, String(until));
                scheduleReappear(SNOOZE_MS);
            });
        }

        if (openBtn && modalEl) {
            openBtn.addEventListener('click', function () {
                if (window.bootstrap) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                }
            });
        }
    })();
</script>
<?php endif; ?>
