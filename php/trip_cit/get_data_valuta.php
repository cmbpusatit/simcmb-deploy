<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

// Initialize database connection
OpenDb();

if (!$koneksi) {
    echo json_encode(['status' => false, 'message' => 'Database connection failed!']);
    exit;
}

$res = [];

$sql = "SELECT a.KODE NAMA, a.KODE VAL 
        FROM db_cit.master_valuta a 
        WHERE a.KODE <> 'IDR'
        ORDER BY a.KODE";
        
$result = mysqli_query($koneksi, $sql);

if($result && mysqli_num_rows($result) > 0)
{
    $form = '<option value="" selected>Kosongkan</option>';

    while($data = mysqli_fetch_assoc($result)){
        $form .= '<option value="'.$data['VAL'].'">'.$data['NAMA'].'</option>';
    }

    $res['status'] = true;
    $res['message'] = 'Berhasil mengambil data!';
    $res['data'] = $form;
}else{
    $res['status'] = false;
    $res['message'] = 'Gagal mengambil data atau data kosong! Error: ' . mysqli_error($koneksi);
    $res['data'] = '<option value="">No data available</option>';
}

header('Content-Type: application/json');
echo json_encode($res);