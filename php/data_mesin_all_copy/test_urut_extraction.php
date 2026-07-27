<?php
// Test urut extraction logic
$test_text = "NO. TRACE 000328 NO. URUT 4415";

echo "Testing urut extraction:\n";
echo "Input text: $test_text\n";

// Test the regex pattern
if (strpos($test_text, 'NO. TRACE') !== false && strpos($test_text, 'NO. URUT') !== false) {
    if (preg_match('/NO\. TRACE\s+(\d+)\s+NO\. URUT\s+(\d+)/', $test_text, $matches)) {
        echo "Match found!\n";
        echo "Trace: " . $matches[1] . "\n";
        echo "Urut: " . $matches[2] . "\n";
    } else {
        echo "No match found with regex\n";
    }
} else {
    echo "String positions not found\n";
}

// Test individual patterns
if (strpos($test_text, 'NO. URUT') !== false) {
    if (preg_match('/NO\. URUT\s+(\d+)/', $test_text, $matches)) {
        echo "Individual urut match: " . $matches[1] . "\n";
    }
}
?>