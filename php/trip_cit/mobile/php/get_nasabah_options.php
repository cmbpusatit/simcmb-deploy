<?php
require_once("../../../../include/sessionchecker.php");
require_once("../../../../include/common.php");
require_once("../../../../include/rupiah.php");
require_once("../../../../include/mainconfig.php");
require_once("../../../../include/db_functions.php");
require_once("../../../../include/sessioninfo.php");

header('Content-Type: application/json');

$res = [
    'status' => false,
    'message' => 'Initial state',
    'data' => []
];

try {
    $search = isset($_REQUEST['search']) ? $koneksi->real_escape_string($_REQUEST['search']) : '';
    $jenis = isset($_REQUEST['jenis']) ? $koneksi->real_escape_string($_REQUEST['jenis']) : '';

    $sql = "SELECT * FROM (
        SELECT 
            1 AS URUT,
            a.ID,
            a.ID_JENIS,
            CONCAT('', a.NAMA) AS NAMA,
            a.LOKASI,
            a.KODE_VENDOR,
            CONCAT(
                'HEADER_', a.ID, '#*#', a.ID, '#*#', 
                a.SPK_NO, '#*#', COALESCE(a.SPK_FILE, ''), '#*#', 
                a.NAMA, '#*#', a.LOKASI, '#*#', 
                a.PREMI_CIT, '#*#', a.PREMI_CIS, '#*#', 
                a.FEE_OL, '#*#', a.FEE_INVOICE
            ) AS VAL
        FROM db_cit.master_nasabah_header a
        WHERE 1=1";

    if (!empty($jenis)) {
        $sql .= " AND a.ID_JENIS = '$jenis'";
    }

    if (!empty($search)) {
        $sql .= " AND (a.NAMA LIKE '%$search%' OR a.LOKASI LIKE '%$search%')";
    }

    $sql .= "
        UNION

        SELECT 
            2 AS URUT,
            a.ID,
            a.ID_JENIS,
            CONCAT('..', b.NAMA) AS NAMA,
            b.LOKASI,
            a.KODE_VENDOR,
            CONCAT(
                'DETAIL_', a.ID, '#*#', b.ID, '#*#', 
                a.SPK_NO, '#*#', COALESCE(a.SPK_FILE, ''), '#*#', 
                b.NAMA, '#*#', b.LOKASI, '#*#', 
                a.PREMI_CIT, '#*#', a.PREMI_CIS, '#*#', 
                a.FEE_OL, '#*#', b.FEE_INVOICE
            ) AS VAL
        FROM db_cit.master_nasabah_header a
        JOIN db_cit.master_nasabah_detail b ON a.ID = b.ID_HEADER
        WHERE 1=1";

    if (!empty($jenis)) {
        $sql .= " AND a.ID_JENIS = '$jenis'";
    }

    if (!empty($search)) {
        $sql .= " AND (b.NAMA LIKE '%$search%' OR b.LOKASI LIKE '%$search%')";
    }

    $sql .= "
        ) AS combined
        ORDER BY ID, URUT, NAMA";

    $result = $koneksi->query($sql);
    if (!$result) {
        throw new Exception('Query failed: ' . $koneksi->error);
    }

    $items = [];
    while ($data = $result->fetch_assoc()) {
        $displayText = $data['NAMA'];
        if (!empty($data['LOKASI'])) {
            $displayText .= ' - ' . $data['LOKASI'];
        }
        
        $items[] = [
            'id' => $data['VAL'],
            'text' => $displayText
        ];
    }

    $res = [
        'status' => true,
        'message' => 'Data loaded successfully',
        'data' => $items,
        'count' => count($items)
    ];

} catch (Exception $e) {
    $res = [
        'status' => false,
        'message' => 'Error: ' . $e->getMessage(),
        'data' => []
    ];
}

echo json_encode($res);
?>