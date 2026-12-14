<?php
header('Content-Type: application/json');

require_once '../../general-library/database.php';
require_once '../../include/config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'warning', 'message' => 'Unauthorized. Please log in again.']);
    exit;
}

$userId = (int) $_SESSION['user_id'];
$stmtU = $conn->prepare("SELECT clientId FROM tblUser WHERE userId = :uid LIMIT 1");
$stmtU->execute([':uid' => $userId]);
$uRow = $stmtU->fetch(PDO::FETCH_ASSOC);
$clientId = isset($uRow['clientId']) && $uRow['clientId'] !== null ? (int) $uRow['clientId'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $stmt = $conn->prepare("
            SELECT *
            FROM tblCropOperation
            WHERE clientId = :cid AND isDeleted = 0
            ORDER BY COALESCE(targetStartDate, DATE(dateAdded)) DESC, operationId DESC
        ");
        $stmt->execute([':cid' => $clientId]);
        echo json_encode(['status' => 'success', 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'warning', 'message' => 'Failed to load operations: ' . $e->getMessage()]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'warning', 'message' => 'Invalid request method.']);
    exit;
}

$action = trim($_POST['action'] ?? 'add');

if ($action === 'delete') {
    $opId = (int) ($_POST['operationId'] ?? 0);
    if ($opId <= 0) {
        echo json_encode(['status' => 'warning', 'message' => 'Invalid operation ID.']);
        exit;
    }
    try {
        $stmt = $conn->prepare("UPDATE tblCropOperation SET isDeleted = 1, dateDeleted = NOW(), deletedBy = :uid WHERE operationId = :id AND clientId = :cid");
        $stmt->execute([':uid' => $userId, ':id' => $opId, ':cid' => $clientId]);
        echo json_encode(['status' => 'success', 'message' => 'Operation deleted successfully.']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'warning', 'message' => 'Failed to delete operation: ' . $e->getMessage()]);
    }
    exit;
}

$customOpType  = trim($_POST['customOperationType'] ?? '');
$operationType = $customOpType !== '' ? $customOpType : trim($_POST['operationType'] ?? '');
if ($operationType === '__other__') $operationType = '';

if ($customOpType !== '') {
    try {
        $stmtChkOt = $conn->prepare("SELECT operationTypeId FROM tblOperationType WHERE operationTypeName = :name AND (isDefault = 1 OR clientId = :cid) AND isDeleted = 0 LIMIT 1");
        $stmtChkOt->execute([':name' => $customOpType, ':cid' => $clientId]);
        if (!$stmtChkOt->fetch(PDO::FETCH_ASSOC)) {
            $stmtInsOt = $conn->prepare("INSERT INTO tblOperationType (clientId, operationTypeName, isDefault, addedBy) VALUES (:cid, :name, 0, :uid)");
            $stmtInsOt->execute([':cid' => $clientId, ':name' => $customOpType, ':uid' => $userId]);
        }
    } catch (PDOException $e) {}
}
$operationName   = trim($_POST['operationName'] ?? '') ?: null;
$targetStartDate = trim($_POST['targetStartDate'] ?? '') ?: null;
$durationDays    = max(1, (int) ($_POST['durationDays'] ?? 1));
$assignedTo      = trim($_POST['assignedTo'] ?? '') ?: null;
$priority        = trim($_POST['priority'] ?? '') ?: 'Medium';
$requiredLabor   = ($_POST['requiredLabor'] ?? '') !== '' ? (int) $_POST['requiredLabor'] : null;
$estimatedCost   = ($_POST['estimatedCost'] ?? '') !== '' ? (float) preg_replace('/[^0-9.\-]/', '', (string) $_POST['estimatedCost']) : 0.00;

if ($operationType === '') {
    echo json_encode(['status' => 'warning', 'message' => 'Operation Type is required.']);
    exit;
}

// Parse affected fields JSON or array
$affectedFields = [];
if (!empty($_POST['affectedFields'])) {
    $raw = is_array($_POST['affectedFields']) ? $_POST['affectedFields'] : json_decode((string) $_POST['affectedFields'], true);
    if (is_array($raw)) {
        foreach ($raw as $fid) {
            $fi = (int) $fid;
            if ($fi > 0 && !in_array($fi, $affectedFields, true)) $affectedFields[] = $fi;
        }
    }
}

if (empty($affectedFields)) {
    echo json_encode(['status' => 'warning', 'message' => 'Please select at least one affected field.']);
    exit;
}

