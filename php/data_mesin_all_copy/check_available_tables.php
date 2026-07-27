<?php
include '../../include/mainconfig.php';

// Check what tables exist related to struk_atm
$query = "SHOW TABLES LIKE '%struk_atm%'";
$result = mysqli_query($koneksi, $query);

echo "Available tables related to struk_atm:\n";
echo "=====================================\n";

while ($row = mysqli_fetch_array($result)) {
    echo $row[0] . "\n";
}

// Also check for any rowdata tables
$query2 = "SHOW TABLES LIKE '%rowdata%'";
$result2 = mysqli_query($koneksi, $query2);

echo "\nAvailable tables related to rowdata:\n";
echo "===================================\n";

while ($row = mysqli_fetch_array($result2)) {
    echo $row[0] . "\n";
}
?>