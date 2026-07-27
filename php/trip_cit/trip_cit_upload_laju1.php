<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");
require_once("../../vendor/autoload.php");

use PhpOffice\PhpSpreadsheet\IOFactory;

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => false, 'message' => 'Invalid request method']);
    exit;
}

if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['status' => false, 'message' => 'File upload error']);
    exit;
}

try {
    $file = $_FILES['excel_file']['tmp_name'];
    $spreadsheet = IOFactory::load($file);
    $sheet = $spreadsheet->getActiveSheet();
    
    $username = $_SESSION['login'];
    $now = date('Y-m-d H:i:s');
    
    $successCount = 0;
    $errorCount = 0;
    $errors = [];
    
    // Find the actual data start row by looking for valid date in column E
    $startRow = 2;
    for($i = 1; $i <= 10; $i++) {
        $cellValue = $sheet->getCell('E' . $i)->getValue(); // Check Tanggal column
        // Skip if it's a header text or empty
        if(empty($cellValue) || 
           stripos($cellValue, 'tanggal') !== false || 
           is_string($cellValue) && !is_numeric($cellValue) && !strtotime($cellValue)) {
            continue;
        }
        // Found first data row with valid date
        $startRow = $i;
        break;
    }
    
    // Start from actual data row
    $row = $startRow;
    while (true) {
        // Check if row is empty
        $tanggal = $sheet->getCell('A' . $row)->getValue();
        if (empty($tanggal)) break;
        
        try {
            // Read data from Excel based on actual template structure
            $data = [
                'jenis' => $sheet->getCell('A' . $row)->getValue(),
                'kode_vendor' => $sheet->getCell('B' . $row)->getValue(),
                'nasabah' => $sheet->getCell('C' . $row)->getValue(),
                'tujuan' => $sheet->getCell('D' . $row)->getValue(),
                'tanggal' => $sheet->getCell('E' . $row)->getValue(),
                'cash_point' => $sheet->getCell('F' . $row)->getValue(),
                'cash_point_name' => $sheet->getCell('G' . $row)->getValue(),
                'no_bag' => $sheet->getCell('H' . $row)->getValue(),
                'no_seal' => $sheet->getCell('I' . $row)->getValue(),
                'no_stick' => $sheet->getCell('J' . $row)->getValue(),
                'nomor_or' => $sheet->getCell('K' . $row)->getValue(),
                'petugas' => $sheet->getCell('L' . $row)->getValue(),
                'driver' => $sheet->getCell('M' . $row)->getValue(),
                'kendaraan_nama' => $sheet->getCell('N' . $row)->getValue(),
                'ditagihkan_ke' => $sheet->getCell('O' . $row)->getValue(),
                'alamat_client' => $sheet->getCell('AC' . $row)->getValue(),
            ];
            
            // Validate required fields
            if(empty($data['nomor_or'])){
                throw new Exception("Nomor OR kosong");
            }
            if(empty($data['jenis'])){
                throw new Exception("Jenis kosong");
            }
            if(empty($data['kode_vendor'])){
                throw new Exception("Kode Vendor kosong");
            }
            
            // Parse nasabah and tujuan
            $dari_nama = $data['nasabah'];
            $dari_lokasi = $data['alamat_client'] ?? '';
            $tujuan_nama = $data['tujuan'];
            $tujuan_lokasi = '';
            
            // Lookup nasabah from database - check detail first, then header
            $nasabah_type = 'NASABAH';
            $nasabah_id = 0;
            $nasabah_header_id = 0;
            
            if(!empty($dari_nama)){
                // Normalize spaces in name for better matching
                $dari_nama_normalized = preg_replace('/\s+/', ' ', trim($dari_nama));
                
                // First try to find in master_nasabah_detail
                $sql_nasabah_detail = "SELECT d.ID, d.ID_HEADER, h.NAMA as HEADER_NAMA 
                    FROM db_cit.master_nasabah_detail d
                    JOIN db_cit.master_nasabah_header h ON d.ID_HEADER = h.ID
                    WHERE REPLACE(d.NAMA, '  ', ' ') LIKE '%$dari_nama_normalized%' LIMIT 1";
                $result_nasabah = $koneksi->query($sql_nasabah_detail);
                
                if($result_nasabah && $result_nasabah->num_rows > 0){
                    $row_nasabah = $result_nasabah->fetch_assoc();
                    $nasabah_type = 'DETAIL_' . $row_nasabah['ID_HEADER'];
                    $nasabah_id = $row_nasabah['ID'];
                    $nasabah_header_id = $row_nasabah['ID_HEADER'];
                } else {
                    // Try to find in master_nasabah_header
                    $sql_nasabah_header = "SELECT ID, NAMA FROM db_cit.master_nasabah_header WHERE REPLACE(NAMA, '  ', ' ') LIKE '%$dari_nama_normalized%' LIMIT 1";
                    $result_nasabah = $koneksi->query($sql_nasabah_header);
                    
                    if($result_nasabah && $result_nasabah->num_rows > 0){
                        $row_nasabah = $result_nasabah->fetch_assoc();
                        $nasabah_type = 'HEADER';
                        $nasabah_id = $row_nasabah['ID'];
                        $nasabah_header_id = $row_nasabah['ID'];
                    }
                }
            }
            
            // Parse petugas and driver - lookup from database
            $petugas_nama = $data['petugas'];
            $driver_nama = $data['driver'];
            $pengawal = '-';
            $kendaraan_nama = $data['kendaraan_nama'];
            $kendaraan_nopol = '';
            
            // Lookup petugas NIP from database
            $petugas_nip = '-';
            $petugas_id = 0;
            if(!empty($petugas_nama)){
                $sql_petugas = "SELECT ID, NIP FROM db_cit.master_pegawai WHERE NAMA LIKE '%$petugas_nama%' LIMIT 1";
                $result_petugas = $koneksi->query($sql_petugas);
                if($result_petugas && $result_petugas->num_rows > 0){
                    $row_petugas = $result_petugas->fetch_assoc();
                    $petugas_id = $row_petugas['ID'];
                    $petugas_nip = $row_petugas['NIP'];
                }
            }
            
            // Lookup driver NIP from database
            $driver_nip = '-';
            $driver_id = 0;
            if(!empty($driver_nama)){
                $sql_driver = "SELECT ID, NIP FROM db_cit.master_pegawai WHERE NAMA LIKE '%$driver_nama%' LIMIT 1";
                $result_driver = $koneksi->query($sql_driver);
                if($result_driver && $result_driver->num_rows > 0){
                    $row_driver = $result_driver->fetch_assoc();
                    $driver_id = $row_driver['ID'];
                    $driver_nip = $row_driver['NIP'];
                }
            }
            
            // Lookup kendaraan nopol from database
            if(!empty($kendaraan_nama)){
                $sql_kendaraan = "SELECT NOPOL FROM db_cit.master_kendaraan WHERE NAMA LIKE '%$kendaraan_nama%' LIMIT 1";
                $result_kendaraan = $koneksi->query($sql_kendaraan);
                if($result_kendaraan && $result_kendaraan->num_rows > 0){
                    $row_kendaraan = $result_kendaraan->fetch_assoc();
                    $kendaraan_nopol = $row_kendaraan['NOPOL'];
                }
            }
            
            $keterangan = 'No Bag: '.$data['no_bag'].', No Seal: '.$data['no_seal'].', No Stick: '.$data['no_stick'];
            
            // Format tanggal - handle various formats
            if (is_numeric($data['tanggal'])) {
                // Excel date serial number
                $data['tanggal'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($data['tanggal'])->format('Y-m-d');
            } elseif (strtotime($data['tanggal'])) {
                // String date that can be parsed
                $data['tanggal'] = date('Y-m-d', strtotime($data['tanggal']));
            } else {
                throw new Exception("Format tanggal tidak valid: " . $data['tanggal']);
            }
            
            // Escape all string values
            foreach($data as $key => $value){
                if(!is_numeric($value)){
                    $data[$key] = $koneksi->real_escape_string($value);
                }
            }
            
            // Get JENIS_ID - handle "Laju Phase 1" format
            $jenis_text = $data['jenis'];
            $jenis_id = null;
            
            // Try to find matching jenis in database
            if(stripos($jenis_text, 'laju') !== false || stripos($jenis_text, 'phase') !== false){
                // For Laju Phase, try to find CIT or similar
                $sql_jenis = "SELECT ID FROM db_cit.master_jenis WHERE NAMA LIKE '%CIT%' OR NAMA LIKE '%Laju%' LIMIT 1";
                $result_jenis = $koneksi->query($sql_jenis);
                if($result_jenis && $result_jenis->num_rows > 0){
                    $row_jenis = $result_jenis->fetch_assoc();
                    $jenis_id = $row_jenis['ID'];
                }
            }
            
            // If still not found, try exact match
            if(empty($jenis_id)){
                $jenis_id = GetValue("db_cit.master_jenis", "ID", "NAMA='$jenis_text'");
            }
            
            // If still not found, get first available jenis
            if(empty($jenis_id)){
                $jenis_id = GetValue("db_cit.master_jenis", "ID", "1=1 LIMIT 1");
            }
            
            if(empty($jenis_id)){
                throw new Exception("Jenis tidak ditemukan di master_jenis");
            }
            
            $JENIS_NAMA = GetValue("db_cit.master_jenis", "NAMA", "ID='$jenis_id'");
            if(empty($JENIS_NAMA)) $JENIS_NAMA = $jenis_text;
            $KURS_TANGGAL = date("Y-m-t", strtotime($data['tanggal']));
            
            // Check if OR already exists
            $OR_ADA = GetValue("db_cit.trip_cit_header", "COUNT(1)", "NOMOR_OR='".$data['nomor_or']."'");
            if($OR_ADA > 0){
                $errors[] = "Row $row: Nomor OR ".$data['nomor_or']." sudah ada";
                $errorCount++;
                $row++;
                continue;
            }
            
            // Insert trip header
            $sql = "INSERT INTO db_cit.trip_cit_header SET
                TANGGAL = '".$data['tanggal']."',
                NOMOR_OR = '".$data['nomor_or']."',
                JENIS_ID = '$jenis_id',
                JENIS_NAMA = '$JENIS_NAMA',
                KODE_VENDOR = '".$data['kode_vendor']."',
                DARI_TYPE = 'NASABAH',
                DARI_ID = 0,
                DARI_NAMA = '$dari_nama',
                DARI_LOKASI = '$dari_lokasi',
                TUJUAN_TYPE = 'CABANG',
                TUJUAN_ID = 0,
                TUJUAN_NAMA = '$tujuan_nama',
                TUJUAN_LOKASI = '$tujuan_lokasi',
                NASABAH_TYPE = '$nasabah_type',
                NASABAH_ID = '$nasabah_id',
                NASABAH_NAMA = '$dari_nama',
                NASABAH_LOKASI = '$dari_lokasi',
                PETUGAS_ID = $petugas_id,
                PETUGAS_NIP = '$petugas_nip',
                PETUGAS_NAMA = '$petugas_nama',
                PENGAWAL_ID = 0,
                PENGAWAL_NIP = '-',
                PENGAWAL_NAMA = '$pengawal',
                DRIVER_ID = $driver_id,
                DRIVER_NIP = '$driver_nip',
                DRIVER_NAMA = '$driver_nama',
                KENDARAAN_NAMA = '$kendaraan_nama',
                KENDARAAN_NOPOL = '$kendaraan_nopol',
                KETERANGAN = '$keterangan',
                KURS_TANGGAL = '$KURS_TANGGAL',
                CREATED_BY = '$username'";
            
            $result = $koneksi->query($sql);
            if(!$result){
                throw new Exception("Failed to insert trip header: " . $koneksi->error);
            }
            
            $tripId = $koneksi->insert_id;
            
            // Read detail angkutan (IDR denominations from column P onwards)
            // P=100rb, Q=75rb, R=50rb, S=20rb, T=10rb, U=5rb, V=2rb, W=1rb, X=coin1000, Y=coin500, Z=coin200, AA=coin100
            $denomMapping = [
                'P' => ['valuta' => 'IDR', 'denom' => 100000],
                'Q' => ['valuta' => 'IDR', 'denom' => 75000],
                'R' => ['valuta' => 'IDR', 'denom' => 50000],
                'S' => ['valuta' => 'IDR', 'denom' => 20000],
                'T' => ['valuta' => 'IDR', 'denom' => 10000],
                'U' => ['valuta' => 'IDR', 'denom' => 5000],
                'V' => ['valuta' => 'IDR', 'denom' => 2000],
                'W' => ['valuta' => 'IDR', 'denom' => 1000],
                'X' => ['valuta' => 'IDR', 'denom' => 1000],
                'Y' => ['valuta' => 'IDR', 'denom' => 500],
                'Z' => ['valuta' => 'IDR', 'denom' => 200],
                'AA' => ['valuta' => 'IDR', 'denom' => 100],
            ];
            
            foreach($denomMapping as $col => $info) {
                $jumlah = $sheet->getCell($col . $row)->getValue();
                
                if (!empty($jumlah) && is_numeric($jumlah) && $jumlah > 0) {
                    $valuta = $info['valuta'];
                    $denom = $info['denom'];
                    
                    // Get kurs tengah
                    $KURS_TENGAH = GetValue("db_cit.master_kurs", "KURS_TENGAH", "VALUTA_KODE='$valuta' AND TANGGAL='$KURS_TANGGAL'");
                    if(empty($KURS_TENGAH)) $KURS_TENGAH = 1;
                    
                    // Total lembar is the amount divided by denomination
                    $total_lembar = $jumlah / $denom;
                    $TOTAL_NOMINAL = $jumlah;
                    
                    $sqlDetail = "INSERT INTO db_cit.trip_cit_detail SET
                        ID_HEADER = $tripId,
                        VALUTA_KODE = '$valuta',
                        DENOM_NAMA = '$denom',
                        DENOM = $denom,
                        TOTAL_LEMBAR = $total_lembar,
                        KURS_TENGAH = $KURS_TENGAH,
                        TOTAL_NOMINAL = $TOTAL_NOMINAL,
                        CREATED_BY = '$username'";
                    
                    $resultDetail = $koneksi->query($sqlDetail);
                }
            }
            
            $successCount++;
        } catch (Exception $e) {
            $errorCount++;
            $errors[] = "Row $row: " . $e->getMessage();
        }
        
        $row++;
    }
    
    $message = "Upload berhasil! $successCount data berhasil diimport";
    if ($errorCount > 0) {
        $message .= ", $errorCount data gagal";
        // Always show errors for debugging
        $message .= ". Errors: " . implode('; ', array_slice($errors, 0, 10));
    }
    
    echo json_encode([
        'status' => true,
        'message' => $message,
        'success_count' => $successCount,
        'error_count' => $errorCount
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'status' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>
