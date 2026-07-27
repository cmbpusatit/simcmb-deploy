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
a.KODE_VENDOR, 
a.JABATAN_ID, 
b.NAMA JABATAN_NAMA, 
a.NAMA, 
a.NIP, 
a.NIK, 
a.NO_HP,
a.CREATED_BY, 
a.CREATED_AT, 
a.UPDATED_BY, 
a.UPDATED_AT  
FROM 
db_cit.master_pegawai a 
LEFT JOIN db_cit.master_jabatan b ON a.JABATAN_ID = b.ID
WHERE a.ID = '$p_id'";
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