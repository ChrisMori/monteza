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
            SELECT bodegaId, bodegaName, dateAdded
            FROM tblBodega
            WHERE clientId = :clientId AND isDeleted = 0
            ORDER BY bodegaId DESC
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
        $bodegaId = isset($_POST['bodegaId']) ? (int) $_POST['bodegaId'] : 0;
        if ($bodegaId <= 0) {
            echo json_encode(['status' => 'warning', 'message' => 'Invalid Bodega ID.']);
            exit;
        }
        try {
            $stmt = $conn->prepare("
                UPDATE tblBodega
                SET isDeleted = 1, deletedBy = :uid, dateDeleted = NOW()
                WHERE bodegaId = :id AND clientId = :cid AND isDeleted = 0
            ");
            $stmt->execute([':uid' => $userId, ':id' => $bodegaId, ':cid' => $clientId]);
            echo json_encode(['status' => 'success', 'message' => 'Bodega deleted successfully.']);
        } catch (PDOException $e) {
            echo json_encode(['status' => 'warning', 'message' => 'Failed to delete bodega.']);
        }
        exit;
    }

    $bodegaName = trim($_POST['bodegaName'] ?? '');
    if ($bodegaName === '') {
        echo json_encode(['status' => 'warning', 'message' => 'Bodega Name is required.']);
        exit;
    }

    if ($action === 'edit') {
        $bodegaId = isset($_POST['bodegaId']) ? (int) $_POST['bodegaId'] : 0;
        if ($bodegaId <= 0) {
            echo json_encode(['status' => 'warning', 'message' => 'Invalid Bodega ID.']);
            exit;
        }
        try {
            $stmt = $conn->prepare("
                UPDATE tblBodega
                SET bodegaName = :name, modifiedBy = :uid, dateModified = NOW()
                WHERE bodegaId = :id AND clientId = :cid AND isDeleted = 0
            ");
            $stmt->execute([':name' => $bodegaName, ':uid' => $userId, ':id' => $bodegaId, ':cid' => $clientId]);
            echo json_encode(['status' => 'success', 'message' => 'Bodega updated successfully.']);
        } catch (PDOException $e) {
            echo json_encode(['status' => 'warning', 'message' => 'Failed to update bodega.']);
        }
        exit;
    }

    // Default: add
    try {
        $stmtChk = $conn->prepare("SELECT bodegaId FROM tblBodega WHERE clientId = :cid AND bodegaName = :name AND isDeleted = 0 LIMIT 1");
        $stmtChk->execute([':cid' => $clientId, ':name' => $bodegaName]);
        if ($stmtChk->fetch(PDO::FETCH_ASSOC)) {
            echo json_encode(['status' => 'warning', 'message' => 'Bodega name already exists.']);
            exit;
        }

        $stmt = $conn->prepare("
            INSERT INTO tblBodega (clientId, bodegaName, addedBy)
            VALUES (:cid, :name, :uid)
        ");
        $stmt->execute([':cid' => $clientId, ':name' => $bodegaName, ':uid' => $userId]);
        echo json_encode(['status' => 'success', 'message' => 'Bodega added successfully.']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'warning', 'message' => 'Failed to add bodega: ' . $e->getMessage()]);
    }
    exit;
}

echo json_encode(['status' => 'warning', 'message' => 'Invalid request method.']);
