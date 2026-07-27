<?php    
// require_once("../../include/sessionchecker.php");    
require_once("../../include/mainconfig.php");     
require_once("../../include/common.php");   
require '../../include/PhpSpreadsheet/vendor/autoload.php';  

$db = new PDO('mysql:host=localhost;dbname=cmb_admin2', 'cmb', 'Cmb#2020');  

$cabang = isset($_REQUEST["cabang"]) ? $_REQUEST["cabang"] : "cmb_surabaya";

$p_bulan = date('m');      
if (isset($_REQUEST["p_bulan"]))    
  $p_bulan = $_REQUEST["p_bulan"];    

$p_tahun = date('Y');      
if (isset($_REQUEST["p_tahun"]))    
  $p_tahun = $_REQUEST["p_tahun"];  

$tgl_awal = "$p_tahun-$p_bulan-01";

$date = new DateTime($tgl_awal);
$date->modify('+1 month');
$tgl_akhir = $date->format('Y-m-d');

// 1️⃣ Ambil list cabang dari data_cabang
$stmt = $pdo->prepare("SELECT db FROM data_cabang WHERE db_2 = :cabang");
$stmt->execute([':cabang' => $cabang]);
$list_cabang = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Siapkan placeholders untuk IN (...)
$placeholders = str_repeat('?,', count($list_cabang) - 1) . '?';

// 2️⃣ Query Penarikan (pola cepat)
$sql_penarikan = "
    SELECT TRIM(id_atm) id_atm, SUM(penarikan) AS penarikan FROM (
        SELECT id_atm, COUNT(record) AS penarikan
        FROM data_struk_atm_penarikan_crm
        WHERE cabang IN ($placeholders) AND tanggal >= ? AND tanggal < ?
        GROUP BY id_atm

        UNION ALL

        SELECT id_atm, COUNT(record) AS penarikan
        FROM data_struk_atm_penarikan
        WHERE cabang IN ($placeholders) AND tanggal >= ? AND tanggal < ?
        GROUP BY id_atm

        UNION ALL

        SELECT a.TID AS id_atm, COUNT(a.traceNumber) AS penarikan
        FROM tJalinWithdrawalV2 a
        JOIN tJalinHeaderV2 b ON a.processID = b.processID
        JOIN data_cabang c ON b.vendorCode = c.vendor
        WHERE c.db IN ($placeholders) AND a.transactionTime >= ? AND a.transactionTime < ?
        GROUP BY a.TID
    ) z
    GROUP BY TRIM(id_atm)
";

// Gabungkan semua parameter
$params = array_merge(
    $list_cabang, [$tgl_awal, $tgl_akhir],  // utk data_struk_atm_penarikan_crm
    $list_cabang, [$tgl_awal, $tgl_akhir],  // utk data_struk_atm_penarikan
    $list_cabang, [$tgl_awal, $tgl_akhir]   // utk tJalinWithdrawalV2
);

$stmt = $pdo->prepare($sql_penarikan);
$stmt->execute($params);
$penarikan_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3️⃣ Query Setoran (masih sama, tidak perlu ubah)
$sql_setoran = "
    SELECT TRIM(id_atm) id_atm, COUNT(record) AS setoran
    FROM data_struk_atm_setoran_crm
    WHERE cabang IN ($placeholders) AND tanggal >= ? AND tanggal < ?
    GROUP BY TRIM(id_atm)
";

$params_setoran = array_merge($list_cabang, [$tgl_awal, $tgl_akhir]);
$stmt2 = $pdo->prepare($sql_setoran);
$stmt2->execute($params_setoran);
$setoran_data = $stmt2->fetchAll(PDO::FETCH_ASSOC);

// 4️⃣ Merge Manual di PHP
$setoran_indexed = [];
foreach ($setoran_data as $row) {
    $setoran_indexed[$row['id_atm']] = $row['setoran'];
}

$final_result = [];
foreach ($penarikan_data as $row) {
    $id_atm = $row['id_atm'];
    $penarikan = $row['penarikan'];
    $setoran = isset($setoran_indexed[$id_atm]) ? $setoran_indexed[$id_atm] : 0;

    $final_result[] = [
        'id_atm' => $id_atm,
        'penarikan' => $penarikan,
        'setoran' => $setoran
    ];
}

