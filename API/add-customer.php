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

// Check if single customer or bulk
$is_bulk = is_array($data) && isset($data[0]) && is_array($data[0]);

if (!$is_bulk) {
    // Single customer processing
    $customers = [$data];
} else {
    // Bulk customers
    $customers = $data;
}

// Required fields
$required_fields = ['name', 'mobile_no','model', 'address', 'pincode', 'created_at'];

// Validation functions
function isPhoneNumberValid($phone) {
    return preg_match('/^[0-9]{10}$/', $phone);
}

function isDateValid($date) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

$success_count = 0;
$errors = [];
$processed = 0;

foreach ($customers as $index => $customer) {
    $processed++;
    $customer_errors = [];

    // Check required fields
    foreach ($required_fields as $field) {
        if (!isset($customer[$field]) || empty(trim($customer[$field]))) {
            $customer_errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
        }
    }

    if (empty($customer_errors)) {
        // Phone number validation
        if (!isPhoneNumberValid($customer['mobile_no'])) {
            $customer_errors[] = 'Mobile number must be 10 digits';
        }

        // Created at validation
        if (!isDateValid($customer['created_at'])) {
            $customer_errors[] = 'Created at must be in YYYY-MM-DD format';
        }
    }

    if (!empty($customer_errors)) {
        $errors[] = [
            'index' => $index,
            'mobile_no' => $customer['mobile_no'] ?? 'N/A',
            'errors' => $customer_errors
        ];
        continue;
    }

    // Check for duplicates
    // $checkSql = "SELECT id FROM customer_data WHERE mobile_no = ?";
    // $checkStmt = $conn->prepare($checkSql);
    // $checkStmt->bind_param('s', $customer['mobile_no']);
    // $checkStmt->execute();
    // $checkStmt->store_result();

    // if ($checkStmt->num_rows > 0) {
    //     $errors[] = [
    //         'index' => $index,
    //         'mobile_no' => $customer['mobile_no'],
    //         'errors' => ['Mobile number already exists']
    //     ];
    //     $checkStmt->close();
    //     continue;
    // }
    // $checkStmt->close();

    // Insert into DB
    $insertSql = "INSERT INTO customer_data (name, mobile_no, model,  address,  pincode,  created_at) VALUES (?, ?, ?, ?, ?, ?)";
    $insertStmt = $conn->prepare($insertSql);

    if (!$insertStmt) {
        $errors[] = [
            'index' => $index,
            'mobile_no' => $customer['mobile_no'],
            'errors' => ['Database error: ' . $conn->error]
        ];
        continue;
    }

    $insertStmt->bind_param(
        'ssssss',
        $customer['name'],
        $customer['mobile_no'],
         $customer['model'],
        $customer['address'],       
        $customer['pincode'],
        $customer['created_at']
    );

    if ($insertStmt->execute()) {
        $success_count++;
    } else {
        $errors[] = [
            'index' => $index,
            'mobile_no' => $customer['mobile_no'],
            'errors' => ['Database error: ' . $insertStmt->error]
        ];
    }
    $insertStmt->close();
}

// Prepare response
if (!$is_bulk) {
    // Single customer response
    if ($success_count == 1) {
        echo json_encode([
            'success' => true,
            'message' => 'Customer added successfully',
            'data' => '',
            'errors' => []
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to add customer',
            'data' => '',
            'errors' => $errors[0]['errors'] ?? []
        ]);
    }
} else {
    // Bulk response
    echo json_encode([
        'success' => $success_count > 0,
        'message' => "Processed $processed customers, $success_count successful",
        'data' => [
            'total_processed' => $processed,
            'successful' => $success_count,
            'failed' => count($errors)
        ],
        'errors' => $errors
    ]);
}


$conn->close();

?>
