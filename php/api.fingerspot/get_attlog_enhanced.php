<?php
// Fingerspot API - Get Attendance Logs (Enhanced Version)

// Configuration - UPDATE THESE VALUES
$cloud_id = "C2642CA867210D33";  // Replace with your actual device cloud_id
$api_token = "13KIEX3VOLYTEL6A"; // Replace with your actual API token

// Date range options (Max 2 days allowed by API)
// $start_date = date('Y-m-d', strtotime('-1 day')); // Yesterday
// $end_date = date('Y-m-d'); // Today

// Or set specific dates (max 2 days apart):
$start_date = "2026-06-16";
$end_date = "2026-06-17";

echo "=== Fingerspot API - Get Attendance Logs ===\n";
echo "Cloud ID: $cloud_id\n";
echo "Date Range: $start_date to $end_date\n";
echo "API Token: " . (strlen($api_token) > 10 ? substr($api_token, 0, 10) . "..." : $api_token) . "\n\n";

// API Configuration
$url = 'https://developer.fingerspot.io/api/get_attlog';
$data = json_encode([
    "trans_id" => "1",
    "cloud_id" => $cloud_id,
    "start_date" => $start_date,
    "end_date" => $end_date
]);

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
echo "Sending request to Fingerspot API...\n";
$result = curl_exec($ch);

// Check for cURL errors
if (curl_error($ch)) {
    echo "❌ cURL Error: " . curl_error($ch) . "\n";
} else {
    // Get HTTP status code
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    echo "✅ HTTP Status Code: " . $http_code . "\n\n";
    
    // Try to decode JSON
    $decoded = json_decode($result, true);
    
    if (json_last_error() === JSON_ERROR_NONE) {
        echo "=== API Response ===\n";
        
        if (isset($decoded['success']) && $decoded['success']) {
            echo "✅ Success: " . ($decoded['success'] ? 'true' : 'false') . "\n";
            echo "📋 Transaction ID: " . $decoded['trans_id'] . "\n";
            echo "📊 Records Found: " . count($decoded['data']) . "\n\n";
            
            if (!empty($decoded['data'])) {
                echo "=== Attendance Records ===\n";
                foreach ($decoded['data'] as $index => $record) {
                    echo "Record " . ($index + 1) . ":\n";
                    foreach ($record as $key => $value) {
                        echo "  $key: $value\n";
                    }
                    echo "---\n";
                }
            } else {
                echo "ℹ️  No attendance records found for the specified date range.\n\n";
                echo "💡 Suggestions:\n";
                echo "   - Check if the cloud_id is correct\n";
                echo "   - Try a different date range\n";
                echo "   - Verify there are actual attendance logs in the device\n";
            }
        } else {
            echo "❌ API Error: " . ($decoded['message'] ?? 'Unknown error') . "\n";
        }
    } else {
        echo "❌ Invalid JSON Response:\n";
        echo $result . "\n";
    }
}

// Close cURL
curl_close($ch);

echo "\n=== End of Report ===\n";
?>