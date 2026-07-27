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
    $mode = isset($_REQUEST['mode']) ? $koneksi->real_escape_string($_REQUEST['mode']) : '';
    $nasabah = isset($_REQUEST['nasabah']) ? $koneksi->real_escape_string($_REQUEST['nasabah']) : '';
    $tujuan = isset($_REQUEST['tujuan']) ? $koneksi->real_escape_string($_REQUEST['tujuan']) : '';

    // Validate required parameters for ditagihkan_ke mode
    if ($mode === 'ditagihkan') {
        if (empty($nasabah) || empty($tujuan)) {
            throw new Exception('Nasabah dan tujuan harus dipilih untuk menampilkan opsi ditagihkan ke');
        }

        // Extract ID from nasabah and tujuan complex strings
        $nasabahParts = explode('#*#', $nasabah);
        $tujuanParts = explode('#*#', $tujuan);
        
        if (count($nasabahParts) < 2 || count($tujuanParts) < 2) {
            throw new Exception('Format data nasabah/tujuan tidak valid');
        }

        $nasabahId = $nasabahParts[1]; // Second part is the ID
        $tujuanId = $tujuanParts[1];   // Second part is the ID

        // Query to get header data for nasabah
        $sqlHeader = "SELECT 
            a.ID,
            a.ID_JENIS,
            a.NAMA,
            a.LOKASI,
            a.SPK_NO,
            a.SPK_FILE,
            a.PREMI_CIT,
            a.PREMI_CIS,
            a.FEE_OL,
            a.FEE_INVOICE,
            a.KODE_VENDOR
        FROM db_cit.master_nasabah_header a
        WHERE a.ID = ?";
        
        $stmt = $koneksi->prepare($sqlHeader);
        $stmt->bind_param('i', $nasabahId);
        $stmt->execute();
        $headerResult = $stmt->get_result();
        
        if ($headerResult->num_rows === 0) {
            throw new Exception('Data nasabah tidak ditemukan');
        }
        
        $headerData = $headerResult->fetch_assoc();
        
        // Prepare the response items
        $items = [];
        
        // Add header option first
        $headerVal = sprintf(
            'HEADER_%d#*#%d#*#%s#*#%s#*#%s#*#%s#*#%s#*#%s#*#%s#*#%s',
            $headerData['ID'],
            $headerData['ID'],
            $headerData['SPK_NO'] ?? '',
            $headerData['SPK_FILE'] ?? '',
            $headerData['NAMA'],
            $headerData['LOKASI'] ?? '',
            $headerData['PREMI_CIT'] ?? '0',
            $headerData['PREMI_CIS'] ?? '0',
            $headerData['FEE_OL'] ?? '0',
            $headerData['FEE_INVOICE'] ?? '0'
        );
        
        $displayText = $headerData['NAMA'];
        if (!empty($headerData['LOKASI'])) {
            $displayText .= ' - ' . $headerData['LOKASI'];
        }
        
        $items[] = [
            'id' => $headerVal,
            'text' => $displayText
        ];
        
        // Add detail options if they exist
        $sqlDetail = "SELECT 
            b.ID,
            b.NAMA,
            b.LOKASI,
            b.FEE_INVOICE
        FROM db_cit.master_nasabah_detail b
        WHERE b.ID_HEADER = ?";
        
        if (!empty($search)) {
            $sqlDetail .= " AND (b.NAMA LIKE ? OR b.LOKASI LIKE ?)";
            $searchTerm = "%$search%";
        }
        
        $stmt = $koneksi->prepare($sqlDetail);
        
        if (!empty($search)) {
            $stmt->bind_param('iss', $nasabahId, $searchTerm, $searchTerm);
        } else {
            $stmt->bind_param('i', $nasabahId);
        }
        
        $stmt->execute();
        $detailResult = $stmt->get_result();
        
        while ($detailData = $detailResult->fetch_assoc()) {
            $detailVal = sprintf(
                'DETAIL_%d#*#%d#*#%s#*#%s#*#%s#*#%s#*#%s#*#%s#*#%s#*#%s',
                $headerData['ID'],
                $detailData['ID'],
                $headerData['SPK_NO'] ?? '',
                $headerData['SPK_FILE'] ?? '',
                $detailData['NAMA'],
                $detailData['LOKASI'] ?? '',
                $headerData['PREMI_CIT'] ?? '0',
                $headerData['PREMI_CIS'] ?? '0',
                $headerData['FEE_OL'] ?? '0',
                $detailData['FEE_INVOICE'] ?? '0'
            );
            
            $displayText = '..' . $detailData['NAMA'];
            if (!empty($detailData['LOKASI'])) {
                $displayText .= ' - ' . $detailData['LOKASI'];
            }
            
            $items[] = [
                'id' => $detailVal,
                'text' => $displayText
            ];
        }
        
        $res = [
            'status' => true,
            'message' => 'Data loaded successfully',
            'data' => $items,
            'count' => count($items)
        ];
    } else {
        throw new Exception('Mode tidak valid');
    }

} catch (Exception $e) {
    $res = [
        'status' => false,
        'message' => 'Error: ' . $e->getMessage(),
        'data' => []
    ];
}

echo json_encode($res);
?>