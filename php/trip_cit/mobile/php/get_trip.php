<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', '/tmp/php-error.log');

header('Content-Type: application/json');

require_once("../../../../include/sessionchecker.php");
require_once("../../../../include/common.php");
require_once("../../../../include/mainconfig.php");
require_once("../../../../include/db_functions.php");
require_once("../../../../include/sessioninfo.php");

OpenDb();

$res = ['status' => false, 'message' => 'Invalid request', 'data' => null];

try {
    // Get ID from GET parameters
    $tripId = $_GET['id'] ?? '';
    
    if (empty($tripId)) {
        throw new Exception('ID trip tidak valid');
    }

    // Use prepared statement to prevent SQL injection
    $sql = "SELECT * FROM db_cit.trip_cit_header WHERE ID = ?";
    $stmt = $koneksi->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $koneksi->error);
    }

    $stmt->bind_param("s", $tripId);
    
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }

    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("Data trip tidak ditemukan");
    }

    $tripData = $result->fetch_assoc();
    
    $res = [
        'status' => true,
        'message' => 'Data berhasil dimuat',
        'data' => $tripData
    ];

} catch (Exception $e) {
    $res = [
        'status' => false,
        'message' => $e->getMessage(),
        'data' => null
    ];
    error_log("Error in get_trip.php: " . $e->getMessage());
}

echo json_encode($res);