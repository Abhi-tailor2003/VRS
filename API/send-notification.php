<?php
require '../vendor/autoload.php';
require 'init.php';

use Google\Auth\OAuth2;

$data = json_decode(file_get_contents("php://input"), true);
// Validate required POST data
if (!isset($data['title']) || !isset($data['body']) || !isset($data['user_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'title, body, and user_id are required']);
    exit;
}

$serviceAccountPath = __DIR__ . '/uploads/service-account.json';
$projectId = 'vretailer-59942';
$app_name = 'new_app';

// 🔐 Get Access Token
$creds = json_decode(file_get_contents($serviceAccountPath), true);

$oauth = new OAuth2([
    'audience' => 'https://oauth2.googleapis.com/token',
    'issuer' => $creds['client_email'],
    'signingAlgorithm' => 'RS256',
    'signingKey' => $creds['private_key'],
    'tokenCredentialUri'   => 'https://oauth2.googleapis.com/token',
    'scope' => ['https://www.googleapis.com/auth/firebase.messaging'],
]);

$tokenData = $oauth->fetchAuthToken();
$accessToken = $tokenData['access_token'];

// 🔍 Fetch tokens
$stmt = $conn->prepare("SELECT fcm_token FROM app_device_tokens WHERE user_id = ?");
$stmt->bind_param('s', $data['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$tokens = $result->fetch_all(MYSQLI_ASSOC);
$tokens = array_column($tokens, 'fcm_token');

foreach ($tokens as $token) {

    $payload = [
        'message' => [
            'token' => $token,
            'notification' => [
                'title' => $data['title'],
                'body' => $data['body']
            ]
        ]
    ];

    $ch = curl_init("https://fcm.googleapis.com/v1/projects/$projectId/messages:send");
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer $accessToken",
            "Content-Type: application/json"
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => json_encode($payload)
    ]);

    curl_exec($ch);
    curl_close($ch);
}

echo json_encode(['status' => 'notifications sent']);
