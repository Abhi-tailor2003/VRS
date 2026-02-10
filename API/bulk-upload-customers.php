<?php

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 0); // Disable HTML error output

// Function to handle fatal errors and ensure JSON output
function fatal_error_handler() {
    $error = error_get_last();
    if ($error !== NULL && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        // Log the error for debugging
        error_log('Fatal error in bulk-upload-customers.php: ' . print_r($error, true));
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

    $errors = [];
    $validRows = [];

    foreach ($rows as $index => $row) {
        $rowNumber = $index + 1; // +1 because array is 0-indexed and we removed header

        // Skip empty rows
        if (empty(array_filter($row))) {
            continue;
        }

        // Extract data from row and clean it (based on customer fields)
        $name = trim($row[0] ?? '');
        $mobile_no = trim($row[1] ?? '');
        $model = trim($row[3] ?? '');
        $address = trim($row[2] ?? '');
        $pincode = trim($row[4] ?? '');

        // Clean mobile_no - remove any non-numeric characters
        $mobile_no = preg_replace('/\D/', '', $mobile_no);

        // Validate required fields
        $rowErrors = [];
        if (empty($name)) $rowErrors[] = 'Name is required';
        if (empty($mobile_no)) $rowErrors[] = 'Mobile No is required';
        if (empty($model)) $rowErrors[] = 'Model is required';
        if (empty($address)) $rowErrors[] = 'Address is required';
        if (empty($pincode)) $rowErrors[] = 'Pincode Device is required';

        // Validate mobile number format
        if (!empty($mobile_no) && !preg_match('/^[0-9]{10}$/', $mobile_no)) {
            $rowErrors[] = 'Mobile number must be 10 digits';
        }

        if (!empty($rowErrors)) {
            $errors[] = "Row $rowNumber: " . implode(', ', $rowErrors);
            continue;
        }

        // Check if mobile number already exists
        $checkSql = "SELECT id FROM customer_data WHERE mobile_no = ?";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param('s', $mobile_no);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $errors[] = "Row $rowNumber: Mobile number '$mobile_no' already exists";
            $checkStmt->close();
            continue;
        }
        $checkStmt->close();

        // Collect valid row data
        $validRows[] = [
            'name' => $name,
            'mobile_no' => $mobile_no,
            'model' => $model,
            'address' => $address,
            'pincode' => $pincode,
            'created_at' => date('Y-m-d')
        ];
    }

    if (empty($errors)) {
        // No errors, proceed to insert all valid rows
        $successCount = 0;
        $insertSql = "INSERT INTO customer_data (name, mobile_no, model, address, pincode, created_at) VALUES (?, ?, ?, ?, ?, ?)";
        $insertStmt = $conn->prepare($insertSql);

        foreach ($validRows as $data) {
            $insertStmt->bind_param('ssssss', $data['name'], $data['mobile_no'], $data['model'], $data['address'], $data['pincode'], $data['created_at']);
            if ($insertStmt->execute()) {
                $successCount++;
            } else {
                // If insertion fails, add to errors (though unlikely since we validated)
                $errors[] = "Failed to insert customer '{$data['name']}' - " . $insertStmt->error;
            }
        }
        $insertStmt->close();

        if (empty($errors)) {
            $message = "Bulk upload completed. $successCount customers created successfully.";
            echo json_encode([
                'success' => true,
                'message' => $message,
                'details' => '',
                'errors' => []
            ]);
        } else {
            $message = "Bulk upload failed during insertion.";
            echo json_encode([
                'success' => false,
                'message' => $message,
                'details' => '',
                'errors' => $errors
            ]);
        }
    } else {
        // Errors found, do not insert anything
        $message = "Bulk upload failed due to errors in data. No data was inserted.";
        echo json_encode([
            'success' => false,
            'message' => $message,
            'details' => '',
            'errors' => $errors
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error processing Excel file: ' . $e->getMessage(),
        'errors' => []
    ]);
}

$conn->close();

?>
