<?php

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'init.php';

// Token check
$token = $_POST['token'] ?? '';
if ($token !== 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid token',
        'data' => '',
        'errors' => []
    ]);
    exit;
}

// Function to send SMS (provided in the task)
function sendMobileSaleText($number, $name)
{
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => "http://sms.jaipursmshub.in/api_v2/message/send",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => "sender_id=RJVIVO&dlt_template_id=1207175818814028014&message= Hi $name,
Congrats on your brand new vivo smartphone We hope you loved the vibes at our Experience Center
Your feedback means a lot to us https://forms.gle/B3u3Vk1yXXfKe3fw8
Thanks for being part of the vivo fam.
Bubugao Communication Pvt. Ltd.&mobile_no='" . $number . "'",
        CURLOPT_HTTPHEADER => array(
            "authorization: Bearer bRjbloPfvBU-2mHgdvI49XO--ue4Gk_DD6y80CN5liESVhRsGf_R3W8f9JJM_NTt",
            "cache-control: no-cache",
            "content-type: application/x-www-form-urlencoded"
        ),
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);

    if ($err) {
        return false;
    } else {
        $json = json_decode($response);
        return isset($json->success) && $json->success;
    }
}

// Get customers with birthday today
$birthdaySql = "SELECT name, mobile_no, store_id FROM customer_data WHERE MONTH(dob) = MONTH(CURDATE()) AND DAY(dob) = DAY(CURDATE())";
$birthdayStmt = $conn->prepare($birthdaySql);
$birthdayStmt->execute();
$birthdayResult = $birthdayStmt->get_result();

$birthdayCustomers = [];
while ($row = $birthdayResult->fetch_assoc()) {
    $storeId = $row['store_id'];
    if (!isset($birthdayCustomers[$storeId])) {
        $birthdayCustomers[$storeId] = [];
    }
    $birthdayCustomers[$storeId][] = $row;
}
$birthdayStmt->close();

// Get customers with anniversary today
$anniversarySql = "SELECT name, mobile_no, store_id FROM customer_data WHERE MONTH(anniversary_date) = MONTH(CURDATE()) AND DAY(anniversary_date) = DAY(CURDATE())";
$anniversaryStmt = $conn->prepare($anniversarySql);
$anniversaryStmt->execute();
$anniversaryResult = $anniversaryStmt->get_result();

$anniversaryCustomers = [];
while ($row = $anniversaryResult->fetch_assoc()) {
    $storeId = $row['store_id'];
    if (!isset($anniversaryCustomers[$storeId])) {
        $anniversaryCustomers[$storeId] = [];
    }
    $anniversaryCustomers[$storeId][] = $row;
}
$anniversaryStmt->close();

// Send notifications to stores for birthdays
$birthdaySent = 0;
$birthdayFailed = 0;
foreach ($birthdayCustomers as $storeId => $customers) {
    $count = count($customers);
    if ($count == 1) {
        $body = "Happy Birthday " . $customers[0]['name'];
    } else {
        $body = "$count customers have birthday today";
    }
    $payload = json_encode([
        'title' => 'Birthday Notification',
        'body' => $body,
        'app_name' => 'new_app',
        'user_id' => $storeId
    ]);
    $ch = curl_init("http://localhost/vrs/API/send-notification.php");
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => $payload
    ]);
    $response = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);
    $decoded = json_decode($response);
    if (!$err && $decoded && isset($decoded->status) && $decoded->status == 'notifications sent') {
        $birthdaySent++;
    } else {
        $birthdayFailed++;
    }
}

// Send notifications to stores for anniversaries
$anniversarySent = 0;
$anniversaryFailed = 0;
foreach ($anniversaryCustomers as $storeId => $customers) {
    $count = count($customers);
    if ($count == 1) {
        $body = "Happy Anniversary " . $customers[0]['name'];
    } else {
        $body = "$count customers have anniversary today";
    }
    $payload = json_encode([
        'title' => 'Anniversary Notification',
        'body' => $body,
        'app_name' => 'new_app',
        'user_id' => $storeId
    ]);
    $ch = curl_init("http://localhost/vrs/API/send-notification.php");
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => $payload
    ]);
    $response = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);
    $decoded = json_decode($response);
    if (!$err && $decoded && isset($decoded->status) && $decoded->status == 'notifications sent') {
        $anniversarySent++;
    } else {
        $anniversaryFailed++;
    }
}

$totalSent = $birthdaySent + $anniversarySent;
$totalFailed = $birthdayFailed + $anniversaryFailed;

$conn->close();

echo json_encode([
    'success' => true,
    'message' => 'Notification sending process completed',
    'data' => [
        'birthday_stores' => count($birthdayCustomers),
        'anniversary_stores' => count($anniversaryCustomers),
        'birthday_sent' => $birthdaySent,
        'birthday_failed' => $birthdayFailed,
        'anniversary_sent' => $anniversarySent,
        'anniversary_failed' => $anniversaryFailed,
        'total_sent' => $totalSent,
        'total_failed' => $totalFailed
    ],
    'errors' => []
]);

?>
