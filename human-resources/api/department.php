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
            SELECT d.departmentId, d.departmentName, COUNT(p.positionId) AS positionCount
            FROM tblDepartment d
            LEFT JOIN tblPosition p
                ON p.departmentId = d.departmentId
                AND p.clientId = d.clientId
                AND p.isDeleted = 0
            WHERE d.clientId = :clientId AND d.isDeleted = 0
            GROUP BY d.departmentId, d.departmentName
            ORDER BY d.departmentName ASC
        ");
        $stmt->execute([':clientId' => $clientId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(['status' => 'success', 'data' => $rows]);
        exit;
    }

    if ($method === 'POST') {
        $action = trim($_POST['action'] ?? '');

        if ($action === 'add') {
            $name = trim($_POST['departmentName'] ?? '');
            if ($name === '') {
                echo json_encode(['status' => 'warning', 'message' => 'Department name is required.']);
                exit;
            }

            $stmt = $conn->prepare("
                INSERT INTO tblDepartment (clientId, departmentName, addedBy)
                VALUES (:clientId, :departmentName, :addedBy)
            ");
            $stmt->execute([
                ':clientId'       => $clientId,
                ':departmentName' => $name,
                ':addedBy'        => $userId
            ]);

            echo json_encode([
                'status'  => 'success',
                'message' => 'Department added successfully.',
                'id'      => $conn->lastInsertId()
            ]);
            exit;
        }

        if ($action === 'edit') {
            $id   = (int) ($_POST['departmentId'] ?? 0);
            $name = trim($_POST['departmentName'] ?? '');
            if ($id <= 0 || $name === '') {
                echo json_encode(['status' => 'warning', 'message' => 'Valid department ID and name are required.']);
                exit;
            }

            $stmt = $conn->prepare("
                UPDATE tblDepartment
                SET departmentName = :departmentName, modifiedBy = :modifiedBy, dateModified = NOW()
                WHERE departmentId = :departmentId AND clientId = :clientId AND isDeleted = 0
            ");
            $stmt->execute([
                ':departmentName' => $name,
                ':modifiedBy'     => $userId,
                ':departmentId'   => $id,
                ':clientId'       => $clientId
            ]);

            echo json_encode(['status' => 'success', 'message' => 'Department updated successfully.']);
            exit;
        }

        if ($action === 'delete') {
            $id = (int) ($_POST['departmentId'] ?? 0);
            if ($id <= 0) {
                echo json_encode(['status' => 'warning', 'message' => 'Invalid department ID.']);
                exit;
            }

            $stmt = $conn->prepare("
                UPDATE tblDepartment
                SET isDeleted = 1, deletedBy = :deletedBy, dateDeleted = NOW()
                WHERE departmentId = :departmentId AND clientId = :clientId AND isDeleted = 0
            ");
            $stmt->execute([
                ':deletedBy'    => $userId,
                ':departmentId' => $id,
                ':clientId'     => $clientId
            ]);

            echo json_encode(['status' => 'success', 'message' => 'Department removed successfully.']);
            exit;
        }

        echo json_encode(['status' => 'warning', 'message' => 'Unknown action.']);
        exit;
    }

    echo json_encode(['status' => 'warning', 'message' => 'Invalid request method.']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'warning', 'message' => 'Database error: ' . $e->getMessage()]);
}
