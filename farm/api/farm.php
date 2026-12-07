<?php
header('Content-Type: application/json');

require_once '../../general-library/database.php';
require_once '../../include/config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'warning', 'message' => 'Unauthorized. Please log in again.']);
    exit;
}

$userId = (int) $_SESSION['user_id'];

$stmtUser = $conn->prepare("SELECT clientId FROM tblUser WHERE userId = :userId LIMIT 1");
$stmtUser->execute([':userId' => $userId]);
$userRow  = $stmtUser->fetch(PDO::FETCH_ASSOC);
$clientId = isset($userRow['clientId']) && $userRow['clientId'] !== null ? (int) $userRow['clientId'] : 0;

try {
    $stmt = $conn->prepare("
        SELECT
            f.farmId,
            f.farmName,
            f.fieldNum,
            f.fieldLocation,
            f.fieldArea,
            f.cropTypeId,
            ct.cropTypeName,
            f.fieldVariety,
            f.cropStage,
            f.datePlanted,
            f.dateHarvested,
            f.newPlant,
            f.fieldStatus,
            f.mapVertex,
            d.farmManager,
            d.soilType,
            d.IrrigationStatus,
            d.farmYield,
            d.tonnageResult,
            d.LKGResult,
            d.farmLat,
            d.farmLong,
            d.farmAttachments,
            d.remarksObservation
        FROM tblFarm f
        LEFT JOIN tblFarmDetails d ON d.farmId = f.farmId
        LEFT JOIN tblCropType ct ON ct.cropTypeId = f.cropTypeId
        WHERE f.clientId = :clientId AND f.isDeleted = 0
        ORDER BY f.farmId DESC
    ");
    $stmt->execute([':clientId' => $clientId]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['status' => 'success', 'data' => $rows]);
} catch (PDOException $e) {
    echo json_encode(['status' => 'warning', 'message' => 'Database error: ' . $e->getMessage()]);
}
