<?php
require_once("../../../../include/sessionchecker.php");
require_once("../../../../include/common.php");
require_once("../../../../include/rupiah.php");
require_once("../../../../include/mainconfig.php");
require_once("../../../../include/db_functions.php");
require_once("../../../../include/sessioninfo.php");

header('Content-Type: application/json');

$res = [];
$oksukses = 0;
$username = $_SESSION['login'] ?? '';
$now = date('Y-m-d H:i:s');

// Ensure database connection is established
global $koneksi;

// Get and sanitize input data
$p_id3 = filter_input(INPUT_POST, 'p_id3', FILTER_SANITIZE_STRING);
$p_valuta_kode3 = $_POST['p_valuta_kode3'] ?? [];
$p_denom3 = $_POST['p_denom3'] ?? [];
$p_total_lembar3 = $_POST['p_total_lembar3_fix'] ?? [];

// Validate input
if (empty($p_id3) || !is_array($p_valuta_kode3) || count($p_valuta_kode3) === 0) {
    $res['status'] = false;
    $res['message'] = 'Data tidak valid!';
    echo json_encode($res);
    exit;
}

foreach ($p_denom3 as $key => $rowDenom) {
    // Skip if no corresponding valuta code
    if (!isset($p_valuta_kode3[$key])) continue;
    
    $ex_denom = explode('#*#', $rowDenom ?? '');
    
    if (count($ex_denom) < 2) continue; // Skip if invalid denom format

    $DENOM = floatval($ex_denom[0]);
    $DENOM_NAMA = $ex_denom[1];
    $rowKode = $p_valuta_kode3[$key];
    $p_lembar = isset($p_total_lembar3[$key]) ? floatval($p_total_lembar3[$key]) : 0;

    // Skip if no quantity
    if ($p_lembar <= 0) continue;

    // Calculate total nominal
    $TOTAL_NOMINAL = $DENOM * $p_lembar;

    // Insert into database
    $stmt = $koneksi->prepare("
        INSERT INTO db_cit.trip_cit_detail 
        (ID_HEADER, VALUTA_KODE, DENOM_NAMA, DENOM, TOTAL_LEMBAR, TOTAL_NOMINAL, CREATED_BY, CREATED_DATE) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    if ($stmt) {
        $stmt->bind_param(
            "ssssddss", 
            $p_id3, 
            $rowKode, 
            $DENOM_NAMA, 
            $DENOM, 
            $p_lembar, 
            $TOTAL_NOMINAL, 
            $username,
            $now
        );
        
        if ($stmt->execute()) {
            $oksukses++;
        }
        $stmt->close();
    }
}

// Prepare response
if ($oksukses > 0) {
    $res['status'] = true;
    $res['message'] = 'Berhasil menyimpan ' . $oksukses . ' data angkutan!';
} else {
    $res['status'] = false;
    $res['message'] = 'Tidak ada data yang berhasil disimpan!';
}

echo json_encode($res);