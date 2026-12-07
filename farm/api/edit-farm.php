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

$stmtUser = $conn->prepare("SELECT clientId FROM tblUser WHERE userId = :userId LIMIT 1");
$stmtUser->execute([':userId' => $userId]);
$userRow  = $stmtUser->fetch(PDO::FETCH_ASSOC);
$clientId = isset($userRow['clientId']) && $userRow['clientId'] !== null ? (int) $userRow['clientId'] : 0;

$farmId        = (int) ($_POST['farmId'] ?? 0);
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

$cropStageJson = json_encode([
    'stage'    => $cropStageRaw !== '' ? $cropStageRaw : null,
    'cropYear' => $cropYearRaw !== '' ? $cropYearRaw : null
]);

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

if ($farmId <= 0 || $farmName === '' || $fieldNum === '') {
    echo json_encode(['status' => 'warning', 'message' => 'Valid Farm ID, Farm Name, and Field No. are required.']);
    exit;
}

// Handle any newly uploaded attachments
$newFiles = [];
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
        $origName = $_FILES['farmAttachments']['name'][$i];
        $ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION)) ?: 'png';
        $newName  = ($i + 1) . $dateTimeStr . $userId . '.' . $ext;
        if (move_uploaded_file($_FILES['farmAttachments']['tmp_name'][$i], $uploadDir . $newName)) {
            $newFiles[] = $newName;
        }
    }
}

// Merge remaining existing attachments + any newly uploaded files (max 4)
$existingAttachments = [];
if (isset($_POST['existingAttachments'])) {
    $decodedExisting = json_decode($_POST['existingAttachments'], true);
    if (is_array($decodedExisting)) {
        $existingAttachments = array_values(array_filter(array_map('strval', $decodedExisting)));
    }
}

// Fetch previous attachments so we can delete removed files from disk after commit
$oldAttachments = [];
$stmtOldAtt = $conn->prepare("
    SELECT d.farmAttachments
    FROM tblFarmDetails d
    INNER JOIN tblFarm f ON f.farmId = d.farmId
    WHERE f.farmId = :farmId AND f.clientId = :clientId AND f.isDeleted = 0
    LIMIT 1
");
$stmtOldAtt->execute([':farmId' => $farmId, ':clientId' => $clientId]);
$oldAttRaw = $stmtOldAtt->fetchColumn();
if ($oldAttRaw) {
    $decodedOld = json_decode($oldAttRaw, true);
    if (is_array($decodedOld)) {
        $oldAttachments = array_values(array_filter(array_map('strval', $decodedOld)));
    }
}

$removedAttachments = array_diff($oldAttachments, $existingAttachments);

$mergedAttachments = array_slice(array_merge($existingAttachments, $newFiles), 0, 4);
$farmAttachmentsJson = !empty($mergedAttachments) ? json_encode($mergedAttachments) : null;

try {
    $conn->beginTransaction();

    $stmtFarm = $conn->prepare("
        UPDATE tblFarm
        SET farmName = :farmName,
            fieldNum = :fieldNum,
            fieldLocation = :fieldLocation,
            fieldArea = :fieldArea,
            cropTypeId = :cropTypeId,
            fieldVariety = :fieldVariety,
            cropStage = :cropStage,
            datePlanted = :datePlanted,
            dateHarvested = :dateHarvested,
            newPlant = :newPlant,
            fieldStatus = :fieldStatus,
            modifiedBy = :modifiedBy,
            dateModified = NOW()
        WHERE farmId = :farmId AND clientId = :clientId AND isDeleted = 0
    ");

    $stmtFarm->execute([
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
        ':fieldStatus'   => $fieldStatus,
        ':modifiedBy'    => $userId,
        ':farmId'        => $farmId,
        ':clientId'      => $clientId
    ]);

    $stmtDet = $conn->prepare("
        UPDATE tblFarmDetails
        SET farmManager = :farmManager,
            soilType = :soilType,
            IrrigationStatus = :IrrigationStatus,
            farmYield = :farmYield,
            tonnageResult = :tonnageResult,
            LKGResult = :LKGResult,
            farmLong = :farmLong,
            farmLat = :farmLat,
            farmAttachments = :farmAttachments,
            remarksObservation = :remarksObservation
        WHERE farmId = :farmId
    ");
    $stmtDet->execute([
        ':farmManager'        => $farmManager,
        ':soilType'           => $soilType,
        ':IrrigationStatus'   => $irrigationStatus,
        ':farmYield'          => $farmYield,
        ':tonnageResult'      => $tonnageResult,
        ':LKGResult'          => $lkgResult,
        ':farmLong'           => $farmLong,
        ':farmLat'            => $farmLat,
        ':farmAttachments'    => $farmAttachmentsJson,
        ':remarksObservation' => $remarksObservation,
        ':farmId'             => $farmId
    ]);

    $conn->commit();

    // Permanently delete removed image files from assets/images/field/
    if (!empty($removedAttachments)) {
        $fieldImgDir = __DIR__ . '/../../assets/images/field/';
        foreach ($removedAttachments as $removedFile) {
            $safeName = basename($removedFile);
            $fullPath = $fieldImgDir . $safeName;
            if ($safeName !== '' && is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
    }

    echo json_encode([
        'status'  => 'success',
        'message' => 'Field updated successfully.'
    ]);
} catch (PDOException $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    echo json_encode([
        'status'  => 'warning',
        'message' => 'Failed to update field: ' . $e->getMessage()
    ]);
}
