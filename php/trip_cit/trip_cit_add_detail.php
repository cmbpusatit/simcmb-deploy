<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

header('Content-Type: application/json'); // Pastikan respons adalah JSON

$res = [];
$oksukses = 0;
$username = $_SESSION['login'] ?? '';
$now = date('Y-m-d H:i:s');

// Pastikan koneksi database sudah dibuat
global $koneksi;

$p_id3 = filter_input(INPUT_POST, 'p_id3', FILTER_SANITIZE_STRING);
$p_valuta_kode3 = filter_input(INPUT_POST, 'p_valuta_kode3', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
$p_denom3 = filter_input(INPUT_POST, 'p_denom3', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
$p_total_lembar3 = filter_input(INPUT_POST, 'p_total_lembar3_fix', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);

if (!is_array($p_valuta_kode3) || count($p_valuta_kode3) === 0) {
    $res['status'] = false;
    $res['message'] = 'Data valuta tidak valid!';
    echo json_encode($res);
    exit;
}

foreach ($p_denom3 as $key => $rowDenom) {
    $ex_denom = explode('#*#', $rowDenom ?? '');
    
    if (count($ex_denom) <> 2) continue; // Skip jika format denom salah

    $DENOM = floatval($ex_denom[0]);
    $DENOM_NAMA = $ex_denom[1];

    $rowKode = $p_valuta_kode3[$key];

    if (!empty($rowKode) && $rowKode !== 'IDR') {

        $tanggal_kurs = GetValue("db_cit.trip_cit_header", "TANGGAL", "ID = '$p_id3'");
        $tanggal_kurs_fix = getHariKerjaTerdekat($tanggal_kurs);
        $kurs = getKursLokal($rowKode, $tanggal_kurs_fix);

        if (!$kurs || !isset($kurs['tengah'])) {
            $res['status'] = false;
            $res['message'] = 'Gagal mengambil data KURS BI!';
            echo json_encode($res);
            exit;
        }

        $kurs_tengah = floatval(str_replace(",", "", $kurs['tengah']));

        $p_lembar = isset($p_total_lembar3[$key]) ? floatval($p_total_lembar3[$key]) : 0;

        $TOTAL_NOMINAL = $kurs_tengah * ($p_lembar*$DENOM);
    } else {
        $kurs_tengah = 0;

        $p_lembar = isset($p_total_lembar3[$key]) ? floatval($p_total_lembar3[$key]) / $DENOM : 0;

        $TOTAL_NOMINAL = $DENOM * $p_lembar;
    }

    if ($TOTAL_NOMINAL > 0) {
        $stmt = $koneksi->prepare("
            INSERT INTO db_cit.trip_cit_detail 
            (ID_HEADER, VALUTA_KODE, DENOM_NAMA, DENOM, TOTAL_LEMBAR, KURS_TENGAH, TOTAL_NOMINAL, CREATED_BY) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        if ($stmt) {
            $stmt->bind_param("ssssddds", 
                $p_id3, $rowKode, $DENOM_NAMA, $DENOM, $p_lembar, $kurs_tengah, $TOTAL_NOMINAL, $username
            );
            $execute = $stmt->execute();
            if ($execute) {
                $oksukses++;
            }
            $stmt->close();
        }
    }
}

if ($oksukses > 0) {
    $res['status'] = true;
    $res['message'] = 'Berhasil tambah data!';
} else {
    $res['status'] = false;
    $res['message'] = 'Gagal tambah data!';
}

echo json_encode($res);
