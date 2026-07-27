<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$res = [];

$username = $_SESSION['login'];
$now = date('Y-m-d H:i:s');

$p_id = '';
if(isset($_REQUEST['p_id3']))
    $p_id = $_REQUEST['p_id3'];

$p_nama = '';
if(isset($_REQUEST['p_nama3']))
    $p_nama = $_REQUEST['p_nama3'];

$p_lokasi = '';
if(isset($_REQUEST['p_lokasi3']))
    $p_lokasi = $_REQUEST['p_lokasi3'];

$p_fee_invoice = '';
if(isset($_REQUEST['p_fee_invoice3']))
    $p_fee_invoice = $_REQUEST['p_fee_invoice3'];

$p_act = 'tambah';

$sql    = "INSERT
INTO
db_cit.master_nasabah_detail
SET
ID_HEADER = '$p_id',
NAMA = '$p_nama',
LOKASI = '$p_lokasi',
FEE_INVOICE = '$p_fee_invoice',
CREATED_BY = '$username'";

$result = $koneksi->query($sql);

if($result)
{
    $res ['status'] = true;
    $res ['message'] = 'Berhasil '.$p_act.' data!';
}else{
    $res ['status'] = false;
    $res ['message'] = 'Gagal '.$p_act.' data!';
}

echo json_encode($res);