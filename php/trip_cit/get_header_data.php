<?php
header('Content-Type: application/json');

require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");

$p_id_hdr = isset($_REQUEST['p_id_hdr']) ? $_REQUEST['p_id_hdr'] : 0;

$query = "SELECT 
    NOMOR_OR, 
    JENIS_NAMA as JENIS, 
    KODE_VENDOR,
    NAMA_VENDOR
FROM 
    db_cit.trip_cit_header
WHERE 
    ID = ?";
    
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $p_id_hdr);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc() ?? [];

echo json_encode($data);