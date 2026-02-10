<?php

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'init.php';

// Token check
$headers = getallheaders();
$token = $headers['token'] ?? '';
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
        'data' => '',
        'errors' => []
    ]);
    exit;
}

// Required fields
$required_fields = ['employee_id', 'name'];
$errors = [];

foreach ($required_fields as $field) {
    if (!isset($data[$field]) || empty(trim($data[$field]))) {
        $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
    }
}


// Return validation errors
if (!empty($errors)) {
    echo json_encode([
        'success' => false,
        'message' => 'Validation errors',
        'data' => '',
        'errors' => $errors
    ]);
    exit;
}

$employee_id = $data['employee_id'];
$name = $data['name'];

// Fetch user
$sql = "SELECT id FROM add_users WHERE employee_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $employee_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'User not found',
        'data' => '',
        'errors' => []
    ]);
    $stmt->close();
    $conn->close();
    exit;
}

$stmt->close();

// Update password
$update_sql = "UPDATE add_users SET name = ? WHERE employee_id = ?";
$update_stmt = $conn->prepare($update_sql);
$update_stmt->bind_param('ss', $name, $employee_id);

if ($update_stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Name updated successfully',
        'data' => '',
        'errors' => []
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $update_stmt->error,
        'data' => '',
        'errors' => []
    ]);
}

$update_stmt->close();
$conn->close();
