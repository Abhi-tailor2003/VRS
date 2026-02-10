<?php

session_start();

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'init.php';

// Read input from POST
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    echo json_encode([
        'success' => false,
        'message' => 'BBG ID and password are required',
        'data' => '',
        'errors' => []
    ]);
    exit;
}

// Fetch user from admin table
$sql = "SELECT password FROM admin WHERE employee_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'User not found',
        'data' => '',
        'errors' => []
    ]);
    $stmt->close();
    $conn->close();
    exit;
}

$row = $result->fetch_assoc();
$hashed_password = $row['password'];

// Verify password
if (!password_verify($password, $hashed_password)) {
    echo json_encode([
        'success' => false,
        'message' => 'Password is incorrect',
        'data' => '',
        'errors' => []
    ]);
    $stmt->close();
    $conn->close();
    exit;
}

// Fetch full admin details
$sql = "SELECT * FROM admin WHERE employee_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    $formattedData = [
        'employee_id' => $admin['employee_id'],
        'name' => $admin['name'] ?? '',
        'role' => $admin['role'] ?? '',
        'phone_number' => $admin['phone_number'] ?? '',
        'token' => $admin['token'] ?? ''
    ];

    // Set session variables for logged-in user
    $_SESSION['user_id'] = $admin['employee_id'];
    $_SESSION['name'] = $admin['name'] ?? '';
    $_SESSION['role'] = $admin['role'] ?? '';
    $_SESSION['token'] = 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb';

    echo json_encode([
        'success' => true,
        'message' => 'Login successful',
        'data' => $formattedData,
        'errors' => []
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Database error',
        'data' => '',
        'errors' => []
    ]);
}

$stmt->close();
$conn->close();

?>
