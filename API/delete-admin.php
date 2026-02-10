<?php
session_start();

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

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode([
        'success' => false,
        'message' => 'Access denied. Admin role required.',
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

// Prevent self-deletion
if ($employee_id === $_SESSION['user_id']) {
    echo json_encode([
        'success' => false,
        'message' => 'You cannot delete your own account',
        'data' => '',
        'errors' => []
    ]);
    exit;
}

// Check if admin exists
$checkSql = "SELECT id FROM admin WHERE employee_id = ?";
$checkStmt = $conn->prepare($checkSql);
$checkStmt->bind_param('s', $employee_id);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Admin not found',
        'data' => '',
        'errors' => []
    ]);
    $checkStmt->close();
    $conn->close();
    exit;
}
$checkStmt->close();

// Delete admin
$deleteSql = "DELETE FROM admin WHERE employee_id = ?";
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
        'message' => 'Admin deleted successfully',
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
