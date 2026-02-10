<?php
session_start();

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'init.php';

// Token check
$headers = getallheaders();
$token = $_REQUEST['token'] ?? $_SESSION['token'] ?? $headers['token'] ?? '';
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

// Fetch all admins
$stmt = $conn->prepare("SELECT id, employee_id, name, phone_number, role FROM admin");
$stmt->execute();
$result = $stmt->get_result();

$admins = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $admins[] = $row;
    }

    echo json_encode([
        'success' => true,
        'message' => 'Admin data retrieved successfully',
        'data' => $admins,
        'errors' => []
    ]);
} else {
    echo json_encode([
        'success' => true,
        'message' => 'No admins found',
        'data' => [],
        'errors' => []
    ]);
}

$stmt->close();
$conn->close();

?>
