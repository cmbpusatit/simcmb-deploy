<?php
require_once("../../include/mainconfig.php");
require_once("../../include/common.php");

$p_id = isset($_GET['p_id']) ? $_GET['p_id'] : '78';

// Get data
$sql = "SELECT a.NO_SURAT, a.TGL_SURAT, a.SURAT_KEPADA, a.UP_NAMA, a.NAMA NASABAH_NAMA FROM db_cit.tagihan_cit_bulan_hdr a WHERE a.ID = '$p_id'";
$result = $koneksi->query($sql);

if (!$result || !$result->num_rows) {
    die("Data tidak ditemukan!");
}

$row = $result->fetch_assoc();

// Create simple Word content
$content = "
SURAT PENGANTAR TAGIHAN

No. Surat: " . $row['NO_SURAT'] . "
Tanggal: " . tgl_indo($row['TGL_SURAT']) . "
Kepada: " . $row['SURAT_KEPADA'] . "
U.P: " . $row['UP_NAMA'] . "
Nasabah: " . $row['NASABAH_NAMA'] . "

Dengan hormat,
Bersama ini kami sampaikan tagihan untuk periode yang dimaksud.

Terima kasih.
";

// Set headers for Word download
header('Content-Type: application/msword');
header('Content-Disposition: attachment; filename="Tagihan_' . $row['NASABAH_NAMA'] . '_' . date('His') . '.doc"');
header('Cache-Control: max-age=0');

echo $content;
exit;
?>