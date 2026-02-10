<?php

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'init.php';

// Get POST data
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

// Token check
$token = $data['token'] ?? '';
if ($token !== 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid token',
        'data' => '',
        'errors' => []
    ]);
    exit;
}

// Required fields
$required_fields = ['employee_id', 'name', 'password', 'phone_number', 'role'];
$errors = [];

// Validation functions
function isPhoneNumberValid($phone) {
    return preg_match('/^[0-9]{10}$/', $phone);
}

function isValidRole($role) {
    return in_array($role, ['admin', 'viewer']);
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

    // Role validation
    if (!isValidRole($data['role'])) {
        $errors[] = 'Role must be either admin or viewer';
    }

    // Password validation - min 6 chars
    if (strlen($data['password']) < 6) {
        $errors[] = 'Password must be at least 6 characters long';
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

// Check for duplicates
$checkSql = "SELECT id FROM admin WHERE employee_id = ? OR phone_number = ?";
$checkStmt = $conn->prepare($checkSql);
$checkStmt->bind_param('ss', $data['employee_id'], $data['phone_number']);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows > 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Employee ID or phone number already exists',
        'data' => '',
        'errors' => []
    ]);
    $checkStmt->close();
    $conn->close();
    exit;
}
$checkStmt->close();

// Hash the password
$hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);

// Insert into DB
$insertSql = "INSERT INTO admin (employee_id, name, password, phone_number, role) VALUES (?, ?, ?, ?, ?)";
$insertStmt = $conn->prepare($insertSql);

if (!$insertStmt) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $conn->error,
        'data' => '',
        'errors' => []
    ]);
    $conn->close();
    exit;
}

$insertStmt->bind_param(
    'sssss',
    $data['employee_id'],
    $data['name'],
    $hashed_password,
    $data['phone_number'],
    $data['role']
);

if ($insertStmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Admin added successfully',
        'data' => '',
        'errors' => []
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $insertStmt->error,
        'data' => '',
        'errors' => []
    ]);
}

$insertStmt->close();
$conn->close();

?>
