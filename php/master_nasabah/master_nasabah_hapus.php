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

$sql    = "DELETE FROM db_cit.master_nasabah_header WHERE ID = '$p_id'";
$result = $koneksi->query($sql);

if($result)
{
    $res ['status'] = true;
    $res ['message'] = 'Berhasil hapus data!';
}else{
    $res ['status'] = false;
    $res ['message'] = 'Gagal hapus data!';
}

echo json_encode($res);