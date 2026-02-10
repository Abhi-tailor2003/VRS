<?php
http_response_code(404);
header('Content-Type: application/json');
echo json_encode([
    'success' => false,
    'message' => 'API endpoint not found. Please check the URL.',
    'data' => '',
    'errors' => '404 Eror'
]);
