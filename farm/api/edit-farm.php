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

$fieldId        = (int) ($_POST['fieldId'] ?? 0);
$farmName      = trim($_POST['farmName'] ?? '');
$fieldNum      = trim($_POST['fieldNum'] ?? '');
$fieldLocation = trim($_POST['fieldLocation'] ?? '') ?: null;
$fieldArea     = ($_POST['fieldArea'] ?? '') !== '' ? (float) $_POST['fieldArea'] : null;
$cropTypeId    = ($_POST['cropTypeId'] ?? '') !== '' ? (int) $_POST['cropTypeId'] : null;
$customCrop    = trim($_POST['customCropType'] ?? '');
$fieldVariety  = trim($_POST['fieldVariety'] ?? '') ?: null;
$customVar     = trim($_POST['customVariety'] ?? '');

if ($customCrop !== '') {
    try {
        $stmtChk = $conn->prepare("SELECT cropTypeId FROM tblCropType WHERE cropTypeName = :name AND (isDefault = 1 OR clientId = :cid) AND isDeleted = 0 LIMIT 1");
        $stmtChk->execute([':name' => $customCrop, ':cid' => $clientId]);
        $existingCt = $stmtChk->fetch(PDO::FETCH_ASSOC);
        if ($existingCt) {
            $cropTypeId = (int) $existingCt['cropTypeId'];
        } else {
            $stmtIns = $conn->prepare("INSERT INTO tblCropType (clientId, cropTypeName, isDefault, addedBy) VALUES (:cid, :name, 0, :uid)");
            $stmtIns->execute([':cid' => $clientId, ':name' => $customCrop, ':uid' => $userId]);
            $cropTypeId = (int) $conn->lastInsertId();
        }
    } catch (PDOException $e) {}
}

if ($customVar !== '') {
    $fieldVariety = $customVar;
    try {
        $stmtChkV = $conn->prepare("SELECT varietyId FROM tblVariety WHERE varietyName = :name AND (isDefault = 1 OR clientId = :cid) AND isDeleted = 0 LIMIT 1");
        $stmtChkV->execute([':name' => $customVar, ':cid' => $clientId]);
        if (!$stmtChkV->fetch(PDO::FETCH_ASSOC)) {
            $stmtInsV = $conn->prepare("INSERT INTO tblVariety (clientId, varietyName, isDefault, addedBy) VALUES (:cid, :name, 0, :uid)");
            $stmtInsV->execute([':cid' => $clientId, ':name' => $customVar, ':uid' => $userId]);
        }
    } catch (PDOException $e) {}
}
$customStage   = trim($_POST['customCropStage'] ?? '');
$cropStageRaw  = $customStage !== '' ? $customStage : trim($_POST['cropStage'] ?? '');
if ($cropStageRaw === '__other__') {
    $cropStageRaw = '';
}
if ($customStage !== '') {
    try {
        $stmtChkSt = $conn->prepare("SELECT cropStageId FROM tblCropStage WHERE cropStageName = :name AND (isDefault = 1 OR clientId = :cid) AND isDeleted = 0 LIMIT 1");
        $stmtChkSt->execute([':name' => $customStage, ':cid' => $clientId]);
        if (!$stmtChkSt->fetch(PDO::FETCH_ASSOC)) {
            $stmtInsSt = $conn->prepare("INSERT INTO tblCropStage (clientId, cropStageName, isDefault, addedBy) VALUES (:cid, :name, 0, :uid)");
            $stmtInsSt->execute([':cid' => $clientId, ':name' => $customStage, ':uid' => $userId]);
        }
    } catch (PDOException $e) {}
}
$ratoonRaw     = trim($_POST['customRatoon'] ?? '') !== '' ? trim($_POST['customRatoon']) : trim($_POST['ratoonType'] ?? '');
if ($ratoonRaw === '__other__') {
    $ratoonRaw = '';
}
$cropYearRaw   = trim($_POST['cropYear'] ?? '');
$datePlanted   = trim($_POST['datePlanted'] ?? '') ?: null;
$dateHarvested = trim($_POST['dateHarvested'] ?? '') ?: null;
$newPlant      = isset($_POST['newPlant']) ? (int) $_POST['newPlant'] : 0;
$fieldStatus   = trim($_POST['fieldStatus'] ?? '') ?: 'Active';

$cropStageJson = json_encode([
    'stage'    => $cropStageRaw !== '' ? $cropStageRaw : null,
    'ratoon'   => $ratoonRaw !== '' ? $ratoonRaw : null,
    'cropYear' => $cropYearRaw !== '' ? $cropYearRaw : null
]);

