<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);


require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

require '../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;


$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$headers = ['Jenis ID', 'Jenis Nama', 'Kode Vendor', 'Nama', 'Lokasi', 'No. SPK', 'Berlaku Mulai (ex. \''.date('Y-m-d').'\')', 'Berlaku Sampai (ex. \''.date('Y-m-d').'\')', 'Premi CIT (%)', 'Premi CIS (%)', 'Jasa Simpan (YA/TIDAK)', 'Harga Jasa Simpan (Rp.)', 'Fee OL (Rp.)', 'Fee Invoice (Rp.)'];
$columnLetters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H','I','J','K','L','M','N'];

foreach ($headers as $index => $header) {
    $sheet->setCellValue($columnLetters[$index] . '1', $header);
}

$sheet->getStyle('A1:N1')->applyFromArray([
    'font' => [
        'bold' => true,
        'color' => ['rgb' => 'FFFFFF'], // Warna teks putih
        'size' => 12
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => '0073e6'] // Warna biru
    ],
    'alignment' => [
        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['rgb' => '000000']
        ]
    ]
]);

$sql = "SELECT 
a.ID_JENIS, 
b.NAMA NAMA_JENIS,
a.KODE_VENDOR ,
a.NAMA, 
a.LOKASI ,
a.SPK_NO ,
a.BERLAKU_MULAI ,
a.BERLAKU_SAMPAI ,
a.PREMI_CIT ,
a.PREMI_CIS ,
a.JASA_SIMPAN ,
a.HARGA_JASA_SIMPAN ,
a.FEE_OL ,
a.FEE_INVOICE 
FROM db_cit.master_nasabah_header a
LEFT JOIN db_cit.master_jenis b ON a.ID_JENIS = b.ID 
ORDER BY a.ID DESC LIMIT 1"; 
$result = $koneksi->query($sql);

if ($result->num_rows > 0) {
    $row = 2; // Mulai dari baris ke-2
    while ($data = $result->fetch_assoc()) {
        $sheet->setCellValue('A' . $row, $data['ID_JENIS']);
        $sheet->setCellValue('B' . $row, $data['NAMA_JENIS']);
        $sheet->setCellValue('C' . $row, $data['KODE_VENDOR']);
        $sheet->setCellValue('D' . $row, $data['NAMA']); 
        $sheet->setCellValue('E' . $row, $data['LOKASI']); 
        $sheet->setCellValue('F' . $row, $data['SPK_NO']); 
        $sheet->setCellValue('G' . $row, $data['BERLAKU_MULAI']); 
        $sheet->setCellValue('H' . $row, $data['BERLAKU_SAMPAI']); 
        $sheet->setCellValue('I' . $row, $data['PREMI_CIT']); 
        $sheet->setCellValue('J' . $row, $data['PREMI_CIS']); 
        $sheet->setCellValue('K' . $row, $data['JASA_SIMPAN']); 
        $sheet->setCellValue('L' . $row, $data['HARGA_JASA_SIMPAN']); 
        $sheet->setCellValue('M' . $row, $data['FEE_OL']); 
        $sheet->setCellValue('N' . $row, $data['FEE_INVOICE']); 
        $row++;
    }
}

// Atur auto width untuk setiap kolom
foreach ($columnLetters as $column) {
    $sheet->getColumnDimension($column)->setAutoSize(true);
}

// Simpan file XLSX
$filename = 'Template Upload Nasabah Header Exported On '.date('YmdHis').'.xlsx';

// Mengirimkan file agar langsung bisa di-download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
