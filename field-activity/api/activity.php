<?php
header('Content-Type: application/json');

require_once '../../general-library/database.php';
require_once '../../include/config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'warning', 'message' => 'Unauthorized. Please log in again.']);
    exit;
}

$userId = (int) $_SESSION['user_id'];
$stmtUser = $conn->prepare("SELECT clientId FROM tblUser WHERE userId = :uid LIMIT 1");
$stmtUser->execute([':uid' => $userId]);
$uRow = $stmtUser->fetch(PDO::FETCH_ASSOC);
$clientId = isset($uRow['clientId']) && $uRow['clientId'] !== null ? (int) $uRow['clientId'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $stmt = $conn->prepare("
            SELECT a.*, f.fieldNum, f.fieldArea, f.cropStage, c.crewName
            FROM tblFieldActivity a
            LEFT JOIN tblField f ON f.fieldId = a.fieldId
            LEFT JOIN tblCrew c ON c.crewId = a.crewId
            WHERE a.clientId = :cid AND a.isDeleted = 0
            ORDER BY COALESCE(a.activityDate, DATE(a.dateAdded)) DESC, a.activityId DESC
        ");
        $stmt->execute([':cid' => $clientId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $invMap = [];
        try {
            $stmtInv = $conn->prepare("SELECT inventoryId, inventoryNumber, itemName, category, unitCost FROM tblInventory WHERE clientId = :cid AND isDeleted = 0");
            $stmtInv->execute([':cid' => $clientId]);
            foreach ($stmtInv->fetchAll(PDO::FETCH_ASSOC) as $ir) {
                $invMap[(string) $ir['inventoryId']] = $ir;
            }
        } catch (PDOException $e) {}

        echo json_encode(['status' => 'success', 'data' => $rows, 'inventoryMap' => $invMap]);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'warning', 'message' => 'Failed to load activities: ' . $e->getMessage()]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'warning', 'message' => 'Invalid request method.']);
    exit;
}

$action = trim($_POST['action'] ?? 'add');

if ($action === 'delete') {
    $activityId = (int) ($_POST['activityId'] ?? 0);
    if ($activityId <= 0) {
        echo json_encode(['status' => 'warning', 'message' => 'Invalid activity ID.']);
        exit;
    }
    try {
        $stmt = $conn->prepare("UPDATE tblFieldActivity SET isDeleted = 1, dateDeleted = NOW(), deletedBy = :uid WHERE activityId = :id AND clientId = :cid");
        $stmt->execute([':uid' => $userId, ':id' => $activityId, ':cid' => $clientId]);
        echo json_encode(['status' => 'success', 'message' => 'Activity deleted successfully.']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'warning', 'message' => 'Failed to delete activity: ' . $e->getMessage()]);
    }
    exit;
}

// Add new field activity
$customType   = trim($_POST['customActivityType'] ?? '');
$activityType = $customType !== '' ? $customType : trim($_POST['activityType'] ?? '');
if ($activityType === '__other__') $activityType = '';

$farmName     = trim($_POST['farmName'] ?? '') ?: null;
$fieldId      = ($_POST['fieldId'] ?? '') !== '' ? (int) $_POST['fieldId'] : null;
$activityDate = trim($_POST['activityDate'] ?? '') ?: null;
$areaCovered  = ($_POST['areaCovered'] ?? '') !== '' ? (float) $_POST['areaCovered'] : null;
$status       = trim($_POST['status'] ?? '') ?: 'Pending';
$leadBy       = trim($_POST['leadBy'] ?? '') ?: null;
$crewId       = ($_POST['crewId'] ?? '') !== '' ? (int) $_POST['crewId'] : null;
$remarks      = trim($_POST['remarks'] ?? '') ?: null;

if ($activityType === '') {
    echo json_encode(['status' => 'warning', 'message' => 'Please select or enter an Activity Type.']);
    exit;
}

// Parse repeatable input stocks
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

// Parse repeatable equipment IDs
$equipRaw = isset($_POST['equipmentIds']) && is_array($_POST['equipmentIds']) ? $_POST['equipmentIds'] : [];
$equipmentIds = [];
foreach ($equipRaw as $eid) {
    $eidInt = (int) $eid;
    if ($eidInt > 0 && !in_array($eidInt, $equipmentIds, true)) {
        $equipmentIds[] = $eidInt;
    }
}

try {
    $conn->beginTransaction();

    $stmt = $conn->prepare("
        INSERT INTO tblFieldActivity
            (clientId, activityType, farmName, fieldId, activityDate, areaCovered, status, inputStocks, equipmentIds, leadBy, crewId, remarks, addedBy)
        VALUES
            (:cid, :activityType, :farmName, :fieldId, :activityDate, :areaCovered, :status, :inputStocks, :equipmentIds, :leadBy, :crewId, :remarks, :uid)
    ");
    $stmt->execute([
        ':cid'          => $clientId,
        ':activityType' => $activityType,
        ':farmName'     => $farmName,
        ':fieldId'      => $fieldId,
        ':activityDate' => $activityDate,
        ':areaCovered'  => $areaCovered,
        ':status'       => $status,
        ':inputStocks'  => !empty($inputStocks) ? json_encode($inputStocks) : null,
        ':equipmentIds' => !empty($equipmentIds) ? json_encode($equipmentIds) : null,
        ':leadBy'       => $leadBy,
        ':crewId'       => $crewId,
        ':remarks'      => $remarks,
        ':uid'          => $userId
    ]);
    $activityId = (int) $conn->lastInsertId();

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
                        VALUES (:cid, :iid, 'reduced', :chg, :bal, 'field_activity', :refId, :rem, :uid)
                    ");
                    $stmtRun->execute([
                        ':cid'   => $clientId,
                        ':iid'   => $st['inventoryId'],
                        ':chg'   => -$st['qty'],
                        ':bal'   => $newQty,
                        ':refId' => $activityId,
                        ':rem'   => 'Used in Field Activity: ' . $activityType,
                        ':uid'   => $userId
                    ]);
                } catch (PDOException $e) {}
            }
        }
    }

    $conn->commit();
    echo json_encode([
        'status'     => 'success',
        'message'    => 'Field activity saved successfully.',
        'activityId' => $activityId
    ]);
} catch (PDOException $e) {
    if ($conn->inTransaction()) $conn->rollBack();
    echo json_encode(['status' => 'warning', 'message' => 'Failed to save activity: ' . $e->getMessage()]);
}
