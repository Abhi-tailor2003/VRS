<?php

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'init.php';

// Token check
$token = $_REQUEST['token'] ?? $_SESSION['token'] ?? '';
if ($token !== 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid token',
        'data' => '',
        'errors' => []
    ]);
    exit;
}

// Get store_id filter from query parameters
$store_id = isset($_GET['store_id']) ? trim($_GET['store_id']) : null;

// Fetch customers with optional store filter
$sql = "SELECT * FROM customer_data";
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

    echo json_encode([
        'success' => true,
        'message' => 'Customer data retrieved successfully',
        'data' => $customers,
        'errors' => []
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'No customers found',
        'data' => '',
        'errors' => []
    ]);
}

$stmt->close();
$conn->close();

?>
