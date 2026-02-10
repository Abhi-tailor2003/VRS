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

// Check if user exists and get current status
$checkSql = "SELECT id, status FROM add_users WHERE employee_id = ?";
$checkStmt = $conn->prepare($checkSql);
$checkStmt->bind_param('s', $employee_id);
$checkStmt->execute();
$result = $checkStmt->get_result();

if ($result->num_rows === 0) {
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

$row = $result->fetch_assoc();
$current_status = $row['status'];
$checkStmt->close();

// Toggle status
$new_status = ($current_status == 1) ? 0 : 1;

// Update status
$updateSql = "UPDATE add_users SET status = ? WHERE employee_id = ?";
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

$updateStmt->bind_param('ss', $new_status, $employee_id);

if ($updateStmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'User status updated to ' . $new_status,
        'data' => ['new_status' => $new_status],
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
