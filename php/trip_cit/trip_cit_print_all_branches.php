<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$p_klien = $_REQUEST['p_klien'] ?? '';
$p_tgl_awal = $_REQUEST['p_tgl_awal'] ?? date('Y-m') . '-01';
$p_tgl_akhir = $_REQUEST['p_tgl_akhir'] ?? date('Y-m-t');

if (empty($p_klien)) {
    die('Parameter klien tidak ditemukan');
}

$ex_klien = explode('##', $p_klien);
$p_klien_type = $ex_klien[0];
$p_klien_id = $ex_klien[1];

$p_lokasi = $_REQUEST['p_lokasi'] ?? '';

// Ambil daftar cabang dari master, lalu filter yang punya data di trip_cit_header periode ini
$lokasi_join_condition = '';
if (!empty($p_lokasi) && !in_array('ALL', explode(',', $p_lokasi))) {
    $lokasi_array = explode(',', $p_lokasi);
    $lokasi_quoted = array_map(function($loc) { return "'" . trim($loc) . "'"; }, $lokasi_array);
    $lokasi_join_condition = " AND h.NASABAH_LOKASI IN (" . implode(',', $lokasi_quoted) . ")";
}

$q_branches = "SELECT DISTINCT 
    h.NASABAH_TYPE,
    h.NASABAH_ID,
    h.NASABAH_NAMA AS NAMA,
    h.NASABAH_LOKASI AS LOKASI
FROM db_cit.trip_cit_header h
WHERE h.NASABAH_TYPE = 'DETAIL_$p_klien_id'
  AND h.TANGGAL BETWEEN '$p_tgl_awal' AND '$p_tgl_akhir'
  $lokasi_join_condition
ORDER BY h.NASABAH_NAMA";

$sql_branches = $koneksi->query($q_branches);
if (!$sql_branches) {
    die('Query error: ' . mysqli_error($koneksi));
}

$branches = [];
while ($row = mysqli_fetch_array($sql_branches)) {
    $branches[] = $row;
}

if (empty($branches)) {
    // Debug: tampilkan apa yang ada di trip_cit_header untuk klien ini
    $q_debug = "SELECT DISTINCT NASABAH_TYPE, NASABAH_ID, NASABAH_NAMA, NASABAH_LOKASI 
        FROM db_cit.trip_cit_header 
        WHERE TANGGAL BETWEEN '$p_tgl_awal' AND '$p_tgl_akhir' 
        LIMIT 5";
    $r = $koneksi->query($q_debug);
    $debug_info = "p_klien=$p_klien | p_klien_id=$p_klien_id | q_branches=$q_branches | samples: ";
    if ($r) while ($dr = $r->fetch_assoc()) $debug_info .= json_encode($dr) . ' | ';
    die($debug_info);
}
?>
<html lang="id">
<head>
    <title>Laporan CIT Semua Cabang</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <link rel="stylesheet" href="../s_style.css" type="text/css">
    <style>
        .denom-header { font-size:9px; text-align:center; background-color:#edf4ed; }
        .denom-cell { font-size:9px; text-align:right; padding-right:5px; }
        .total-cell { font-weight:bold; background-color:#f0f0f0; }
        .grand-total-row td { font-weight: bold; background-color: #d1d1d1; }
        .branch-separator { page-break-before: always; margin-top: 30px; }
        @media print {
            .noprint { display: none !important; }
            body { font-size: 10px; }
            .branch-separator { page-break-before: always; }
        }
    </style>
</head>

<body bgcolor="#FFFFFF" text="#000000">

<?php
foreach ($branches as $index => $branch) {
    $p_klien_type = $branch['NASABAH_TYPE'];
    $p_klien_id = $branch['NASABAH_ID'];
    $branch_name = $branch['NAMA'];
    $branch_location = $branch['LOKASI'];
    
    if ($index > 0) {
        echo '<div style="page-break-before: always;"></div>';
    }
    
    $header_id = $p_klien_id;
    
    $check_jasa_simpan = "SELECT JASA_SIMPAN, PREMI_CIS, HARGA_JASA_SIMPAN FROM db_cit.master_nasabah_header WHERE ID = (SELECT ID_HEADER FROM db_cit.master_nasabah_detail WHERE ID = $p_klien_id)";
    $result_jasa = mysqli_query($koneksi, $check_jasa_simpan);
    $jasa_data = mysqli_fetch_assoc($result_jasa);
    $jasa_simpan_ya = ($jasa_data['JASA_SIMPAN'] ?? 'TIDAK') === 'YA';
    $premi_cis_rate = $jasa_data['PREMI_CIS'] ?? 0;
    $harga_jasa_simpan = $jasa_data['HARGA_JASA_SIMPAN'] ?? 0;
    
    include 'trip_cit_report_content.php';
}
?>

<script>
window.onload = function() {
    setTimeout(function() {
        window.print();
    }, 1000);
};
</script>

</body>
</html>
