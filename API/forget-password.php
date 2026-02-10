<?php

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'init.php';

// Token check
$token = $_POST['token'] ?? '';
if ($token !== 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid token',
        'data' => '',
        'errors' => []
    ]);
    exit;
}

// Read input
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid input data',
        'data'=>'',
        'errors' => []
    ]);
    exit;
}

// Required fields
$required_fields = ['phone_number', 'new_password'];
$errors = [];

foreach ($required_fields as $field) {
    if (!isset($data[$field]) || empty(trim($data[$field]))) {
        $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
    }
}

// Password strength check
if (isset($data['new_password']) && strlen($data['new_password']) < 6) {
    $errors[] = 'New password must be at least 6 characters';
}

// Return validation errors
if (!empty($errors)) {
    echo json_encode([
        'success' => false,
        'message' => 'Validation errors',
        'data'=>'',
        'errors' => $errors
    ]);
    exit;
}

$phone_number = $data['phone_number'];
$new_password = $data['new_password'];

// Update password
$new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
$update_sql = "UPDATE add_users SET password = ? WHERE phone_number = ?";
$update_stmt = $conn->prepare($update_sql);
$update_stmt->bind_param('ss', $new_hashed_password, $phone_number);

if ($update_stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Password updated successfully',
        'data'=>'',
        'errors' => []
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $update_stmt->error,
        'data'=>'',
        'errors' => []
    ]);
}

$update_stmt->close();
$conn->close();

?>
