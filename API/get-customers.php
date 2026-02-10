<?php

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'init.php';

// Token check
$headers = getallheaders();
$token = $_REQUEST['token'] ?? $_SESSION['token'] ?? $headers['Token'] ??'';
if ($token !== 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid token',
        'data' => '',
        'errors' => []
    ]);
    exit;
}

// Get rso_code from GET parameter (optional now)
$rso_code = isset($_GET['rso_code']) && !empty(trim($_GET['rso_code'])) ? trim($_GET['rso_code']) : null;

// Get optional date range parameters
$start_date = isset($_GET['start_date']) && !empty(trim($_GET['start_date'])) ? trim($_GET['start_date']) : null;
$end_date = isset($_GET['end_date']) && !empty(trim($_GET['end_date'])) ? trim($_GET['end_date']) : null;

// Fetch customers, optionally filtered by rso_code and date range
$sql = "SELECT * FROM customer_data";
$conditions = [];
$params = [];
$types = "";

// CASE 1: rso_code NOT provided → only pending
if (empty($rso_code)) {
    $conditions[] = "status = ?";
    $params[] = "pending";
    $types .= "s";
}

// CASE 2: rso_code provided → all statuses
if (!empty($rso_code)) {
    $conditions[] = "rso_code = ?";
    $params[] = $rso_code;
    $types .= "s";
}

// Optional: date range filter
if (!empty($start_date) && !empty($end_date)) {
    $conditions[] = "created_at BETWEEN ? AND ?";
    $params[] = $start_date;
    $params[] = $end_date;
    $types .= "ss";
}

// Apply conditions
if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}


$stmt = $conn->prepare($sql);
if ($types !== '') {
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
