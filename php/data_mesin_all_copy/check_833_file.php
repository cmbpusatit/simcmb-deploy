<?php
include '../../include/mainconfig.php';

$id_proses = 358582;
$target_file = '20251104124815_irvan_recon_EJAW1AFJ.833';

echo "Checking .833 file for process $id_proses:\n";
echo "File: $target_file\n";
echo "========================================\n";

// Check processed records from .833 file
$query = "SELECT id, trace, urut, record, remark 
          FROM data_struk_atm_penarikan 
          WHERE id_proses = $id_proses 
          AND nama_file = '$target_file'
          ORDER BY id LIMIT 10";

$result = mysqli_query($koneksi, $query);

echo "Processed records from .833 file:\n";
echo "ID\tTrace\tUrut\tRecord\tRemark\n";
echo "--------------------------------\n";

$count = 0;
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['id'] . "\t" . 
         ($row['trace'] ?: 'NULL') . "\t" . 
         ($row['urut'] ?: 'NULL') . "\t" . 
         ($row['record'] ?: 'NULL') . "\t" . 
         substr($row['remark'], 0, 15) . "\n";
    $count++;
}

if ($count == 0) {
    echo "No records found for file $target_file\n";
}

// Check if raw data exists for this file
$s_user = 'irvan_recon';
$raw_check = "SELECT COUNT(*) as count FROM data_struk_atm_rowdata_test_$s_user 
              WHERE nama_file = '$target_file'";

$raw_result = mysqli_query($koneksi, $raw_check);
$raw_count = mysqli_fetch_assoc($raw_result);

echo "\nRaw data records for this file: " . $raw_count['count'] . "\n";

if ($raw_count['count'] > 0) {
    // Check for urut patterns in raw data
    $urut_check = "SELECT id, txt FROM data_struk_atm_rowdata_test_$s_user 
                   WHERE nama_file = '$target_file' 
                   AND txt LIKE '%NO. URUT%'
                   LIMIT 3";
    
    $urut_result = mysqli_query($koneksi, $urut_check);
    
    echo "\nURUT patterns found in raw data:\n";
    while ($urut_row = mysqli_fetch_assoc($urut_result)) {
        echo "ID " . $urut_row['id'] . ": " . trim($urut_row['txt']) . "\n";
    }
}
?>