<?php
include '../../include/mainconfig.php';

$id_proses = 358578;
$target_file = '20251104121338_irvan_recon_EJAW1AFJ.833';

echo "Checking urut values for correct process:\n";
echo "Process ID: $id_proses\n";
echo "File: $target_file\n";
echo "=====================================\n";

$query = "SELECT id, trace, urut, record, remark 
          FROM data_struk_atm_penarikan 
          WHERE id_proses = $id_proses 
          AND nama_file = '$target_file'
          ORDER BY id";

$result = mysqli_query($koneksi, $query);

echo "ID\tTrace\tUrut\tRecord\tRemark\n";
echo "----------------------------------------\n";

$count_with_urut = 0;
$count_with_trace = 0;
$total_count = 0;

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['id'] . "\t" . 
         ($row['trace'] ?: 'NULL') . "\t" . 
         ($row['urut'] ?: 'NULL') . "\t" . 
         ($row['record'] ?: 'NULL') . "\t" . 
         substr($row['remark'], 0, 15) . "\n";
    
    if (!empty($row['urut'])) $count_with_urut++;
    if (!empty($row['trace'])) $count_with_trace++;
    $total_count++;
}

echo "\n=====================================\n";
echo "Summary:\n";
echo "Total records: $total_count\n";
echo "Records with trace: $count_with_trace\n";
echo "Records with urut: $count_with_urut\n";
?>