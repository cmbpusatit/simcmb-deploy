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

$headers = ['Nasabah ID', 'Nasabah Nama', 'Nama', 'Lokasi', 'Fee Invoice (Rp.)'];
$columnLetters = ['A', 'B', 'C', 'D', 'E'];

foreach ($headers as $index => $header) {
    $sheet->setCellValue($columnLetters[$index] . '1', $header);
}

$sheet->getStyle('A1:E1')->applyFromArray([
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

$sql = "SELECT ID, NAMA, FEE_INVOICE FROM db_cit.master_nasabah_header"; 
$result = $koneksi->query($sql);

if ($result->num_rows > 0) {
    $row = 2; // Mulai dari baris ke-2
    while ($data = $result->fetch_assoc()) {
        $sheet->setCellValue('A' . $row, $data['ID']);
        $sheet->setCellValue('B' . $row, $data['NAMA']);
        $sheet->setCellValue('C' . $row, '');
        $sheet->setCellValue('D' . $row, ''); 
        $sheet->setCellValue('E' . $row, $data['FEE_INVOICE']); 
        $row++;
    }
}

// Atur auto width untuk setiap kolom
foreach ($columnLetters as $column) {
    $sheet->getColumnDimension($column)->setAutoSize(true);
}

// Simpan file XLSX
$filename = 'Template Upload Nasabah Detail Exported On '.date('YmdHis').'.xlsx';

// Mengirimkan file agar langsung bisa di-download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
