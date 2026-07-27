<?php
include '../../include/mainconfig.php';

$id_proses = 358575;
$target_file = '20251104095248_irvan_recon_EJAW1AFJ.833';

echo "Records for file: $target_file\n";
echo "===============================\n";

$query = "SELECT id, trace, urut, record, remark 
          FROM data_struk_atm_penarikan 
          WHERE id_proses = $id_proses 
          AND nama_file = '$target_file'
          ORDER BY id LIMIT 10";

$result = mysqli_query($koneksi, $query);

echo "ID\tTrace\tUrut\tRecord\tRemark\n";
echo "----------------------------------------\n";

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['id'] . "\t" . 
         ($row['trace'] ?: 'NULL') . "\t" . 
         ($row['urut'] ?: 'NULL') . "\t" . 
         ($row['record'] ?: 'NULL') . "\t" . 
         substr($row['remark'], 0, 15) . "\n";
}

// Count total records for this file
$count_query = "SELECT COUNT(*) as total FROM data_struk_atm_penarikan 
                WHERE id_proses = $id_proses AND nama_file = '$target_file'";
$count_result = mysqli_query($koneksi, $count_query);
$count = mysqli_fetch_assoc($count_result);

echo "\nTotal records for this file: " . $count['total'] . "\n";
?>