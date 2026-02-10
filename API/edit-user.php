<?php

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'init.php';

// Get POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Token check
$token = $_REQUEST['token'] ?? $_SESSION['token'] ?? ($data['token'] ?? '');
if ($token !== 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid token',
        'data' => '',
        'errors' => []
    ]);
    exit;
}

if (!$data) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid input data',
        'data' => '',
        'errors' => []
    ]);
    exit;
}

// Required fields for edit
$required_fields = ['employee_id', 'name', 'phone_number', 'email', 'area', 'pincode'];
$errors = [];

// Validation functions
function isPhoneNumberValid($phone) {
    return preg_match('/^[0-9]{10}$/', $phone);
}

foreach ($required_fields as $field) {
    if (!isset($data[$field]) || empty(trim($data[$field]))) {
        $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
    }
}

if (empty($errors)) {
    // Phone number validation
    if (!isPhoneNumberValid($data['phone_number'])) {
        $errors[] = 'Phone number must be 10 digits';
    }

    // Password validation if provided
    if (!empty($data['new_password'])) {
        if (strlen($data['new_password']) < 6) {
            $errors[] = 'Password must be at least 6 characters long';
        }
        if ($data['new_password'] !== $data['confirm_password']) {
            $errors[] = 'Passwords do not match';
        }
    }
}

// If there are validation errors, return them
if (!empty($errors)) {
    echo json_encode([
        'success' => false,
        'message' => 'Validation errors',
        'data' => '',
        'errors' => $errors
    ]);
    exit;
}

// Check if user exists
$checkSql = "SELECT id FROM add_users WHERE employee_id = ?";
$checkStmt = $conn->prepare($checkSql);
$checkStmt->bind_param('s', $data['employee_id']);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'User not found',
        'data' => '',
        'errors' => []
    ]);
    $checkStmt->close();
    $conn->close();
    exit;
}
$checkStmt->close();

// Update user
$updateFields = ['name', 'phone_number', 'email', 'area', 'pincode'];
$updateSql = "UPDATE add_users SET " . implode(' = ?, ', $updateFields) . " = ? WHERE employee_id = ?";
$updateStmt = $conn->prepare($updateSql);

if (!$updateStmt) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $conn->error,
        'data' => '',
        'errors' => []
    ]);
    $conn->close();
    exit;
}

$bindParams = [];
foreach ($updateFields as $field) {
    $bindParams[] = $data[$field];
}
$bindParams[] = $data['employee_id'];

$updateStmt->bind_param(str_repeat('s', count($bindParams)), ...$bindParams);

if ($updateStmt->execute()) {
    // Update password if provided
    if (!empty($data['new_password'])) {
        $hashedPassword = password_hash($data['new_password'], PASSWORD_DEFAULT);
        $passwordSql = "UPDATE add_users SET password = ? WHERE employee_id = ?";
        $passwordStmt = $conn->prepare($passwordSql);
        $passwordStmt->bind_param('ss', $hashedPassword, $data['employee_id']);
        $passwordStmt->execute();
        $passwordStmt->close();
    }

    echo json_encode([
        'success' => true,
        'message' => 'User updated successfully',
        'data' => '',
        'errors' => []
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $updateStmt->error,
        'data' => '',
        'errors' => []
    ]);
}

$updateStmt->close();
$conn->close();

?>
