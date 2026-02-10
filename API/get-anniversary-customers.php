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

// Get date range parameters, default to next 15 days
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d', strtotime('+15 days'));
$store_id = isset($_GET['store_id']) ? $_GET['store_id'] : null;

$sql = "SELECT id, name, mobile_no,  purchased_device, dob, anniversary_date, store_name, retailer_name,
        DATE(CONCAT(CASE WHEN DATE(CONCAT(YEAR('$start_date'), '-', MONTH(anniversary_date), '-', DAY(anniversary_date))) >= '$start_date' THEN YEAR('$start_date') ELSE YEAR('$start_date')+1 END, '-', MONTH(anniversary_date), '-', DAY(anniversary_date))) AS next_anniversary
        FROM customer_data
        WHERE (DATE(CONCAT(YEAR('$start_date'), '-', MONTH(anniversary_date), '-', DAY(anniversary_date))) BETWEEN '$start_date' AND '$end_date'
        OR DATE(CONCAT(YEAR('$start_date')+1, '-', MONTH(anniversary_date), '-', DAY(anniversary_date))) BETWEEN '$start_date' AND '$end_date')";

if ($store_id !== null) {
    $sql .= " AND store_id = ?";
}

$sql .= " ORDER BY next_anniversary";

$stmt = $conn->prepare($sql);

if ($store_id !== null) {
    $stmt->bind_param("s", $store_id);
}

$stmt->execute();
$result = $stmt->get_result();

$customers = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $customers[] = $row;
    }

    echo json_encode([
        'success' => true,
        'message' => 'Upcoming anniversary customers retrieved successfully',
        'data' => $customers,
        'errors' => []
    ]);
} else {
    echo json_encode([
        'success' => true,
        'message' => 'No upcoming anniversary customers in the specified date range',
        'data' => [],
        'errors' => []
    ]);
}

$stmt->close();
$conn->close();

?>