$fieldManager       = trim($_POST['fieldManager'] ?? $_POST['farmManager'] ?? '') ?: null;
$soilType           = trim($_POST['soilType'] ?? '') ?: null;
$customSoil         = trim($_POST['customSoilType'] ?? '');
if ($customSoil !== '') {
    $soilType = $customSoil;
    try {
        $stmtChkS = $conn->prepare("SELECT soilTypeId FROM tblSoilType WHERE soilTypeName = :name AND (isDefault = 1 OR clientId = :cid) AND isDeleted = 0 LIMIT 1");
        $stmtChkS->execute([':name' => $customSoil, ':cid' => $clientId]);
        if (!$stmtChkS->fetch(PDO::FETCH_ASSOC)) {
            $stmtInsS = $conn->prepare("INSERT INTO tblSoilType (clientId, soilTypeName, isDefault, addedBy) VALUES (:cid, :name, 0, :uid)");
            $stmtInsS->execute([':cid' => $clientId, ':name' => $customSoil, ':uid' => $userId]);
        }
    } catch (PDOException $e) {}
} elseif ($soilType === '__other__') {
    $soilType = null;
}

$irrigationStatus   = trim($_POST['IrrigationStatus'] ?? '') ?: 'None';
$customIrr          = trim($_POST['customIrrigationStatus'] ?? '');
if ($customIrr !== '') {
    $irrigationStatus = $customIrr;
    try {
        $stmtChkI = $conn->prepare("SELECT irrigationId FROM tblIrrigation WHERE irrigationName = :name AND (isDefault = 1 OR clientId = :cid) AND isDeleted = 0 LIMIT 1");
        $stmtChkI->execute([':name' => $customIrr, ':cid' => $clientId]);
        if (!$stmtChkI->fetch(PDO::FETCH_ASSOC)) {
            $stmtInsI = $conn->prepare("INSERT INTO tblIrrigation (clientId, irrigationName, isDefault, addedBy) VALUES (:cid, :name, 0, :uid)");
            $stmtInsI->execute([':cid' => $clientId, ':name' => $customIrr, ':uid' => $userId]);
        }
    } catch (PDOException $e) {}
} elseif ($irrigationStatus === '__other__') {
    $irrigationStatus = 'None';
}
$farmYield          = ($_POST['farmYield'] ?? '') !== '' ? (float) $_POST['farmYield'] : null;
$tonnageResult      = ($_POST['tonnageResult'] ?? '') !== '' ? (float) $_POST['tonnageResult'] : null;
$lkgResult          = ($_POST['LKGResult'] ?? '') !== '' ? (float) $_POST['LKGResult'] : null;
$farmLat            = ($_POST['farmLat'] ?? '') !== '' ? (float) $_POST['farmLat'] : null;
$farmLong           = ($_POST['farmLong'] ?? '') !== '' ? (float) $_POST['farmLong'] : null;
$remarksObservation = trim($_POST['remarksObservation'] ?? '') ?: null;

if ($fieldId <= 0 || $farmName === '' || $fieldNum === '') {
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
    FROM tblFieldDetails d
    INNER JOIN tblField f ON f.fieldId = d.fieldId
    WHERE f.fieldId = :fieldId AND f.clientId = :clientId AND f.isDeleted = 0
    LIMIT 1
");
$stmtOldAtt->execute([':fieldId' => $fieldId, ':clientId' => $clientId]);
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
        UPDATE tblField
        SET farmName = :farmName,
            fieldNum = :fieldNum,
            fieldLocation = :fieldLocation,
            fieldArea = :fieldArea,
            cropTypeId = :cropTypeId,
            fieldVariety = :fieldVariety,
            cropStage = :cropStage,
            datePlanted = :datePlanted,
            estimatedHarvestDate = :estimatedHarvestDate,
            newPlant = :newPlant,
            fieldStatus = :fieldStatus,
            modifiedBy = :modifiedBy,
            dateModified = NOW()
        WHERE fieldId = :fieldId AND clientId = :clientId AND isDeleted = 0
    ");

    $stmtFarm->execute([
        ':farmName'      => $farmName,
        ':fieldNum'      => $fieldNum,
        ':fieldLocation' => $fieldLocation,
        ':fieldArea'     => $fieldArea,
        ':cropTypeId'    => $cropTypeId,
        ':fieldVariety'  => $fieldVariety,
        ':cropStage'     => $cropStageJson,
        ':datePlanted'          => $datePlanted,
        ':estimatedHarvestDate' => $dateHarvested,
        ':newPlant'             => $newPlant,
        ':fieldStatus'   => $fieldStatus,
        ':modifiedBy'    => $userId,
        ':fieldId'        => $fieldId,
        ':clientId'      => $clientId
    ]);

    $stmtDet = $conn->prepare("
        UPDATE tblFieldDetails
        SET fieldManager = :fieldManager,
            soilType = :soilType,
            IrrigationStatus = :IrrigationStatus,
            farmLong = :farmLong,
            farmLat = :farmLat,
            farmAttachments = :farmAttachments,
            remarksObservation = :remarksObservation
        WHERE fieldId = :fieldId
    ");
    $stmtDet->execute([
        ':fieldManager'       => $fieldManager,
        ':soilType'           => $soilType,
        ':IrrigationStatus'   => $irrigationStatus,
        ':farmLong'           => $farmLong,
        ':farmLat'            => $farmLat,
        ':farmAttachments'    => $farmAttachmentsJson,
        ':remarksObservation' => $remarksObservation,
        ':fieldId'             => $fieldId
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
