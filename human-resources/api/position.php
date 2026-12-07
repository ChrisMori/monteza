<?php
header('Content-Type: application/json');

require_once '../../general-library/database.php';
require_once '../../include/config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'warning', 'message' => 'Unauthorized. Please log in again.']);
    exit;
}

$userId = (int) $_SESSION['user_id'];

// Fetch clientId for the logged-in user
$stmtUser = $conn->prepare("SELECT clientId FROM tblUser WHERE userId = :userId LIMIT 1");
$stmtUser->execute([':userId' => $userId]);
$userRow  = $stmtUser->fetch(PDO::FETCH_ASSOC);
$clientId = isset($userRow['clientId']) && $userRow['clientId'] !== null ? (int) $userRow['clientId'] : 0;

$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'GET') {
        $stmt = $conn->prepare("
            SELECT p.positionId, p.positionName, p.departmentId, d.departmentName
            FROM tblPosition p
            LEFT JOIN tblDepartment d ON p.departmentId = d.departmentId AND d.isDeleted = 0
            WHERE p.clientId = :clientId AND p.isDeleted = 0
            ORDER BY p.positionName ASC
        ");
        $stmt->execute([':clientId' => $clientId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(['status' => 'success', 'data' => $rows]);
        exit;
    }

    if ($method === 'POST') {
        $action = trim($_POST['action'] ?? '');

        if ($action === 'add') {
            $name         = trim($_POST['positionName'] ?? '');
            $departmentId = ($_POST['departmentId'] ?? '') !== '' ? (int) $_POST['departmentId'] : null;

            if ($name === '') {
                echo json_encode(['status' => 'warning', 'message' => 'Position title is required.']);
                exit;
            }

            $stmt = $conn->prepare("
                INSERT INTO tblPosition (clientId, departmentId, positionName, addedBy)
                VALUES (:clientId, :departmentId, :positionName, :addedBy)
            ");
            $stmt->execute([
                ':clientId'     => $clientId,
                ':departmentId' => $departmentId,
                ':positionName' => $name,
                ':addedBy'      => $userId
            ]);

            echo json_encode([
                'status'  => 'success',
                'message' => 'Position added successfully.',
                'id'      => $conn->lastInsertId()
            ]);
            exit;
        }

        if ($action === 'edit') {
            $id           = (int) ($_POST['positionId'] ?? 0);
            $name         = trim($_POST['positionName'] ?? '');
            $departmentId = ($_POST['departmentId'] ?? '') !== '' ? (int) $_POST['departmentId'] : null;

            if ($id <= 0 || $name === '') {
                echo json_encode(['status' => 'warning', 'message' => 'Valid position ID and title are required.']);
                exit;
            }

            $stmt = $conn->prepare("
                UPDATE tblPosition
                SET positionName = :positionName, departmentId = :departmentId, modifiedBy = :modifiedBy, dateModified = NOW()
                WHERE positionId = :positionId AND clientId = :clientId AND isDeleted = 0
            ");
            $stmt->execute([
                ':positionName' => $name,
                ':departmentId' => $departmentId,
                ':modifiedBy'   => $userId,
                ':positionId'   => $id,
                ':clientId'     => $clientId
            ]);

            echo json_encode(['status' => 'success', 'message' => 'Position updated successfully.']);
            exit;
        }

        if ($action === 'delete') {
            $id = (int) ($_POST['positionId'] ?? 0);
            if ($id <= 0) {
                echo json_encode(['status' => 'warning', 'message' => 'Invalid position ID.']);
                exit;
            }

            $stmt = $conn->prepare("
                UPDATE tblPosition
                SET isDeleted = 1, deletedBy = :deletedBy, dateDeleted = NOW()
                WHERE positionId = :positionId AND clientId = :clientId AND isDeleted = 0
            ");
            $stmt->execute([
                ':deletedBy'  => $userId,
                ':positionId' => $id,
                ':clientId'   => $clientId
            ]);

            echo json_encode(['status' => 'success', 'message' => 'Position removed successfully.']);
            exit;
        }

        echo json_encode(['status' => 'warning', 'message' => 'Unknown action.']);
        exit;
    }

    echo json_encode(['status' => 'warning', 'message' => 'Invalid request method.']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'warning', 'message' => 'Database error: ' . $e->getMessage()]);
}
