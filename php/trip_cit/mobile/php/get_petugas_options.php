<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', '/tmp/php-error.log');

require_once("../../../../include/sessionchecker.php");
require_once("../../../../include/common.php");
require_once("../../../../include/rupiah.php");
require_once("../../../../include/mainconfig.php");
require_once("../../../../include/db_functions.php");
require_once("../../../../include/sessioninfo.php");

OpenDb();
$res = [
    'status' => false,
    'message' => 'Initial state',
    'data' => []
];

try {
    // Get parameters (but make them optional)
    $p_kode_vendor = isset($_REQUEST['p_kode_vendor']) ? (int)$_REQUEST['p_kode_vendor'] : null;
    $search = isset($_REQUEST['search']) ? $koneksi->real_escape_string($_REQUEST['search']) : null;
    $debug = isset($_GET['debug']);

    $sql = "SELECT 
            CONCAT(a.NAMA, ' - ', a.NIP) AS text,
            CONCAT(a.ID,'#*#',a.NIP,'#*#',a.NAMA) AS id
            FROM db_cit.master_pegawai a
            WHERE 1=1"; // Base query
    
    $params = [];
    $types = "";
    
    // Add vendor filter ONLY if parameter is provided
    if ($p_kode_vendor !== null && $p_kode_vendor > 0) {
        $sql .= " AND a.KODE_VENDOR = ?";
        $params[] = $p_kode_vendor;
        $types .= "i";
    }
    
    // Add search filter ONLY if search term is provided
    if (!empty($search)) {
        $sql .= " AND (a.NAMA LIKE ? OR a.NIP LIKE ?)";
        $search_term = "%$search%";
        $params[] = $search_term;
        $params[] = $search_term;
        $types .= "ss";
    }
    
    $sql .= " ORDER BY a.NAMA";
    
    if ($debug) {
        header('Content-Type: text/html');
        echo "<h1>Debug Information</h1>";
        echo "<h2>SQL Query:</h2>";
        echo "<pre>" . htmlspecialchars($sql) . "</pre>";
        echo "<h2>Parameters:</h2>";
        echo "<pre>p_kode_vendor: " . ($p_kode_vendor !== null ? htmlspecialchars($p_kode_vendor) : 'NOT PROVIDED') . "</pre>";
        echo "<pre>search: " . ($search !== null ? htmlspecialchars($search) : 'NOT PROVIDED') . "</pre>";
        if (!empty($params)) {
            echo "<h2>Parameter Types:</h2>";
            echo "<pre>" . htmlspecialchars($types) . "</pre>";
            echo "<h2>Parameter Values:</h2>";
            echo "<pre>" . print_r($params, true) . "</pre>";
        }
    }
    
    // Use prepared statement if we have parameters
    if (!empty($params)) {
        $stmt = $koneksi->prepare($sql);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $koneksi->error);
        }
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        // Simple query when no parameters
        $result = $koneksi->query($sql);
        if (!$result) {
            throw new Exception("Query failed: " . $koneksi->error);
        }
    }

    $items = [];
    while($data = $result->fetch_assoc()) {
        $items[] = $data;
    }
    
    $res = [
        'status' => true,
        'message' => 'Berhasil mengambil data!',
        'data' => $items,
        'count' => count($items),
        'filters_applied' => [ // Helpful debug info
            'vendor_filter' => $p_kode_vendor !== null,
            'search_filter' => !empty($search)
        ]
    ];
    
    if ($debug) {
        echo "<h2>Result Data (".count($items)." records):</h2>";
        if (count($items) > 0) {
            echo "<table border='1'><tr>";
            foreach(array_keys($items[0]) as $header) {
                echo "<th>".htmlspecialchars($header)."</th>";
            }
            echo "</tr>";
            foreach($items as $row) {
                echo "<tr>";
                foreach($row as $cell) {
                    echo "<td>".htmlspecialchars($cell)."</td>";
                }
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No records found</p>";
        }
        echo "<h2>JSON Output:</h2>";
        echo "<pre>" . json_encode($res, JSON_PRETTY_PRINT) . "</pre>";
        exit();
    }
} catch (Exception $e) {
    $res = [
        'status' => false,
        'message' => 'Error: ' . $e->getMessage(),
        'data' => []
    ];
    
    if ($debug) {
        echo "<h2>Error:</h2>";
        echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
        echo "<h2>Backtrace:</h2>";
        echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
        exit();
    }
}

header('Content-Type: application/json');
echo json_encode($res);
?>