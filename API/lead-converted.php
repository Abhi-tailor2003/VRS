<?php

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'init.php';

// Token check
$headers = getallheaders();
$token = $headers['Token'] ?? '';
if ($token !== 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid token',
        'data' => '',
        'errors' => []
    ]);
    exit;
}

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

// Required fields
$required_fields = ['id', 'store_name', 'store_id', 'updated_at', 'remark'];

$errors = [];

// Check required fields
foreach ($required_fields as $field) {
    if (!isset($data[$field]) || empty(trim($data[$field]))) {
        $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
    }
}

if (!empty($errors)) {
    echo json_encode([
        'success' => false,
        'message' => 'Validation failed',
        'data' => '',
        'errors' => $errors
    ]);
    exit;
}

// Check if customer exists
$checkSql = "SELECT id FROM customer_data WHERE id = ?";
$checkStmt = $conn->prepare($checkSql);
$checkStmt->bind_param('i', $data['id']);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows == 0) {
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

// Update customer data
$updateSql = "UPDATE customer_data SET store_name = ?, store_id = ?, status = 'converted', updated_at = ?, remark = ? WHERE id = ?";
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

$updateStmt->bind_param(
    'ssssi',
    $data['store_name'],
    $data['store_id'],
    $data['updated_at'],
    $data['remark'],
    $data['id']
);

if ($updateStmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Lead converted successfully',
        'data' => '',
        'errors' => []
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to update customer data: ' . $updateStmt->error,
        'data' => '',
        'errors' => []
    ]);
}

$updateStmt->close();
$conn->close();

?>
