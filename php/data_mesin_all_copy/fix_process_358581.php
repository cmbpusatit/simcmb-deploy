<?php
include '../../include/mainconfig.php';

$id_proses = 358581;

echo "Fixing process $id_proses - clearing incorrect records where trace = record\n";
echo "=====================================================================\n";

// Clear record values where trace = record (indicating the bug)
$update_sql = "UPDATE data_struk_atm_penarikan 
               SET record = '', urut = ''
               WHERE id_proses = $id_proses 
               AND trace IS NOT NULL 
               AND trace != '' 
               AND record IS NOT NULL 
               AND record != ''
               AND CAST(trace AS UNSIGNED) = CAST(record AS UNSIGNED)";

$result = mysqli_query($koneksi, $update_sql);

if ($result) {
    $affected_rows = mysqli_affected_rows($koneksi);
    echo "Cleared $affected_rows records where trace = record\n";
    
    // Show summary
    $summary_query = "SELECT 
                        COUNT(*) as total,
                        COUNT(CASE WHEN trace IS NOT NULL AND trace != '' THEN 1 END) as with_trace,
                        COUNT(CASE WHEN urut IS NOT NULL AND urut != '' THEN 1 END) as with_urut,
                        COUNT(CASE WHEN record IS NOT NULL AND record != '' THEN 1 END) as with_record
                      FROM data_struk_atm_penarikan 
                      WHERE id_proses = $id_proses";
    
    $summary_result = mysqli_query($koneksi, $summary_query);
    $summary = mysqli_fetch_assoc($summary_result);
    
    echo "\nSummary for process $id_proses:\n";
    echo "Total records: " . $summary['total'] . "\n";
    echo "With trace: " . $summary['with_trace'] . "\n";
    echo "With urut: " . $summary['with_urut'] . "\n";
    echo "With record: " . $summary['with_record'] . "\n";
    
} else {
    echo "Error: " . mysqli_error($koneksi) . "\n";
}
?>