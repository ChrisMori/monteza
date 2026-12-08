<?php
require_once '../../general-library/database.php';
require_once '../../general-library/auth.php';
require_once '../../include/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'warning', 'message' => 'Unauthorized access.']);
    exit;
}

$userId = (int) $_SESSION['user_id'];
$clientId = 0;

try {
    $stmtU = $conn->prepare("SELECT clientId FROM tblUser WHERE userId = :uid LIMIT 1");
    $stmtU->execute([':uid' => $userId]);
    $uRow = $stmtU->fetch(PDO::FETCH_ASSOC);
    $clientId = isset($uRow['clientId']) && $uRow['clientId'] !== null ? (int) $uRow['clientId'] : 0;
} catch (PDOException $e) {
    echo json_encode(['status' => 'warning', 'message' => 'Failed to resolve account.']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    try {
        $stmt = $conn->prepare("
            SELECT
                i.inventoryId,
                i.inventoryNumber,
                i.category,
                i.itemName,
                i.codeNumber,
                i.locationType,
                i.mainId,
                i.quantity,
                i.unitCost,
                i.reorderPoint,
                i.status,
                i.notes,
                i.extraDetails,
                i.dateAdded,
                f.farmName,
                f.fieldNum,
                b.bodegaName
            FROM tblInventory i
            LEFT JOIN tblFarm f ON i.locationType = 'farm' AND f.farmId = i.mainId
            LEFT JOIN tblBodega b ON i.locationType = 'bodega' AND b.bodegaId = i.mainId
            WHERE i.clientId = :clientId AND i.isDeleted = 0
            ORDER BY i.inventoryId DESC
        ");
        $stmt->execute([':clientId' => $clientId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['status' => 'success', 'data' => $rows]);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'success', 'data' => []]);
    }
    exit;
}

if ($method === 'POST') {
    $action = trim($_POST['action'] ?? 'add');

    if ($action === 'delete') {
        $invId = isset($_POST['inventoryId']) ? (int) $_POST['inventoryId'] : 0;
        if ($invId <= 0) {
            echo json_encode(['status' => 'warning', 'message' => 'Invalid Inventory ID.']);
            exit;
        }
        try {
            $stmt = $conn->prepare("
                UPDATE tblInventory
                SET isDeleted = 1, deletedBy = :uid, dateDeleted = NOW()
                WHERE inventoryId = :id AND clientId = :cid AND isDeleted = 0
            ");
            $stmt->execute([':uid' => $userId, ':id' => $invId, ':cid' => $clientId]);
            echo json_encode(['status' => 'success', 'message' => 'Item deleted successfully.']);
        } catch (PDOException $e) {
            echo json_encode(['status' => 'warning', 'message' => 'Failed to delete item.']);
        }
        exit;
    }

    if ($action === 'transfer') {
        $invId        = isset($_POST['inventoryId']) ? (int) $_POST['inventoryId'] : 0;
        $toLocType    = ($_POST['toLocationType'] ?? 'farm') === 'bodega' ? 'bodega' : 'farm';
        $toMainId     = isset($_POST['toMainId']) && $_POST['toMainId'] !== '' ? (int) $_POST['toMainId'] : 0;
        $qtyMeterRaw  = trim($_POST['transferQtyMeter'] ?? '');
        $recManager   = trim($_POST['receivingManager'] ?? '') ?: null;
        $transferDate = trim($_POST['transferDate'] ?? '') ?: date('Y-m-d');
        $transferNotes = trim($_POST['transferNotes'] ?? '') ?: null;

        if ($invId <= 0 || $toMainId <= 0) {
            echo json_encode(['status' => 'warning', 'message' => 'Please select an item and a valid destination.']);
            exit;
        }

        try {
            $conn->beginTransaction();

            $stmtCur = $conn->prepare("
                SELECT locationType, mainId, quantity
                FROM tblInventory
                WHERE inventoryId = :id AND clientId = :cid AND isDeleted = 0
                LIMIT 1
            ");
            $stmtCur->execute([':id' => $invId, ':cid' => $clientId]);
            $curRow = $stmtCur->fetch(PDO::FETCH_ASSOC);
            if (!$curRow) {
                $conn->rollBack();
                echo json_encode(['status' => 'warning', 'message' => 'Inventory item not found.']);
                exit;
            }

            $fromLocType = $curRow['locationType'];
            $fromMainId  = $curRow['mainId'];
            $curQty      = (float) $curRow['quantity'];
            $trQty       = is_numeric($qtyMeterRaw) ? (float) $qtyMeterRaw : $curQty;
            if ($trQty <= 0) $trQty = $curQty > 0 ? $curQty : 1.00;

            // 1. Insert transfer log
            $stmtTr = $conn->prepare("
                INSERT INTO tblInventoryTransfer
                    (clientId, inventoryId, fromLocationType, fromMainId, toLocationType, toMainId, transferQty, meterOut, receivingManager, transferDate, transferNotes, addedBy)
                VALUES
                    (:cid, :invId, :fromType, :fromId, :toType, :toId, :trQty, :meterOut, :recMgr, :trDate, :trNotes, :uid)
            ");
            $stmtTr->execute([
                ':cid'      => $clientId,
                ':invId'    => $invId,
                ':fromType' => $fromLocType,
                ':fromId'   => $fromMainId,
                ':toType'   => $toLocType,
                ':toId'     => $toMainId,
                ':trQty'    => $trQty,
                ':meterOut' => $qtyMeterRaw ?: null,
                ':recMgr'   => $recManager,
                ':trDate'   => $transferDate,
                ':trNotes'  => $transferNotes,
                ':uid'      => $userId
            ]);
            $transferId = (int) $conn->lastInsertId();

            // 2. Record TRANSFER_OUT (REDUCE) & TRANSFER_IN (ADD) in tblInventoryRunning
            $stmtRun = $conn->prepare("
                INSERT INTO tblInventoryRunning
                    (clientId, inventoryId, locationType, mainId, movementType, referenceType, referenceId, quantity, balanceBefore, balanceAfter, remarks, addedBy)
                VALUES
                    (:cid, :invId, :locType, :mainId, :movType, :refType, :refId, :qty, :balBefore, :balAfter, :remarks, :uid)
            ");
            $stmtRun->execute([
                ':cid'       => $clientId,
                ':invId'     => $invId,
                ':locType'   => $fromLocType,
                ':mainId'    => $fromMainId,
                ':movType'   => 'REDUCE',
                ':refType'   => 'TRANSFER_OUT',
                ':refId'     => $transferId,
                ':qty'       => $trQty,
                ':balBefore' => $curQty,
                ':balAfter'  => max(0, $curQty - $trQty),
                ':remarks'   => $transferNotes,
                ':uid'       => $userId
            ]);
            $stmtRun->execute([
                ':cid'       => $clientId,
                ':invId'     => $invId,
                ':locType'   => $toLocType,
                ':mainId'    => $toMainId,
                ':movType'   => 'ADD',
                ':refType'   => 'TRANSFER_IN',
                ':refId'     => $transferId,
                ':qty'       => $trQty,
                ':balBefore' => 0,
                ':balAfter'  => $trQty,
                ':remarks'   => $transferNotes,
                ':uid'       => $userId
            ]);

            // 3. Update master snapshot location
            $stmtUpd = $conn->prepare("
                UPDATE tblInventory
                SET locationType = :locType, mainId = :mainId, modifiedBy = :uid, dateModified = NOW()
                WHERE inventoryId = :id AND clientId = :cid AND isDeleted = 0
            ");
            $stmtUpd->execute([
                ':locType' => $toLocType,
                ':mainId'  => $toMainId,
                ':uid'     => $userId,
                ':id'      => $invId,
                ':cid'     => $clientId
            ]);

            $conn->commit();
            echo json_encode(['status' => 'success', 'message' => 'Asset / Stock transferred and logged successfully.']);
        } catch (PDOException $e) {
            if ($conn->inTransaction()) $conn->rollBack();
            echo json_encode(['status' => 'warning', 'message' => 'Failed to transfer item: ' . $e->getMessage()]);
        }
        exit;
    }

    if ($action === 'audit') {
        $invId       = isset($_POST['inventoryId']) ? (int) $_POST['inventoryId'] : 0;
        $actualQty   = isset($_POST['actualQuantity']) && $_POST['actualQuantity'] !== '' ? (float) $_POST['actualQuantity'] : null;
        $varCause    = trim($_POST['customVarianceCause'] ?? '') !== '' ? trim($_POST['customVarianceCause']) : trim($_POST['varianceCause'] ?? '');
        if ($varCause === '__other__') $varCause = '';
        $auditDate   = trim($_POST['auditDate'] ?? '') ?: date('Y-m-d');
        $inspectedBy = trim($_POST['inspectedBy'] ?? '') ?: null;
        $audNotes    = trim($_POST['auditNotes'] ?? '') ?: null;

        if ($invId <= 0 || $actualQty === null) {
            echo json_encode(['status' => 'warning', 'message' => 'Please select an item and enter the actual count.']);
            exit;
        }

        try {
            $conn->beginTransaction();

            $stmtCur = $conn->prepare("
                SELECT locationType, mainId, quantity, unitCost
                FROM tblInventory
                WHERE inventoryId = :id AND clientId = :cid AND isDeleted = 0
                LIMIT 1
            ");
            $stmtCur->execute([':id' => $invId, ':cid' => $clientId]);
            $curRow = $stmtCur->fetch(PDO::FETCH_ASSOC);
            if (!$curRow) {
                $conn->rollBack();
                echo json_encode(['status' => 'warning', 'message' => 'Inventory item not found.']);
                exit;
            }

            $sysQty   = (float) $curRow['quantity'];
            $unitCost = (float) $curRow['unitCost'];
            $varQty   = $actualQty - $sysQty;
            $varVal   = abs($varQty) * $unitCost;

            // 1. Insert into tblInventoryAudit
            $stmtAud = $conn->prepare("
                INSERT INTO tblInventoryAudit
                    (clientId, inventoryId, locationType, mainId, systemQty, actualQty, varianceQty, varianceValue, varianceCause, auditDate, inspectedBy, auditRemarks, addedBy)
                VALUES
                    (:cid, :invId, :locType, :mainId, :sysQty, :actQty, :varQty, :varVal, :varCause, :audDate, :inspBy, :audNotes, :uid)
            ");
            $stmtAud->execute([
                ':cid'      => $clientId,
                ':invId'    => $invId,
                ':locType'  => $curRow['locationType'],
                ':mainId'   => $curRow['mainId'],
                ':sysQty'   => $sysQty,
                ':actQty'   => $actualQty,
                ':varQty'   => $varQty,
                ':varVal'   => $varVal,
                ':varCause' => $varCause ?: null,
                ':audDate'  => $auditDate,
                ':inspBy'   => $inspectedBy,
                ':audNotes' => $audNotes,
                ':uid'      => $userId
            ]);
            $auditId = (int) $conn->lastInsertId();

            // 2. If variance != 0, record ADD or REDUCE in tblInventoryRunning
            if (abs($varQty) > 0.0001) {
                $stmtRun = $conn->prepare("
                    INSERT INTO tblInventoryRunning
                        (clientId, inventoryId, locationType, mainId, movementType, referenceType, referenceId, quantity, balanceBefore, balanceAfter, remarks, addedBy)
                    VALUES
                        (:cid, :invId, :locType, :mainId, :movType, 'AUDIT', :refId, :qty, :balBefore, :balAfter, :remarks, :uid)
                ");
                $stmtRun->execute([
                    ':cid'       => $clientId,
                    ':invId'     => $invId,
                    ':locType'   => $curRow['locationType'],
                    ':mainId'    => $curRow['mainId'],
                    ':movType'   => $varQty > 0 ? 'ADD' : 'REDUCE',
                    ':refId'     => $auditId,
                    ':qty'       => abs($varQty),
                    ':balBefore' => $sysQty,
                    ':balAfter'  => $actualQty,
                    ':remarks'   => $varCause ?: $audNotes,
                    ':uid'       => $userId
                ]);
            }

            // 3. Update master snapshot quantity
            $stmtUpd = $conn->prepare("
                UPDATE tblInventory
                SET quantity = :qty,
                    modifiedBy = :uid,
                    dateModified = NOW()
                WHERE inventoryId = :id AND clientId = :cid AND isDeleted = 0
            ");
            $stmtUpd->execute([
                ':qty' => $actualQty,
                ':uid' => $userId,
                ':id'  => $invId,
                ':cid' => $clientId
            ]);

            $conn->commit();
            echo json_encode(['status' => 'success', 'message' => 'Stock audit recorded and running balance updated.']);
        } catch (PDOException $e) {
            if ($conn->inTransaction()) $conn->rollBack();
            echo json_encode(['status' => 'warning', 'message' => 'Failed to save audit: ' . $e->getMessage()]);
        }
        exit;
    }

    // Add item
    $category = trim($_POST['category'] ?? '');
    $prefixMap = [
        'Tractors & Fleet' => 'FLT',
        'Implements'       => 'IMP',
        'Spare Parts'      => 'PRT',
        'Warehouse Stock'  => 'WH'
    ];

    if (!isset($prefixMap[$category])) {
        echo json_encode(['status' => 'warning', 'message' => 'Please select a valid category.']);
        exit;
    }

    $itemName     = '';
    $codeNumber   = null;
    $locationType = 'farm';
    $mainId       = null;
    $quantity     = 1.00;
    $unitCost     = 0.00;
    $reorderPoint = null;
    $status       = null;
    $notes        = null;
    $extra        = [];

    if ($category === 'Tractors & Fleet') {
        $itemName     = trim($_POST['assetName'] ?? '');
        $codeNumber   = trim($_POST['plateSerialNo'] ?? '') ?: null;
        $locationType = ($_POST['fleetLocType'] ?? 'farm') === 'bodega' ? 'bodega' : 'farm';
        $mainId       = ($_POST['assignedFarm'] ?? '') !== '' ? (int) $_POST['assignedFarm'] : null;
        $quantity     = 1.00;
        $unitCost     = ($_POST['acquisitionValue'] ?? '') !== '' ? (float) $_POST['acquisitionValue'] : 0.00;
        $status       = trim($_POST['operationStatus'] ?? '') ?: 'Operational';
        $notes        = trim($_POST['specification'] ?? '') ?: null;
        $extra        = [
            'currentMeter'       => trim($_POST['currentMeter'] ?? '') ?: null,
            'nextServiceTrigger' => trim($_POST['nextServiceTrigger'] ?? '') ?: null
        ];
    } elseif ($category === 'Implements') {
        $itemName     = trim($_POST['implementName'] ?? '');
        $codeNumber   = trim($_POST['implementSerial'] ?? '') ?: null;
        $locationType = ($_POST['implLocType'] ?? 'farm') === 'bodega' ? 'bodega' : 'farm';
        $mainId       = ($_POST['implementFarm'] ?? '') !== '' ? (int) $_POST['implementFarm'] : null;
        $quantity     = 1.00;
        $unitCost     = ($_POST['implementValue'] ?? '') !== '' ? (float) $_POST['implementValue'] : 0.00;
        $status       = trim($_POST['implementStatus'] ?? '') ?: 'Ready / Available';
        $notes        = trim($_POST['implementNotes'] ?? '') ?: null;
        $hitch        = trim($_POST['customImplementHitch'] ?? '') !== ''
            ? trim($_POST['customImplementHitch'])
            : trim($_POST['implementHitch'] ?? '');
        if ($hitch === '__other__') $hitch = '';
        $extra        = [
            'compatibleTractor'  => $hitch ?: null,
            'nextServiceTrigger' => trim($_POST['implementTrigger'] ?? '') ?: null
        ];
    } elseif ($category === 'Spare Parts') {
        $itemName     = trim($_POST['partName'] ?? '');
        $codeNumber   = trim($_POST['partOemNumber'] ?? '') ?: null;
        $locationType = ($_POST['partLocType'] ?? 'farm') === 'bodega' ? 'bodega' : 'farm';
        $mainId       = ($_POST['partLocation'] ?? '') !== '' ? (int) $_POST['partLocation'] : null;
        $quantity     = ($_POST['partQuantity'] ?? '') !== '' ? (float) $_POST['partQuantity'] : 0.00;
        $unitCost     = ($_POST['partUnitCost'] ?? '') !== '' ? (float) $_POST['partUnitCost'] : 0.00;
        $reorderPoint = ($_POST['partReorderPoint'] ?? '') !== '' ? (int) $_POST['partReorderPoint'] : null;
        $status       = trim($_POST['partStatus'] ?? '') ?: 'In Stock';
        $notes        = trim($_POST['partNotes'] ?? '') ?: null;
    } elseif ($category === 'Warehouse Stock') {
        $itemName     = trim($_POST['materialName'] ?? '');
        $codeNumber   = trim($_POST['batchRegNo'] ?? '') ?: null;
        $locationType = ($_POST['whLocType'] ?? 'bodega') === 'farm' ? 'farm' : 'bodega';
        $mainId       = ($_POST['warehouseLocation'] ?? '') !== '' ? (int) $_POST['warehouseLocation'] : null;
        $quantity     = ($_POST['currentStock'] ?? '') !== '' ? (float) $_POST['currentStock'] : 0.00;
        $unitCost     = ($_POST['warehouseUnitCost'] ?? '') !== '' ? (float) $_POST['warehouseUnitCost'] : 0.00;
        $reorderPoint = ($_POST['reorderExpiryAlert'] ?? '') !== '' ? (int) $_POST['reorderExpiryAlert'] : null;
        $status       = trim($_POST['warehouseStatus'] ?? '') ?: 'In Stock';
        $notes        = trim($_POST['supplierNotes'] ?? '') ?: null;
    }

    if ($itemName === '') {
        echo json_encode(['status' => 'warning', 'message' => 'Item / Asset Name is required.']);
        exit;
    }

    try {
        // Generate next inventoryNumber for this category & client (e.g. FLT-001)
        $prefix = $prefixMap[$category];
        $stmtCnt = $conn->prepare("
            SELECT COUNT(*)
            FROM tblInventory
            WHERE clientId = :cid AND category = :cat
        ");
        $stmtCnt->execute([':cid' => $clientId, ':cat' => $category]);
        $nextSeq = ((int) $stmtCnt->fetchColumn()) + 1;
        $inventoryNumber = $prefix . '-' . str_pad((string) $nextSeq, 3, '0', STR_PAD_LEFT);

        $conn->beginTransaction();

        $stmtIns = $conn->prepare("
            INSERT INTO tblInventory
                (clientId, inventoryNumber, category, itemName, codeNumber, locationType, mainId, quantity, unitCost, reorderPoint, status, notes, extraDetails, addedBy)
            VALUES
                (:clientId, :inventoryNumber, :category, :itemName, :codeNumber, :locationType, :mainId, :quantity, :unitCost, :reorderPoint, :status, :notes, :extraDetails, :addedBy)
        ");

        $stmtIns->execute([
            ':clientId'        => $clientId,
            ':inventoryNumber' => $inventoryNumber,
            ':category'        => $category,
            ':itemName'        => $itemName,
            ':codeNumber'      => $codeNumber,
            ':locationType'    => $locationType,
            ':mainId'          => $mainId,
            ':quantity'        => $quantity,
            ':unitCost'        => $unitCost,
            ':reorderPoint'    => $reorderPoint,
            ':status'          => $status,
            ':notes'           => $notes,
            ':extraDetails'    => !empty($extra) ? json_encode($extra) : null,
            ':addedBy'         => $userId
        ]);
        $newInvId = (int) $conn->lastInsertId();

        // Opening balance in tblInventoryRunning
        $stmtRunInit = $conn->prepare("
            INSERT INTO tblInventoryRunning
                (clientId, inventoryId, locationType, mainId, movementType, referenceType, quantity, balanceBefore, balanceAfter, remarks, addedBy)
            VALUES
                (:cid, :invId, :locType, :mainId, 'ADD', 'INITIAL', :qty, 0, :balAfter, 'Initial stock entry', :uid)
        ");
        $stmtRunInit->execute([
            ':cid'      => $clientId,
            ':invId'    => $newInvId,
            ':locType'  => $locationType,
            ':mainId'   => $mainId,
            ':qty'      => $quantity,
            ':balAfter' => $quantity,
            ':uid'      => $userId
        ]);

        $conn->commit();

        echo json_encode([
            'status'          => 'success',
            'message'         => $itemName . ' (' . $inventoryNumber . ') added successfully.',
            'inventoryNumber' => $inventoryNumber
        ]);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'warning', 'message' => 'Failed to save item: ' . $e->getMessage()]);
    }
    exit;
}

echo json_encode(['status' => 'warning', 'message' => 'Invalid request method.']);
