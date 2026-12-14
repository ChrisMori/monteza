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
            SELECT
                c.crewId,
                c.farmId,
                c.supervisorId,
                c.crewName,
                c.membersId,
                f.farmName,
                CONCAT_WS(' ', e.firstName, e.lastName) AS supervisorName
            FROM tblCrew c
            LEFT JOIN tblField f ON f.fieldId = c.farmId
            LEFT JOIN tblEmployee e ON e.employeeId = c.supervisorId AND e.isDeleted = 0
            WHERE c.clientId = :clientId AND c.isDeleted = 0
            ORDER BY c.crewName ASC
        ");
        $stmt->execute([':clientId' => $clientId]);
        $crews = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch farms for dropdown
        $stmtFarms = $conn->prepare("SELECT fieldId AS farmId, farmName, fieldNum FROM tblField WHERE clientId = :clientId OR clientId IS NULL ORDER BY farmName ASC");
        $stmtFarms->execute([':clientId' => $clientId]);
        $farms = $stmtFarms->fetchAll(PDO::FETCH_ASSOC);

        // Fetch employees for Supervisor & Members (with IDPicture, Department, Position)
        $stmtEmps = $conn->prepare("
            SELECT
                e.employeeId,
                e.employeeNum,
                e.firstName,
                e.lastName,
                e.nickName,
                ed.IDPicture,
                d.departmentName,
                p.positionName
            FROM tblEmployee e
            LEFT JOIN tblEmployeeDetails ed ON ed.employeeId = e.employeeId AND ed.isDeleted = 0
            LEFT JOIN tblDepartment d ON d.departmentId = e.departmentId AND d.isDeleted = 0
            LEFT JOIN tblPosition p ON p.positionId = e.positionId AND p.isDeleted = 0
            WHERE e.clientId = :clientId AND e.isDeleted = 0
            ORDER BY COALESCE(d.departmentName, 'Unassigned') ASC, e.lastName ASC, e.firstName ASC
        ");
        $stmtEmps->execute([':clientId' => $clientId]);
        $employees = $stmtEmps->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'status'    => 'success',
            'data'      => $crews,
            'farms'     => $farms,
            'employees' => $employees
        ]);
        exit;
    }

    if ($method === 'POST') {
        $action = trim($_POST['action'] ?? '');

        if ($action === 'add' || $action === 'edit') {
            $crewName     = trim($_POST['crewName'] ?? '');
            $farmId       = ($_POST['farmId'] ?? '') !== '' ? (int) $_POST['farmId'] : null;
            $supervisorId = ($_POST['supervisorId'] ?? '') !== '' ? (int) $_POST['supervisorId'] : null;

            $rawMembers = $_POST['membersId'] ?? [];
            if (!is_array($rawMembers)) {
                $rawMembers = $rawMembers !== '' ? explode(',', (string) $rawMembers) : [];
            }
            $memberIds = array_values(array_unique(array_filter(array_map('intval', $rawMembers), function ($v) {
                return $v > 0;
            })));
            $membersJson = !empty($memberIds) ? json_encode($memberIds) : json_encode([]);

            if ($crewName === '') {
                echo json_encode(['status' => 'danger', 'message' => 'Crew & Gang Name is required.']);
                exit;
            }

            if ($action === 'add') {
                $stmt = $conn->prepare("
                    INSERT INTO tblCrew (clientId, farmId, supervisorId, crewName, membersId, addedBy)
                    VALUES (:clientId, :farmId, :supervisorId, :crewName, :membersId, :addedBy)
                ");
                $stmt->execute([
                    ':clientId'     => $clientId,
                    ':farmId'       => $farmId,
                    ':supervisorId' => $supervisorId,
                    ':crewName'     => $crewName,
                    ':membersId'    => $membersJson,
                    ':addedBy'      => $userId
                ]);

                echo json_encode([
                    'status'  => 'success',
                    'message' => 'Crew added successfully.',
                    'id'      => $conn->lastInsertId()
                ]);
                exit;
            }

            if ($action === 'edit') {
                $crewId = (int) ($_POST['crewId'] ?? 0);
                if ($crewId <= 0) {
                    echo json_encode(['status' => 'danger', 'message' => 'Invalid crew ID.']);
                    exit;
                }

                $stmt = $conn->prepare("
                    UPDATE tblCrew
                    SET farmId = :farmId, supervisorId = :supervisorId, crewName = :crewName, membersId = :membersId, modifiedBy = :modifiedBy, dateModified = NOW()
                    WHERE crewId = :crewId AND clientId = :clientId AND isDeleted = 0
                ");
                $stmt->execute([
                    ':farmId'       => $farmId,
                    ':supervisorId' => $supervisorId,
                    ':crewName'     => $crewName,
                    ':membersId'    => $membersJson,
                    ':modifiedBy'   => $userId,
                    ':crewId'       => $crewId,
                    ':clientId'     => $clientId
                ]);

                echo json_encode(['status' => 'success', 'message' => 'Crew updated successfully.']);
                exit;
            }
        }

        if ($action === 'delete') {
            $crewId = (int) ($_POST['crewId'] ?? 0);
            if ($crewId <= 0) {
                echo json_encode(['status' => 'danger', 'message' => 'Invalid crew ID.']);
                exit;
            }

            $stmt = $conn->prepare("
                UPDATE tblCrew
                SET isDeleted = 1, deletedBy = :deletedBy, dateDeleted = NOW()
                WHERE crewId = :crewId AND clientId = :clientId AND isDeleted = 0
            ");
            $stmt->execute([
                ':deletedBy' => $userId,
                ':crewId'    => $crewId,
                ':clientId'  => $clientId
            ]);

            echo json_encode(['status' => 'success', 'message' => 'Crew removed successfully.']);
            exit;
        }

        echo json_encode(['status' => 'warning', 'message' => 'Unknown action.']);
        exit;
    }

    echo json_encode(['status' => 'warning', 'message' => 'Invalid request method.']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'danger', 'message' => 'Database error: ' . $e->getMessage()]);
}
