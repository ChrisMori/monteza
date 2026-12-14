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
    if ($method === 'GET' && isset($_GET['check'])) {
        $checkType = trim($_GET['check']);
        $value     = trim($_GET['value'] ?? '');

        if ($value === '') {
            echo json_encode(['status' => 'success', 'available' => true]);
            exit;
        }

        if ($checkType === 'mobile') {
            $stmt = $conn->prepare("SELECT COUNT(*) FROM tblEmployee WHERE clientId = :clientId AND isDeleted = 0 AND mobileNumber = :val");
            $stmt->execute([':clientId' => $clientId, ':val' => $value]);
            echo json_encode(['status' => 'success', 'available' => ((int) $stmt->fetchColumn() === 0)]);
            exit;
        }

        if ($checkType === 'email') {
            $stmtEmpEmail = $conn->prepare("SELECT COUNT(*) FROM tblEmployee WHERE clientId = :clientId AND isDeleted = 0 AND LOWER(emailAddress) = LOWER(:val)");
            $stmtEmpEmail->execute([':clientId' => $clientId, ':val' => $value]);

            $stmtUserEmail = $conn->prepare("SELECT COUNT(*) FROM tblUser WHERE isDeleted = 0 AND LOWER(userEmail) = LOWER(:val)");
            $stmtUserEmail->execute([':val' => $value]);

            $taken = ((int) $stmtEmpEmail->fetchColumn() > 0) || ((int) $stmtUserEmail->fetchColumn() > 0);
            echo json_encode(['status' => 'success', 'available' => !$taken]);
            exit;
        }

        echo json_encode(['status' => 'warning', 'message' => 'Invalid check type.']);
        exit;
    }

    if ($method === 'GET') {
        $stmt = $conn->prepare("
            SELECT
                e.employeeId,
                e.employeeNum,
                e.firstName,
                e.lastName,
                e.middleName,
                e.nickName,
                e.emailAddress,
                e.mobileNumber,
                e.homeAddress,
                e.employmentStatus,
                e.departmentId,
                e.positionId,
                e.farmId,
                e.crewId,
                e.dateHired,
                d.departmentName,
                p.positionName,
                f.farmName,
                ed.IDPicture,
                ed.SSSNum,
                ed.philhealthNum,
                ed.pagIbigNum,
                ed.compensationType,
                ed.payRate,
                ed.payoutMethod,
                ed.payoutNumber
            FROM tblEmployee e
            LEFT JOIN tblEmployeeDetails ed ON ed.employeeId = e.employeeId AND ed.isDeleted = 0
            LEFT JOIN tblDepartment d ON d.departmentId = e.departmentId AND d.isDeleted = 0
            LEFT JOIN tblPosition p ON p.positionId = e.positionId AND p.isDeleted = 0
            LEFT JOIN tblField f ON f.fieldId = e.farmId
            WHERE e.clientId = :clientId AND e.isDeleted = 0
            ORDER BY e.employeeId DESC
        ");
        $stmt->execute([':clientId' => $clientId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(['status' => 'success', 'data' => $rows]);
        exit;
    }

    if ($method === 'POST') {
        $firstName        = trim($_POST['empFirstName'] ?? '');
        $lastName         = trim($_POST['empLastName'] ?? '');
        $middleName       = trim($_POST['empMiddleName'] ?? '') ?: null;
        $nickName         = trim($_POST['empNickname'] ?? '') ?: null;
        $mobileNumber     = trim($_POST['mobileNumber'] ?? '') ?: null;
        $emailAddress     = trim($_POST['emailAddress'] ?? '') ?: null;
        $homeAddress      = trim($_POST['empAddress'] ?? '') ?: null;
        $departmentId     = ($_POST['empDepartment'] ?? '') !== '' && is_numeric($_POST['empDepartment']) ? (int) $_POST['empDepartment'] : null;
        $positionId       = ($_POST['empRole'] ?? '') !== '' && is_numeric($_POST['empRole']) ? (int) $_POST['empRole'] : null;
        $farmId           = ($_POST['empLocation'] ?? '') !== '' && is_numeric($_POST['empLocation']) ? (int) $_POST['empLocation'] : null;
        $crewId           = ($_POST['empGang'] ?? '') !== '' && is_numeric($_POST['empGang']) ? (int) $_POST['empGang'] : null;
        $dateHired        = trim($_POST['empDateHired'] ?? '') ?: null;
        $employmentStatus = trim($_POST['empStatus'] ?? '') ?: 'Regular';

        $sssNum           = trim($_POST['empSss'] ?? '') ?: null;
        $philhealthNum    = trim($_POST['empPhilhealth'] ?? '') ?: null;
        $pagIbigNum       = trim($_POST['empPagibig'] ?? '') ?: null;
        $compensationType = trim($_POST['wageType'] ?? '') ?: 'Daily';
        $payRateRaw       = preg_replace('/[^0-9.]/', '', $_POST['empRate'] ?? '');
        $payRate          = $payRateRaw !== '' ? (float) $payRateRaw : null;
        $payoutMethod     = trim($_POST['empPayoutMethod'] ?? '') ?: null;
        $payoutNumber     = trim($_POST['empAccountNo'] ?? '') ?: null;

        if ($firstName === '' || $lastName === '') {
            echo json_encode(['status' => 'danger', 'message' => 'First Name and Last Name are required.']);
            exit;
        }

        if ($mobileNumber !== null) {
            $stmtDupM = $conn->prepare("SELECT COUNT(*) FROM tblEmployee WHERE clientId = :clientId AND isDeleted = 0 AND mobileNumber = :val");
            $stmtDupM->execute([':clientId' => $clientId, ':val' => $mobileNumber]);
            if ((int) $stmtDupM->fetchColumn() > 0) {
                echo json_encode(['status' => 'warning', 'message' => 'Mobile number is already taken.']);
                exit;
            }
        }

        if ($emailAddress !== null) {
            $stmtDupE = $conn->prepare("SELECT COUNT(*) FROM tblEmployee WHERE clientId = :clientId AND isDeleted = 0 AND LOWER(emailAddress) = LOWER(:val)");
            $stmtDupE->execute([':clientId' => $clientId, ':val' => $emailAddress]);

            $stmtDupU = $conn->prepare("SELECT COUNT(*) FROM tblUser WHERE isDeleted = 0 AND LOWER(userEmail) = LOWER(:val)");
            $stmtDupU->execute([':val' => $emailAddress]);

            if ((int) $stmtDupE->fetchColumn() > 0 || (int) $stmtDupU->fetchColumn() > 0) {
                echo json_encode(['status' => 'warning', 'message' => 'Email address is already taken.']);
                exit;
            }
        }

        // Auto-generate sequential employeeNum per client based on latest employeeNum (e.g., EMP-001, EMP-002)
        $stmtLatest = $conn->prepare("
            SELECT employeeNum
            FROM tblEmployee
            WHERE clientId = :clientId
            ORDER BY CAST(SUBSTRING_INDEX(employeeNum, '-', -1) AS UNSIGNED) DESC
            LIMIT 1
        ");
        $stmtLatest->execute([':clientId' => $clientId]);
        $latestEmpNum = $stmtLatest->fetchColumn();

        $nextSeq = 1;
        if ($latestEmpNum && preg_match('/(\d+)$/', $latestEmpNum, $matches)) {
            $nextSeq = ((int) $matches[1]) + 1;
        }
        $employeeNum = 'EMP-' . str_pad((string) $nextSeq, 3, '0', STR_PAD_LEFT);

        $conn->beginTransaction();

        $stmtEmp = $conn->prepare("
            INSERT INTO tblEmployee
                (employeeNum, clientId, firstName, lastName, middleName, nickName, emailAddress, mobileNumber, homeAddress, employmentStatus, departmentId, positionId, farmId, crewId, dateHired, addedBy)
            VALUES
                (:employeeNum, :clientId, :firstName, :lastName, :middleName, :nickName, :emailAddress, :mobileNumber, :homeAddress, :employmentStatus, :departmentId, :positionId, :farmId, :crewId, :dateHired, :addedBy)
        ");

        $stmtEmp->execute([
            ':employeeNum'      => $employeeNum,
            ':clientId'         => $clientId,
            ':firstName'        => $firstName,
            ':lastName'         => $lastName,
            ':middleName'       => $middleName,
            ':nickName'         => $nickName,
            ':emailAddress'     => $emailAddress,
            ':mobileNumber'     => $mobileNumber,
            ':homeAddress'      => $homeAddress,
            ':employmentStatus' => $employmentStatus,
            ':departmentId'     => $departmentId,
            ':positionId'       => $positionId,
            ':farmId'           => $farmId,
            ':crewId'           => $crewId,
            ':dateHired'        => $dateHired,
            ':addedBy'          => $userId
        ]);

        $employeeId = $conn->lastInsertId();

        // Handle ID Picture upload -> assets/images/employee/{employeeId}{DDMMYYYYHis}.{ext}
        $idPictureFileName = null;
        if (!empty($_FILES['empPhoto']['name']) && $_FILES['empPhoto']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../assets/images/employee/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $ext = strtolower(pathinfo($_FILES['empPhoto']['name'], PATHINFO_EXTENSION));
            if ($ext === '') {
                $ext = 'png';
            }

            $fileName = $employeeId . date('dmYHis') . '.' . $ext;
            $destPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['empPhoto']['tmp_name'], $destPath)) {
                $idPictureFileName = $fileName;
            }
        }

        $stmtDet = $conn->prepare("
            INSERT INTO tblEmployeeDetails
                (employeeId, IDPicture, SSSNum, philhealthNum, pagIbigNum, compensationType, payRate, payoutMethod, payoutNumber, addedBy)
            VALUES
                (:employeeId, :IDPicture, :SSSNum, :philhealthNum, :pagIbigNum, :compensationType, :payRate, :payoutMethod, :payoutNumber, :addedBy)
        ");

        $stmtDet->execute([
            ':employeeId'       => $employeeId,
            ':IDPicture'        => $idPictureFileName,
            ':SSSNum'           => $sssNum,
            ':philhealthNum'    => $philhealthNum,
            ':pagIbigNum'       => $pagIbigNum,
            ':compensationType' => $compensationType,
            ':payRate'          => $payRate,
            ':payoutMethod'     => $payoutMethod,
            ':payoutNumber'     => $payoutNumber,
            ':addedBy'          => $userId
        ]);

        // Also create login account in tblUser (default password = mobileNumber)
        if ($emailAddress !== null || $mobileNumber !== null) {
            $defaultPasswordRaw = $mobileNumber !== null ? $mobileNumber : $employeeNum;
            $hashedPassword     = password_hash($defaultPasswordRaw, PASSWORD_DEFAULT);
            $loginEmailValue    = $emailAddress !== null ? $emailAddress : $mobileNumber;

            $stmtUserInsert = $conn->prepare("
                INSERT INTO tblUser (clientId, firstName, lastName, userEmail, userContact, userPassword, isDeleted)
                VALUES (:clientId, :firstName, :lastName, :userEmail, :userContact, :userPassword, 0)
            ");
            $stmtUserInsert->execute([
                ':clientId'     => $clientId,
                ':firstName'    => $firstName,
                ':lastName'     => $lastName,
                ':userEmail'    => $loginEmailValue,
                ':userContact'  => $mobileNumber,
                ':userPassword' => $hashedPassword
            ]);
        }

        $conn->commit();

        echo json_encode([
            'status'      => 'success',
            'message'     => 'Employee registered successfully.',
            'employeeId'  => $employeeId,
            'employeeNum' => $employeeNum
        ]);
        exit;
    }

    echo json_encode(['status' => 'warning', 'message' => 'Invalid request method.']);
} catch (PDOException $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    echo json_encode(['status' => 'danger', 'message' => 'Database error: ' . $e->getMessage()]);
}
