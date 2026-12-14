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
            SELECT farmId, farmName, farmLocation, farmMap, dateAdded
            FROM tblFarm
            WHERE clientId = :cid AND isDeleted = 0
            ORDER BY farmId DESC
        ");
        $stmt->execute([':cid' => $clientId]);
        echo json_encode(['status' => 'success', 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'success', 'data' => []]);
    }
    exit;
}

if ($method === 'POST') {
    $action = trim($_POST['action'] ?? 'add');

    if ($action === 'delete') {
        $farmId = isset($_POST['farmId']) ? (int) $_POST['farmId'] : 0;
        if ($farmId <= 0) {
            echo json_encode(['status' => 'warning', 'message' => 'Invalid Farm ID.']);
            exit;
        }
        try {
            $stmt = $conn->prepare("
                UPDATE tblFarm
                SET isDeleted = 1, deletedBy = :uid, dateDeleted = NOW()
                WHERE farmId = :id AND clientId = :cid AND isDeleted = 0
            ");
            $stmt->execute([':uid' => $userId, ':id' => $farmId, ':cid' => $clientId]);
            echo json_encode(['status' => 'success', 'message' => 'Farm deleted successfully.']);
        } catch (PDOException $e) {
            echo json_encode(['status' => 'warning', 'message' => 'Failed to delete farm.']);
        }
        exit;
    }

    $farmName     = trim($_POST['farmName'] ?? '');
    $farmLocation = trim($_POST['farmLocation'] ?? '') ?: null;
    $farmLat      = trim($_POST['farmLat'] ?? '');
    $farmLng      = trim($_POST['farmLng'] ?? '');
    $farmMap      = ($farmLat !== '' && $farmLng !== '')
        ? json_encode(['lat' => (float) $farmLat, 'lng' => (float) $farmLng])
        : null;

    if ($farmName === '') {
        echo json_encode(['status' => 'warning', 'message' => 'Farm Name is required.']);
        exit;
    }

    if ($action === 'edit') {
        $farmId = isset($_POST['farmId']) ? (int) $_POST['farmId'] : 0;
        if ($farmId <= 0) {
            echo json_encode(['status' => 'warning', 'message' => 'Invalid Farm ID.']);
            exit;
        }
        try {
            $stmt = $conn->prepare("
                UPDATE tblFarm
                SET farmName = :name, farmLocation = :loc, farmMap = :map, modifiedBy = :uid, dateModified = NOW()
                WHERE farmId = :id AND clientId = :cid AND isDeleted = 0
            ");
            $stmt->execute([
                ':name' => $farmName,
                ':loc'  => $farmLocation,
                ':map'  => $farmMap,
                ':uid'  => $userId,
                ':id'   => $farmId,
                ':cid'  => $clientId
            ]);
            echo json_encode(['status' => 'success', 'message' => 'Farm updated successfully.']);
        } catch (PDOException $e) {
            echo json_encode(['status' => 'warning', 'message' => 'Failed to update farm.']);
        }
        exit;
    }

    // Default: add
    try {
        $stmtChk = $conn->prepare("SELECT farmId FROM tblFarm WHERE clientId = :cid AND farmName = :name AND isDeleted = 0 LIMIT 1");
        $stmtChk->execute([':cid' => $clientId, ':name' => $farmName]);
        if ($stmtChk->fetch(PDO::FETCH_ASSOC)) {
            echo json_encode(['status' => 'warning', 'message' => 'Farm name already exists.']);
            exit;
        }

        $stmt = $conn->prepare("
            INSERT INTO tblFarm (clientId, farmName, farmLocation, farmMap, addedBy)
            VALUES (:cid, :name, :loc, :map, :uid)
        ");
        $stmt->execute([
            ':cid'  => $clientId,
            ':name' => $farmName,
            ':loc'  => $farmLocation,
            ':map'  => $farmMap,
            ':uid'  => $userId
        ]);
        echo json_encode(['status' => 'success', 'message' => 'Farm added successfully.']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'warning', 'message' => 'Failed to add farm: ' . $e->getMessage()]);
    }
    exit;
}

echo json_encode(['status' => 'warning', 'message' => 'Invalid request method.']);
