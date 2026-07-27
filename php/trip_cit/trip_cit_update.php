<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$res = [];

// Get all parameters
$p_id = $_POST['p_id'] ?? '';
$p_nomor_or = $_POST['p_nomor_or'] ?? '';
$p_nomor_or_old = $_POST['p_nomor_or_old'] ?? '';
$p_tanggal = $_POST['p_tanggal'] ?? '';
$p_jenis = $_POST['p_jenis'] ?? '';
$p_kode_vendor = $_POST['p_kode_vendor'] ?? '';
$p_nasabah = $_POST['p_nasabah'] ?? '';
$p_dari = $_POST['p_dari'] ?? '';
$p_tujuan = $_POST['p_tujuan'] ?? '';
$p_petugas = $_POST['p_petugas'] ?? '';
$p_pengawal = $_POST['p_pengawal'] ?? '';
$p_driver = $_POST['p_driver'] ?? '';
$p_kendaraan_nama = $_POST['p_kendaraan_nama'] ?? '';
$p_kendaraan_nopol = $_POST['p_kendaraan_nopol'] ?? '';
$p_keterangan = $_POST['p_keterangan'] ?? '';
$p_tagih_ke = $_POST['p_tagih_ke'] ?? '';

// Validate required fields
if (empty($p_id) || empty($p_nomor_or) || empty($p_tanggal)) {
    $res['status'] = false;
    $res['message'] = 'Data yang diperlukan tidak lengkap!';
    echo json_encode($res);
    exit;
}

// Check if OR number is changed and validate uniqueness
if ($p_nomor_or != $p_nomor_or_old) {
    $sql_check = "SELECT COUNT(*) as total FROM db_cit.trip_cit_header 
                 WHERE NOMOR_OR = '$p_nomor_or' AND ID != '$p_id'";
    $result_check = $koneksi->query($sql_check);
    $row_check = mysqli_fetch_assoc($result_check);
    
    if ($row_check['total'] > 0) {
        $res['status'] = false;
        $res['message'] = 'Nomor OR sudah digunakan!';
        echo json_encode($res);
        exit;
    }
}

// Process the data
try {
    $username = $_SESSION['login'];
    $now = date('Y-m-d H:i:s');
    
    // Parse the data (same as your existing code)
    $ex_nasabah = explode("#*#", $p_nasabah);
    // [Keep all your existing data parsing code...]

    // Build the UPDATE query
    $sql = "UPDATE db_cit.trip_cit_header SET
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
            KETERANGAN = '$p_keterangan',
            KURS_TANGGAL = '$KURS_TANGGAL',
            UPDATED_BY = '$username',
            UPDATED_AT = '$now'
            WHERE ID = '$p_id'";

    $result = $koneksi->query($sql);
    
    if ($result) {
        $res['status'] = true;
        $res['message'] = 'Data berhasil diupdate!';
    } else {
        $res['status'] = false;
        $res['message'] = 'Gagal update data: ' . $koneksi->error;
    }
} catch (Exception $e) {
    $res['status'] = false;
    $res['message'] = 'Terjadi kesalahan: ' . $e->getMessage();
}

echo json_encode($res);
?>