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
        CREATE TABLE IF NOT EXISTS `tblCaneDelivery` (
            `deliveryId` int(11) NOT NULL AUTO_INCREMENT,
            `clientId` int(11) NOT NULL DEFAULT 0,
            `batchId` int(11) NOT NULL,
            `scaleTicketNum` varchar(50) NOT NULL,
            `deliveryDateTime` datetime NOT NULL,
            `truckHauler` varchar(150) NOT NULL,
            `grossWeight` decimal(12,2) NOT NULL DEFAULT 0.00,
            `deductions` decimal(12,2) NOT NULL DEFAULT 0.00,
            `netWeight` decimal(12,2) NOT NULL DEFAULT 0.00,
            `destination` varchar(150) DEFAULT NULL,
            `ticketImage` varchar(255) DEFAULT NULL,
            `driverSignature` longtext DEFAULT NULL,
            `deliveryStatus` varchar(30) NOT NULL DEFAULT 'Verified',
            `internalNotes` text DEFAULT NULL,
            `dateAdded` datetime NOT NULL DEFAULT current_timestamp(),
            `addedBy` int(11) DEFAULT NULL,
            `dateModified` datetime DEFAULT NULL ON UPDATE current_timestamp(),
            `modifiedBy` int(11) DEFAULT NULL,
            `dateDeleted` datetime DEFAULT NULL,
            `deletedBy` int(11) DEFAULT NULL,
            `isDeleted` tinyint(1) NOT NULL DEFAULT 0,
            PRIMARY KEY (`deliveryId`),
            KEY `idx_delivery_client` (`clientId`, `isDeleted`),
            KEY `idx_delivery_batch` (`batchId`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
} catch (PDOException $e) {
    // Table may already exist
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $batchId = isset($_GET['batchId']) && $_GET['batchId'] !== '' ? (int) $_GET['batchId'] : 0;
    $status  = trim($_GET['status'] ?? '');
    $search  = trim($_GET['search'] ?? '');

    try {
        $where = "d.clientId = :cid AND d.isDeleted = 0";
        $params = [':cid' => $clientId];

        if ($batchId > 0) {
            $where .= " AND d.batchId = :batchId";
            $params[':batchId'] = $batchId;
        }
        if ($status !== '' && $status !== 'all') {
            $where .= " AND d.deliveryStatus = :status";
            $params[':status'] = $status;
        }
        if ($search !== '') {
            $where .= " AND (d.scaleTicketNum LIKE :q OR d.truckHauler LIKE :q OR d.destination LIKE :q OR b.batchCode LIKE :q OR b.farmName LIKE :q OR b.fieldNum LIKE :q)";
            $params[':q'] = '%' . $search . '%';
        }

        $stmt = $conn->prepare("
            SELECT
                d.*,
                b.batchCode,
                b.farmName,
                b.fieldNum,
                b.variety,
                b.areaCut
            FROM tblCaneDelivery d
            LEFT JOIN tblHarvestBatch b ON b.batchId = d.batchId
            WHERE $where
            ORDER BY d.deliveryDateTime DESC, d.deliveryId DESC
        ");
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $totalDeliveries = count($rows);
        $totalGross = 0.0;
        $totalNet = 0.0;

        foreach ($rows as $r) {
            $totalGross += (float) $r['grossWeight'];
            $totalNet += (float) $r['netWeight'];
        }
        $avgTruckWeight = $totalDeliveries > 0 ? round($totalNet / $totalDeliveries, 1) : 0.0;

        // Next auto-generated scale ticket number
        $year = date('Y');
        $stmtNext = $conn->prepare("
            SELECT COUNT(*) FROM tblCaneDelivery
            WHERE clientId = :cid AND scaleTicketNum LIKE :prefix
        ");
        $stmtNext->execute([':cid' => $clientId, ':prefix' => "ST-$year-%"]);
        $nextTicketNum = sprintf("ST-%s-%04d", $year, ((int) $stmtNext->fetchColumn()) + 1);

        echo json_encode([
            'status' => 'success',
            'data' => $rows,
            'summary' => [
                'totalDeliveries' => $totalDeliveries,
                'totalGrossWeight' => round($totalGross, 1),
                'totalNetWeight'   => round($totalNet, 1),
                'avgTruckWeight'   => $avgTruckWeight,
            ],
            'nextTicketNum' => $nextTicketNum,
        ]);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'warning', 'message' => 'Failed to load deliveries.']);
    }
    exit;
}

if ($method === 'POST') {
    $action = trim($_POST['action'] ?? 'add');

    if ($action === 'delete') {
        $deliveryId = (int) ($_POST['deliveryId'] ?? 0);
        if ($deliveryId <= 0) {
            echo json_encode(['status' => 'warning', 'message' => 'Invalid Delivery ID.']);
            exit;
        }
        try {
            $stmt = $conn->prepare("
                UPDATE tblCaneDelivery
                SET isDeleted = 1, deletedBy = :uid, dateDeleted = NOW()
                WHERE deliveryId = :id AND clientId = :cid AND isDeleted = 0
            ");
            $stmt->execute([':uid' => $userId, ':id' => $deliveryId, ':cid' => $clientId]);
            echo json_encode(['status' => 'success', 'message' => 'Delivery record deleted successfully.']);
        } catch (PDOException $e) {
            echo json_encode(['status' => 'warning', 'message' => 'Failed to delete delivery record.']);
        }
        exit;
    }

    $deliveryId       = (int) ($_POST['deliveryId'] ?? 0);
    $batchId          = (int) ($_POST['batchId'] ?? 0);
    $scaleTicketNum   = trim($_POST['scaleTicketNum'] ?? '');
    $deliveryDate     = trim($_POST['deliveryDate'] ?? date('Y-m-d'));
    $deliveryTime     = trim($_POST['deliveryTime'] ?? date('H:i'));
    $deliveryDateTime = trim($deliveryDate . ' ' . ($deliveryTime ?: '00:00') . ':00');
    if (strlen($deliveryTime) === 8) {
        $deliveryDateTime = trim($deliveryDate . ' ' . $deliveryTime);
    }

    $truckHauler = trim($_POST['truckHauler'] ?? '');
    if ($truckHauler === '__other__') {
        $truckHauler = trim($_POST['custom_truckHauler'] ?? '');
    }

    $grossWeight    = (float) ($_POST['grossWeight'] ?? 0);
    $deductions     = (float) ($_POST['deductions'] ?? 0);
    $netWeight      = max(0, round($grossWeight - $deductions, 2));
    $destination    = trim($_POST['destination'] ?? '');
    if ($destination === '__other__') {
        $destination = trim($_POST['custom_destination'] ?? '');
    }
    $deliveryStatus  = trim($_POST['deliveryStatus'] ?? 'Verified');
    $driverSignature = trim($_POST['driverSignature'] ?? '');
    $internalNotes   = trim($_POST['internalNotes'] ?? '');

    if ($batchId <= 0) {
        echo json_encode(['status' => 'warning', 'message' => 'Please select an Associated Harvest Batch.']);
        exit;
    }
    if ($truckHauler === '') {
        echo json_encode(['status' => 'warning', 'message' => 'Please select or enter a Truck / Hauler.']);
        exit;
    }
    if ($grossWeight <= 0) {
        echo json_encode(['status' => 'warning', 'message' => 'Gross Weight (TC) must be greater than 0.']);
        exit;
    }

    if ($scaleTicketNum === '') {
        $year = date('Y');
        $stmtNext = $conn->prepare("SELECT COUNT(*) FROM tblCaneDelivery WHERE clientId = :cid AND scaleTicketNum LIKE :prefix");
        $stmtNext->execute([':cid' => $clientId, ':prefix' => "ST-$year-%"]);
        $scaleTicketNum = sprintf("ST-%s-%04d", $year, ((int) $stmtNext->fetchColumn()) + 1);
    }

    // Handle optional scale ticket image upload
    $ticketImage = null;
    if (isset($_FILES['ticketImage']) && $_FILES['ticketImage']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = SRV_ROOT . 'assets/images/production/';
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0775, true);
        }
        $ext = strtolower(pathinfo($_FILES['ticketImage']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];
        if (in_array($ext, $allowed, true)) {
            $fileName = 'ticket_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($_FILES['ticketImage']['tmp_name'], $uploadDir . $fileName)) {
                $ticketImage = $fileName;
            }
        }
    }

    try {
        if ($action === 'edit' && $deliveryId > 0) {
            $sql = "
                UPDATE tblCaneDelivery SET
                    batchId = :batchId,
                    scaleTicketNum = :scaleTicketNum,
                    deliveryDateTime = :deliveryDateTime,
                    truckHauler = :truckHauler,
                    grossWeight = :grossWeight,
                    deductions = :deductions,
                    netWeight = :netWeight,
                    destination = :destination,
                    deliveryStatus = :deliveryStatus,
                    internalNotes = :internalNotes,
                    modifiedBy = :uid
            ";
            $params = [
                ':batchId'          => $batchId,
                ':scaleTicketNum'   => $scaleTicketNum,
                ':deliveryDateTime' => $deliveryDateTime,
                ':truckHauler'      => $truckHauler,
                ':grossWeight'      => $grossWeight,
                ':deductions'       => $deductions,
                ':netWeight'        => $netWeight,
                ':destination'      => $destination,
                ':deliveryStatus'   => $deliveryStatus,
                ':internalNotes'    => $internalNotes,
                ':uid'              => $userId,
                ':deliveryId'       => $deliveryId,
                ':cid'              => $clientId,
            ];
            if ($ticketImage !== null) {
                $sql .= ", ticketImage = :ticketImage";
                $params[':ticketImage'] = $ticketImage;
            }
            if ($driverSignature !== '') {
                $sql .= ", driverSignature = :driverSignature";
                $params[':driverSignature'] = $driverSignature;
            }
            $sql .= " WHERE deliveryId = :deliveryId AND clientId = :cid AND isDeleted = 0";

            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            echo json_encode(['status' => 'success', 'message' => 'Cane delivery updated successfully.']);
        } else {
            $stmt = $conn->prepare("
                INSERT INTO tblCaneDelivery (
                    clientId, batchId, scaleTicketNum, deliveryDateTime, truckHauler,
                    grossWeight, deductions, netWeight, destination,
                    ticketImage, driverSignature, deliveryStatus, internalNotes, addedBy
                ) VALUES (
                    :cid, :batchId, :scaleTicketNum, :deliveryDateTime, :truckHauler,
                    :grossWeight, :deductions, :netWeight, :destination,
                    :ticketImage, :driverSignature, :deliveryStatus, :internalNotes, :uid
                )
            ");
            $stmt->execute([
                ':cid'              => $clientId,
                ':batchId'          => $batchId,
                ':scaleTicketNum'   => $scaleTicketNum,
                ':deliveryDateTime' => $deliveryDateTime,
                ':truckHauler'      => $truckHauler,
                ':grossWeight'      => $grossWeight,
                ':deductions'       => $deductions,
                ':netWeight'        => $netWeight,
                ':destination'      => $destination,
                ':ticketImage'      => $ticketImage,
                ':driverSignature'  => $driverSignature ?: null,
                ':deliveryStatus'   => $deliveryStatus,
                ':internalNotes'    => $internalNotes,
                ':uid'              => $userId,
            ]);
            echo json_encode([
                'status'     => 'success',
                'message'    => 'Cane delivery logged successfully.',
                'deliveryId' => (int) $conn->lastInsertId(),
            ]);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'warning', 'message' => 'Failed to save cane delivery.']);
    }
    exit;
}

echo json_encode(['status' => 'warning', 'message' => 'Method not allowed.']);
