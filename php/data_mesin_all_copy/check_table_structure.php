<?php
include '../../include/mainconfig.php';

// Check table structure
$query = "DESCRIBE data_struk_atm_penarikan";
$result = mysqli_query($koneksi, $query);

echo "Table structure for data_struk_atm_penarikan:\n";
echo "Field\t\tType\t\tNull\tKey\tDefault\tExtra\n";
echo "--------------------------------------------------------\n";

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . "\t\t" . 
         $row['Type'] . "\t\t" . 
         $row['Null'] . "\t" . 
         $row['Key'] . "\t" . 
         $row['Default'] . "\t" . 
         $row['Extra'] . "\n";
}

// Also check if there are any records with urut values
$count_query = "SELECT COUNT(*) as total_records,
                COUNT(CASE WHEN urut IS NOT NULL AND urut != '' THEN 1 END) as records_with_urut
                FROM data_struk_atm_penarikan 
                WHERE id_proses = 358575";

$count_result = mysqli_query($koneksi, $count_query);
$counts = mysqli_fetch_assoc($count_result);

echo "\nRecord counts for id_proses=358575:\n";
echo "Total records: " . $counts['total_records'] . "\n";
echo "Records with urut: " . $counts['records_with_urut'] . "\n";
?>