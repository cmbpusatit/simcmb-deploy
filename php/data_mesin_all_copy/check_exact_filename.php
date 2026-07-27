<?php
include '../../include/mainconfig.php';

$id_proses = 358578;

echo "Exact file names for process ID: $id_proses\n";
echo "==========================================\n";

$query = "SELECT nama_file, COUNT(*) as record_count
          FROM data_struk_atm_penarikan 
          WHERE id_proses = $id_proses 
          GROUP BY nama_file
          ORDER BY nama_file";

$result = mysqli_query($koneksi, $query);

while ($row = mysqli_fetch_assoc($result)) {
    echo "'" . $row['nama_file'] . "' (" . $row['record_count'] . " records)\n";
}

// Check a specific file
$specific_file = '20251104121338_irvan_recon_EJAW1AFJ.833';
$check_query = "SELECT id, trace, urut, record 
                FROM data_struk_atm_penarikan 
                WHERE id_proses = $id_proses 
                AND nama_file = '$specific_file'
                LIMIT 5";

$check_result = mysqli_query($koneksi, $check_query);

echo "\nSample records from '$specific_file':\n";
echo "====================================\n";

if (mysqli_num_rows($check_result) > 0) {
    echo "ID\tTrace\tUrut\tRecord\n";
    echo "------------------------\n";
    while ($row = mysqli_fetch_assoc($check_result)) {
        echo $row['id'] . "\t" . 
             ($row['trace'] ?: 'NULL') . "\t" . 
             ($row['urut'] ?: 'NULL') . "\t" . 
             ($row['record'] ?: 'NULL') . "\n";
    }
} else {
    echo "No records found for this file.\n";
}
?>