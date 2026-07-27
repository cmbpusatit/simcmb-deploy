<?php
// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Initialize response
$res = [
    'status' => false,
    'message' => 'Initialization error',
    'data' => ''
];

try {
    // Include files with proper error handling
    $base_path = "../../../../include/";
    $required_files = [
        "sessionchecker.php",
        "common.php",
        "rupiah.php",
        "mainconfig.php",
        "db_functions.php",
        "sessioninfo.php"
    ];

    foreach ($required_files as $file) {
        $full_path = $base_path . $file;
        if (!file_exists($full_path)) {
            throw new Exception("Required file not found: $file");
        }
        require_once($full_path);
    }

    // Set JSON header
    if (!headers_sent()) {
        header('Content-Type: application/json');
    }

    // Input validation
    $p_jenis = isset($_REQUEST['p_jenis']) ? (int)$_REQUEST['p_jenis'] : 0;
    $p_kode_vendor = isset($_REQUEST['p_kode_vendor']) ? trim($_REQUEST['p_kode_vendor']) : '';
    $f_kode_vendor = isset($_REQUEST['f_kode_vendor']) ? trim($_REQUEST['f_kode_vendor']) : '';

    // Database connection check
    if (!isset($koneksi) || !($koneksi instanceof mysqli)) {
        throw new Exception("Database connection not initialized");
    }

    if ($koneksi->connect_error) {
        throw new Exception("Database connection failed: " . $koneksi->connect_error);
    }

    // SQL query with parameterized CTEs
    $sql = "WITH nasabah_header AS (
        SELECT 
            1 AS URUT,
            a.ID,
            CONCAT('', a.NAMA) AS NAMA,
            CONCAT('HEADER_', a.ID,'#*#',a.ID,'#*#',a.NAMA,'#*#',a.LOKASI) AS VAL
        FROM db_cit.master_nasabah_header a
        WHERE a.ID_JENIS = ?
    ),
    nasabah_detail AS (
        SELECT
            2 AS URUT,
            a.ID, 
            CONCAT('..', b.NAMA) AS NAMA,
            CONCAT('DETAIL_',a.ID,'#*#',b.ID,'#*#',b.NAMA,'#*#',b.LOKASI) AS VAL
        FROM db_cit.master_nasabah_header a
        JOIN db_cit.master_nasabah_detail b ON a.ID = b.ID_HEADER
        WHERE a.ID_JENIS = ?
    )
    SELECT xx.* FROM nasabah_header xx
    UNION
    SELECT xx.* FROM nasabah_detail xx
    ORDER BY ID, URUT, NAMA";

    // Prepare and execute statement
    $stmt = $koneksi->prepare($sql);
    if (!$stmt) {
        throw new Exception("SQL prepare error: " . $koneksi->error);
    }

    // Corrected parameter binding - now binding two parameters
    if (!$stmt->bind_param("ii", $p_jenis, $p_jenis)) {
        throw new Exception("Parameter binding failed: " . $stmt->error);
    }

    if (!$stmt->execute()) {
        throw new Exception("SQL execution failed: " . $stmt->error);
    }

    $result = $stmt->get_result();
    if (!$result) {
        throw new Exception("Failed to get result set: " . $stmt->error);
    }

    // Build options
    $form = '<option value="">Pilih</option>';
    while ($data = $result->fetch_assoc()) {
        if (!function_exists('StringIsSelected')) {
            throw new Exception("StringIsSelected function not available");
        }
        
        $selected = StringIsSelected($data['VAL'], $f_kode_vendor);
        $form .= '<option value="' . htmlspecialchars($data['VAL'], ENT_QUOTES) . '" ' . $selected . '>'
               . htmlspecialchars($data['NAMA'], ENT_QUOTES) . '</option>';
    }

    $res['status'] = true;
    $res['message'] = 'Data retrieved successfully';
    $res['data'] = $form;

} catch (Exception $e) {
    error_log("ERROR: " . $e->getMessage());
    $res['message'] = $e->getMessage();
    $res['error'] = $e->getTraceAsString();
}

// Output JSON
echo json_encode($res);

// Clean up
if (isset($stmt)) {
    $stmt->close();
}
if (isset($koneksi)) {
    $koneksi->close();
}