// Parse input stocks
$stockIds  = isset($_POST['inputStockIds']) && is_array($_POST['inputStockIds']) ? $_POST['inputStockIds'] : [];
$stockQtys = isset($_POST['inputStockQtys']) && is_array($_POST['inputStockQtys']) ? $_POST['inputStockQtys'] : [];
$inputStocks = [];
for ($i = 0; $i < count($stockIds); $i++) {
    $sid = (int) ($stockIds[$i] ?? 0);
    $qty = isset($stockQtys[$i]) && $stockQtys[$i] !== '' ? (float) $stockQtys[$i] : 0;
    if ($sid > 0) {
        $inputStocks[] = ['inventoryId' => $sid, 'qty' => $qty];
    }
}

// Parse equipment IDs
$equipRaw = isset($_POST['equipmentIds']) && is_array($_POST['equipmentIds']) ? $_POST['equipmentIds'] : [];
$equipmentIds = [];
foreach ($equipRaw as $eid) {
    $ei = (int) $eid;
    if ($ei > 0 && !in_array($ei, $equipmentIds, true)) $equipmentIds[] = $ei;
}

try {
    $conn->beginTransaction();

    $stmt = $conn->prepare("
        INSERT INTO tblCropOperation
            (clientId, operationType, operationName, targetStartDate, durationDays, assignedTo, priority, affectedFields, inputStocks, equipmentIds, requiredLabor, estimatedCost, status, addedBy)
        VALUES
            (:cid, :operationType, :operationName, :targetStartDate, :durationDays, :assignedTo, :priority, :affectedFields, :inputStocks, :equipmentIds, :requiredLabor, :estimatedCost, 'Scheduled', :uid)
    ");
    $stmt->execute([
        ':cid'             => $clientId,
        ':operationType'   => $operationType,
        ':operationName'   => $operationName,
        ':targetStartDate' => $targetStartDate,
        ':durationDays'    => $durationDays,
        ':assignedTo'      => $assignedTo,
        ':priority'        => $priority,
        ':affectedFields'  => json_encode($affectedFields),
        ':inputStocks'     => !empty($inputStocks) ? json_encode($inputStocks) : null,
        ':equipmentIds'    => !empty($equipmentIds) ? json_encode($equipmentIds) : null,
        ':requiredLabor'   => $requiredLabor,
        ':estimatedCost'   => $estimatedCost,
        ':uid'             => $userId
    ]);
    $operationId = (int) $conn->lastInsertId();

    // Deduct used input stocks from tblInventory & record in tblInventoryRunning
    foreach ($inputStocks as $st) {
        if ($st['qty'] > 0) {
            $stmtCur = $conn->prepare("SELECT quantity FROM tblInventory WHERE inventoryId = :iid AND clientId = :cid AND isDeleted = 0 LIMIT 1");
            $stmtCur->execute([':iid' => $st['inventoryId'], ':cid' => $clientId]);
            $curRow = $stmtCur->fetch(PDO::FETCH_ASSOC);
            if ($curRow) {
                $prevQty = (float) ($curRow['quantity'] ?? 0);
                $newQty  = max(0, $prevQty - $st['qty']);

                $stmtUpd = $conn->prepare("UPDATE tblInventory SET quantity = :nq, modifiedBy = :uid, dateModified = NOW() WHERE inventoryId = :iid AND clientId = :cid");
                $stmtUpd->execute([':nq' => $newQty, ':uid' => $userId, ':iid' => $st['inventoryId'], ':cid' => $clientId]);

                try {
                    $stmtRun = $conn->prepare("
                        INSERT INTO tblInventoryRunning (clientId, inventoryId, transactionType, quantityChange, runningBalance, referenceType, referenceId, remarks, addedBy)
                        VALUES (:cid, :iid, 'reduced', :chg, :bal, 'crop_operation', :refId, :rem, :uid)
                    ");
                    $stmtRun->execute([
                        ':cid'   => $clientId,
                        ':iid'   => $st['inventoryId'],
                        ':chg'   => -$st['qty'],
                        ':bal'   => $newQty,
                        ':refId' => $operationId,
                        ':rem'   => 'Scheduled in Crop Operation: ' . ($operationName ?: $operationType),
                        ':uid'   => $userId
                    ]);
                } catch (PDOException $e) {}
            }
        }
    }

    $conn->commit();

    echo json_encode([
        'status'      => 'success',
        'message'     => 'Agronomic operation has been scheduled for ' . count($affectedFields) . (count($affectedFields) === 1 ? ' field.' : ' fields.'),
        'operationId' => $operationId
    ]);
} catch (PDOException $e) {
    if ($conn->inTransaction()) $conn->rollBack();
    echo json_encode(['status' => 'warning', 'message' => 'Failed to schedule operation: ' . $e->getMessage()]);
}
