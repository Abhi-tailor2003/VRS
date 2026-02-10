<?php
include 'init.php';

$data = json_decode(file_get_contents("php://input"), true);
// print_r($data);
// die;

if (empty($data['fcm_token'])) {
    http_response_code(400);
    echo json_encode(['error' => 'FCM token required']);
    exit;
}

if (empty($data['user_id']) || empty($data['app_name'])) {
    http_response_code(400);
    echo json_encode(['error' => 'user_id and app_name required']);
    exit;
}

$insertSql = "INSERT INTO app_device_tokens (user_id, fcm_token, device_type, app_name) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE fcm_token = VALUES(fcm_token)";
$insertStmt = $conn->prepare($insertSql);

if (!$insertStmt) {
    $errors[] = ['errors' => ['Database error: ' . $conn->error]];
}

$user_id = $data['user_id'];
$fcm_token = $data['fcm_token'];
$device_type = "android";
$app_name = $data['app_name'];

$insertStmt->bind_param(
    'ssss',
    $user_id,
    $fcm_token,
    $device_type,
    $app_name
);

if (!$insertStmt->execute()) {
    $errors[] = [
        'errors' => ['Database error: ' . $insertStmt->error]
    ];
}
$insertStmt->close();

echo json_encode(['status' => 'token saved']);
