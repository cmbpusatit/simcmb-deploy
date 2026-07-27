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

if (!empty($_FILES['p_upload_header']['name'])) {
    $tmp_name = $_FILES['p_upload_header']['tmp_name'];

    try {
        $spreadsheet = IOFactory::load($tmp_name);
        $sheet = $spreadsheet->getActiveSheet();
        $data = $sheet->toArray();

        $values = [];
        foreach ($data as $index => $row) {
            if ($index == 0) continue;

            $id_jenis = ($row['0']*1);
            $tgl_mulai = date('Y-m-d', strtotime($row[6]));
            $tgl_akhir = date('Y-m-d', strtotime($row[7]));
            
            if($id_jenis > 0){
                $values[] = "(
                    '".addslashes($id_jenis)."', 
                    '".addslashes($row[2])."', 
                    '".addslashes($row[3])."', 
                    '".addslashes($row[4])."', 
                    '".addslashes($row[5])."', 
                    '".addslashes($tgl_mulai)."', 
                    '".addslashes($tgl_akhir)."', 
                    '".addslashes($row[8])."', 
                    '".addslashes($row[9])."', 
                    '".addslashes($row[10] ?: 'TIDAK')."', 
                    '".addslashes($row[11] ?: 0)."', 
                    '".addslashes($row[12])."', 
                    '".addslashes($row[13])."', 
                    '0', 
                    '$username'
                )";
            }
        }

        if (!empty($values)) {
            $sql = "INSERT INTO db_cit.master_nasabah_header (
                ID_JENIS, KODE_VENDOR, NAMA, LOKASI, SPK_NO, 
                BERLAKU_MULAI, BERLAKU_SAMPAI, PREMI_CIT, PREMI_CIS, 
                JASA_SIMPAN, HARGA_JASA_SIMPAN, FEE_OL, FEE_INVOICE, VALAS, CREATED_BY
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

if (!empty($_FILES['p_upload_detail']['name'])) {
    $tmp_name = $_FILES['p_upload_detail']['tmp_name'];

    try {
        $spreadsheet = IOFactory::load($tmp_name);
        $sheet = $spreadsheet->getActiveSheet();
        $data = $sheet->toArray();

        $values = [];
        foreach ($data as $index => $row) {
            if ($index == 0) continue;

            $id_header = ($row['0']*1);

            if($id_header > 0)
            {
                $values[] = "(
                    '".addslashes($row[0])."', 
                    '".addslashes($row[2])."', 
                    '".addslashes($row[3])."', 
                    '".addslashes($row[4])."',  
                    '$username'
                )";
            }
        }

        if (!empty($values)) {
            $sql = "INSERT INTO db_cit.master_nasabah_detail (
                ID_HEADER, NAMA, LOKASI, FEE_INVOICE, CREATED_BY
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
