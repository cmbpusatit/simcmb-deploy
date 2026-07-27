<?php
include '../../include/mainconfig.php';

$id_proses = 358575;

echo "Available files for id_proses: $id_proses\n";
echo "=========================================\n";

$query = "SELECT DISTINCT nama_file, COUNT(*) as record_count
          FROM data_struk_atm_penarikan 
          WHERE id_proses = $id_proses 
          GROUP BY nama_file
          ORDER BY nama_file";

$result = mysqli_query($koneksi, $query);

echo "File Name\t\t\t\tRecord Count\n";
echo "------------------------------------------------\n";

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['nama_file'] . "\t\t" . $row['record_count'] . "\n";
}

// Also check for files containing the pattern mentioned
$pattern_query = "SELECT DISTINCT nama_file, COUNT(*) as record_count
                  FROM data_struk_atm_penarikan 
                  WHERE id_proses = $id_proses 
                  AND nama_file LIKE '%EJAW1AFJ%'
                  GROUP BY nama_file";

$pattern_result = mysqli_query($koneksi, $pattern_query);

echo "\nFiles containing 'EJAW1AFJ':\n";
echo "============================\n";

while ($row = mysqli_fetch_assoc($pattern_result)) {
    echo $row['nama_file'] . " (" . $row['record_count'] . " records)\n";
}
?>