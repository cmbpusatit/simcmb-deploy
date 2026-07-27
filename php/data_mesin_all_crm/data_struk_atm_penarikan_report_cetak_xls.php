<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/mainconfig.php");
require_once("../../include/common.php");
require_once("../../include/PhpSpreadsheet/vendor/autoload.php");

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;

$s_user = $_SESSION['login'];
OpenDb();

$id = isset($_REQUEST["id"]) ? $_REQUEST["id"] : "";
$urut = $_REQUEST["urut"];
$urutan = $_REQUEST["urutan"];
$varbaris = $_REQUEST["varbaris"];
$page = $_REQUEST["page"];
$total = $_REQUEST["total"];

$sql = "SELECT * FROM data_struk_atm_ej_recon_crm";
$result = mysqli_query($koneksi, $sql);

// Inisialisasi spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("DATA MESIN");

// Header Judul
$sheet->setCellValue('A1', 'DATA MESIN ALL');
$sheet->mergeCells('A1:G1');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
$sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

// Header Kolom
$sheet->setCellValue('A2', 'NO');
$sheet->setCellValue('B2', 'ID MESIN');
$sheet->setCellValue('C2', 'NAMA MESIN');
$sheet->setCellValue('D2', 'LOKASI');
$sheet->setCellValue('E2', 'CABANG');
$sheet->setCellValue('F2', 'IP ADDRESS');
$sheet->setCellValue('G2', 'STATUS');

$headerStyle = [
    'font' => ['bold' => true],
    'alignment' => [
        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
    ],
    'fill' => [
        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
        'startColor' => ['argb' => 'FF538DD5']
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
        ]
    ]
];

$sheet->getStyle('A2:G2')->applyFromArray($headerStyle);

// Kolom Lebar
$columns = ['A' => 5, 'B' => 15, 'C' => 25, 'D' => 25, 'E' => 20, 'F' => 20, 'G' => 15];
foreach ($columns as $col => $width) {
    $sheet->getColumnDimension($col)->setWidth($width);
}

$row = 3;
$no = 1;
while ($data = mysqli_fetch_array($result)) {
    $sheet->setCellValue('A' . $row, $no++);
    $sheet->setCellValue('B' . $row, $data['id_atm']);
    $sheet->setCellValue('C' . $row, $data['nama_mesin']);
    $sheet->setCellValue('D' . $row, $data['lokasi']);
    $sheet->setCellValue('E' . $row, $data['cabang']);
    $sheet->setCellValue('F' . $row, $data['ip_address']);
    $sheet->setCellValue('G' . $row, $data['status']);

    // Border untuk setiap baris
    $sheet->getStyle("A{$row}:G{$row}")->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $sheet->getStyle("A{$row}:G{$row}")->getAlignment()->setWrapText(true)->setHorizontal('center');

    $row++;
}

// Output file
$writer = new Xls($spreadsheet);
$filename = "data_mesin_all_Exported_On_" . date("YmdHis") . ".xls";
header('Content-Type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');
$writer->save('php://output');
exit();
