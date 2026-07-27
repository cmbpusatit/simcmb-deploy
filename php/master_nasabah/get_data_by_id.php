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

$sql    = "SELECT 
a.ID, 
a.ID_JENIS, 
b.NAMA NAMA_JENIS, 
GROUP_CONCAT(v.KODE_VENDOR SEPARATOR ',') KODE_VENDOR,
a.NAMA, 
a.LOKASI, 
a.SPK_NO, 
a.SPK_FILE, 
a.BERLAKU_MULAI, 
a.BERLAKU_SAMPAI, 
a.PREMI_CIT, 
a.PREMI_CIS, 
a.JASA_SIMPAN, 
a.HARGA_JASA_SIMPAN, 
FORMAT(a.HARGA_JASA_SIMPAN,2) HARGA_JASA_SIMPAN_RP, 
a.HARGA_FIX,
FORMAT(a.HARGA_FIX,2) HARGA_FIX_RP,
a.KETERANGAN,
a.FEE_OL, 
FORMAT(a.FEE_OL,2) FEE_OL_RP, 
a.FEE_INVOICE,
FORMAT(a.FEE_INVOICE,2) FEE_INVOICE_RP,
a.VALAS,
CASE WHEN a.VALAS = 0 THEN 'TIDAK' ELSE 'YA' END VALAS_NAMA,
a.CREATED_BY, 
a.CREATED_AT, 
a.UPDATED_BY, 
a.UPDATED_AT  
FROM 
db_cit.master_nasabah_header a 
LEFT JOIN db_cit.master_jenis b ON a.ID_JENIS = b.ID
LEFT JOIN db_cit.master_nasabah_vendor v ON a.ID = v.ID_NASABAH
WHERE 
a.ID = '$p_id'
GROUP BY a.ID";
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