$result = $final_result;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
 
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$spreadsheet->getActiveSheet()->getPageSetup()->setFitToPage(1)->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
 
// buat nama sheetnya
$sheet->setTitle('REKAP TRANSAKSI MESIN BY EJ');

// nama kolom dibaris pertama
$sheet->setCellValue('A1', 'REKAP TRANSAKSI MESIN BY EJ '.getBulanSingkat($p_bulan).' '.$p_tahun. ' Cabang '.$cabang);

$sheet->setCellValue('A3', 'No.');    
$sheet->setCellValue('B3', 'ID Mesin');    
$sheet->setCellValue('C3', 'Penarikan');    
$sheet->setCellValue('D3', 'Setoran');    
$sheet->setCellValue('E3', 'Total');    

$spreadsheet->getActiveSheet()->getStyle("A1")->getFont()->setBold( true )->setSize(16);
$spreadsheet->getActiveSheet()->getStyle("A3:E3")->getFont()->setBold( true );

$spreadsheet->getActiveSheet()->mergeCells("A1:E1");
$spreadsheet->getActiveSheet()->mergeCells("A2:E2");
$spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal('left');
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(10);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(10);
$styleArray = [
  'alignment' => [
      'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
      'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
  ]
];
$spreadsheet->getActiveSheet()->getRowDimension('1')->setRowHeight(30);
$spreadsheet->getActiveSheet()->getStyle('A3:E3')->applyFromArray($styleArray);


$styleArray = array(
  'borders' => array(
      'outline' => array(
          'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
          'color' => array('argb' => '0000'),
      ),
  ),
);

$spreadsheet->getActiveSheet()->getStyle('A3:E3')->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('A3:E3')->getAlignment()->setHorizontal('center');
$spreadsheet->getActiveSheet()->getStyle('A3:E3')->getAlignment()->setWrapText(true);

$spreadsheet->getActiveSheet()->getStyle('A3:E3')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF538DD5');

$r = 4;
$no = 1;
$sum_penarikan = 0;
$sum_setoran = 0;
$sum_jumlah = 0;
foreach($result as $row)
{

    $rs=$r;
    $styleArray = array(
      'borders' => array(
          'outline' => array(
              'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
              'color' => array('argb' => '0000'),
          ),
      ),
    );

    $spreadsheet->getActiveSheet()->getStyle('A'.$rs.':E'.$rs)->applyFromArray($styleArray);

    $spreadsheet->getActiveSheet()->getStyle('A'.$rs)->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('A'.$rs.':E'.$rs)->getAlignment()->setWrapText(true);

    $id_atm = $row['id_atm']; 
    $penarikan = $row['penarikan'];
    $setoran = $row['setoran'];
    $jumlah = ($penarikan+$setoran);

    $sheet->setCellValue('A'.$r, $no++);
    $sheet->setCellValue('B'.$r, $id_atm);
    $sheet->setCellValue('C'.$r, $penarikan);
    $sheet->setCellValue('D'.$r, $setoran);
    $sheet->setCellValue('E'.$r, $jumlah);

    $sum_setoran = $sum_setoran + $setoran;
    $sum_penarikan = $sum_penarikan + $penarikan;
    $sum_jumlah = $sum_jumlah + $jumlah;

    $r+=1;
}

$rs=$r+1;

$sheet->setCellValue('A'.$rs, 'GRAND TOTAL');
$sheet->setCellValue('C'.$rs, $sum_penarikan);
$sheet->setCellValue('D'.$rs, $sum_setoran);
$sheet->setCellValue('E'.$rs, $sum_jumlah);

$spreadsheet->getActiveSheet()->mergeCells("A$rs:B$rs");

$writer = new Xls($spreadsheet);
// set header agar file di download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Transfer-Encoding: Binary");
header('Content-disposition: attachment; filename="Rekap Transaksi Mesin By EJ Bulan '.getBulanSingkat($p_bulan).' '.$p_tahun.' Cabang '.$cabang.' '.date('His').'.xls"');
header('Cache-Control: max-age=0');
$writer->save("php://output");

