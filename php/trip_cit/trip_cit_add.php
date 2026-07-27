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

$p_tanggal = '';
if(isset($_REQUEST['p_tanggal']))
    $p_tanggal = $_REQUEST['p_tanggal'];

$p_nomor_or_old = '';
if(isset($_REQUEST['p_nomor_or_old']))
    $p_nomor_or_old = $_REQUEST['p_nomor_or_old'];

$p_nomor_or = '';
if(isset($_REQUEST['p_nomor_or']))
    $p_nomor_or = $_REQUEST['p_nomor_or'];

$p_jenis = '';
if(isset($_REQUEST['p_jenis']))
    $p_jenis = $_REQUEST['p_jenis'];

$p_kode_vendor = '';
if(isset($_REQUEST['p_kode_vendor']))
    $p_kode_vendor = $_REQUEST['p_kode_vendor'];

$p_nasabah = '';
if(isset($_REQUEST['p_nasabah']))
    $p_nasabah = $_REQUEST['p_nasabah'];

$p_dari = '';
if(isset($_REQUEST['p_dari']))
    $p_dari = $_REQUEST['p_dari'];

$p_tujuan = '';
if(isset($_REQUEST['p_tujuan']))
    $p_tujuan = $_REQUEST['p_tujuan'];

$p_petugas = '';
if(isset($_REQUEST['p_petugas']))
    $p_petugas = $_REQUEST['p_petugas'];

$p_pengawal = '';
if(isset($_REQUEST['p_pengawal']))
    $p_pengawal = $_REQUEST['p_pengawal'];

$p_driver = '';
if(isset($_REQUEST['p_driver']))
    $p_driver = $_REQUEST['p_driver'];

$p_kendaraan_nama = '';
if(isset($_REQUEST['p_kendaraan_nama']))
    $p_kendaraan_nama = $_REQUEST['p_kendaraan_nama'];

$p_kendaraan_nopol = '';
if(isset($_REQUEST['p_kendaraan_nopol']))
    $p_kendaraan_nopol = $_REQUEST['p_kendaraan_nopol'];

// $p_tagih_ke = '';
// if(isset($_REQUEST['p_tagih_ke'])) {
//     $p_tagih_ke = $_REQUEST['p_tagih_ke'];
// }

$p_keterangan = '';
if(isset($_REQUEST['p_keterangan']))
    $p_keterangan = $_REQUEST['p_keterangan'];

$ex_nasabah = explode("#*#", $p_dari);
$NASABAH_TYPE = $ex_nasabah[0];
$NASABAH_ID = $ex_nasabah[1];
$NASABAH_SPK_NO = $ex_nasabah[2];
$NASABAH_SPK_FILE = $ex_nasabah[3];
$NASABAH_NAMA = $ex_nasabah[4];
$NASABAH_LOKASI = $ex_nasabah[5];
$NASABAH_PREMI_CIT = $ex_nasabah[6];
$NASABAH_PREMI_CIS = $ex_nasabah[7];
$NASABAH_FEE_OL = $ex_nasabah[8];
$NASABAH_FEE_INVOICE = $ex_nasabah[9];

$ex_dari = explode("#*#", $p_nasabah);
$DARI_TYPE = $ex_dari[0];
$DARI_ID = $ex_dari[1];
$DARI_NAMA = $ex_dari[2];
$DARI_LOKASI = $ex_dari[3];

$ex_tujuan = explode("#*#", $p_tujuan);
$TUJUAN_TYPE = $ex_tujuan[0];
$TUJUAN_ID = $ex_tujuan[1];
$TUJUAN_NAMA = $ex_tujuan[2];
$TUJUAN_LOKASI = $ex_tujuan[3];

$ex_petugas = explode("#*#", $p_petugas);
$PETUGAS_ID = $ex_petugas[0];
$PETUGAS_NIP = $ex_petugas[1];
$PETUGAS_NAMA = $ex_petugas[2];

// $ex_pengawal = explode("#*#", $p_pengawal);
$PENGAWAL_ID = 0;
$PENGAWAL_NIP = '-';
$PENGAWAL_NAMA = $p_pengawal;

$ex_driver = explode("#*#", $p_driver);
$DRIVER_ID = $ex_driver[0];
$DRIVER_NIP = $ex_driver[1];
$DRIVER_NAMA = $ex_driver[2];

$JENIS_NAMA = GetValue("db_cit.master_jenis", "NAMA", "ID='$p_jenis'");

$KURS_TANGGAL = date("Y-m-t", strtotime($p_tanggal));

$OR_ADA = GetValue("db_cit.trip_cit_header", "COUNT(1)", "NOMOR_OR='$p_nomor_or'");

$is_update = !empty($p_nomor_or_old);

if(($is_update && $p_nomor_or_old != $p_nomor_or && $OR_ADA > 0) || (!$is_update && $OR_ADA > 0)){
    $res ['status'] = false;
    $res ['message'] = 'Nomor OR '.$p_nomor_or.' sudah ada, silahkan gunakan nomor yang lain';
    echo json_encode($res);
    die;
}

