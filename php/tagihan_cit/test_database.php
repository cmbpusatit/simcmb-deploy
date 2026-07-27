<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once("../../include/mainconfig.php");

echo "<h3>Database Test</h3>";

// Test 1: Check if view exists
echo "<h4>1. Testing view existence:</h4>";
$sql = "SHOW TABLES FROM db_cit LIKE 'tagihan_cit_bulan_v'";
$result = mysqli_query($koneksi, $sql);
if (mysqli_num_rows($result) > 0) {
    echo "✓ View 'tagihan_cit_bulan_v' exists<br>";
} else {
    echo "✗ View 'tagihan_cit_bulan_v' does not exist<br>";
}

// Test 2: Check adm_system table
echo "<h4>2. Testing adm_system table:</h4>";
$sql = "SELECT COUNT(*) as count FROM adm_system WHERE kategori = 'BULAN'";
$result = mysqli_query($koneksi, $sql);
if ($result) {
    $row = mysqli_fetch_assoc($result);
    echo "✓ Found " . $row['count'] . " month records in adm_system<br>";
} else {
    echo "✗ Error querying adm_system: " . mysqli_error($koneksi) . "<br>";
}

// Test 3: Simple query on view
echo "<h4>3. Testing simple query on view:</h4>";
$periode = date('Y-m', strtotime('-1 month'));
$sql = "SELECT COUNT(*) as count FROM db_cit.tagihan_cit_bulan_v WHERE periode = '$periode'";
$result = mysqli_query($koneksi, $sql);
if ($result) {
    $row = mysqli_fetch_assoc($result);
    echo "✓ Found " . $row['count'] . " records for period $periode<br>";
} else {
    echo "✗ Error querying view: " . mysqli_error($koneksi) . "<br>";
}

// Test 4: Sample data
echo "<h4>4. Sample data from view:</h4>";
$sql = "SELECT * FROM db_cit.tagihan_cit_bulan_v WHERE periode = '$periode' LIMIT 3";
$result = mysqli_query($koneksi, $sql);
if ($result) {
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Periode</th><th>Nama</th><th>Lokasi</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['ID_HEADER'] . "</td>";
        echo "<td>" . $row['PERIODE'] . "</td>";
        echo "<td>" . $row['NAMA'] . "</td>";
        echo "<td>" . $row['LOKASI'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "✗ Error getting sample data: " . mysqli_error($koneksi) . "<br>";
}

echo "<h4>5. Current periode calculation:</h4>";
$p_bulan = date('m');
$p_tahun = date('Y');
$periode = date('Y-m', strtotime('-1 month', strtotime($p_tahun.'-'.$p_bulan.'-01')));
echo "Current month: $p_bulan, Year: $p_tahun<br>";
echo "Calculated periode: $periode<br>";

mysqli_close($koneksi);
?>