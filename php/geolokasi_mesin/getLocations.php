<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$p_vendor = "ALL";
if (isset($_REQUEST["p_vendor"]))
    $p_vendor = $_REQUEST["p_vendor"];

$sql = "SELECT
    distinct
    id,
    name,
    lokasi,
    alamat,
    latitude,
    longitude,
    keterangan,
    vendor
FROM
    tMapContent
WHERE
    1=1";

if($p_vendor != '' && $p_vendor != 'ALL')
{
    $sql.=" and vendor = '$p_vendor'";
}

// echo $sql;

$result = $koneksi->query($sql);

$locations = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $locations[] = array_map('utf8_encode', $row);
    }    
}

// var_dump($locations);
// die;

header('Content-Type: application/json');
echo json_encode($locations);
// $koneksi->close();