if(empty($p_id))
{

    $p_act = 'tambah';

    $sql    = "INSERT
    INTO
    db_cit.trip_cit_header
    SET
    TANGGAL = '$p_tanggal',
    NOMOR_OR = '$p_nomor_or',
    JENIS_ID = '$p_jenis',
    JENIS_NAMA = '$JENIS_NAMA',
    KODE_VENDOR = '$p_kode_vendor',
    NASABAH_TYPE = '$NASABAH_TYPE',
    NASABAH_ID = '$NASABAH_ID',
    NASABAH_SPK_NO = '$NASABAH_SPK_NO',
    NASABAH_SPK_FILE = '$NASABAH_SPK_FILE',
    NASABAH_NAMA = '$NASABAH_NAMA',
    NASABAH_LOKASI = '$NASABAH_LOKASI',
    NASABAH_PREMI_CIT = '$NASABAH_PREMI_CIT',
    NASABAH_PREMI_CIS = '$NASABAH_PREMI_CIS',
    NASABAH_FEE_OL = '$NASABAH_FEE_OL',
    NASABAH_FEE_INVOICE = '$NASABAH_FEE_INVOICE',
    DARI_TYPE = '$DARI_TYPE',
    DARI_ID = '$DARI_ID',
    DARI_NAMA = '$DARI_NAMA',
    DARI_LOKASI = '$DARI_LOKASI',
    TUJUAN_TYPE = '$TUJUAN_TYPE',
    TUJUAN_ID = '$TUJUAN_ID',
    TUJUAN_NAMA = '$TUJUAN_NAMA',
    TUJUAN_LOKASI = '$TUJUAN_LOKASI',
    PETUGAS_ID = '$PETUGAS_ID',
    PETUGAS_NIP = '$PETUGAS_NIP',
    PETUGAS_NAMA = '$PETUGAS_NAMA',
    PENGAWAL_ID = '$PENGAWAL_ID',
    PENGAWAL_NIP = '$PENGAWAL_NIP',
    PENGAWAL_NAMA = '$PENGAWAL_NAMA',
    DRIVER_ID = '$DRIVER_ID',
    DRIVER_NIP = '$DRIVER_NIP',
    DRIVER_NAMA = '$DRIVER_NAMA',
    KENDARAAN_NAMA = '$p_kendaraan_nama',
    KENDARAAN_NOPOL = '$p_kendaraan_nopol',
    -- TAGIH_KE = '$p_tagih_ke',
    KETERANGAN = '$p_keterangan',
    KURS_TANGGAL = '$KURS_TANGGAL',
    CREATED_BY = '$username'";
}
else
{

    $p_act = 'update';

    $sql    = "UPDATE
    db_cit.trip_cit_header
    SET
    TANGGAL = '$p_tanggal',
    NOMOR_OR = '$p_nomor_or',
    JENIS_ID = '$p_jenis',
    JENIS_NAMA = '$JENIS_NAMA',
    KODE_VENDOR = '$p_kode_vendor',
    NASABAH_TYPE = '$NASABAH_TYPE',
    NASABAH_ID = '$NASABAH_ID',
    NASABAH_SPK_NO = '$NASABAH_SPK_NO',
    NASABAH_SPK_FILE = '$NASABAH_SPK_FILE',
    NASABAH_NAMA = '$NASABAH_NAMA',
    NASABAH_LOKASI = '$NASABAH_LOKASI',
    NASABAH_PREMI_CIT = '$NASABAH_PREMI_CIT',
    NASABAH_PREMI_CIS = '$NASABAH_PREMI_CIS',
    NASABAH_FEE_OL = '$NASABAH_FEE_OL',
    NASABAH_FEE_INVOICE = '$NASABAH_FEE_INVOICE',
    DARI_TYPE = '$DARI_TYPE',
    DARI_ID = '$DARI_ID',
    DARI_NAMA = '$DARI_NAMA',
    DARI_LOKASI = '$DARI_LOKASI',
    TUJUAN_TYPE = '$TUJUAN_TYPE',
    TUJUAN_ID = '$TUJUAN_ID',
    TUJUAN_NAMA = '$TUJUAN_NAMA',
    TUJUAN_LOKASI = '$TUJUAN_LOKASI',
    PETUGAS_ID = '$PETUGAS_ID',
    PETUGAS_NIP = '$PETUGAS_NIP',
    PETUGAS_NAMA = '$PETUGAS_NAMA',
    PENGAWAL_ID = '$PENGAWAL_ID',
    PENGAWAL_NIP = '$PENGAWAL_NIP',
    PENGAWAL_NAMA = '$PENGAWAL_NAMA',
    DRIVER_ID = '$DRIVER_ID',
    DRIVER_NIP = '$DRIVER_NIP',
    DRIVER_NAMA = '$DRIVER_NAMA',
    KENDARAAN_NAMA = '$p_kendaraan_nama',
    KENDARAAN_NOPOL = '$p_kendaraan_nopol',
    -- TAGIH_KE = '$p_tagih_ke',
    KETERANGAN = '$p_keterangan',
    KURS_TANGGAL = '$KURS_TANGGAL',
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
