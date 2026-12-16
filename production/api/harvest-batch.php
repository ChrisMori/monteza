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

// Ensure table exists
try {
    $conn->exec("
        CREATE TABLE IF NOT EXISTS `tblHarvestBatch` (
            `batchId` int(11) NOT NULL AUTO_INCREMENT,
            `clientId` int(11) NOT NULL DEFAULT 0,
            `batchCode` varchar(50) NOT NULL,
            `dateLogged` date NOT NULL,
            `cropYear` varchar(20) DEFAULT NULL,
            `fieldId` int(11) DEFAULT NULL,
            `farmName` varchar(150) DEFAULT NULL,
            `fieldNum` varchar(50) DEFAULT NULL,
            `variety` varchar(100) DEFAULT NULL,
            `areaCut` decimal(10,2) NOT NULL DEFAULT 0.00,
            `haulerTruckCount` varchar(100) DEFAULT NULL,
            `millDestination` varchar(150) DEFAULT NULL,
            `estimatedTonnage` decimal(12,2) NOT NULL DEFAULT 0.00,
            `scaleTicketTonnage` decimal(12,2) NOT NULL DEFAULT 0.00,
            `millRecovery` decimal(8,3) NOT NULL DEFAULT 0.000,
            `totalSugarProduced` decimal(12,2) NOT NULL DEFAULT 0.00,
            `planterSplitQuedan` decimal(12,2) NOT NULL DEFAULT 0.00,
            `centralShareQuedan` decimal(12,2) NOT NULL DEFAULT 0.00,
            `molassesProduced` decimal(12,2) NOT NULL DEFAULT 0.00,
            `notes` text DEFAULT NULL,
            `dateAdded` datetime NOT NULL DEFAULT current_timestamp(),
            `addedBy` int(11) DEFAULT NULL,
            `dateModified` datetime DEFAULT NULL ON UPDATE current_timestamp(),
            `modifiedBy` int(11) DEFAULT NULL,
            `dateDeleted` datetime DEFAULT NULL,
            `deletedBy` int(11) DEFAULT NULL,
            `isDeleted` tinyint(1) NOT NULL DEFAULT 0,
            PRIMARY KEY (`batchId`),
            KEY `idx_harvest_client` (`clientId`, `isDeleted`),
            KEY `idx_harvest_field` (`fieldId`),
            KEY `idx_harvest_cropyear` (`cropYear`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
} catch (PDOException $e) {
    // Table may already exist
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $cropYear = trim($_GET['cropYear'] ?? '');
    $farmName = trim($_GET['farmName'] ?? '');
    $search   = trim($_GET['search'] ?? '');

    try {
        $where = "clientId = :cid AND isDeleted = 0";
        $params = [':cid' => $clientId];

        if ($cropYear !== '' && $cropYear !== 'all') {
            $where .= " AND cropYear = :cropYear";
            $params[':cropYear'] = $cropYear;
        }
        if ($farmName !== '' && $farmName !== 'all') {
            $where .= " AND farmName = :farmName";
            $params[':farmName'] = $farmName;
        }
        if ($search !== '') {
            $where .= " AND (batchCode LIKE :q OR farmName LIKE :q OR fieldNum LIKE :q OR variety LIKE :q OR millDestination LIKE :q)";
            $params[':q'] = '%' . $search . '%';
        }

        $stmt = $conn->prepare("
            SELECT *
            FROM tblHarvestBatch
            WHERE $where
            ORDER BY dateLogged DESC, batchId DESC
        ");
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Compute KPIs & variety breakdown
        $totalCane = 0.0;
        $totalArea = 0.0;
        $totalSugar = 0.0;
        $planterQuedan = 0.0;
        $centralQuedan = 0.0;
        $molassesTotal = 0.0;
        $varietyMap = [];

        foreach ($rows as $r) {
            $tc = (float) $r['scaleTicketTonnage'];
            if ($tc <= 0) {
                $tc = (float) $r['estimatedTonnage'];
            }
            $area = (float) $r['areaCut'];
            $sugar = (float) $r['totalSugarProduced'];
            $planter = (float) $r['planterSplitQuedan'];
            $central = (float) $r['centralShareQuedan'];
            $molasses = (float) $r['molassesProduced'];

            $totalCane += $tc;
            $totalArea += $area;
            $totalSugar += $sugar;
            $planterQuedan += $planter;
            $centralQuedan += $central;
            $molassesTotal += $molasses;

            $vName = trim((string) ($r['variety'] ?: 'Unspecified'));
            if (!isset($varietyMap[$vName])) {
                $varietyMap[$vName] = ['variety' => $vName, 'tonnage' => 0.0, 'area' => 0.0, 'yield' => 0.0];
            }
            $varietyMap[$vName]['tonnage'] += $tc;
            $varietyMap[$vName]['area'] += $area;
        }

        $varietyBreakdown = [];
        foreach ($varietyMap as $v) {
            $v['yield'] = $v['area'] > 0 ? round($v['tonnage'] / $v['area'], 1) : 0.0;
            $varietyBreakdown[] = $v;
        }
        usort($varietyBreakdown, function ($a, $b) {
            return $b['yield'] <=> $a['yield'];
        });

        $avgYield = $totalArea > 0 ? round($totalCane / $totalArea, 1) : 0.0;
        $avgRecovery = $totalCane > 0 ? round($totalSugar / $totalCane, 2) : 0.0;

        // Next auto-generated batch code
        $year = date('Y');
        $stmtNext = $conn->prepare("
            SELECT COUNT(*) AS cnt
            FROM tblHarvestBatch
            WHERE clientId = :cid AND batchCode LIKE :prefix
        ");
        $stmtNext->execute([':cid' => $clientId, ':prefix' => "B-$year-%"]);
        $nextNum = ((int) $stmtNext->fetchColumn()) + 1;
        $nextBatchCode = sprintf("B-%s-%02d", $year, $nextNum);

        echo json_encode([
            'status' => 'success',
            'data' => $rows,
            'kpis' => [
                'totalCaneHarvested' => round($totalCane, 1),
                'totalArea'          => round($totalArea, 2),
                'avgYield'           => $avgYield,
                'avgSugarRecovery'   => $avgRecovery,
                'totalSugarProduced' => round($totalSugar, 1),
                'planterNetQuedan'   => round($planterQuedan, 1),
                'centralShareQuedan' => round($centralQuedan, 1),
                'molassesProduced'   => round($molassesTotal, 1),
                'batchCount'         => count($rows),
            ],
            'varietyBreakdown' => $varietyBreakdown,
            'nextBatchCode'    => $nextBatchCode,
        ]);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'warning', 'message' => 'Failed to load harvest batches.']);
    }
    exit;
}

if ($method === 'POST') {
    $action = trim($_POST['action'] ?? 'add');

    if ($action === 'delete') {
        $batchId = (int) ($_POST['batchId'] ?? 0);
        if ($batchId <= 0) {
            echo json_encode(['status' => 'warning', 'message' => 'Invalid Batch ID.']);
            exit;
        }
        try {
            $stmt = $conn->prepare("
                UPDATE tblHarvestBatch
                SET isDeleted = 1, deletedBy = :uid, dateDeleted = NOW()
                WHERE batchId = :id AND clientId = :cid AND isDeleted = 0
            ");
            $stmt->execute([':uid' => $userId, ':id' => $batchId, ':cid' => $clientId]);
            echo json_encode(['status' => 'success', 'message' => 'Harvest batch deleted successfully.']);
        } catch (PDOException $e) {
            echo json_encode(['status' => 'warning', 'message' => 'Failed to delete harvest batch.']);
        }
        exit;
    }

    $batchId            = (int) ($_POST['batchId'] ?? 0);
    $batchCode          = trim($_POST['batchCode'] ?? '');
    $dateLogged         = trim($_POST['dateLogged'] ?? date('Y-m-d'));
    $cropYear           = trim($_POST['cropYear'] ?? '');
    $fieldId            = isset($_POST['fieldId']) && $_POST['fieldId'] !== '' ? (int) $_POST['fieldId'] : null;
    $farmName           = trim($_POST['farmName'] ?? '');
    $fieldNum           = trim($_POST['fieldNum'] ?? '');
    $variety            = trim($_POST['variety'] ?? '');
    if ($variety === '__other__') {
        $variety = trim($_POST['custom_variety'] ?? '');
    }
    $areaCut            = (float) ($_POST['areaCut'] ?? 0);
    $haulerTruckCount   = trim($_POST['haulerTruckCount'] ?? '');
    $millDestination    = trim($_POST['millDestination'] ?? '');
    if ($millDestination === '__other__') {
        $millDestination = trim($_POST['custom_millDestination'] ?? '');
    }
    $estimatedTonnage   = (float) ($_POST['estimatedTonnage'] ?? 0);
    $scaleTicketTonnage = (float) ($_POST['scaleTicketTonnage'] ?? 0);
    $millRecovery       = (float) ($_POST['millRecovery'] ?? 0);
    $notes              = trim($_POST['notes'] ?? '');

    if ($batchCode === '') {
        $year = date('Y');
        $stmtNext = $conn->prepare("SELECT COUNT(*) FROM tblHarvestBatch WHERE clientId = :cid AND batchCode LIKE :prefix");
        $stmtNext->execute([':cid' => $clientId, ':prefix' => "B-$year-%"]);
        $batchCode = sprintf("B-%s-%02d", $year, ((int) $stmtNext->fetchColumn()) + 1);
    }

    if ($fieldId !== null && ($farmName === '' || $fieldNum === '')) {
        $stmtF = $conn->prepare("SELECT farmName, fieldNum, fieldVariety, fieldArea, cropStage FROM tblField WHERE fieldId = :fid LIMIT 1");
        $stmtF->execute([':fid' => $fieldId]);
        $fRow = $stmtF->fetch(PDO::FETCH_ASSOC);
        if ($fRow) {
            if ($farmName === '') $farmName = $fRow['farmName'];
            if ($fieldNum === '') $fieldNum = $fRow['fieldNum'];
            if ($variety === '') $variety = $fRow['fieldVariety'];
            if ($areaCut <= 0) $areaCut = (float) $fRow['fieldArea'];
            if ($cropYear === '' && !empty($fRow['cropStage'])) {
                $cs = json_decode($fRow['cropStage'], true);
                if (is_array($cs) && !empty($cs['cropYear'])) {
                    $cropYear = $cs['cropYear'];
                }
            }
        }
    }

    if ($cropYear === '') {
        $y = (int) date('Y', strtotime($dateLogged ?: 'now'));
        $cropYear = ($y - 1) . '-' . $y;
    }

    if ($farmName === '' && $fieldId === null) {
        echo json_encode(['status' => 'warning', 'message' => 'Please select a Source Farm & Field Block.']);
        exit;
    }

    $effectiveTonnage   = $scaleTicketTonnage > 0 ? $scaleTicketTonnage : $estimatedTonnage;
    $totalSugarProduced = round($effectiveTonnage * $millRecovery, 2);
    $planterSplitQuedan = round($totalSugarProduced * 0.70, 2);
    $centralShareQuedan = round($totalSugarProduced * 0.30, 2);
    // Standard molasses yield estimate (~3.5% of cane tonnage) unless explicitly provided
    $molassesProduced   = isset($_POST['molassesProduced']) && $_POST['molassesProduced'] !== ''
        ? (float) $_POST['molassesProduced']
        : round($effectiveTonnage * 0.035, 2);

    try {
        if ($action === 'edit' && $batchId > 0) {
            $stmt = $conn->prepare("
                UPDATE tblHarvestBatch SET
                    batchCode = :batchCode,
                    dateLogged = :dateLogged,
                    cropYear = :cropYear,
                    fieldId = :fieldId,
                    farmName = :farmName,
                    fieldNum = :fieldNum,
                    variety = :variety,
                    areaCut = :areaCut,
                    haulerTruckCount = :haulerTruckCount,
                    millDestination = :millDestination,
                    estimatedTonnage = :estimatedTonnage,
                    scaleTicketTonnage = :scaleTicketTonnage,
                    millRecovery = :millRecovery,
                    totalSugarProduced = :totalSugarProduced,
                    planterSplitQuedan = :planterSplitQuedan,
                    centralShareQuedan = :centralShareQuedan,
                    molassesProduced = :molassesProduced,
                    notes = :notes,
                    modifiedBy = :uid
                WHERE batchId = :batchId AND clientId = :cid AND isDeleted = 0
            ");
            $stmt->execute([
                ':batchCode'          => $batchCode,
                ':dateLogged'         => $dateLogged,
                ':cropYear'           => $cropYear,
                ':fieldId'            => $fieldId,
                ':farmName'           => $farmName,
                ':fieldNum'           => $fieldNum,
                ':variety'            => $variety,
                ':areaCut'            => $areaCut,
                ':haulerTruckCount'   => $haulerTruckCount,
                ':millDestination'    => $millDestination,
                ':estimatedTonnage'   => $estimatedTonnage,
                ':scaleTicketTonnage' => $scaleTicketTonnage,
                ':millRecovery'       => $millRecovery,
                ':totalSugarProduced' => $totalSugarProduced,
                ':planterSplitQuedan' => $planterSplitQuedan,
                ':centralShareQuedan' => $centralShareQuedan,
                ':molassesProduced'   => $molassesProduced,
                ':notes'              => $notes,
                ':uid'                => $userId,
                ':batchId'            => $batchId,
                ':cid'                => $clientId,
            ]);
            echo json_encode(['status' => 'success', 'message' => 'Harvest batch updated successfully.']);
        } else {
            $stmt = $conn->prepare("
                INSERT INTO tblHarvestBatch (
                    clientId, batchCode, dateLogged, cropYear, fieldId, farmName, fieldNum,
                    variety, areaCut, haulerTruckCount, millDestination,
                    estimatedTonnage, scaleTicketTonnage, millRecovery,
                    totalSugarProduced, planterSplitQuedan, centralShareQuedan,
                    molassesProduced, notes, addedBy
                ) VALUES (
                    :cid, :batchCode, :dateLogged, :cropYear, :fieldId, :farmName, :fieldNum,
                    :variety, :areaCut, :haulerTruckCount, :millDestination,
                    :estimatedTonnage, :scaleTicketTonnage, :millRecovery,
                    :totalSugarProduced, :planterSplitQuedan, :centralShareQuedan,
                    :molassesProduced, :notes, :uid
                )
            ");
            $stmt->execute([
                ':cid'                => $clientId,
                ':batchCode'          => $batchCode,
                ':dateLogged'         => $dateLogged,
                ':cropYear'           => $cropYear,
                ':fieldId'            => $fieldId,
                ':farmName'           => $farmName,
                ':fieldNum'           => $fieldNum,
                ':variety'            => $variety,
                ':areaCut'            => $areaCut,
                ':haulerTruckCount'   => $haulerTruckCount,
                ':millDestination'    => $millDestination,
                ':estimatedTonnage'   => $estimatedTonnage,
                ':scaleTicketTonnage' => $scaleTicketTonnage,
                ':millRecovery'       => $millRecovery,
                ':totalSugarProduced' => $totalSugarProduced,
                ':planterSplitQuedan' => $planterSplitQuedan,
                ':centralShareQuedan' => $centralShareQuedan,
                ':molassesProduced'   => $molassesProduced,
                ':notes'              => $notes,
                ':uid'                => $userId,
            ]);
            echo json_encode([
                'status'  => 'success',
                'message' => 'Harvest batch logged successfully.',
                'batchId' => (int) $conn->lastInsertId(),
            ]);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'warning', 'message' => 'Failed to save harvest batch.']);
    }
    exit;
}

echo json_encode(['status' => 'warning', 'message' => 'Method not allowed.']);
