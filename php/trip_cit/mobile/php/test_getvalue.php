<?php
require_once("../../../../include/db_functions.php");
require_once("../../../../include/mainconfig.php");
OpenDb();

// Test GetValue function
$test_id = 5; // The jenis ID you're having trouble with
$result = GetValue("db_cit.master_jenis", "NAMA", "ID='".$koneksi->real_escape_string($test_id)."'");

echo "<h1>Test GetValue</h1>";
echo "<p>Testing for ID: $test_id</p>";
echo "<p>Result: " . ($result ? htmlspecialchars($result) : "NOT FOUND") . "</p>";

// Show some sample data from the table
$sample = $koneksi->query("SELECT ID, NAMA FROM db_cit.master_jenis LIMIT 10");
echo "<h2>Sample data from master_jenis:</h2>";
echo "<table border='1'><tr><th>ID</th><th>NAMA</th></tr>";
while ($row = $sample->fetch_assoc()) {
    echo "<tr><td>{$row['ID']}</td><td>{$row['NAMA']}</td></tr>";
}
echo "</table>";