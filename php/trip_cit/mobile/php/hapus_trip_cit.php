<?php
header('Content-Type: application/json');
require_once("../../../../include/sessionchecker.php");
require_once("../../../../include/common.php");
require_once("../../../../include/rupiah.php");
require_once("../../../../include/mainconfig.php");
require_once("../../../../include/db_functions.php");
require_once("../../../../include/sessioninfo.php");

$res = ['status' => false, 'message' => ''];

try {
  $data = json_decode(file_get_contents('php://input'), true);
  $id = $data['ID'] ?? null;

  if ($id === null) {
    throw new Exception("ID tidak ditemukan");
  }

  $stmt = $pdo->prepare("DELETE FROM db_cit.trip_cit_header WHERE ID = ?");
  $stmt->execute([$id]);

  if ($stmt->rowCount() > 0) {
    $res['status'] = true;
    $res['message'] = "Data berhasil dihapus";
  } else {
    $res['message'] = "Data tidak ditemukan atau sudah dihapus";
  }
} catch (Exception $e) {
  $res['message'] = $e->getMessage();
}

echo json_encode($res);
