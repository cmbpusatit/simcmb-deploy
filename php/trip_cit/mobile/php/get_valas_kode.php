<?php
// Disable error display in production, enable logging
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', '/tmp/php-error.log');

header('Content-Type: application/json');

// Include required files
require_once("../../../../include/common.php");
require_once("../../../../include/mainconfig.php");
require_once("../../../../include/db_functions.php");

$response = ['status' => false, 'message' => '', 'data' => []];

try {
    // Open database connection using the global $koneksi approach from working example
    global $koneksi;
    OpenDb();
    
    // Verify connection
    if (!isset($koneksi) || !($koneksi instanceof mysqli)) {
        throw new Exception("Failed to initialize database connection");
    }

    // Check if table exists (using the db_cit. prefix from working example)
    $tableCheck = $koneksi->query("SELECT 1 FROM db_cit.master_valuta LIMIT 1");
    if ($tableCheck === false) {
        // Try without prefix if first attempt fails
        $tableCheck = $koneksi->query("SELECT 1 FROM master_valuta LIMIT 1");
        if ($tableCheck === false) {
            throw new Exception("Table master_valuta not found in current database or db_cit schema");
        }
        $table_prefix = '';
    } else {
        $table_prefix = 'db_cit.';
    }

    // Query to get all foreign currency codes (excluding IDR)
    $sql = "SELECT KODE, KETERANGAN 
            FROM {$table_prefix}master_valuta 
            WHERE KODE != 'IDR'
            ORDER BY KODE";
    
    $result = $koneksi->query($sql);
    
    if (!$result) {
        throw new Exception("Failed to execute query: " . $koneksi->error);
    }
    
    // Format data as options (matching your working example's format)
    $options = '<option value="" selected>Kosongkan</option>';
    while ($row = $result->fetch_assoc()) {
        $options .= '<option value="'.$row['KODE'].'">'.$row['KODE'].'</option>';
    }
    
    $response['status'] = true;
    $response['message'] = 'Berhasil mengambil data!';
    $response['data'] = $options;
    
} catch (Exception $e) {
    http_response_code(500);
    $response['message'] = 'Error: ' . $e->getMessage();
    error_log('VALAS_KODE Error: ' . $e->getMessage());
}

echo json_encode($response);