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

// Read input
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid input data',
        'data'=>'',
        'errors' => []
    ]);
    exit;
}
function isPhoneNumberValid($phone) {
    return preg_match('/^[0-9]{10}$/', $phone);
}


$errors = [];

    if (!isset($data['phone_number']) || empty(trim($data['phone_number']))) {
        $errors[] = ucfirst(str_replace('_', ' ', $data['phone_number'])) . ' is required';
    }

if (empty($errors)) {
    // Phone number validation
    if (!isPhoneNumberValid($data['phone_number'])) {
        $errors[] = 'Phone number must be 10 digits';
    }
}

// Return validation errors
if (!empty($errors)) {
    echo json_encode([
        'success' => false,
        'message' => 'Validation errors',
        'data'=>'',
        'errors' => $errors
    ]);
    exit;
}


$phone_number = $data['phone_number'];

// Fetch user
$sql = "SELECT id FROM add_users WHERE phone_number = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $phone_number);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'User not found',
        'data'=>'',
        'errors' => []
    ]);
    $stmt->close();
    $conn->close();
    exit;
}

else{
     // Generate 6 digit OTP
        $otp = rand(100000, 999999);        

        // sendOtp($phone_number, $otp);
    echo json_encode([
        'success' => true,
        'message' => 'OTP Send to Your Mobile Number Please Check',
        'data'=> ['otp'=> $otp],
        'errors' => []
    ]);
}
function sendOtp($number, $otp)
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
	    //CURLOPT_POSTFIELDS => "sender_id=RJVIVO&dlt_template_id=1207162563624984462&message=Your Verification Code is ".$otp.". Team Vivo Rajasthan&mobile_no='".$number."'",
	    CURLOPT_POSTFIELDS => "sender_id=RJBCPL&dlt_template_id=1207169356541504052&message=Your OTP (One Time Password) is '.$otp.' for vivo Rajasthan. This OTP is valid for 5 minutes.&mobile_no='".$number."'",
	    CURLOPT_HTTPHEADER => array(
		    "authorization: Bearer bRjbloPfvBU-2mHgdvI49XO--ue4Gk_DD6y80CN5liESVhRsGf_R3W8f9JJM_NTt",
	        "cache-control: no-cache",
		    "content-type: application/x-www-form-urlencoded"
	    ),
	    ));

	    $response = curl_exec($curl);
	    $err = curl_error($curl);

	    curl_close($curl);
	
	    if ($err) 
	    {
    	    //echo "cURL Error #:" . $err;
    	    return 0;
	    } 
	    else 
	    {
	        $json = json_decode($response);
		    $status_value = $json->success;
		    if($status_value){
		        // $time = date('Y-m-d H:i:s');
			    // $sql = "INSERT INTO `fan_club_otp_data` (`name`, `number`, `otp`, `time`) VALUES ('".$name."', '".$number."', '".$otp."', '".$time."')";
			    // $status = mysqli_query($conn, $sql) ? 1 : 0;
			    return 1;
	        }	
	        else
	        {
	            return 0;
	        }
	    }
    }

$stmt->close();
$conn->close();

?>
