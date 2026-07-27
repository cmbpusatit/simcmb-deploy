<?php
include '../../include/mainconfig.php';

echo "Recent process IDs with EJAW1AFJ files:\n";
echo "======================================\n";

$query = "SELECT DISTINCT id_proses, nama_file, COUNT(*) as record_count
          FROM data_struk_atm_penarikan 
          WHERE nama_file LIKE '%EJAW1AFJ%'
          GROUP BY id_proses, nama_file
          ORDER BY id_proses DESC
          LIMIT 10";

$result = mysqli_query($koneksi, $query);

echo "Process ID\tFile Name\t\t\t\tRecord Count\n";
echo "--------------------------------------------------------\n";

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['id_proses'] . "\t\t" . $row['nama_file'] . "\t\t" . $row['record_count'] . "\n";
}

// Also check for files containing the specific pattern from the question
$specific_query = "SELECT DISTINCT id_proses, nama_file, COUNT(*) as record_count
                   FROM data_struk_atm_penarikan 
                   WHERE nama_file LIKE '%irvan_recon_EJAW1AFJ%'
                   GROUP BY id_proses, nama_file
                   ORDER BY id_proses DESC
                   LIMIT 5";

$specific_result = mysqli_query($koneksi, $specific_query);

echo "\nFiles containing 'irvan_recon_EJAW1AFJ':\n";
echo "=======================================\n";

while ($row = mysqli_fetch_assoc($specific_result)) {
    echo "Process ID: " . $row['id_proses'] . "\n";
    echo "File: " . $row['nama_file'] . "\n";
    echo "Records: " . $row['record_count'] . "\n\n";
}
?>