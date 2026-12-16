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
        CREATE TABLE IF NOT EXISTS `tblHaulingTrip` (
            `tripId` int(11) NOT NULL AUTO_INCREMENT,
            `clientId` int(11) NOT NULL DEFAULT 0,
            `tripTicketNo` varchar(50) NOT NULL,
            `dispatchDateTime` datetime NOT NULL,
            `cropYear` varchar(20) DEFAULT NULL,
            `batchId` int(11) DEFAULT NULL,
            `tripOrigin` varchar(180) DEFAULT NULL,
            `variety` varchar(100) DEFAULT NULL,
            `fieldLeader` varchar(150) DEFAULT NULL,
            `haulingContractor` varchar(150) NOT NULL,
            `truckPlateNo` varchar(100) DEFAULT NULL,
            `assignedDriver` varchar(150) DEFAULT NULL,
            `tareWeight` decimal(10,2) NOT NULL DEFAULT 0.00,
            `estGrossLoad` decimal(10,2) NOT NULL DEFAULT 0.00,
            `estNetCane` decimal(10,2) NOT NULL DEFAULT 0.00,
            `millDestination` varchar(150) DEFAULT NULL,
            `waybillCode` varchar(120) DEFAULT NULL,
            `dispatchRemarks` text DEFAULT NULL,
            `tripStatus` varchar(40) NOT NULL DEFAULT 'In Transit to Mill',
            `verifiedDateTime` datetime DEFAULT NULL,
            `verifiedGrossWeight` decimal(10,2) DEFAULT NULL,
            `verifiedTareWeight` decimal(10,2) DEFAULT NULL,
            `verifiedNetWeight` decimal(10,2) DEFAULT NULL,
            `discrepancyTc` decimal(10,2) DEFAULT NULL,
            `verificationStatus` varchar(40) DEFAULT NULL,
            `weighbridgeIntegrated` tinyint(1) NOT NULL DEFAULT 0,
            `ticketImage` varchar(255) DEFAULT NULL,
            `verifiedBy` varchar(150) DEFAULT NULL,
            `verificationNotes` text DEFAULT NULL,
            `dateAdded` datetime NOT NULL DEFAULT current_timestamp(),
            `addedBy` int(11) DEFAULT NULL,
            `dateModified` datetime DEFAULT NULL ON UPDATE current_timestamp(),
            `modifiedBy` int(11) DEFAULT NULL,
            `dateDeleted` datetime DEFAULT NULL,
            `deletedBy` int(11) DEFAULT NULL,
            `isDeleted` tinyint(1) NOT NULL DEFAULT 0,
            PRIMARY KEY (`tripId`),
            KEY `idx_hauling_client` (`clientId`, `isDeleted`),
            KEY `idx_hauling_batch` (`batchId`),
            KEY `idx_hauling_cropyear` (`cropYear`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
} catch (PDOException $e) {
    // Table may already exist
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $cropYear = trim($_GET['cropYear'] ?? '');
    $hauler   = trim($_GET['hauler'] ?? '');
    $search   = trim($_GET['search'] ?? '');

    try {
        $where = "clientId = :cid AND isDeleted = 0";
        $params = [':cid' => $clientId];

        if ($cropYear !== '' && $cropYear !== 'all') {
            $where .= " AND cropYear = :cropYear";
            $params[':cropYear'] = $cropYear;
        }
        if ($hauler !== '' && $hauler !== 'all') {
            $where .= " AND haulingContractor = :hauler";
            $params[':hauler'] = $hauler;
        }
        if ($search !== '') {
            $where .= " AND (tripTicketNo LIKE :q OR haulingContractor LIKE :q OR truckPlateNo LIKE :q OR assignedDriver LIKE :q OR tripOrigin LIKE :q OR millDestination LIKE :q)";
            $params[':q'] = '%' . $search . '%';
        }

        $stmt = $conn->prepare("
            SELECT *
            FROM tblHaulingTrip
            WHERE $where
            ORDER BY dispatchDateTime DESC, tripId DESC
        ");
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $activeTrips = 0;
        $totalGrossTc = 0.0;
        $verifiedTickets = 0;
        $discrepancyAlerts = 0;
        $millMap = [];
        $haulersList = [];

        foreach ($rows as $r) {
            $status = (string) ($r['tripStatus'] ?? '');
            $vStatus = (string) ($r['verificationStatus'] ?? '');

            if ($status !== 'Verified' && $status !== 'Completed') {
                $activeTrips++;
            }
            if ($status === 'Verified' || $vStatus === 'Verified Match') {
                $verifiedTickets++;
            }
            if ($vStatus === 'Minor Discrepancy' || $vStatus === 'Major Mismatch') {
                $discrepancyAlerts++;
            }

            $gross = $r['verifiedGrossWeight'] !== null ? (float) $r['verifiedGrossWeight'] : (float) $r['estGrossLoad'];
            $net   = $r['verifiedNetWeight'] !== null ? (float) $r['verifiedNetWeight'] : (float) $r['estNetCane'];
            $totalGrossTc += $gross;

            $mill = trim((string) ($r['millDestination'] ?: 'Unassigned Mill'));
            if (!isset($millMap[$mill])) {
                $millMap[$mill] = ['mill' => $mill, 'tonnage' => 0.0, 'trips' => 0];
            }
            $millMap[$mill]['tonnage'] += $net;
            $millMap[$mill]['trips'] += 1;

            $h = trim((string) ($r['haulingContractor'] ?? ''));
            if ($h !== '' && !in_array($h, $haulersList, true)) {
                $haulersList[] = $h;
            }
        }

        $millBreakdown = array_values($millMap);
        usort($millBreakdown, function ($a, $b) {
            return $b['tonnage'] <=> $a['tonnage'];
        });
        sort($haulersList);

        // Next auto-generated trip ticket number
        $stmtNext = $conn->prepare("SELECT COUNT(*) FROM tblHaulingTrip WHERE clientId = :cid");
        $stmtNext->execute([':cid' => $clientId]);
        $nextTicketNo = sprintf("T-%05d", 45901 + (int) $stmtNext->fetchColumn());

        echo json_encode([
            'status' => 'success',
            'data'   => $rows,
            'kpis'   => [
                'activeTrips'       => $activeTrips,
                'totalTrips'        => count($rows),
                'grossTonnage'      => round($totalGrossTc, 1),
                'verifiedTickets'   => $verifiedTickets,
                'discrepancyAlerts' => $discrepancyAlerts,
            ],
            'millBreakdown' => $millBreakdown,
            'haulers'       => $haulersList,
            'nextTicketNo'  => $nextTicketNo,
        ]);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'warning', 'message' => 'Failed to load hauling trips.']);
    }
    exit;
}

