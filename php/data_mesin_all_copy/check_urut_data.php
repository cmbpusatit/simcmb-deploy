<?php
include '../../include/mainconfig.php';

// Check actual data for id_proses=358575
$query = "SELECT id, nama_file, trace, urut, record, remark 
          FROM data_struk_atm_penarikan 
          WHERE id_proses = 358575 
          ORDER BY id LIMIT 10";

$result = mysqli_query($koneksi, $query);

echo "Sample records for id_proses=358575:\n";
echo "ID\tFile\t\t\tTrace\tUrut\tRecord\tRemark\n";
echo "---------------------------------------------------------------\n";

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['id'] . "\t" . 
         substr($row['nama_file'], -20) . "\t" . 
         ($row['trace'] ?: 'NULL') . "\t" . 
         ($row['urut'] ?: 'NULL') . "\t" . 
         ($row['record'] ?: 'NULL') . "\t" . 
         substr($row['remark'], 0, 20) . "\n";
}

// Check if the specific file mentioned exists
$file_query = "SELECT COUNT(*) as count 
               FROM data_struk_atm_penarikan 
               WHERE id_proses = 358575 
               AND nama_file LIKE '%20251104095248_irvan_recon_EJAW1AFJ.833%'";

$file_result = mysqli_query($koneksi, $file_query);
$file_count = mysqli_fetch_assoc($file_result);

echo "\nRecords from file '20251104095248_irvan_recon_EJAW1AFJ.833': " . $file_count['count'] . "\n";
?>