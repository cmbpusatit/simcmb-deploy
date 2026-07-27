<?php
// Disable browser errors, enable logging
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', '/tmp/php-error.log');

header('Content-Type: application/json');

// Include dependencies
require_once("../../../../include/sessionchecker.php");
require_once("../../../../include/common.php");
require_once("../../../../include/rupiah.php");
require_once("../../../../include/mainconfig.php");
require_once("../../../../include/db_functions.php");
require_once("../../../../include/sessioninfo.php");

// Open database connection
OpenDb();

try {
    global $koneksi;
    
    // Query to get all IDR denominations ordered by DENOM descending
    $sql = "SELECT DENOM_NAMA, DENOM 
            FROM db_cit.master_denom_valuta 
            WHERE KODE_VALUTA = 'IDR' 
            ORDER BY DENOM DESC";
    
    $result = $koneksi->query($sql);
    
    if (!$result) {
        throw new Exception("Failed to execute query: " . $koneksi->error);
    }
    
    $denominations = [];
    while ($row = $result->fetch_assoc()) {
        $denominations[] = [
            'denom_nama' => $row['DENOM_NAMA'],
            'denom' => $row['DENOM']
        ];
    }
    
    echo json_encode([
        'status' => true,
        'data' => $denominations
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'status' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}