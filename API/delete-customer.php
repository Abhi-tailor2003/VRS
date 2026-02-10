<?php

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'init.php';

// Get POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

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

if (!$data || !isset($data['mobile_no']) || empty(trim($data['mobile_no']))) {
    echo json_encode([
        'success' => false,
        'message' => 'Mobile number is required',
        'data' => '',
        'errors' => []
    ]);
    exit;
}

$mobile_no = trim($data['mobile_no']);

// Check if customer exists
$checkSql = "SELECT id FROM customer_data WHERE mobile_no = ?";
$checkStmt = $conn->prepare($checkSql);
$checkStmt->bind_param('s', $mobile_no);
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

// Delete customer
$deleteSql = "DELETE FROM customer_data WHERE mobile_no = ?";
$deleteStmt = $conn->prepare($deleteSql);

if (!$deleteStmt) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $conn->error,
        'data' => '',
        'errors' => []
    ]);
    $conn->close();
    exit;
}

$deleteStmt->bind_param('s', $mobile_no);

if ($deleteStmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Customer deleted successfully',
        'data' => '',
        'errors' => []
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $deleteStmt->error,
        'data' => '',
        'errors' => []
    ]);
}

$deleteStmt->close();
$conn->close();

?>
