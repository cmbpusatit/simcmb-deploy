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

$p_kode = '';
if(isset($_REQUEST['p_kode']))
    $p_kode = $_REQUEST['p_kode'];

$p_nama = '';
if(isset($_REQUEST['p_nama']))
    $p_nama = $_REQUEST['p_nama'];

$p_keterangan = '';
if(isset($_REQUEST['p_keterangan']))
    $p_keterangan = $_REQUEST['p_keterangan'];

if(empty($p_id))
{

    $p_act = 'tambah';

    $sql    = "INSERT
    INTO
    db_cit.master_vendor
    SET
    KODE = '$p_kode',
    NAMA = '$p_nama',
    KETERANGAN = '$p_keterangan',
    CREATED_BY = '$username'";
}
else
{

    $p_act = 'update';

    $sql    = "UPDATE
    db_cit.master_vendor
    SET
    KODE = '$p_kode',
    NAMA = '$p_nama',
    KETERANGAN = '$p_keterangan',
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