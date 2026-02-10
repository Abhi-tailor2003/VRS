<?php

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'init.php';

// Read input
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid input data',
        'data'=>'',
        'errors' => []
    ]);
    exit;
}

// Required fields
$required_fields = ['employee_id', 'password'];
$errors = [];

foreach ($required_fields as $field) {
    if (!isset($data[$field]) || empty(trim($data[$field]))) {
        $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
    }
}

// Password strength check
if (isset($data['password']) && strlen($data['password']) < 6) {
    $errors[] = 'New password must be at least 6 characters';
}

// Return validation errors
if (!empty($errors)) {
    echo json_encode([
        'success' => false,
        'message' => 'Validation errors',
        'data'=>'',
        'errors' => $errors
    ]);
    exit;
}

$employee_id = $data['employee_id'];
$password = $data['password'];

// Fetch user
$sql = "SELECT password FROM add_users WHERE employee_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $employee_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'User not found',
        'data'=>'',
        'errors' => []
    ]);
    $stmt->close();
    $conn->close();
    exit;
}

$row = $result->fetch_assoc();
$hashed_password = $row['password'];
// Verify old password
if (!password_verify($password, $hashed_password)) {
    echo json_encode([
        'success' => false,
        'message' => 'Password is incorrect',
        'data'=>'',
        'errors' => []
    ]);
    $stmt->close();
    $conn->close();
    exit;
}


// Update password
$sql = "SELECT * FROM add_users WHERE employee_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $employee_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $employee = $result->fetch_assoc();
     $formattedData = [
        'employee_id' => $employee['employee_id'],
        'name' => $employee['name'],
        'phone_number' => $employee['phone_number']

     ];
    echo json_encode([
        'success' => true,
        'message' => 'Employee details retrieved successfully',
        'data'=>$formattedData,
        'errors' => []
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $stmt->error,
        'data'=>'',
        'errors' => []
    ]);
}

$stmt->close();
$conn->close();

?>
