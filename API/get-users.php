<?php

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'init.php';

// Token check
$headers = getallheaders();
$token = $_REQUEST['token'] ?? $_SESSION['token'] ?? $headers['token'] ??'';
if ($token !== 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid token',
        'data' => '',
        'errors' => []
    ]);
    exit;
}

// Get the employee_id from query parameters (optional for admin access)
$employee_id = isset($_GET['employee_id']) ? trim($_GET['employee_id']) : null;

if ($employee_id) {
    // Check if user exists and get their role
    $sql = "SELECT * FROM add_users WHERE employee_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $employee_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $employees = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $employees[] = $row;
    }

    echo json_encode([
        'success' => true,
        'message' => 'All Employee Data',
        'data' => $employees,
        'errors' => []
    ]);
} else {
    echo json_encode([
        'success' => true,
        'message' => 'No users added',
        'data' => '',
        'errors' => []
    ]);
}


    // If not admin, deny access
    
} else {
    // Fetch all users
$stmt = $conn->prepare("SELECT * FROM add_users");
$stmt->execute();
$result = $stmt->get_result();

$employees = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $employees[] = $row;
    }

    echo json_encode([
        'success' => true,
        'message' => 'All Employee Data',
        'data' => $employees,
        'errors' => []
    ]);
} else {
    echo json_encode([
        'success' => true,
        'message' => 'No users added',
        'data' => '',
        'errors' => []
    ]);
}
}



$stmt->close();

$conn->close();
