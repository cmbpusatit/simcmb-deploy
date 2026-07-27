<?php
// Nonaktifkan tampilan warning ke browser
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', '/tmp/php-error.log');

header('Content-Type: application/json');

require_once("../../../../include/sessionchecker.php");
require_once("../../../../include/common.php");
require_once("../../../../include/rupiah.php");
require_once("../../../../include/mainconfig.php");
require_once("../../../../include/db_functions.php");
require_once("../../../../include/sessioninfo.php");

OpenDb();

$res = [];

$f_kode_vendor = $_REQUEST['f_kode_vendor'] ?? 'All';
$noall = $_REQUEST['noall'] ?? 0;

try {
    $sql = "SELECT a.KODE FROM db_cit.master_vendor a";
    $result = $koneksi->query($sql);

    if ($result) {
        $options = '';

        if ($noall == 0) {
            $options .= '<option value="All" ' . StringIsSelected('All', $f_kode_vendor) . '>All</option>';
        } else {
            $options .= '<option value="" ' . StringIsSelected('All', $f_kode_vendor) . '>Pilih</option>';
        }

        while ($data = mysqli_fetch_assoc($result)) {
            $selected = StringIsSelected($data['KODE'], $f_kode_vendor);
            $options .= '<option value="' . $data['KODE'] . '" ' . $selected . '>' . $data['KODE'] . '</option>';
        }

        $res['status'] = true;
        $res['message'] = 'Berhasil mengambil data!';
        $res['data'] = $options;
    } else {
        throw new Exception("Query gagal dijalankan.");
    }
} catch (Exception $e) {
    $res['status'] = false;
    $res['message'] = 'Error: ' . $e->getMessage();
    $res['data'] = '<option value="">Gagal memuat data</option>';
}

echo json_encode($res);
