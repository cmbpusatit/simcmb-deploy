<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/mainconfig.php");

echo "<h2>Fix NASABAH_TYPE and NASABAH_ID for Laju Phase 1 Data</h2>";

// Get all trips with NASABAH_TYPE = 'NASABAH' and NASABAH_ID = 0
$sql = "SELECT ID, NASABAH_NAMA FROM db_cit.trip_cit_header WHERE NASABAH_TYPE = 'NASABAH' AND NASABAH_ID = '0' AND JENIS_ID = 2";
$result = $koneksi->query($sql);

$updated = 0;
$notFound = 0;
$errors = [];

echo "<p>Found " . $result->num_rows . " records to fix</p>";
echo "<table border='1'><tr><th>ID</th><th>NASABAH_NAMA</th><th>Status</th><th>New Type</th><th>New ID</th></tr>";

while($row = $result->fetch_assoc()) {
    $trip_id = $row['ID'];
    $nasabah_nama = $row['NASABAH_NAMA'];
    $nasabah_nama_escaped = $koneksi->real_escape_string($nasabah_nama);
    
    // Try to find in master_nasabah_detail first
    $sql_detail = "SELECT d.ID, d.ID_HEADER 
        FROM db_cit.master_nasabah_detail d
        JOIN db_cit.master_nasabah_header h ON d.ID_HEADER = h.ID
        WHERE d.NAMA LIKE '%$nasabah_nama_escaped%' 
        LIMIT 1";
    $result_detail = $koneksi->query($sql_detail);
    
    if($result_detail && $result_detail->num_rows > 0) {
        $nasabah_row = $result_detail->fetch_assoc();
        $new_type = 'DETAIL_' . $nasabah_row['ID_HEADER'];
        $new_id = $nasabah_row['ID'];
        
        // Update the trip
        $sql_update = "UPDATE db_cit.trip_cit_header SET 
            NASABAH_TYPE = '$new_type',
            NASABAH_ID = '$new_id'
            WHERE ID = $trip_id";
        
        if($koneksi->query($sql_update)) {
            echo "<tr><td>$trip_id</td><td>$nasabah_nama</td><td style='color:green'>Updated</td><td>$new_type</td><td>$new_id</td></tr>";
            $updated++;
        } else {
            echo "<tr><td>$trip_id</td><td>$nasabah_nama</td><td style='color:red'>Error</td><td colspan='2'>" . $koneksi->error . "</td></tr>";
            $errors[] = "ID $trip_id: " . $koneksi->error;
        }
    } else {
        // Try to find in master_nasabah_header
        $sql_header = "SELECT ID FROM db_cit.master_nasabah_header WHERE NAMA LIKE '%$nasabah_nama_escaped%' LIMIT 1";
        $result_header = $koneksi->query($sql_header);
        
        if($result_header && $result_header->num_rows > 0) {
            $nasabah_row = $result_header->fetch_assoc();
            $new_type = 'HEADER';
            $new_id = $nasabah_row['ID'];
            
            // Update the trip
            $sql_update = "UPDATE db_cit.trip_cit_header SET 
                NASABAH_TYPE = '$new_type',
                NASABAH_ID = '$new_id'
                WHERE ID = $trip_id";
            
            if($koneksi->query($sql_update)) {
                echo "<tr><td>$trip_id</td><td>$nasabah_nama</td><td style='color:green'>Updated</td><td>$new_type</td><td>$new_id</td></tr>";
                $updated++;
            } else {
                echo "<tr><td>$trip_id</td><td>$nasabah_nama</td><td style='color:red'>Error</td><td colspan='2'>" . $koneksi->error . "</td></tr>";
                $errors[] = "ID $trip_id: " . $koneksi->error;
            }
        } else {
            echo "<tr><td>$trip_id</td><td>$nasabah_nama</td><td style='color:orange'>Not Found</td><td colspan='2'>Nasabah not found in master</td></tr>";
            $notFound++;
        }
    }
}

echo "</table>";
echo "<h3>Summary</h3>";
echo "<p>Updated: $updated</p>";
echo "<p>Not Found: $notFound</p>";
echo "<p>Errors: " . count($errors) . "</p>";

if(count($errors) > 0) {
    echo "<h4>Error Details:</h4>";
    echo "<ul>";
    foreach($errors as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul>";
}

echo "<hr>";
echo "<p><a href='trip_rekap_harian.php'>Go to Rekap Harian</a></p>";
?>
