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

$p_kode_vendor = '';
if(isset($_REQUEST['p_kode_vendor']))
    $p_kode_vendor = $_REQUEST['p_kode_vendor'];

$p_jabatan = '';
if(isset($_REQUEST['p_jabatan']))
    $p_jabatan = $_REQUEST['p_jabatan'];

$p_nama = '';
if(isset($_REQUEST['p_nama']))
    $p_nama = $_REQUEST['p_nama'];

$p_nip = '';
if(isset($_REQUEST['p_nip']))
    $p_nip = $_REQUEST['p_nip'];

$p_nik = '';
if(isset($_REQUEST['p_nik']))
    $p_nik = $_REQUEST['p_nik'];

$p_no_hp = '';
if(isset($_REQUEST['p_no_hp']))
    $p_no_hp = $_REQUEST['p_no_hp'];

if(empty($p_id))
{

    $p_act = 'tambah';

    $sql    = "INSERT
    INTO
    db_cit.master_pegawai
    SET
    KODE_VENDOR = '$p_kode_vendor',
    JABATAN_ID = '$p_jabatan',
    NAMA = '$p_nama',
    NIP = '$p_nip',
    NIK = '$p_nik',
    NO_HP = '$p_no_hp',
    CREATED_BY = '$username'";
}
else
{

    $p_act = 'update';

    $sql    = "UPDATE
    db_cit.master_pegawai
    SET
    KODE_VENDOR = '$p_kode_vendor',
    JABATAN_ID = '$p_jabatan',
    NAMA = '$p_nama',
    NIP = '$p_nip',
    NIK = '$p_nik',
    NO_HP = '$p_no_hp',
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