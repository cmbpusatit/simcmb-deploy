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
a.TANGGAL, 
a.NOMOR_OR, 
a.JENIS_ID, 
a.JENIS_NAMA, 
a.KODE_VENDOR, 
a.NASABAH_TYPE, 
a.NASABAH_ID, 
a.NASABAH_SPK_NO, 
a.NASABAH_SPK_FILE, 
a.NASABAH_NAMA, 
a.NASABAH_LOKASI, 
a.NASABAH_PREMI_CIT, 
a.NASABAH_PREMI_CIS, 
a.NASABAH_FEE_OL, 
a.NASABAH_FEE_INVOICE, 
a.DARI_TYPE, 
a.DARI_ID, 
a.DARI_NAMA, 
a.DARI_LOKASI, 
a.TUJUAN_TYPE, 
a.TUJUAN_ID, 
a.TUJUAN_NAMA, 
a.TUJUAN_LOKASI, 
a.KENDARAAN_NAMA, 
a.KENDARAAN_NOPOL, 
a.PETUGAS_ID, 
a.PETUGAS_NIP, 
a.PETUGAS_NAMA, 
a.PENGAWAL_ID, 
a.PENGAWAL_NIP, 
a.PENGAWAL_NAMA, 
a.DRIVER_ID, 
a.DRIVER_NIP, 
a.DRIVER_NAMA, 
a.KETERANGAN, 
a.KURS_TANGGAL, 
a.CREATED_BY, 
a.CREATED_AT, 
a.UPDATED_BY, 
a.UPDATED_AT 
FROM 
db_cit.trip_cit_header a 
WHERE 
a.ID = '$p_id'";

// echo $sql;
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