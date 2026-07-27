<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");
OpenDb();

$s_user    = $_SESSION['login'];
$id_proses = isset($_REQUEST['id_proses']) ? $_REQUEST['id_proses'] : '';
$cabang    = isset($_REQUEST['cabang'])    ? $_REQUEST['cabang']    : '';
$mode      = isset($_REQUEST['mode'])      ? $_REQUEST['mode']      : '';

if (empty($id_proses) || empty($cabang)) die("Parameter tidak lengkap.");

// Ambil created_by dari ej_recon untuk menentukan tabel rowdata yang benar
$rowdata_user = GetValue_New($koneksi, "data_struk_atm_ej_recon_crm", "created_by", "id_proses='$id_proses'");
if (!empty($rowdata_user)) $s_user = $rowdata_user;

// Validasi rowdata masih ada
$rowdata_count = (int) GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user, "COUNT(*)", "id_proses='$id_proses'");
if ($rowdata_count === 0) {
    die("<script>alert('Raw data tidak ditemukan untuk id_proses=$id_proses.');window.close();</script>");
}

// Deteksi otomatis: jika semua data kosong, jalankan full reprocess
$pengisian_count = (int) GetValue_New($koneksi, "data_struk_atm_pengisian_crm", "COUNT(*)", "id_proses='$id_proses'");
$setoran_count   = (int) GetValue_New($koneksi, "data_struk_atm_setoran_crm",   "COUNT(*)", "id_proses='$id_proses'");
$penarikan_count = (int) GetValue_New($koneksi, "data_struk_atm_penarikan_crm", "COUNT(*)", "id_proses='$id_proses'");

$is_full = ($mode === 'full') || ($pengisian_count === 0 && $setoran_count === 0 && $penarikan_count === 0);

$start_proses = date("Y-m-d H:i:s");

if ($is_full) {
    // Hapus semua data lama
    mysqli_query($koneksi, "DELETE FROM data_struk_atm_pengisian_crm     WHERE id_proses='$id_proses'");
    mysqli_query($koneksi, "DELETE FROM data_struk_atm_setoran_crm       WHERE id_proses='$id_proses'");
    mysqli_query($koneksi, "DELETE FROM data_struk_atm_penarikan_crm     WHERE id_proses='$id_proses'");

    include "01_01_proc_pengisian_cek.php";
    include "01_01_proc_pengisian_max_cek.php";
    include "01_02_proc_setoran_cek.php";
    include "01_02_proc_deposit_cek.php";
    include "01_03_proc_penarikan_cek.php";
    include "01_04_proc_ej_recon_crm_cek.php";
} else {
    // Hanya reprocess penarikan + update ej_recon
    include "01_03_proc_penarikan.php";
    include "01_04_proc_ej_recon_crm.php";
}

$end_proses = date("Y-m-d H:i:s");

$jml_pengisian       = GetValue_New($koneksi, "data_struk_atm_pengisian_crm",  "COUNT(*)",          "id_proses='$id_proses'");
$jml_setoran         = GetValue_New($koneksi, "data_struk_atm_setoran_crm",    "COUNT(*)",          "id_proses='$id_proses'");
$jml_penarikan       = GetValue_New($koneksi, "data_struk_atm_penarikan_crm",  "COUNT(*)",          "id_proses='$id_proses'");
$v_penarikan_nominal = GetValue_New($koneksi, "data_struk_atm_ej_recon_crm",   "penarikan_nominal", "id_proses='$id_proses'");
$v_pengisian_nominal = GetValue_New($koneksi, "data_struk_atm_ej_recon_crm",   "pengisian_nominal", "id_proses='$id_proses'");
?>
<script>opener && opener.refresh && opener.refresh();</script>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="stylesheet" type="text/css" href="../../style/style/style.css">
<title>Reprocess</title>
</head>
<body>
<table class="tab" border="1" style="border-collapse:collapse;margin:20px auto" width="500">
    <tr bgcolor="gray"><td colspan="2" align="center"><strong>REPROCESS CRM <?= $is_full ? 'FULL' : 'PENARIKAN' ?> SELESAI</strong></td></tr>
    <tr><td width="50%">ID Proses</td><td><?= $id_proses ?></td></tr>
    <tr><td>Cabang</td><td><?= $cabang ?></td></tr>
    <tr><td>Raw Data (baris)</td><td><?= $rowdata_count ?></td></tr>
    <?php if ($is_full): ?>
    <tr><td>Hasil Pengisian</td><td><?= $jml_pengisian ?> record | Rp. <?= number_format($v_pengisian_nominal) ?></td></tr>
    <tr><td>Hasil Setoran</td><td><?= $jml_setoran ?> record</td></tr>
    <?php endif; ?>
    <tr><td>Hasil Penarikan</td><td><?= $jml_penarikan ?> record | Rp. <?= number_format($v_penarikan_nominal) ?></td></tr>
    <tr><td>Start</td><td><?= $start_proses ?></td></tr>
    <tr><td>End</td><td><?= $end_proses ?></td></tr>
    <tr><td colspan="2" align="center">
        <?php if (!$is_full): ?>
        <a href="?id_proses=<?= $id_proses ?>&cabang=<?= $cabang ?>&mode=full">Reprocess Full (semua data)</a>&nbsp;&nbsp;
        <?php endif; ?>
        <input type="button" value="Tutup" onclick="window.close()">
    </td></tr>
</table>
</body>
</html>
