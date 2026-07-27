<?php
include '../../include/mainconfig.php';

$id_proses = 358582;

echo "Checking processed data for process $id_proses:\n";
echo "============================================\n";

// Check sample records with trace
$query = "SELECT id, trace, urut, record, remark 
          FROM data_struk_atm_penarikan 
          WHERE id_proses = $id_proses 
          AND trace IS NOT NULL 
          AND trace != ''
          ORDER BY id LIMIT 10";

$result = mysqli_query($koneksi, $query);

echo "Records with trace values:\n";
echo "ID\tTrace\tUrut\tRecord\tRemark\n";
echo "--------------------------------\n";

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['id'] . "\t" . 
         $row['trace'] . "\t" . 
         ($row['urut'] ?: 'NULL') . "\t" . 
         ($row['record'] ?: 'NULL') . "\t" . 
         substr($row['remark'], 0, 15) . "\n";
}

// Check if raw data still has trace patterns
$s_user = 'irvan_recon';
$nama_file = '20251104124815_irvan_recon_EJAW1AFJ.830';

$trace_check = "SELECT id, txt FROM data_struk_atm_rowdata_test_$s_user 
                WHERE txt LIKE '%NO. TRACE%' 
                AND nama_file = '$nama_file' 
                LIMIT 5";

$trace_result = mysqli_query($koneksi, $trace_check);

echo "\nFound " . mysqli_num_rows($trace_result) . " lines with 'NO. TRACE' in raw data:\n";
while ($trace_row = mysqli_fetch_assoc($trace_result)) {
    echo "ID " . $trace_row['id'] . ": " . trim($trace_row['txt']) . "\n";
}
?>