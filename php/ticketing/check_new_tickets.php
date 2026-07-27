<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");

header('Content-Type: application/json');

OpenDb();

// Query to count open tickets
$sql = "SELECT COUNT(*) as count FROM ticketing WHERE status = 'Open'";
$result = mysqli_query($koneksi, $sql);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    echo json_encode(['count' => (int)$row['count']]);
} else {
    echo json_encode(['count' => 0]);
}
?>