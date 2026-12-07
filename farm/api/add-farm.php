<?php
header('Content-Type: application/json');

require_once '../../general-library/database.php';
require_once '../../include/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'warning', 'message' => 'Invalid request method.']);
    exit;
}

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

// Step 1: tblFarm fields
$farmName      = trim($_POST['farmName'] ?? '');
$fieldNum      = trim($_POST['fieldNum'] ?? '');
$fieldLocation = trim($_POST['fieldLocation'] ?? '') ?: null;
$fieldArea     = ($_POST['fieldArea'] ?? '') !== '' ? (float) $_POST['fieldArea'] : null;
$cropTypeId    = ($_POST['cropTypeId'] ?? '') !== '' ? (int) $_POST['cropTypeId'] : null;
$fieldVariety  = trim($_POST['fieldVariety'] ?? '') ?: null;
$cropStageRaw  = trim($_POST['cropStage'] ?? '');
$cropYearRaw   = trim($_POST['cropYear'] ?? '');
$datePlanted   = trim($_POST['datePlanted'] ?? '') ?: null;
$dateHarvested = trim($_POST['dateHarvested'] ?? '') ?: null;
$newPlant      = isset($_POST['newPlant']) ? (int) $_POST['newPlant'] : 0;
$fieldStatus   = trim($_POST['fieldStatus'] ?? '') ?: 'Active';

// Build cropStage JSON
$cropStageJson = json_encode([
    'stage'    => $cropStageRaw !== '' ? $cropStageRaw : null,
    'cropYear' => $cropYearRaw !== '' ? $cropYearRaw : null
]);

// Step 2 & 3 & 4: tblFarmDetails fields
$farmManager        = trim($_POST['farmManager'] ?? '') ?: null;
$soilType           = trim($_POST['soilType'] ?? '') ?: null;
$irrigationStatus   = trim($_POST['IrrigationStatus'] ?? '') ?: 'None';
$allowedIrrigation  = ['Irrigated', 'Rainfed', 'Drip', 'Sprinkler', 'None'];
if (!in_array($irrigationStatus, $allowedIrrigation, true)) {
    $irrigationStatus = 'None';
}
$farmYield          = ($_POST['farmYield'] ?? '') !== '' ? (float) $_POST['farmYield'] : null;
$tonnageResult      = ($_POST['tonnageResult'] ?? '') !== '' ? (float) $_POST['tonnageResult'] : null;
$lkgResult          = ($_POST['LKGResult'] ?? '') !== '' ? (float) $_POST['LKGResult'] : null;
$farmLat            = ($_POST['farmLat'] ?? '') !== '' ? (float) $_POST['farmLat'] : null;
$farmLong           = ($_POST['farmLong'] ?? '') !== '' ? (float) $_POST['farmLong'] : null;
$remarksObservation = trim($_POST['remarksObservation'] ?? '') ?: null;

if ($farmName === '' || $fieldNum === '') {
    echo json_encode(['status' => 'warning', 'message' => 'Farm Name and Field No. are required.']);
    exit;
}

// Handle up to 4 file uploads -> INCREMENTDATETIMEUSERID.png (or original ext)
$savedFiles = [];
if (!empty($_FILES['farmAttachments']['name'][0])) {
    $uploadDir = __DIR__ . '/../../assets/images/field/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $dateTimeStr = date('YmdHis');
    $fileCount   = min(count($_FILES['farmAttachments']['name']), 4);

    for ($i = 0; $i < $fileCount; $i++) {
        if ($_FILES['farmAttachments']['error'][$i] !== UPLOAD_ERR_OK) {
            continue;
        }

        $origName  = $_FILES['farmAttachments']['name'][$i];
        $ext       = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        if ($ext === '') {
            $ext = 'png';
        }

        $increment = $i + 1;
        $newName   = $increment . $dateTimeStr . $userId . '.' . $ext;
        $destPath  = $uploadDir . $newName;

        if (move_uploaded_file($_FILES['farmAttachments']['tmp_name'][$i], $destPath)) {
            $savedFiles[] = $newName;
        }
    }
}

$farmAttachmentsJson = !empty($savedFiles) ? json_encode($savedFiles) : null;

try {
    $conn->beginTransaction();

    $stmtFarm = $conn->prepare("
        INSERT INTO tblFarm
            (clientId, farmName, fieldNum, fieldLocation, fieldArea, cropTypeId, fieldVariety, cropStage, datePlanted, dateHarvested, newPlant, fieldStatus)
        VALUES
            (:clientId, :farmName, :fieldNum, :fieldLocation, :fieldArea, :cropTypeId, :fieldVariety, :cropStage, :datePlanted, :dateHarvested, :newPlant, :fieldStatus)
    ");

    $stmtFarm->execute([
        ':clientId'      => $clientId,
        ':farmName'      => $farmName,
        ':fieldNum'      => $fieldNum,
        ':fieldLocation' => $fieldLocation,
        ':fieldArea'     => $fieldArea,
        ':cropTypeId'    => $cropTypeId,
        ':fieldVariety'  => $fieldVariety,
        ':cropStage'     => $cropStageJson,
        ':datePlanted'   => $datePlanted,
        ':dateHarvested' => $dateHarvested,
        ':newPlant'      => $newPlant,
        ':fieldStatus'   => $fieldStatus
    ]);

    $farmId = $conn->lastInsertId();

    $stmtDetails = $conn->prepare("
        INSERT INTO tblFarmDetails
            (farmId, farmManager, soilType, IrrigationStatus, farmYield, tonnageResult, LKGResult, farmLong, farmLat, farmAttachments, remarksObservation)
        VALUES
            (:farmId, :farmManager, :soilType, :IrrigationStatus, :farmYield, :tonnageResult, :LKGResult, :farmLong, :farmLat, :farmAttachments, :remarksObservation)
    ");

    $stmtDetails->execute([
        ':farmId'             => $farmId,
        ':farmManager'        => $farmManager,
        ':soilType'           => $soilType,
        ':IrrigationStatus'   => $irrigationStatus,
        ':farmYield'          => $farmYield,
        ':tonnageResult'      => $tonnageResult,
        ':LKGResult'          => $lkgResult,
        ':farmLong'           => $farmLong,
        ':farmLat'            => $farmLat,
        ':farmAttachments'    => $farmAttachmentsJson,
        ':remarksObservation' => $remarksObservation
    ]);

    $conn->commit();

    echo json_encode([
        'status'  => 'success',
        'message' => 'Field has been added successfully.',
        'farmId'  => $farmId
    ]);
} catch (PDOException $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    echo json_encode([
        'status'  => 'warning',
        'message' => 'Failed to add field: ' . $e->getMessage()
    ]);
}
