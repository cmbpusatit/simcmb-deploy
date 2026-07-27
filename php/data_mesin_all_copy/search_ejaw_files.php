<?php
include '../../include/mainconfig.php';

echo "Searching for any process with EJAW1AFJ files:\n";
echo "==============================================\n";

$query = "SELECT id_proses, nama_file, COUNT(*) as record_count,
                 COUNT(CASE WHEN urut IS NOT NULL AND urut != '' THEN 1 END) as with_urut,
                 COUNT(CASE WHEN trace IS NOT NULL AND trace != '' THEN 1 END) as with_trace
          FROM data_struk_atm_penarikan 
          WHERE nama_file LIKE '%EJAW1AFJ%'
          GROUP BY id_proses, nama_file
          ORDER BY id_proses DESC
          LIMIT 20";

$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) > 0) {
    echo "Process ID\tFile Name\t\t\t\tRecords\tTrace\tUrut\n";
    echo "----------------------------------------------------------------\n";
    
    while ($row = mysqli_fetch_assoc($result)) {
        echo $row['id_proses'] . "\t\t" . 
             substr($row['nama_file'], -30) . "\t" . 
             $row['record_count'] . "\t" . 
             $row['with_trace'] . "\t" . 
             $row['with_urut'] . "\n";
        
        // Check if this is a .833 file
        if (strpos($row['nama_file'], '.833') !== false) {
            echo "*** This is a .833 file! ***\n";
            
            // Show sample records from this file
            $sample_query = "SELECT id, trace, urut, record 
                            FROM data_struk_atm_penarikan 
                            WHERE id_proses = " . $row['id_proses'] . " 
                            AND nama_file = '" . $row['nama_file'] . "'
                            LIMIT 3";
            
            $sample_result = mysqli_query($koneksi, $sample_query);
            
            echo "Sample records:\n";
            while ($sample_row = mysqli_fetch_assoc($sample_result)) {
                echo "  ID: " . $sample_row['id'] . 
                     ", Trace: " . ($sample_row['trace'] ?: 'NULL') . 
                     ", Urut: " . ($sample_row['urut'] ?: 'NULL') . 
                     ", Record: " . ($sample_row['record'] ?: 'NULL') . "\n";
            }
            echo "\n";
        }
    }
} else {
    echo "No records found with EJAW1AFJ files.\n";
    
    // Let's check what files do exist
    echo "\nChecking what files exist in recent records:\n";
    echo "============================================\n";
    
    $recent_query = "SELECT DISTINCT nama_file 
                     FROM data_struk_atm_penarikan 
                     WHERE id_proses > 358550
                     ORDER BY nama_file DESC
                     LIMIT 10";
    
    $recent_result = mysqli_query($koneksi, $recent_query);
    
    while ($row = mysqli_fetch_assoc($recent_result)) {
        echo $row['nama_file'] . "\n";
    }
}
?>