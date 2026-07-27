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

$password = substr(str_shuffle('0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 6);

$sql    = "UPDATE db_cit.master_pegawai SET PASSWORD = '$password' WHERE ID = '$p_id'";
$result = $koneksi->query($sql);

if($result)
{
    $res ['status'] = true;
    $res ['message'] = 'Berhasil generate user mobile!';
}else{
    $res ['status'] = false;
    $res ['message'] = 'Gagal generate user mobile!';
}

echo json_encode($res);