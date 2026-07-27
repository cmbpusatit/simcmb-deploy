<?php
include '../../include/mainconfig.php';

echo "Finding correct process with EJAW1AFJ files:\n";
echo "============================================\n";

// Check the most recent processes
$recent_processes = [358577, 358564, 358563, 358562, 358561, 358560];

foreach ($recent_processes as $process_id) {
    $query = "SELECT COUNT(*) as total, 
                     COUNT(CASE WHEN nama_file LIKE '%EJAW1AFJ%' THEN 1 END) as ejaw_files
              FROM data_struk_atm_penarikan 
              WHERE id_proses = $process_id";
    
    $result = mysqli_query($koneksi, $query);
    $row = mysqli_fetch_assoc($result);
    
    if ($row['total'] > 0) {
        echo "Process $process_id: " . $row['total'] . " total records, " . $row['ejaw_files'] . " EJAW1AFJ files\n";
        
        if ($row['ejaw_files'] > 0) {
            // Show file names for this process
            $files_query = "SELECT DISTINCT nama_file, COUNT(*) as count 
                           FROM data_struk_atm_penarikan 
                           WHERE id_proses = $process_id AND nama_file LIKE '%EJAW1AFJ%'
                           GROUP BY nama_file";
            
            $files_result = mysqli_query($koneksi, $files_query);
            
            while ($file_row = mysqli_fetch_assoc($files_result)) {
                echo "  - " . $file_row['nama_file'] . " (" . $file_row['count'] . " records)\n";
                
                // Check if this file has the .833 extension we're looking for
                if (strpos($file_row['nama_file'], '.833') !== false) {
                    echo "    *** This is the .833 file we're looking for! ***\n";
                    
                    // Check urut values for this file
                    $urut_query = "SELECT COUNT(*) as total,
                                          COUNT(CASE WHEN urut IS NOT NULL AND urut != '' THEN 1 END) as with_urut,
                                          COUNT(CASE WHEN trace IS NOT NULL AND trace != '' THEN 1 END) as with_trace
                                   FROM data_struk_atm_penarikan 
                                   WHERE id_proses = $process_id AND nama_file = '" . $file_row['nama_file'] . "'";
                    
                    $urut_result = mysqli_query($koneksi, $urut_query);
                    $urut_row = mysqli_fetch_assoc($urut_result);
                    
                    echo "    Total: " . $urut_row['total'] . ", With trace: " . $urut_row['with_trace'] . ", With urut: " . $urut_row['with_urut'] . "\n";
                }
            }
            echo "\n";
        }
    }
}
?>