if ($method === 'POST') {
    $action = trim($_POST['action'] ?? 'dispatch');

    if ($action === 'delete') {
        $tripId = (int) ($_POST['tripId'] ?? 0);
        if ($tripId <= 0) {
            echo json_encode(['status' => 'warning', 'message' => 'Invalid Trip ID.']);
            exit;
        }
        try {
            $stmt = $conn->prepare("
                UPDATE tblHaulingTrip
                SET isDeleted = 1, deletedBy = :uid, dateDeleted = NOW()
                WHERE tripId = :id AND clientId = :cid AND isDeleted = 0
            ");
            $stmt->execute([':uid' => $userId, ':id' => $tripId, ':cid' => $clientId]);
            echo json_encode(['status' => 'success', 'message' => 'Hauling trip deleted successfully.']);
        } catch (PDOException $e) {
            echo json_encode(['status' => 'warning', 'message' => 'Failed to delete hauling trip.']);
        }
        exit;
    }

    if ($action === 'verify') {
        $tripId = (int) ($_POST['tripId'] ?? 0);
        if ($tripId <= 0) {
            echo json_encode(['status' => 'warning', 'message' => 'Please select a Scale Ticket / Trip to verify.']);
            exit;
        }

        $vDate = trim($_POST['verifiedDate'] ?? date('Y-m-d'));
        $vTime = trim($_POST['verifiedTime'] ?? date('H:i'));
        $verifiedDateTime = trim($vDate . ' ' . ($vTime ?: '00:00') . ':00');

        $vGross = (float) ($_POST['verifiedGrossWeight'] ?? 0);
        $vTare  = (float) ($_POST['verifiedTareWeight'] ?? 0);
        $vNet   = max(0, round($vGross - $vTare, 2));

        $verificationStatus    = trim($_POST['verificationStatus'] ?? 'Verified Match');
        $weighbridgeIntegrated = isset($_POST['weighbridgeIntegrated']) && $_POST['weighbridgeIntegrated'] == '1' ? 1 : 0;
        $verifiedBy            = trim($_POST['verifiedBy'] ?? '');
        $verificationNotes     = trim($_POST['verificationNotes'] ?? '');

        if ($vGross <= 0) {
            echo json_encode(['status' => 'warning', 'message' => 'Verified Gross Weight (TC) must be greater than 0.']);
            exit;
        }

        // Fetch existing estNetCane to compute discrepancy
        $stmtOrig = $conn->prepare("SELECT estNetCane FROM tblHaulingTrip WHERE tripId = :id AND clientId = :cid LIMIT 1");
        $stmtOrig->execute([':id' => $tripId, ':cid' => $clientId]);
        $origRow = $stmtOrig->fetch(PDO::FETCH_ASSOC);
        $estNet = $origRow ? (float) $origRow['estNetCane'] : 0.0;
        $discrepancyTc = round($vNet - $estNet, 2);

        $tripStatus = ($verificationStatus === 'Verified Match') ? 'Verified' : $verificationStatus;

        $ticketImage = null;
        if (isset($_FILES['ticketImage']) && $_FILES['ticketImage']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = SRV_ROOT . 'assets/images/deliveries/';
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0775, true);
            }
            $ext = strtolower(pathinfo($_FILES['ticketImage']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], true)) {
                $fileName = 'scale_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (move_uploaded_file($_FILES['ticketImage']['tmp_name'], $uploadDir . $fileName)) {
                    $ticketImage = $fileName;
                }
            }
        }

        try {
            $sql = "
                UPDATE tblHaulingTrip SET
                    verifiedDateTime = :verifiedDateTime,
                    verifiedGrossWeight = :vGross,
                    verifiedTareWeight = :vTare,
                    verifiedNetWeight = :vNet,
                    discrepancyTc = :discrepancyTc,
                    verificationStatus = :verificationStatus,
                    weighbridgeIntegrated = :weighbridgeIntegrated,
                    verifiedBy = :verifiedBy,
                    verificationNotes = :verificationNotes,
                    tripStatus = :tripStatus,
                    modifiedBy = :uid
            ";
            $params = [
                ':verifiedDateTime'      => $verifiedDateTime,
                ':vGross'                => $vGross,
                ':vTare'                 => $vTare,
                ':vNet'                  => $vNet,
                ':discrepancyTc'         => $discrepancyTc,
                ':verificationStatus'    => $verificationStatus,
                ':weighbridgeIntegrated' => $weighbridgeIntegrated,
                ':verifiedBy'            => $verifiedBy,
                ':verificationNotes'     => $verificationNotes,
                ':tripStatus'            => $tripStatus,
                ':uid'                   => $userId,
                ':tripId'                => $tripId,
                ':cid'                   => $clientId,
            ];
            if ($ticketImage !== null) {
                $sql .= ", ticketImage = :ticketImage";
                $params[':ticketImage'] = $ticketImage;
            }
            $sql .= " WHERE tripId = :tripId AND clientId = :cid AND isDeleted = 0";

            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            echo json_encode(['status' => 'success', 'message' => 'Scale ticket verification logged successfully.']);
        } catch (PDOException $e) {
            echo json_encode(['status' => 'warning', 'message' => 'Failed to log verification.']);
        }
        exit;
    }

    // Dispatch or Edit Trip
    $tripId       = (int) ($_POST['tripId'] ?? 0);
    $tripTicketNo = trim($_POST['tripTicketNo'] ?? '');
    $dDate        = trim($_POST['dispatchDate'] ?? date('Y-m-d'));
    $dTime        = trim($_POST['dispatchTime'] ?? date('H:i'));
    $dispatchDateTime = trim($dDate . ' ' . ($dTime ?: '00:00') . ':00');

    $batchId      = isset($_POST['batchId']) && $_POST['batchId'] !== '' ? (int) $_POST['batchId'] : null;
    $tripOrigin   = trim($_POST['tripOrigin'] ?? '');
    $cropYear     = trim($_POST['cropYear'] ?? '');
    $variety      = trim($_POST['variety'] ?? '');
    if ($variety === '__other__') $variety = trim($_POST['custom_variety'] ?? '');

    $fieldLeader  = trim($_POST['fieldLeader'] ?? '');
    if ($fieldLeader === '__other__') $fieldLeader = trim($_POST['custom_fieldLeader'] ?? '');

    $haulingContractor = trim($_POST['haulingContractor'] ?? '');
    if ($haulingContractor === '__other__') $haulingContractor = trim($_POST['custom_haulingContractor'] ?? '');

    $truckPlateNo   = trim($_POST['truckPlateNo'] ?? '');
    $assignedDriver = trim($_POST['assignedDriver'] ?? '');
    $tareWeight     = (float) ($_POST['tareWeight'] ?? 0);
    $estGrossLoad   = (float) ($_POST['estGrossLoad'] ?? 0);
    $estNetCane     = max(0, round($estGrossLoad - $tareWeight, 2));

    $millDestination = trim($_POST['millDestination'] ?? '');
    if ($millDestination === '__other__') $millDestination = trim($_POST['custom_millDestination'] ?? '');

    $waybillCode     = trim($_POST['waybillCode'] ?? '');
    $dispatchRemarks = trim($_POST['dispatchRemarks'] ?? '');
    $tripStatus      = trim($_POST['tripStatus'] ?? 'In Transit to Mill');

    if ($haulingContractor === '') {
        echo json_encode(['status' => 'warning', 'message' => 'Please select or enter a Hauling Contractor.']);
        exit;
    }

    if ($tripTicketNo === '') {
        $stmtNext = $conn->prepare("SELECT COUNT(*) FROM tblHaulingTrip WHERE clientId = :cid");
        $stmtNext->execute([':cid' => $clientId]);
        $tripTicketNo = sprintf("T-%05d", 45901 + (int) $stmtNext->fetchColumn());
    }

    if ($cropYear === '') {
        $y = (int) date('Y', strtotime($dDate ?: 'now'));
        $cropYear = ($y - 1) . '-' . $y;
    }

    try {
        if ($action === 'edit' && $tripId > 0) {
            $stmt = $conn->prepare("
                UPDATE tblHaulingTrip SET
                    tripTicketNo = :tripTicketNo,
                    dispatchDateTime = :dispatchDateTime,
                    cropYear = :cropYear,
                    batchId = :batchId,
                    tripOrigin = :tripOrigin,
                    variety = :variety,
                    fieldLeader = :fieldLeader,
                    haulingContractor = :haulingContractor,
                    truckPlateNo = :truckPlateNo,
                    assignedDriver = :assignedDriver,
                    tareWeight = :tareWeight,
                    estGrossLoad = :estGrossLoad,
                    estNetCane = :estNetCane,
                    millDestination = :millDestination,
                    waybillCode = :waybillCode,
                    dispatchRemarks = :dispatchRemarks,
                    tripStatus = :tripStatus,
                    modifiedBy = :uid
                WHERE tripId = :tripId AND clientId = :cid AND isDeleted = 0
            ");
            $stmt->execute([
                ':tripTicketNo'      => $tripTicketNo,
                ':dispatchDateTime'  => $dispatchDateTime,
                ':cropYear'          => $cropYear,
                ':batchId'           => $batchId,
                ':tripOrigin'        => $tripOrigin,
                ':variety'           => $variety,
                ':fieldLeader'       => $fieldLeader,
                ':haulingContractor' => $haulingContractor,
                ':truckPlateNo'      => $truckPlateNo,
                ':assignedDriver'    => $assignedDriver,
                ':tareWeight'        => $tareWeight,
                ':estGrossLoad'      => $estGrossLoad,
                ':estNetCane'        => $estNetCane,
                ':millDestination'   => $millDestination,
                ':waybillCode'       => $waybillCode,
                ':dispatchRemarks'   => $dispatchRemarks,
                ':tripStatus'        => $tripStatus,
                ':uid'               => $userId,
                ':tripId'            => $tripId,
                ':cid'               => $clientId,
            ]);
            echo json_encode(['status' => 'success', 'message' => 'Hauling trip updated successfully.']);
        } else {
            $stmt = $conn->prepare("
                INSERT INTO tblHaulingTrip (
                    clientId, tripTicketNo, dispatchDateTime, cropYear, batchId, tripOrigin,
                    variety, fieldLeader, haulingContractor, truckPlateNo, assignedDriver,
                    tareWeight, estGrossLoad, estNetCane, millDestination, waybillCode,
                    dispatchRemarks, tripStatus, addedBy
                ) VALUES (
                    :cid, :tripTicketNo, :dispatchDateTime, :cropYear, :batchId, :tripOrigin,
                    :variety, :fieldLeader, :haulingContractor, :truckPlateNo, :assignedDriver,
                    :tareWeight, :estGrossLoad, :estNetCane, :millDestination, :waybillCode,
                    :dispatchRemarks, :tripStatus, :uid
                )
            ");
            $stmt->execute([
                ':cid'               => $clientId,
                ':tripTicketNo'      => $tripTicketNo,
                ':dispatchDateTime'  => $dispatchDateTime,
                ':cropYear'          => $cropYear,
                ':batchId'           => $batchId,
                ':tripOrigin'        => $tripOrigin,
                ':variety'           => $variety,
                ':fieldLeader'       => $fieldLeader,
                ':haulingContractor' => $haulingContractor,
                ':truckPlateNo'      => $truckPlateNo,
                ':assignedDriver'    => $assignedDriver,
                ':tareWeight'        => $tareWeight,
                ':estGrossLoad'      => $estGrossLoad,
                ':estNetCane'        => $estNetCane,
                ':millDestination'   => $millDestination,
                ':waybillCode'       => $waybillCode,
                ':dispatchRemarks'   => $dispatchRemarks,
                ':tripStatus'        => $tripStatus,
                ':uid'               => $userId,
            ]);
            echo json_encode([
                'status'  => 'success',
                'message' => 'Trip ticket issued successfully.',
                'tripId'  => (int) $conn->lastInsertId(),
            ]);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'warning', 'message' => 'Failed to save hauling trip.']);
    }
    exit;
}

echo json_encode(['status' => 'warning', 'message' => 'Method not allowed.']);
