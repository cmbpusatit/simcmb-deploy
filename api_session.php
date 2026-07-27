<?php
require_once("include/sessionchecker.php");
require_once("include/sessioninfo.php");
require_once("include/mainconfig.php");
require_once("include/db_functions.php");

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['login'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

// Get role name
$role_name = GetValue_New($koneksi, "adm_role", "nama_role", "role_id='".$_SESSION['role_id']."'");

// Check if user has access to inventory system based on role_id (1000 = SUPER ADMINISTRATOR)
$has_access = ($_SESSION['role_id'] == '1000');

if (!$has_access) {
    http_response_code(403);
    echo json_encode(['error' => 'Access denied', 'username' => $_SESSION['login']]);
    exit;
}

$user_data = [
    'username' => $_SESSION['login'],
    'nama' => $_SESSION['nama'],
    'role_id' => $_SESSION['role_id'],
    'role_name' => $role_name,
    'id_cabang' => $_SESSION['id_cabang'] ?? null,
    'email' => $_SESSION['email'] ?? null,
    'token' => $_SESSION['token'] ?? null,
    'has_access' => $has_access
];

echo json_encode($user_data);
?>