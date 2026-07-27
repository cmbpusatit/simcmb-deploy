<?php
include '../../include/mainconfig.php';

$id_proses = 358586;

echo "Cleaning up duplicate records for process $id_proses\n";
echo "==================================================\n";

// Delete duplicate urut records (keep only one per trace+urut combination)
$delete_sql = "DELETE p1 FROM data_struk_atm_penarikan p1
               INNER JOIN data_struk_atm_penarikan p2 
               WHERE p1.id_proses = $id_proses 
               AND p2.id_proses = $id_proses
               AND p1.trace = p2.trace 
               AND p1.urut = p2.urut
               AND p1.id > p2.id
               AND p1.remark LIKE '%URUT%'";

$result = mysqli_query($koneksi, $delete_sql);

if ($result) {
    $deleted_rows = mysqli_affected_rows($koneksi);
    echo "Deleted $deleted_rows duplicate records\n";
    
    // Show remaining urut records
    $remaining_query = "SELECT COUNT(*) as count FROM data_struk_atm_penarikan 
                        WHERE id_proses = $id_proses AND urut IS NOT NULL AND urut != ''";
    
    $remaining_result = mysqli_query($koneksi, $remaining_query);
    $remaining = mysqli_fetch_assoc($remaining_result);
    
    echo "Remaining urut records: " . $remaining['count'] . "\n";
    
} else {
    echo "Error: " . mysqli_error($koneksi) . "\n";
}
?>