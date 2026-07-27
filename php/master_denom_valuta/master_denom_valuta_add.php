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
if(isset($_REQUEST['p_id']))
    $p_id = $_REQUEST['p_id'];

$p_kode_valuta = '';
if(isset($_REQUEST['p_kode_valuta']))
    $p_kode_valuta = $_REQUEST['p_kode_valuta'];

$p_denom_nama = '';
if(isset($_REQUEST['p_denom_nama']))
    $p_denom_nama = $_REQUEST['p_denom_nama'];

$p_denom = '';
if(isset($_REQUEST['p_denom']))
    $p_denom = $_REQUEST['p_denom'];

if(empty($p_id))
{

    $p_act = 'tambah';

    $sql    = "INSERT
    INTO
    db_cit.master_denom_valuta
    SET
    KODE_VALUTA = '$p_kode_valuta',
    DENOM_NAMA = '$p_denom_nama',
    DENOM = '$p_denom',
    CREATED_BY = '$username'";
}
else
{

    $p_act = 'update';

    $sql    = "UPDATE
    db_cit.master_denom_valuta
    SET
    KODE_VALUTA = '$p_kode_valuta',
    DENOM_NAMA = '$p_denom_nama',
    DENOM = '$p_denom',
    UPDATED_BY = '$username',
    UPDATED_AT = '$now'
    WHERE
    ID = '$p_id'
    ";
}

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