<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/mainconfig.php");
require_once("../../include/common.php");
require '../../include/PhpSpreadsheet/vendor/autoload.php';

$s_user = $_SESSION['login'];
OpenDb();

$id_proses = "";
if (isset($_REQUEST["id_proses"]))
  $id_proses = $_REQUEST["id_proses"];

$urut = $_REQUEST["urut"];
$urutan = $_REQUEST["urutan"];
$varbaris = $_REQUEST["varbaris"];
$page = $_REQUEST["page"];
$total = $_REQUEST["total"];


$start_record = GetValue_New($koneksi, "data_struk_atm_note_present", "min(min_pengisian)", "id_proses='$id_proses'");
$end_record = GetValue_New($koneksi, "data_struk_atm_note_present", "min(max_pengisian)", "id_proses='$id_proses'");

$sql = "SELECT a.*, b.id_atm FROM data_struk_atm_note_present a, data_struk_atm_ej_recon b where
a.id_proses = b.id_proses 
and a.id_proses='$id_proses' and (a.id_rowdata between '$start_record' and '$end_record') order by a.id_rowdata";
$result = mysqli_query($koneksi, $sql);
$row_data = mysqli_fetch_array($result);

$db = GetValue_New($koneksi, "(select db_2 from data_cabang where db='" . $row_data['cabang'] . "') a", "a.db_2", "1=1");

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$spreadsheet->getActiveSheet()->getPageSetup()->setFitToPage(1)->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);

// buat nama sheetnya
$sheet->setTitle("NOTE PRESENTED");

// nama kolom dibaris pertama
$sheet->setCellValue('A1', 'NOTE PRESENTED ' . $row_data['id_atm']);
$sheet->setCellValue('A2', 'NO');
$sheet->setCellValue('B2', 'ID PROSES');
$sheet->setCellValue('C2', 'ID ROWDATA');
$sheet->setCellValue('D2', 'TXT');
$sheet->setCellValue('E2', 'NOTE PRESENTED');

$spreadsheet->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
$spreadsheet->getActiveSheet()->getStyle("A2:E2")->getFont()->setBold(true);

$spreadsheet->getActiveSheet()->mergeCells("A1:E1");
$spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal('center');
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(15);
$styleArray = [
  'alignment' => [
    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
  ]
];
$spreadsheet->getActiveSheet()->getRowDimension('1')->setRowHeight(30);
$spreadsheet->getActiveSheet()->getStyle('A1')->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('A2:E2')->applyFromArray($styleArray);


$styleArray = array(
  'borders' => array(
    'outline' => array(
      'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
      'color' => array('argb' => '0000'),
    ),
  ),
);

$array = array('A', 'B', 'C', 'D', 'E');
foreach ($array as $abj):
  $spreadsheet->getActiveSheet()->getStyle('' . $abj . '2')->applyFromArray($styleArray);
  $spreadsheet->getActiveSheet()->getStyle('' . $abj . '2')->getAlignment()->setHorizontal('center');
  $spreadsheet->getActiveSheet()->getStyle('' . $abj . '2')->getAlignment()->setWrapText(true);
endforeach;

$spreadsheet->getActiveSheet()->getStyle('A2:E2')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF538DD5');

$r = 3;
$no = 1;
$jml = 0;

// echo $sql;
// die;
while ($record = mysqli_fetch_array($result)) {

  $sheet->setCellValue('A' . $r, $no++);
  $sheet->setCellValue('B' . $r, $record['id_proses']);
  $sheet->setCellValue('C' . $r, $record['id_rowdata']);
  $sheet->setCellValue('D' . $r, $record['txt']);
  $sheet->setCellValue('E' . $r, number_format($record['note_present']));

  // $sheet->getStyle('E' . $r)->getNumberFormat()->setFormatCode('#,##0.00');

  $jml = $jml + $record['note_present'];

  $styleArray = array(
    'borders' => array(
      'outline' => array(
        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        'color' => array('argb' => '0000'),
      ),
    ),
  );

  $array = array('A', 'B', 'C', 'D', 'E');
  foreach ($array as $abj):
    $spreadsheet->getActiveSheet()->getStyle('' . $abj . $r)->applyFromArray($styleArray);
    if ($abj !== 'E') {
      $spreadsheet->getActiveSheet()->getStyle('' . $abj . $r)->getAlignment()->setHorizontal('center');
    }
    $spreadsheet->getActiveSheet()->getStyle('' . $abj . $r)->getAlignment()->setWrapText(true);
  endforeach;

  // $spreadsheet->getActiveSheet()->getStyle('C'.$r.'')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF7CFC00');

  $r += 1;
}

$rs = $r; #jml penarikan

$styleArray = array(
  'borders' => array(
    'outline' => array(
      'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
      'color' => array('argb' => '0000'),
    ),
  ),
);

$array = array('A', 'B', 'C', 'D', 'E');
foreach ($array as $abj):
  $spreadsheet->getActiveSheet()->getStyle($abj . $rs)->applyFromArray($styleArray);
  if ($abj !== 'E') {
    $spreadsheet->getActiveSheet()->getStyle($abj . $rs)->getAlignment()->setHorizontal('center');
  }
  $spreadsheet->getActiveSheet()->getStyle($abj . $rs)->getAlignment()->setWrapText(true);
endforeach;

$spreadsheet->getActiveSheet()->getStyle("A" . $rs)->getFont()->setBold(true);
$spreadsheet->getActiveSheet()->getStyle("A" . $rs)->getAlignment()->setHorizontal('center');

$spreadsheet->getActiveSheet()->mergeCells("A" . $rs . ":D" . $rs);

//note present
$sheet->setCellValue('A' . $rs, 'JUMLAH NOTE PRESENTED');
$sheet->setCellValue('E' . $rs, '=SUM(E3:E' . ($rs - 1) . ')');


$writer = new Xls($spreadsheet);
// set header agar file di download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Transfer-Encoding: Binary");
header("Content-disposition: attachment; filename=note_presented_" . $row_data['id_atm'] . "_" . $start_record . "_" . $end_record . "_Exported_On_" . date('YmdHis') . ".xls");
header('Cache-Control: max-age=0');
$writer->save("php://output");