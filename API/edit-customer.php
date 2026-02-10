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
$required_fields = ['id', 'mobile_no', 'name', 'model', 'address', 'pincode'];
$errors = [];

// Validation functions
function isPhoneNumberValid($phone) {
    return preg_match('/^[0-9]{10}$/', $phone);
}

function isDateValid($date) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

foreach ($required_fields as $field) {
    if (!isset($data[$field]) || empty(trim($data[$field]))) {
        $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
    }
}

if (empty($errors)) {
    // Phone number validation
    if (!isPhoneNumberValid($data['mobile_no'])) {
        $errors[] = 'Mobile number must be 10 digits';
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

// Trim mobile_no
$data['mobile_no'] = trim($data['mobile_no']);

// Check if customer exists by id
$checkSql = "SELECT id FROM customer_data WHERE id = ?";
$checkStmt = $conn->prepare($checkSql);
$checkStmt->bind_param('i', $data['id']);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Customer not found',
        'data' => '',
        'errors' => []
    ]);
    $checkStmt->close();
    $conn->close();
    exit;
}
$checkStmt->close();

// Update customer
$updateFields = ['mobile_no', 'name', 'model', 'address', 'pincode'];
$updateSql = "UPDATE customer_data SET " . implode(' = ?, ', $updateFields) . " = ? WHERE id = ?";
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
$bindParams[] = $data['id'];

$updateStmt->bind_param(str_repeat('s', count($bindParams)), ...$bindParams);

if ($updateStmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Customer updated successfully',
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
