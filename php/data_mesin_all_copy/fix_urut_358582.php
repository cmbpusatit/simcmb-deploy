<?php
include '../../include/mainconfig.php';
include '../../include/common.php';

$id_proses = 358582;
$s_user = 'irvan_recon';
$cabang = 'AW1AFJ';
$target_file = '20251104124815_irvan_recon_EJAW1AFJ.833';

echo "Fixing urut values for process $id_proses, file $target_file\n";
echo "==========================================================\n";

// Get the urut patterns from raw data
$urut_patterns = [
    ['trace' => '000328', 'urut' => '4415'],
    ['trace' => '000553', 'urut' => '4428']
];

$fixed_count = 0;

foreach ($urut_patterns as $pattern) {
    $trace = $pattern['trace'];
    $urut = $pattern['urut'];
    
    // Find the record with this trace
    $find_query = "SELECT id FROM data_struk_atm_penarikan 
                   WHERE id_proses = $id_proses 
                   AND nama_file = '$target_file'
                   AND trace = '$trace'
                   LIMIT 1";
    
    $find_result = mysqli_query($koneksi, $find_query);
    
    if ($row = mysqli_fetch_assoc($find_result)) {
        $record_id = $row['id'];
        
        // Update with urut and clear record
        $update_query = "UPDATE data_struk_atm_penarikan 
                         SET urut = '$urut', record = ''
                         WHERE id = $record_id";
        
        if (mysqli_query($koneksi, $update_query)) {
            echo "Updated record ID $record_id: trace=$trace, urut=$urut, record=cleared\n";
            $fixed_count++;
        } else {
            echo "Error updating record ID $record_id: " . mysqli_error($koneksi) . "\n";
        }
    } else {
        echo "No record found with trace=$trace\n";
    }
}

echo "\n==========================================================\n";
echo "Fixed $fixed_count records with urut values\n";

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
    echo $row['id'] . "\t" . $row['trace'] . "\t" . $row['urut'] . "\t" . ($row['record'] ?: 'NULL') . "\n";
}
?>