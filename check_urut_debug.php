<?php
include 'php/config/koneksi_cmb_admin2.php';

// Check urut values for id_proses=358575
$query = "SELECT id, nama_file, trace, record_no, urut, contact_bank, txt_record 
          FROM data_struk_atm_penarikan_test_irvan 
          WHERE id_proses = 358575 
          AND (urut IS NOT NULL OR urut != '' OR trace IS NOT NULL OR trace != '')
          ORDER BY id";

$result = mysqli_query($koneksi, $query);

echo "=== URUT and TRACE values for id_proses=358575 ===\n";
echo "ID\tFile\tTrace\tRecord\tUrut\tContact\tTxt_Record\n";
echo "-----------------------------------------------------------\n";

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['id'] . "\t" . 
         substr($row['nama_file'], -20) . "\t" . 
         $row['trace'] . "\t" . 
         $row['record_no'] . "\t" . 
         $row['urut'] . "\t" . 
         $row['contact_bank'] . "\t" . 
         $row['txt_record'] . "\n";
}

// Also check if there are any records with urut values
$count_query = "SELECT COUNT(*) as total, 
                COUNT(CASE WHEN urut IS NOT NULL AND urut != '' THEN 1 END) as with_urut,
                COUNT(CASE WHEN trace IS NOT NULL AND trace != '' THEN 1 END) as with_trace
                FROM data_struk_atm_penarikan_test_irvan 
                WHERE id_proses = 358575";

$count_result = mysqli_query($koneksi, $count_query);
$counts = mysqli_fetch_assoc($count_result);

echo "\n=== Summary ===\n";
echo "Total records: " . $counts['total'] . "\n";
echo "Records with urut: " . $counts['with_urut'] . "\n";
echo "Records with trace: " . $counts['with_trace'] . "\n";
?>