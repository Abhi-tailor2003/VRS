<?php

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

// Get store_id (required)
$store_id = isset($_GET['store_id']) && !empty(trim($_GET['store_id'])) ? trim($_GET['store_id']) : null;
if ($store_id === null) {
    echo json_encode([
        'success' => false,
        'message' => 'store_id is required',
        'data' => '',
        'errors' => []
    ]);
    exit;
}

// Get optional date range parameters, default to 2025
$start_date = isset($_GET['start_date']) && !empty(trim($_GET['start_date'])) ? trim($_GET['start_date']) : '2025-01-01';
$end_date = isset($_GET['end_date']) && !empty(trim($_GET['end_date'])) ? trim($_GET['end_date']) : '2025-12-31';

// Query to count customers grouped by month-year
$sql = "SELECT DATE_FORMAT(created_at, '%Y-%m') as month_year, COUNT(*) as count
        FROM customer_data
        WHERE store_id = ? AND created_at BETWEEN ? AND ?
        GROUP BY month_year
        ORDER BY month_year";

$stmt = $conn->prepare($sql);
$stmt->bind_param('sss', $store_id, $start_date, $end_date);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

if (count($data) > 0) {
    echo json_encode([
        'success' => true,
        'message' => 'Customer count by month retrieved successfully',
        'data' => $data,
        'errors' => []
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'No customers found for the given criteria',
        'data' => [],
        'errors' => []
    ]);
}

$stmt->close();
$conn->close();

?>
