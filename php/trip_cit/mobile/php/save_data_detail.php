<?php
require_once("../../../../include/sessionchecker.php");
require_once("../../../../include/common.php");
require_once("../../../../include/rupiah.php");
require_once("../../../../include/mainconfig.php");
require_once("../../../../include/db_functions.php");
require_once("../../../../include/sessioninfo.php");

header('Content-Type: application/json'); // Ensure response is JSON

$res = [];
$oksukses = 0;
$username = $_SESSION['login'] ?? '';
$now = date('Y-m-d H:i:s');

// Ensure database connection is established
global $koneksi;

$p_id3 = filter_input(INPUT_POST, 'p_id3', FILTER_SANITIZE_STRING);
$p_valuta_kode3 = filter_input(INPUT_POST, 'p_valuta_kode3', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
$p_denom3 = filter_input(INPUT_POST, 'p_denom3', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
$p_total_lembar3 = filter_input(INPUT_POST, 'p_total_lembar3_fix', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);

if (!is_array($p_valuta_kode3) || !is_array($p_denom3) || !is_array($p_total_lembar3)) {
    $res['status'] = false;
    $res['message'] = 'Invalid data format!';
    echo json_encode($res);
    exit;
}

// Process each denomination
foreach ($p_valuta_kode3 as $key => $rowKode) {
    $rowDenom = $p_denom3[$key] ?? '';
    $rowLembar = $p_total_lembar3[$key] ?? 0;
    
    // For IDR (direct input)
    if ($rowKode === 'IDR') {
        $ex_denom = explode('#*#', $rowDenom);
        
        if (count($ex_denom) !== 2) continue; // Skip if invalid format
        
        $DENOM = floatval(str_replace('.', '', $ex_denom[0])); // Remove thousand separators
        $DENOM_NAMA = $ex_denom[1];
        
        // For IDR, TOTAL_LEMBAR is the input amount divided by denomination
        $p_lembar = ($DENOM > 0) ? floatval(str_replace('.', '', $rowLembar)) / $DENOM : 0;
        $kurs_tengah = 0;
        $TOTAL_NOMINAL = floatval(str_replace('.', '', $rowLembar)); // Use the input amount directly
        
    } 
    // For foreign currency (VALAS)
    else {
        // Extract denomination from the format "1#*#USD 1" or "1#*#JPY 1"
        $ex_denom = explode('#*#', $rowDenom);
        $DENOM = 1; // Always use 1 for foreign currency
        $DENOM_NAMA = $rowKode . ' ' . $DENOM; // Format as "USD 1" or "JPY 1"
        
        // Get the exchange rate from previous month's end
        $tanggal_kurs = GetValue("db_cit.trip_cit_header", "TANGGAL", "ID = '$p_id3'");
        $tanggal_kurs_fix = getHariKerjaTerdekat($tanggal_kurs);
        $kurs = getKursLokal($rowKode, $tanggal_kurs_fix);
        
        if (!$kurs || !isset($kurs['tengah'])) {
            $res['status'] = false;
            $res['message'] = 'Failed to get BI exchange rate for ' . $rowKode;
            echo json_encode($res);
            exit;
        }
        
        $kurs_tengah = floatval(str_replace(",", "", $kurs['tengah']));
        
        // For VALAS, rowLembar is the total nominal in original currency
        $total_original = floatval(str_replace('.', '', $rowLembar));
        
        // Calculate TOTAL_NOMINAL: (total_original * kurs_tengah)
        $TOTAL_NOMINAL = $total_original * $kurs_tengah;
        $p_lembar = $total_original; // For VALAS, TOTAL_LEMBAR is the original amount
    }
    
    // Only insert if we have a positive amount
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
    $res['message'] = 'Successfully added data!';
} else {
    $res['status'] = false;
    $res['message'] = 'Failed to add data!';
}

echo json_encode($res);