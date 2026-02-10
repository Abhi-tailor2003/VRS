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

// Fetch unique store IDs
$sql = "SELECT DISTINCT store_id FROM customer_data ORDER BY store_id ASC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

$storeIds = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $storeIds[] = $row['store_id'];
    }

    echo json_encode([
        'success' => true,
        'message' => 'Store IDs retrieved successfully',
        'data' => $storeIds,
        'errors' => []
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'No store IDs found',
        'data' => '',
        'errors' => []
    ]);
}

$stmt->close();
$conn->close();

?>
