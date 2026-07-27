<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$res = [];

$p_id = '';
if(isset($_REQUEST['p_id']))
    $p_id = $_REQUEST['p_id'];

$p_periode = date('Y-m');
if(isset($_REQUEST['p_periode']))
    $p_periode = $_REQUEST['p_periode'];

$sql    = "SELECT 
a.ID_HEADER ID, 
a.PERIODE, 
a.PERIODE_NAMA, 
a.NAMA, 
a.LOKASI, 
a.NO_SPK, 
a.TGL_SPK, 
a.TRIP,
b.NO_SURAT,
b.UP_NAMA
FROM 
db_cit.tagihan_cit_bulan_v a 
LEFT JOIN db_cit.tagihan_cit_bulan_hdr b ON (a.ID_HEADER = b.ID_HEADER AND a.PERIODE = b.PERIODE)
WHERE 
a.ID_HEADER = '$p_id'
AND a.PERIODE = '$p_periode'";
$result = $koneksi->query($sql);

if($result)
{

    $data = mysqli_fetch_assoc($result);

    $res ['status'] = true;
    $res ['message'] = 'Berhasil mengambil data!';
    $res ['data'] = $data;
}else{
    $res ['status'] = false;
    $res ['message'] = 'Gagal mengambil data!';
}

echo json_encode($res);