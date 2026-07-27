
<?php
// Set strict error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Start logging
error_log("==== NEW REQUEST ====");
error_log("Request method: " . $_SERVER['REQUEST_METHOD']);

// Handle both form-data and json inputs
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (strpos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false) {
        $json = file_get_contents('php://input');
        $_POST = json_decode($json, true);
    }
    $_REQUEST = array_merge($_REQUEST, $_POST);
}

// Log received data
error_log("Received data: " . print_r($_REQUEST, true));

require_once("../../../../include/sessionchecker.php");
require_once("../../../../include/common.php");
require_once("../../../../include/rupiah.php");
require_once("../../../../include/mainconfig.php");
require_once("../../../../include/db_functions.php");
require_once("../../../../include/sessioninfo.php");

OpenDb();
header('Content-Type: application/json');

$res = ['status' => false, 'message' => ''];

try {
    // Verify all required fields are present and not empty
    $requiredFields = [
        'p_jenis' => 'Jenis trip',
        'p_kode_vendor' => 'Kode vendor',
        'p_nasabah' => 'Data nasabah',
        'p_tujuan' => 'Tujuan',
        'p_petugas' => 'Petugas',
        'p_driver' => 'Driver',
        'p_tanggal' => 'Tanggal',
        'p_nomor_or' => 'Nomor OR'
    ];

    $missingFields = [];
    foreach ($requiredFields as $field => $label) {
        if (!isset($_REQUEST[$field]) || empty($_REQUEST[$field])) {
            $missingFields[] = $label;
        }
    }

    if (!empty($missingFields)) {
        throw new Exception("Field wajib diisi: " . implode(', ', $missingFields));
    }

    // Basic fields
    $p_id = $_REQUEST['p_id'] ?? '';
    $is_update = !empty($p_id);
    $p_nomor_or_old = $_REQUEST['p_nomor_or_old'] ?? '';

    $fields = [
        'p_jenis', 'p_kode_vendor', 'p_tanggal', 'p_nomor_or', 'p_pengawal',
        'p_kendaraan_nama', 'p_kendaraan_nopol', 'p_keterangan'
    ];
    foreach ($fields as $f) $$f = $_REQUEST[$f] ?? '';

    // Log basic field values
    error_log("Basic field values:");
    foreach ($fields as $f) {
        error_log(" - $f: " . ($$f ? $$f : '[empty]'));
    }

    // Nasabah processing
    $nasabahParts = explode("#*#", $_REQUEST['p_nasabah']);
    if (count($nasabahParts) < 10) {
        error_log("Invalid nasabah format: " . $_REQUEST['p_nasabah']);
        throw new Exception("Format data nasabah tidak valid");
    }

    list($NASABAH_TYPE, $NASABAH_ID, $NASABAH_SPK_NO, $NASABAH_SPK_FILE, $NASABAH_NAMA,
         $NASABAH_LOKASI, $NASABAH_PREMI_CIT, $NASABAH_PREMI_CIS,
         $NASABAH_FEE_OL, $NASABAH_FEE_INVOICE) = array_pad($nasabahParts, 10, '');

    // Log nasabah parts
    error_log("Nasabah parts:");
    error_log(" - TYPE: $NASABAH_TYPE");
    error_log(" - ID: $NASABAH_ID");
    error_log(" - NAMA: $NASABAH_NAMA");
    error_log(" - LOKASI: $NASABAH_LOKASI");

    // Tujuan processing
    $tujuanParts = explode("#*#", $_REQUEST['p_tujuan']);
    if (count($tujuanParts) < 10) {
        error_log("Invalid tujuan format: " . $_REQUEST['p_tujuan']);
        throw new Exception("Format data tujuan tidak valid");
    }
    list($TUJUAN_TYPE, $TUJUAN_ID, , , $TUJUAN_NAMA, $TUJUAN_LOKASI) = array_pad($tujuanParts, 6, '');

    // Log tujuan parts
    error_log("Tujuan parts:");
    error_log(" - TYPE: $TUJUAN_TYPE");
    error_log(" - ID: $TUJUAN_ID");
    error_log(" - NAMA: $TUJUAN_NAMA");
    error_log(" - LOKASI: $TUJUAN_LOKASI");

    // Petugas processing
    $petugasParts = explode("#*#", $_REQUEST['p_petugas']);
    if (count($petugasParts) < 3) {
        error_log("Invalid petugas format: " . $_REQUEST['p_petugas']);
        throw new Exception("Format data petugas tidak valid");
    }
    list($PETUGAS_ID, $PETUGAS_NIP, $PETUGAS_NAMA) = $petugasParts;

    // Driver processing
    $driverParts = explode("#*#", $_REQUEST['p_driver']);
    if (count($driverParts) < 3) {
        error_log("Invalid driver format: " . $_REQUEST['p_driver']);
        throw new Exception("Format data driver tidak valid");
    }
    list($DRIVER_ID, $DRIVER_NIP, $DRIVER_NAMA) = $driverParts;

    $PENGAWAL_ID = 0;
    $PENGAWAL_NIP = '-';
    $PENGAWAL_NAMA = $p_pengawal;

    $DARI_TYPE = $NASABAH_TYPE;
    $DARI_ID = $NASABAH_ID;
    $DARI_NAMA = $NASABAH_NAMA;
    $DARI_LOKASI = $NASABAH_LOKASI;

    $JENIS_NAMA = GetValue("db_cit.master_jenis", "NAMA", "ID='" . $koneksi->real_escape_string($p_jenis) . "'");
    if (!$JENIS_NAMA) {
        error_log("Jenis trip not found for ID: $p_jenis");
        throw new Exception("Jenis trip tidak ditemukan");
    }

    $KURS_TANGGAL = date("Y-m-t", strtotime($p_tanggal));

    // Validate OR
    $OR_ADA = GetValue("db_cit.trip_cit_header", "COUNT(1)", "NOMOR_OR='" . $koneksi->real_escape_string($p_nomor_or) . "'");
    if ((!$is_update && $OR_ADA > 0) || ($is_update && $p_nomor_or_old !== $p_nomor_or && $OR_ADA > 0)) {
        error_log("Duplicate OR number: $p_nomor_or");
        throw new Exception("Nomor OR sudah digunakan");
    }

    // Validate vendor
    if (!empty($p_kode_vendor) && $p_kode_vendor !== 'All') {
        $vendorExists = GetValue("db_cit.master_vendor", "COUNT(1)", "KODE='" . $koneksi->real_escape_string($p_kode_vendor) . "'");
        if (!$vendorExists) {
            error_log("Vendor not found: $p_kode_vendor");
            throw new Exception("Vendor tidak terdaftar");
        }
    }

    $koneksi->begin_transaction();

    $fieldsToInsert = [
        $p_tanggal, $p_nomor_or, $p_jenis, $JENIS_NAMA, $p_kode_vendor,
        $NASABAH_TYPE, $NASABAH_ID, $NASABAH_SPK_NO, $NASABAH_SPK_FILE, $NASABAH_NAMA,
        $NASABAH_LOKASI, $NASABAH_PREMI_CIT, $NASABAH_PREMI_CIS, $NASABAH_FEE_OL, $NASABAH_FEE_INVOICE,
        $DARI_TYPE, $DARI_ID, $DARI_NAMA, $DARI_LOKASI, $TUJUAN_TYPE,
        $TUJUAN_ID, $TUJUAN_NAMA, $TUJUAN_LOKASI, $PETUGAS_ID, $PETUGAS_NIP,
        $PETUGAS_NAMA, $PENGAWAL_ID, $PENGAWAL_NIP, $PENGAWAL_NAMA,
        $DRIVER_ID, $DRIVER_NIP, $DRIVER_NAMA,
        $p_kendaraan_nama, $p_kendaraan_nopol, $p_keterangan, $KURS_TANGGAL
    ];

    $sql = ($is_update)
        ? "UPDATE db_cit.trip_cit_header SET
            TANGGAL = ?, NOMOR_OR = ?, JENIS_ID = ?, JENIS_NAMA = ?, KODE_VENDOR = ?,
            NASABAH_TYPE = ?, NASABAH_ID = ?, NASABAH_SPK_NO = ?, NASABAH_SPK_FILE = ?, NASABAH_NAMA = ?,
            NASABAH_LOKASI = ?, NASABAH_PREMI_CIT = ?, NASABAH_PREMI_CIS = ?, NASABAH_FEE_OL = ?, NASABAH_FEE_INVOICE = ?,
            DARI_TYPE = ?, DARI_ID = ?, DARI_NAMA = ?, DARI_LOKASI = ?, TUJUAN_TYPE = ?,
            TUJUAN_ID = ?, TUJUAN_NAMA = ?, TUJUAN_LOKASI = ?, PETUGAS_ID = ?, PETUGAS_NIP = ?,
            PETUGAS_NAMA = ?, PENGAWAL_ID = ?, PENGAWAL_NIP = ?, PENGAWAL_NAMA = ?,
            DRIVER_ID = ?, DRIVER_NIP = ?, DRIVER_NAMA = ?,
            KENDARAAN_NAMA = ?, KENDARAAN_NOPOL = ?, KETERANGAN = ?, KURS_TANGGAL = ?,
            UPDATED_BY = ?, UPDATED_AT = ?
            WHERE ID = ?"
        : "INSERT INTO db_cit.trip_cit_header SET
            TANGGAL = ?, NOMOR_OR = ?, JENIS_ID = ?, JENIS_NAMA = ?, KODE_VENDOR = ?,
            NASABAH_TYPE = ?, NASABAH_ID = ?, NASABAH_SPK_NO = ?, NASABAH_SPK_FILE = ?, NASABAH_NAMA = ?,
            NASABAH_LOKASI = ?, NASABAH_PREMI_CIT = ?, NASABAH_PREMI_CIS = ?, NASABAH_FEE_OL = ?, NASABAH_FEE_INVOICE = ?,
            DARI_TYPE = ?, DARI_ID = ?, DARI_NAMA = ?, DARI_LOKASI = ?, TUJUAN_TYPE = ?,
            TUJUAN_ID = ?, TUJUAN_NAMA = ?, TUJUAN_LOKASI = ?, PETUGAS_ID = ?, PETUGAS_NIP = ?,
            PETUGAS_NAMA = ?, PENGAWAL_ID = ?, PENGAWAL_NIP = ?, PENGAWAL_NAMA = ?,
            DRIVER_ID = ?, DRIVER_NIP = ?, DRIVER_NAMA = ?,
            KENDARAAN_NAMA = ?, KENDARAAN_NOPOL = ?, KETERANGAN = ?, KURS_TANGGAL = ?, CREATED_BY = ?";

    if ($is_update) {
        array_push($fieldsToInsert, $username, $now, $p_id);
    } else {
        array_push($fieldsToInsert, $username);
    }

    // Log the SQL query and parameters
    error_log("Preparing SQL: $sql");
    error_log("Parameters: " . json_encode($fieldsToInsert));

    $stmt = $koneksi->prepare($sql);
    if (!$stmt) {
        error_log("Prepare failed: " . $koneksi->error);
        throw new Exception("Prepare failed: " . $koneksi->error);
    }

    $types = str_repeat('s', count($fieldsToInsert));
    $stmt->bind_param($types, ...$fieldsToInsert);

    if (!$stmt->execute()) {
        error_log("Execute failed: " . $stmt->error);
        throw new Exception("DB Execute Error: " . $stmt->error);
    }

    $koneksi->commit();
    $res['status'] = true;
    $res['message'] = 'Data berhasil disimpan';
    error_log("Transaction committed successfully");

} catch (Exception $e) {
    error_log("Error: " . $e->getMessage());
    $res['message'] = $e->getMessage();
}

echo json_encode($res);