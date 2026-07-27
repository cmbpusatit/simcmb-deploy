<?php
require_once ("include/mainconfig.php");
require_once ("include/db_functions.php");

// Set headers to allow cross-origin requests
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Check the request method
$method  = $_SERVER['REQUEST_METHOD'];
$tanggal = $_REQUEST['p_tanggal'];

if($method !== 'GET')
{
    // Invalid request method
    http_response_code(405);
    echo json_encode(array("message" => "Method not allowed"));
    exit;
}

if(empty($tanggal))
{
    // Invalid request method
    http_response_code(400);
    echo json_encode(array("message" => "Required parameter 'p_tanggal' is missing"));
    exit;
}

$query = "";