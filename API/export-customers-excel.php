<?php

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="customer_data.xlsx"');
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
    // Get store_id filter from query parameters
    $store_id = isset($_GET['store_id']) ? trim($_GET['store_id']) : null;

    // Fetch customers with optional store filter
    $sql = "SELECT name, mobile_no, address, brand, purchased_device, dob, anniversary_date, store_name, store_id, retailer_code, retailer_name FROM customer_data";
    $params = [];
    $types = '';

    if ($store_id) {
        $sql .= " WHERE store_id = ?";
        $params[] = $store_id;
        $types = 's';
    }

    $sql .= " ORDER BY id ASC";

    $stmt = $conn->prepare($sql);
    if ($store_id) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();

    $customers = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $customers[] = $row;
        }
    }
    $stmt->close();
    $conn->close();

    // Create new Spreadsheet object
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Set headers
    $headers = ['Name', 'Mobile No', 'Address', 'Brand','Purchased Device', 'DOB', 'Anniversary Date', 'Store Name', 'Store ID', 'Retailer Code', 'Retailer Name'];
    $column = 'A';
    foreach ($headers as $header) {
        $sheet->setCellValue($column . '1', $header);
        $column++;
    }

    // Add data
    $rowNum = 2;
    foreach ($customers as $customer) {
        $sheet->setCellValue('A' . $rowNum, $customer['name']);
        $sheet->setCellValue('B' . $rowNum, $customer['mobile_no']);
        $sheet->setCellValue('C' . $rowNum, $customer['address']);
        $sheet->setCellValue('D' . $rowNum, $customer['brand']);
        $sheet->setCellValue('E' . $rowNum, $customer['purchased_device']);
        $sheet->setCellValue('F' . $rowNum, $customer['dob']);
        $sheet->setCellValue('G' . $rowNum, $customer['anniversary_date']);
        $sheet->setCellValue('H' . $rowNum, $customer['store_name']);
        $sheet->setCellValue('I' . $rowNum, $customer['store_id']);
        $sheet->setCellValue('J' . $rowNum, $customer['retailer_code']);
        $sheet->setCellValue('K' . $rowNum, $customer['retailer_name']);
        $rowNum++;
    }

    // Auto-size columns
    foreach (range('A', 'K') as $col) {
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
