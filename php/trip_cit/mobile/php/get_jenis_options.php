<?php
// Nonaktifkan tampilan error ke browser (untuk response JSON bersih)
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

// Tulis error ke log file (opsional tapi sangat disarankan)
ini_set('log_errors', 1);
ini_set('error_log', '/tmp/php-error.log'); // Pastikan path ini bisa ditulis server

header('Content-Type: application/json');

require_once("../../../../include/sessionchecker.php");
require_once("../../../../include/common.php");
require_once("../../../../include/rupiah.php");
require_once("../../../../include/mainconfig.php");
require_once("../../../../include/db_functions.php");
require_once("../../../../include/sessioninfo.php");

OpenDb(); // Penting, pastikan koneksi dibuka jika belum ada

// Get filter value from request if exists
$selectedJenis = isset($_REQUEST['jenisFilter']) ? $_REQUEST['jenisFilter'] : '';

try {
    $sql = "SELECT 
            a.ID,
            a.NAMA
            FROM db_cit.master_jenis a
            ORDER BY a.NAMA ASC"; // Added ORDER BY for consistent ordering
    
    $result = $koneksi->query($sql);
    
    if($result) {
        // Start with default "Semua Jenis" option
        $options = '<option value=""'.($selectedJenis === '' ? ' selected' : '').'>Semua Jenis</option>';
        
        while($data = mysqli_fetch_assoc($result)) {
            $isSelected = ($selectedJenis == $data['ID']) ? ' selected' : '';
            $options .= '<option value="'.$data['ID'].'"'.$isSelected.'>'.$data['NAMA'].'</option>';
        }
        
        $res['status'] = true;
        $res['message'] = 'Data retrieved successfully';
        $res['data'] = $options;
    } else {
        throw new Exception("Database query failed");
    }
} catch (Exception $e) {
    $res['status'] = false;
    $res['message'] = 'Error: ' . $e->getMessage();
    $res['data'] = '<option value="">Error loading data</option>';
}

header('Content-Type: application/json');
echo json_encode($res);
?>