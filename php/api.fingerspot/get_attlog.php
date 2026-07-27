<?php
// Fingerspot API - Get Attendance Logs
// Configure your API settings below

// API Configuration
$url = 'https://developer.fingerspot.io/api/get_attlog';
$data = '{
    "trans_id": "1", 
    "cloud_id": "C2642CA8672C1233", 
    "start_date": "2020-07-25", 
    "end_date": "2020-07-26"
}';
$api_token = "13KIEX3VOLYTEL6A"; // Replace with your actual API token
$authorization = "Authorization: Bearer " . $api_token;

// Initialize cURL
$ch = curl_init($url);

// Set cURL options
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Content-Type: application/json',
    $authorization
));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);

// Execute request
$result = curl_exec($ch);

// Check for cURL errors
if (curl_error($ch)) {
    echo "cURL Error: " . curl_error($ch) . "\n";
} else {
    // Get HTTP status code
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    echo "HTTP Status Code: " . $http_code . "\n\n";
    
    // Display result
    echo "API Response:\n";
    print_r($result);
    
    // Try to decode JSON if it's valid JSON
    $decoded = json_decode($result, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        echo "\n\nDecoded JSON:\n";
        print_r($decoded);
    }
}

// Close cURL
curl_close($ch);
?>