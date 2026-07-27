<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

require '../../vendor/autoload.php'; 

use PhpOffice\PhpSpreadsheet\IOFactory;

$res = [];

$username = $_SESSION['login'];
$now = date('Y-m-d H:i:s');

$p_act = 'upload';

if (!empty($_FILES['p_upload_denom']['name'])) {
    $tmp_name = $_FILES['p_upload_denom']['tmp_name'];

    try {
        $spreadsheet = IOFactory::load($tmp_name);
        $sheet = $spreadsheet->getActiveSheet();
        $data = $sheet->toArray();

        $values = [];
        foreach ($data as $index => $row) {
            if ($index == 0) continue;

            $kode_valuta = $row[0];
            
            if(!empty($kode_valuta)){
                $values[] = "(
                    '".addslashes($kode_valuta)."', 
                    '".addslashes($row[1])."', 
                    '".addslashes($row[2])."',
                    '$username'
                )";
            }
        }

        if (!empty($values)) {
            $sql = "INSERT INTO db_cit.master_denom_valuta (
                KODE_VALUTA, DENOM_NAMA, DENOM, CREATED_BY
            ) VALUES " . implode(",", $values);

            $result = $koneksi->query($sql);

            $res['status'] = $result ? true : false;
            $res['message'] = $result ? 'Berhasil '.$p_act.' data!' : 'Gagal '.$p_act.' data!';
        } else {
            $res['status'] = false;
            $res['message'] = 'Tidak ada data yang diimport.';
        }
    } catch (Exception $e) {
        $res['status'] = false;
        $res['message'] = "Error saat membaca file: " . $e->getMessage();
    }
}

echo json_encode($res);
