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

$fieldId    = (int) ($_POST['fieldId'] ?? 0);
$mapVertex = $_POST['mapVertex'] ?? '[]';

if ($fieldId <= 0) {
    echo json_encode(['status' => 'danger', 'message' => 'Invalid farm ID.']);
    exit;
}

// Validate JSON
$decoded = json_decode($mapVertex, true);
if (!is_array($decoded)) {
    echo json_encode(['status' => 'danger', 'message' => 'Invalid boundary coordinates format.']);
    exit;
}

try {
    $stmt = $conn->prepare("
        UPDATE tblField
        SET mapVertex = :mapVertex, modifiedBy = :modifiedBy, dateModified = NOW()
        WHERE fieldId = :fieldId AND clientId = :clientId AND isDeleted = 0
    ");
    $stmt->execute([
        ':mapVertex'  => json_encode($decoded),
        ':modifiedBy' => $userId,
        ':fieldId'     => $fieldId,
        ':clientId'   => $clientId
    ]);

    echo json_encode([
        'status'  => 'success',
        'message' => 'Parcel boundary saved successfully.'
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'status'  => 'danger',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
