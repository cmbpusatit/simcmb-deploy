<?php
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
OpenDb();    

echo "<h3>Checking Other Transactions Table:</h3>";

// Check if table exists
$check_table = "SHOW TABLES LIKE 'data_struk_atm_other_transactions'";
$result = mysqli_query($koneksi, $check_table);
if (mysqli_num_rows($result) == 0) {
    echo "❌ Table 'data_struk_atm_other_transactions' does not exist!<br>";
    echo "You need to create it first using the SQL script.<br>";
} else {
    echo "✅ Table exists<br><br>";
    
    // Check recent records
    $q = "SELECT COUNT(*) as total FROM data_struk_atm_other_transactions";
    $result = mysqli_query($koneksi, $q);
    $row = mysqli_fetch_array($result);
    echo "Total records in other_transactions table: ".$row['total']."<br><br>";
    
    if ($row['total'] > 0) {
        // Show recent records
        $q2 = "SELECT * FROM data_struk_atm_other_transactions ORDER BY id DESC LIMIT 10";
        $result2 = mysqli_query($koneksi, $q2);
        echo "<b>Recent records:</b><br>";
        while($row2 = mysqli_fetch_array($result2)) {
            echo "ID: ".$row2['id']." | ID_Proses: ".$row2['id_proses']." | Trace: ".$row2['trace']." | Urut: ".$row2['urut']." | Record: ".$row2['record']."<br>";
        }
    }
}
?>