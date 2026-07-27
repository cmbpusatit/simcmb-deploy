<?php
// Fingerspot API - Date Range Scanner
// This script will check multiple date ranges to find actual attendance data

// Configuration
$cloud_id = "C2642CA8672C1233";
$api_token = "13KIEX3VOL..."; // Replace with your full token

echo "=== Fingerspot API - Date Range Scanner ===\n";
echo "Cloud ID: $cloud_id\n";
echo "Scanning for attendance data...\n\n";

// Function to get attendance logs for a specific date range
function getAttendanceLogs($cloud_id, $api_token, $start_date, $end_date) {
    $url = 'https://developer.fingerspot.io/api/get_attlog';
    $data = json_encode([
        "trans_id" => "1",
        "cloud_id" => $cloud_id,
        "start_date" => $start_date,
        "end_date" => $end_date
    ]);
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        "Authorization: Bearer " . $api_token
    ));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
    
    $result = curl_exec($ch);
    curl_close($ch);
    
    return json_decode($result, true);
}

// Scan different date ranges (last 30 days, 2 days at a time)
$dates_with_data = [];
$total_scanned = 0;

for ($i = 0; $i < 15; $i++) { // Check last 30 days (15 x 2-day periods)
    $start_date = date('Y-m-d', strtotime("-" . (($i * 2) + 2) . " days"));
    $end_date = date('Y-m-d', strtotime("-" . ($i * 2) . " days"));
    
    echo "Checking: $start_date to $end_date ... ";
    
    $response = getAttendanceLogs($cloud_id, $api_token, $start_date, $end_date);
    
    if (isset($response['success']) && $response['success']) {
        $record_count = count($response['data']);
        echo "✅ $record_count records\n";
        
        if ($record_count > 0) {
            $dates_with_data[] = [
                'start_date' => $start_date,
                'end_date' => $end_date,
                'count' => $record_count,
                'data' => $response['data']
            ];
        }
    } else {
        echo "❌ Error: " . ($response['message'] ?? 'Unknown error') . "\n";
    }
    
    $total_scanned++;
    usleep(500000); // 0.5 second delay to avoid rate limiting
}

echo "\n=== Scan Results ===\n";
echo "Total periods scanned: $total_scanned\n";
echo "Periods with data: " . count($dates_with_data) . "\n\n";

if (!empty($dates_with_data)) {
    echo "=== Dates with Attendance Data ===\n";
    foreach ($dates_with_data as $period) {
        echo "📅 {$period['start_date']} to {$period['end_date']}: {$period['count']} records\n";
        
        // Show first few records as sample
        $sample_count = min(3, $period['count']);
        for ($i = 0; $i < $sample_count; $i++) {
            $record = $period['data'][$i];
            echo "   Sample " . ($i + 1) . ": ";
            foreach ($record as $key => $value) {
                echo "$key: $value | ";
            }
            echo "\n";
        }
        if ($period['count'] > 3) {
            echo "   ... and " . ($period['count'] - 3) . " more records\n";
        }
        echo "\n";
    }
} else {
    echo "ℹ️  No attendance data found in the last 30 days.\n\n";
    echo "💡 This could mean:\n";
    echo "   - The device hasn't been used recently\n";
    echo "   - The cloud_id might be incorrect\n";
    echo "   - Data might be older than 30 days\n";
    echo "   - Device might not be syncing to cloud\n";
}

echo "\n=== End of Scan ===\n";
?>