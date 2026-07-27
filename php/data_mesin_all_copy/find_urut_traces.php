<?php
include '../../include/mainconfig.php';

$id_proses = 358582;
$target_file = '20251104124815_irvan_recon_EJAW1AFJ.833';

echo "Finding traces that should have urut values:\n";
echo "===========================================\n";

// Get all traces from .833 file
$query = "SELECT id, trace, urut, record 
          FROM data_struk_atm_penarikan 
          WHERE id_proses = $id_proses 
          AND nama_file = '$target_file'
          AND trace IS NOT NULL 
          AND trace != ''
          ORDER BY trace";

$result = mysqli_query($koneksi, $query);

echo "All traces in .833 file:\n";
while ($row = mysqli_fetch_assoc($result)) {
    echo "ID: " . $row['id'] . ", Trace: " . $row['trace'] . ", Urut: " . ($row['urut'] ?: 'NULL') . ", Record: " . ($row['record'] ?: 'NULL') . "\n";
}

// Check raw data for urut patterns again
$s_user = 'irvan_recon';
$raw_query = "SELECT id, txt FROM data_struk_atm_rowdata_test_$s_user 
              WHERE nama_file = '$target_file' 
              AND txt LIKE '%NO. URUT%'";

$raw_result = mysqli_query($koneksi, $raw_query);

echo "\nAll URUT patterns in raw data:\n";
while ($raw_row = mysqli_fetch_assoc($raw_result)) {
    $txt = trim($raw_row['txt']);
    echo "Raw ID " . $raw_row['id'] . ": $txt\n";
    
    // Extract trace from this line
    if (preg_match('/NO\. TRACE\s+(\d+)\s+NO\. URUT\s+(\d+)/', $txt, $matches)) {
        $trace = $matches[1];
        $urut = $matches[2];
        echo "  -> Should be: trace=$trace, urut=$urut\n";
    }
}
?>