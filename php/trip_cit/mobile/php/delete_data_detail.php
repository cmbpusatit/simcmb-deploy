<?php
require_once("../../../../include/sessionchecker.php");
require_once("../../../../include/common.php");
require_once("../../../../include/rupiah.php");
require_once("../../../../include/mainconfig.php");
require_once("../../../../include/db_functions.php");
require_once("../../../../include/sessioninfo.php");

$res = [];

// Get ID from either POST or GET parameters
$p_id = '';
if(isset($_REQUEST['id'])) {
    $p_id = $_REQUEST['id'];
} elseif(isset($_REQUEST['p_id'])) {
    $p_id = $_REQUEST['p_id'];
}

if(empty($p_id)) {
    $res['status'] = false;
    $res['message'] = 'ID parameter is missing';
    echo json_encode($res);
    exit;
}

// Sanitize the input
$p_id = $koneksi->real_escape_string($p_id);

$sql = "DELETE FROM db_cit.trip_cit_detail WHERE ID = '$p_id'";
$result = $koneksi->query($sql);

if($result) {
    $res['status'] = true;
    $res['message'] = 'Berhasil hapus data!';
} else {
    $res['status'] = false;
    $res['message'] = 'Gagal hapus data! ' . $koneksi->error;
}

echo json_encode($res);
?>