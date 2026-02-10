<?php

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="retailer_data.xlsx"');
header('Cache-Control: max-age=0');
header('Content-Transfer-Encoding: binary');

require_once __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

include 'init.php';

// Token check
$token = $_GET['token'] ?? '';
if ($token !== 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb') {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Invalid token']);
    exit;
}

try {
    // Fetch all users
    $stmt = $conn->prepare("SELECT name, employee_id, phone_number, store_name, store_id, retailer_code, address, city, pincode, status FROM add_users ORDER BY id ASC");
    $stmt->execute();
    $result = $stmt->get_result();

    $users = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    }
    $stmt->close();
    $conn->close();

    // Create new Spreadsheet object
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Set headers
    $headers = ['Name', 'Employee ID', 'Phone Number', 'Store Name', 'Store ID', 'Retailer Code', 'Address', 'City', 'Pincode', 'Status'];
    $column = 'A';
    foreach ($headers as $header) {
        $sheet->setCellValue($column . '1', $header);
        $column++;
    }

    // Add data
    $rowNum = 2;
    foreach ($users as $user) {
        $sheet->setCellValue('A' . $rowNum, $user['name']);
        $sheet->setCellValue('B' . $rowNum, $user['employee_id']);
        $sheet->setCellValue('C' . $rowNum, $user['phone_number']);
        $sheet->setCellValue('D' . $rowNum, $user['store_name']);
        $sheet->setCellValue('E' . $rowNum, $user['store_id']);
        $sheet->setCellValue('F' . $rowNum, $user['retailer_code']);
        $sheet->setCellValue('G' . $rowNum, $user['address']);
        $sheet->setCellValue('H' . $rowNum, $user['city']);
        $sheet->setCellValue('I' . $rowNum, $user['pincode']);
        $sheet->setCellValue('J' . $rowNum, $user['status'] == 1 ? 'Active' : 'Inactive');
        $rowNum++;
    }

    // Auto-size columns
    foreach (range('A', 'J') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Create writer and output
    $writer = new Xlsx($spreadsheet);
    ob_clean();
    flush();
    $writer->save('php://output');
    exit;

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error generating Excel file: ' . $e->getMessage()]);
}

?>
