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

if (!$data || !isset($data['employee_id']) || empty(trim($data['employee_id']))) {
    echo json_encode([
        'success' => false,
        'message' => 'Employee ID is required',
        'data' => '',
        'errors' => []
    ]);
    exit;
}

$employee_id = trim($data['employee_id']);

// Check if user exists
$checkSql = "SELECT id FROM add_users WHERE employee_id = ?";
$checkStmt = $conn->prepare($checkSql);
$checkStmt->bind_param('s', $employee_id);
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

// Delete user
$deleteSql = "DELETE FROM add_users WHERE employee_id = ?";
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

$deleteStmt->bind_param('s', $employee_id);

if ($deleteStmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'User deleted successfully',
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
