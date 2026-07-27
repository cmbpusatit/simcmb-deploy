<?php
// Test the urut extraction logic with the 3 patterns

$test_patterns = [
    "NO. TRACE 000330 NO. RECORD. 4417",  // Pattern 1: Both trace and record
    "NO. TRACE 000328 NO. URUT 4415",     // Pattern 2: Both trace and urut  
    "NO. RECORD  4309"                     // Pattern 3: Only record
];

echo "Testing urut extraction logic:\n";
echo "==============================\n\n";

foreach ($test_patterns as $index => $trace_text) {
    echo "Pattern " . ($index + 1) . ": '$trace_text'\n";
    
    // Initialize variables
    $v_trace = '';
    $v_urut = '';
    $v_record = '9999'; // Default record value
    $found_record_in_ej = false;
    
    // Apply the same logic as in the processing script
    if (strpos($trace_text, 'NO. TRACE') !== false && strpos($trace_text, 'NO. RECORD') !== false) {
        if (preg_match('/NO\. TRACE\s+(\d+)\s+NO\. RECORD[\s\.]*\s*(\d+)/', $trace_text, $matches)) {
            $v_trace = $matches[1];  // First number after TRACE
            $v_record = $matches[2]; // Second number after RECORD
            $found_record_in_ej = true;
        }
    }
    else if (strpos($trace_text, 'NO. TRACE') !== false && strpos($trace_text, 'NO. URUT') !== false) {
        if (preg_match('/NO\. TRACE\s+(\d+)\s+NO\. URUT\s+(\d+)/', $trace_text, $matches)) {
            $v_trace = $matches[1]; // First number after TRACE
            $v_urut = $matches[2];  // Second number after URUT
            $found_record_in_ej = false;
        }
    }
    else {
        // Extract trace number only
        if (strpos($trace_text, 'NO. TRACE') !== false && empty($v_trace)) {
            if (preg_match('/NO\. TRACE\s+(\d+)/', $trace_text, $matches)) {
                $v_trace = $matches[1];
            }
        }
        
        // Extract record number only
        if (strpos($trace_text, 'NO. RECORD') !== false && !$found_record_in_ej) {
            if (preg_match('/NO\. RECORD[\s\.]*\s*(\d+)/', $trace_text, $matches)) {
                $v_record = $matches[1];
                $found_record_in_ej = true;
            }
        }
        
        // Extract urut number only
        if (strpos($trace_text, 'NO. URUT') !== false && empty($v_urut)) {
            if (preg_match('/NO\. URUT\s+(\d+)/', $trace_text, $matches)) {
                $v_urut = $matches[1];
            }
        }
    }
    
    // Apply final logic
    if (!$found_record_in_ej && !empty($v_urut)) {
        $v_record = '9999'; // Keep default
    }
    
    echo "  Result: trace='$v_trace', urut='$v_urut', record='$v_record', found_record_in_ej=" . ($found_record_in_ej ? 'true' : 'false') . "\n";
    echo "  Expected: ";
    
    switch ($index) {
        case 0: // Pattern 1
            echo "trace='000330', urut='', record='4417', found_record_in_ej=true\n";
            break;
        case 1: // Pattern 2
            echo "trace='000328', urut='4415', record='9999', found_record_in_ej=false\n";
            break;
        case 2: // Pattern 3
            echo "trace='', urut='', record='4309', found_record_in_ej=true\n";
            break;
    }
    
    echo "\n";
}

echo "Summary:\n";
echo "========\n";
echo "Pattern 1: When EJ has both TRACE and RECORD -> save both, urut stays empty\n";
echo "Pattern 2: When EJ has both TRACE and URUT -> save both, record uses default\n";
echo "Pattern 3: When EJ has only RECORD -> save record, trace and urut stay empty\n";
echo "\nKey insight: If EJ file has NO RECORD, then the number goes to URUT column!\n";
?>