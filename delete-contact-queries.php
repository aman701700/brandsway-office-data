<?php
require_once __DIR__ . "/common/config.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
if (!isset($data['refId']) || !is_array($data['refId'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid input.']);
    exit;
}

$refIds = array_map('intval', $data['refId']);

if (count($refIds) === 0) {
    echo json_encode(['success' => false, 'message' => 'No IDs provided.']);
    exit;
}

$idList = implode(',', $refIds);
$sql = "UPDATE form_data SET status = 1 WHERE id IN ($idList)";
$result = mysqli_query($db, $sql);

if ($result) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => mysqli_error($db)]);
}
