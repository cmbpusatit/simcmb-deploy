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
a.KODE_VALUTA,
a.DENOM_NAMA,
a.DENOM,
FORMAT(a.DENOM,0) DENOM_RP,
a.CREATED_BY, 
a.CREATED_AT, 
a.UPDATED_BY, 
a.UPDATED_AT  
FROM db_cit.master_denom_valuta a WHERE a.ID = '$p_id'";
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