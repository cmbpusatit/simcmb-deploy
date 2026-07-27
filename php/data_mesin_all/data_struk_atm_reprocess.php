<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$s_user    = $_SESSION['login'];
$id_proses = $_REQUEST['id_proses'];
$cabang    = $_REQUEST['cabang'];

if (empty($id_proses) || empty($cabang)) {
    die("Parameter tidak lengkap.");
}

// Hapus data hasil proses sebelumnya untuk id_proses ini
mysqli_query($koneksi, "DELETE FROM data_struk_atm_penarikan  WHERE id_proses='$id_proses'");
mysqli_query($koneksi, "DELETE FROM data_struk_atm_pengisian  WHERE id_proses='$id_proses'");
mysqli_query($koneksi, "DELETE FROM data_struk_atm_pengisian_max WHERE id_proses='$id_proses'");
mysqli_query($koneksi, "DELETE FROM data_struk_atm_spv_fiks   WHERE id_proses='$id_proses'");

// Ambil raw data dari rowdata berdasarkan id_proses
$no = 0;
$data = [];
$nama_file = [];

$q = "SELECT nama_file, txt FROM data_struk_atm_rowdata WHERE id_proses='$id_proses' AND cabang='$cabang' ORDER BY id ASC";
$res = mysqli_query($koneksi, $q);
while ($row = mysqli_fetch_assoc($res)) {
    $no++;
    $data[$no]      = $row['txt'] . '|' . $row['nama_file'] . '|' . $no;
    $nama_file[$no] = $row['nama_file'];
}

if ($no === 0) {
    die("<script>alert('Raw data tidak ditemukan untuk id_proses=$id_proses. File mungkin sudah dihapus dari rowdata.');window.close();</script>");
}

$start_proses = date("Y-m-d H:i:s");

include "02_proc_rowdata_spv.php";
include "03_proc_rowdata_tarik.php";
include "04_proc_rowdata_amount.php";
include "05_proc_data_struk_atm_rowdata_pengisian.php";
include "06_proc_ej_recon.php";

mysqli_query($koneksi, "call proc_data_struk_atm_ej_recon_nominal('$id_proses')");

$end_proses = date("Y-m-d H:i:s");

$jml_penarikan = GetValue_New($koneksi, "data_struk_atm_penarikan", "COUNT(*)", "id_proses='$id_proses'");
?>
<script>opener.refresh(); </script>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="stylesheet" type="text/css" href="../../style/style/style.css">
<title>Reprocess</title>
</head>
<body>
<table class="tab" border="1" style="border-collapse:collapse;margin:20px auto" width="500">
    <tr bgcolor="gray"><td colspan="2" align="center"><strong>REPROCESS SELESAI</strong></td></tr>
    <tr><td width="50%">ID Proses</td><td><?php echo $id_proses ?></td></tr>
    <tr><td>Cabang</td><td><?php echo $cabang ?></td></tr>
    <tr><td>Raw Data (baris)</td><td><?php echo $no ?></td></tr>
    <tr><td>Hasil Penarikan</td><td><?php echo $jml_penarikan ?> record</td></tr>
    <tr><td>Start</td><td><?php echo $start_proses ?></td></tr>
    <tr><td>End</td><td><?php echo $end_proses ?></td></tr>
    <tr><td colspan="2" align="center">
        <input type="button" value="Tutup" onclick="window.close()">
    </td></tr>
</table>
</body>
</html>
