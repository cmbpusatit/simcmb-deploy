<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', '/tmp/php_errors.log');

echo "Debug: Starting...<br>";

try {
    echo "Debug: Including mainconfig...<br>";
    require_once("../../include/mainconfig.php");
    echo "Debug: mainconfig included successfully<br>";
    
    echo "Debug: Testing database connection...<br>";
    if ($koneksi) {
        echo "Debug: Database connected successfully<br>";
        
        // Test a simple query
        $test_query = "SELECT 1 as test";
        $result = mysqli_query($koneksi, $test_query);
        if ($result) {
            echo "Debug: Test query successful<br>";
        } else {
            echo "Debug: Test query failed: " . mysqli_error($koneksi) . "<br>";
        }
    } else {
        echo "Debug: Database connection failed<br>";
    }
    
    echo "Debug: Testing session...<br>";
    session_start();
    echo "Debug: Session started<br>";
    
    echo "Debug: All checks passed!<br>";
    
} catch (Exception $e) {
    echo "Debug: Exception caught: " . $e->getMessage() . "<br>";
} catch (Error $e) {
    echo "Debug: Error caught: " . $e->getMessage() . "<br>";
}

echo "Debug: Script completed<br>";
?>