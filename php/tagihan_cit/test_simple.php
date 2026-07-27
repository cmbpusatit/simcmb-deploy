<?php
// Simple test without session checker
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

try {
    require_once("../../include/mainconfig.php");
    require_once("../../include/common.php");
    require_once("../../include/rupiah.php");
    
    $p_bulan = isset($_REQUEST['p_bulan']) ? $_REQUEST['p_bulan'] : date('m');
    $p_tahun = isset($_REQUEST['p_tahun']) ? $_REQUEST['p_tahun'] : date('Y');
    
    $periode = date('Y-m', strtotime('-1 month', strtotime($p_tahun.'-'.$p_bulan.'-01')));
    
    $sql = "SELECT 
        a.ID_HEADER AS ID, 
        a.PERIODE, 
        a.PERIODE_NAMA, 
        a.NAMA,
        a.LOKASI,
        a.NO_SPK,
        a.TGL_SPK,
        a.TRIP
    FROM 
        db_cit.tagihan_cit_bulan_v a 
    WHERE 
        a.PERIODE = '$periode'
    LIMIT 5";
    
    $result = $koneksi->query($sql);
    
    $data = [];
    $no = 1;
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'NO' => $no++,
            'ID' => $row['ID'],
            'PERIODE' => $row['PERIODE'],
            'PERIODE_NAMA' => $row['PERIODE_NAMA'],
            'NAMA' => $row['NAMA'],
            'LOKASI' => $row['LOKASI'],
            'NO_SPK' => $row['NO_SPK'],
            'TGL_SPK' => $row['TGL_SPK'],
            'TRIP' => $row['TRIP']
        ];
    }
    
    $response = [
        'page' => 1,
        'total' => 1,
        'records' => count($data),
        'rows' => $data,
        'status' => 'success'
    ];
    
    echo json_encode($response);
    
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>