<?php
include '../../include/mainconfig.php';

// Manual update for specific records where we know the urut values
// Based on the user's question: "NO. TRACE 000328 NO. URUT 4415"

$id_proses = 358575;
$target_file = '20251104095248_irvan_recon_EJAW1AFJ.833';

echo "Manual update for urut values in file: $target_file\n";
echo "====================================================\n";

// Example: Update records where we know the trace and urut values
// You can add more entries as needed
$manual_updates = [
    ['trace' => '000328', 'urut' => '4415'],
    // Add more entries here as needed
    // ['trace' => 'another_trace', 'urut' => 'another_urut'],
];

$updated_count = 0;

foreach ($manual_updates as $update) {
    $trace = $update['trace'];
    $urut = $update['urut'];
    
    // Find records with this trace number (if trace is already populated)
    $find_query = "SELECT id FROM data_struk_atm_penarikan 
                   WHERE id_proses = $id_proses 
                   AND nama_file = '$target_file'
                   AND (trace = '$trace' OR trace IS NULL OR trace = '')
                   LIMIT 1";
    
    $find_result = mysqli_query($koneksi, $find_query);
    
    if ($row = mysqli_fetch_assoc($find_result)) {
        $record_id = $row['id'];
        
        $update_query = "UPDATE data_struk_atm_penarikan 
                         SET trace = '$trace', urut = '$urut'
                         WHERE id = $record_id";
        
        if (mysqli_query($koneksi, $update_query)) {
            echo "Updated record ID $record_id: trace=$trace, urut=$urut\n";
            $updated_count++;
        } else {
            echo "Error updating record ID $record_id: " . mysqli_error($koneksi) . "\n";
        }
    } else {
        echo "No matching record found for trace=$trace\n";
    }
}

echo "\n====================================================\n";
echo "Updated $updated_count records\n";

// Verify the updates
$verify_query = "SELECT id, trace, urut, record 
                 FROM data_struk_atm_penarikan 
                 WHERE id_proses = $id_proses 
                 AND nama_file = '$target_file'
                 AND (urut IS NOT NULL AND urut != '')
                 ORDER BY id";

$verify_result = mysqli_query($koneksi, $verify_query);

echo "\nVerification - Records with urut values:\n";
echo "ID\tTrace\tUrut\tRecord\n";
echo "------------------------\n";

while ($row = mysqli_fetch_assoc($verify_result)) {
    echo $row['id'] . "\t" . $row['trace'] . "\t" . $row['urut'] . "\t" . $row['record'] . "\n";
}
?>