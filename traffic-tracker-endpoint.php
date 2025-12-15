<?php
require_once __DIR__ . "/common/config.php";
if ($conn->connect_error) {
    http_response_code(500);
    exit('Database connection failed.');
}

$data = json_decode(file_get_contents("php://input"), true);
if (
    isset($data['type'], $data['page']) &&
    in_array($data['type'], ['call', 'whatsapp'])
) {
    $type = $data['type'];
    $page = filter_var($data['page'], FILTER_SANITIZE_URL);
    if (!filter_var($page, FILTER_VALIDATE_URL)) {
        http_response_code(400);
        exit('Invalid page URL.');
    }

    $created_at = date('Y-m-d H:i:s');
    $stmt = $conn->prepare("INSERT INTO call_and_whatsapp_tracking (type, page, created_at) VALUES (?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("sss", $type, $page, $created_at);
        $stmt->execute();
        $stmt->close();
        echo 'Recorded successfully.';
    } else {
        http_response_code(500);
        echo 'Failed to prepare statement.';
    }
} else {
    http_response_code(400);
    echo 'Invalid input.';
}

$conn->close();
