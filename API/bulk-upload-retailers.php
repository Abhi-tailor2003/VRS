<?php

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 0); // Disable HTML error output

// Function to handle fatal errors and ensure JSON output
function fatal_error_handler() {
    $error = error_get_last();
    if ($error !== NULL && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        // Log the error for debugging
        error_log('Fatal error in bulk-upload-retailers.php: ' . print_r($error, true));
        echo json_encode([
            'success' => false,
            'message' => 'Internal server error occurred: ' . $error['message'] . ' in ' . $error['file'] . ' on line ' . $error['line'],
            'errors' => []
        ]);
        exit;
    }
}
register_shutdown_function('fatal_error_handler');

// Include PhpSpreadsheet library (assuming it's installed via Composer)
require_once __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

try {
    include 'init.php';

    // Token check
    $token = $_POST['token'] ?? '';
    if ($token !== 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb') {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid token',
            'errors' => []
        ]);
        exit;
    }

    // Check if file was uploaded
    if (!isset($_FILES['excelFile']) || $_FILES['excelFile']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode([
            'success' => false,
            'message' => 'No file uploaded or upload error',
            'errors' => []
        ]);
        exit;
    }

    $file = $_FILES['excelFile'];
    $fileName = $file['name'];
    $fileTmpName = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileError = $file['error'];
    $fileType = $file['type'];

    // Validate file type
    $allowedTypes = ['application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'text/csv', 'text/plain'];
    if (!in_array($fileType, $allowedTypes)) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid file type. Please upload an Excel file (.xlsx or .xls) or CSV file (.csv)',
            'errors' => []
        ]);
        exit;
    }

    // Validate file size (max 10MB)
    if ($fileSize > 10 * 1024 * 1024) {
        echo json_encode([
            'success' => false,
            'message' => 'File size too large. Maximum size is 10MB',
            'errors' => []
        ]);
        exit;
    }
    $rows = [];

    if (in_array($fileType, ['application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])) {
        // Handle Excel files
        $spreadsheet = IOFactory::load($fileTmpName);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();
    } elseif (in_array($fileType, ['text/csv', 'text/plain'])) {
        // Handle CSV or text files (assuming tab-separated for text/plain)
        $handle = fopen($fileTmpName, 'r');
        if ($handle) {
            while (($line = fgets($handle)) !== false) {
                $line = trim($line);
                if (!empty($line)) {
                    $rows[] = explode("\t", $line);
                }
            }
            fclose($handle);
        }
    }

    if (empty($rows) || count($rows) < 1) {
        echo json_encode([
            'success' => false,
            'message' => 'File is empty or has no data rows',
            'errors' => []
        ]);
        exit;
    }

    // Remove header row if present (assume first row is header)
    array_shift($rows);

    $successCount = 0;
    $errorCount = 0;
    $errors = [];
    $details = [];

    foreach ($rows as $index => $row) {
        $rowNumber = $index + 1; // +1 because array is 0-indexed and we removed header

        // Skip empty rows
        if (empty(array_filter($row))) {
            continue;
        }

        // Extract data from row and clean it (based on user's Excel format)
        $employeeId = trim($row[0] ?? '');
        $name = trim($row[1] ?? '');
        $phoneNumber = trim($row[2] ?? '');
        $password = trim($row[3] ?? '');
        $emailId = trim($row[4] ?? '');
        $area = trim($row[5] ?? '');
        $pincode = trim($row[6] ?? '');

        // Clean phone number and pincode - remove any non-numeric characters and handle Excel formatting
        $phoneNumber = preg_replace('/\D/', '', $phoneNumber);
        $pincode = preg_replace('/\D/', '', $pincode);

        // Validate required fields
        $rowErrors = [];
        if (empty($name)) $rowErrors[] = 'Name is required';
        if (empty($employeeId)) $rowErrors[] = 'Employee ID is required';
        if (empty($phoneNumber)) $rowErrors[] = 'Phone Number is required';
        if (empty($emailId)) $rowErrors[] = 'Store Name is required';
        if (empty($area)) $rowErrors[] = 'City is required';
        if (empty($pincode)) $rowErrors[] = 'Pincode is required';

        // Validate phone number format
        if (!empty($phoneNumber) && !preg_match('/^[0-9]{10}$/', $phoneNumber)) {
            $rowErrors[] = 'Phone number must be 10 digits';
        }

        // Validate pincode format
        if (!empty($pincode) && !preg_match('/^[0-9]{6}$/', $pincode)) {
            $rowErrors[] = 'Pincode must be 6 digits';
        }

        // Validate password if provided
        if (!empty($password) && strlen($password) < 6) {
            $rowErrors[] = 'Password must be at least 6 characters long';
        }

        if (!empty($rowErrors)) {
            $errors[] = "Row $rowNumber: " . implode(', ', $rowErrors);
            $errorCount++;
            continue;
        }

        // Check if employee ID already exists
        $checkSql = "SELECT id FROM add_users WHERE employee_id = ?";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param('s', $employeeId);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $errors[] = "Row $rowNumber: Employee ID '$employeeId' already exists";
            $errorCount++;
            $checkStmt->close();
            continue;
        }
        $checkStmt->close();

        // Set default password if not provided
        if (empty($password)) {
            $password = 'default123'; // You might want to generate a random password
        }

        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert user
        $insertSql = "INSERT INTO add_users (name, employee_id, phone_number, password, email, area, pincode) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $insertStmt = $conn->prepare($insertSql);
        $insertStmt->bind_param('sssssss', $name, $employeeId, $phoneNumber, $hashedPassword, $emailId, $area, $pincode);

        if ($insertStmt->execute()) {
            $successCount++;
            // $details[] = "Row $rowNumber: User '$name' (Employee ID: $employeeId) created successfully";
        } else {
            $errors[] = "Row $rowNumber: Failed to create user '$name' - " . $insertStmt->error;
            $errorCount++;
        }

        $insertStmt->close();
    }

    $message = "Bulk upload completed. $successCount users created successfully.";
    if ($errorCount > 0) {
        $message .= " $errorCount errors occurred.";
    }

    echo json_encode([
        'success' => $successCount > 0,
        'message' => $message,
        'details' => implode('<br>', $details),
        'errors' => $errors
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error processing Excel file: ' . $e->getMessage(),
        'errors' => []
    ]);
}

$conn->close();

?>