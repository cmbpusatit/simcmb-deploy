<?php
// Disable error display for clean JSON response
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

// Write errors to log file
ini_set('log_errors', 1);
ini_set('error_log', '/tmp/php-error.log');

header('Content-Type: application/json');

require_once("../../../../include/sessionchecker.php");
require_once("../../../../include/common.php");
require_once("../../../../include/mainconfig.php");
require_once("../../../../include/db_functions.php");

OpenDb();

$response = ['success' => false, 'message' => ''];

try {
    // Get the ID to delete
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    
    if ($id <= 0) {
        throw new Exception('Invalid ID');
    }

    // First, get the detail to verify it exists and get the header ID
    $checkQuery = "SELECT ID_HEADER FROM db_cit.trip_cit_detail WHERE ID = ?";
    $stmt = $koneksi->prepare($checkQuery);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception('Record not found');
    }
    
    $row = $result->fetch_assoc();
    $id_header = $row['ID_HEADER'];

    // Delete the record
    $deleteQuery = "DELETE FROM db_cit.trip_cit_detail WHERE ID = ?";
    $stmt = $koneksi->prepare($deleteQuery);
    $stmt->bind_param("i", $id);
    
    if (!$stmt->execute()) {
        throw new Exception('Failed to delete record');
    }

    $response['success'] = true;
    $response['message'] = 'Record deleted successfully';
    $response['id_header'] = $id_header; // Return header ID for potential use
    
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

$koneksi->close();
echo json_encode($response);
?>