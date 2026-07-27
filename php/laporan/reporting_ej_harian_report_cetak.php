<?php    
require_once("../../include/sessionchecker.php");  
// require_once("../../include/include/db_functions.php");     
require_once("../../include/mainconfig.php");     
require_once("../../include/common.php");   
require '../../include/PhpSpreadsheet/vendor/autoload.php';  
// require_once("../../include/include/getheader.php");  

$s_user = $_SESSION[login];  
$tanggal_isi =date('Y-m-d');   
if (isset($_REQUEST["tanggal_isi"]))   
  $tanggal_isi=$_REQUEST["tanggal_isi"];   
$urut = $_REQUEST["urut"];     
$urutan = $_REQUEST["urutan"];   
$varbaris = $_REQUEST["varbaris"];     
$page = $_REQUEST["page"];   
$total = $_REQUEST["total"];

$sql="SELECT a.nama_cabang,b.id id,b.kirim_ej kirim_ej,b.download download,b.upload upload,b.tgl_jam_kirim tgl_jam_kirim,ifnull(b.total_isi,0) total_isi,ifnull(b.ej_komplit,0) ej_komplit,ifnull(b.ej_pending,0) ej_pending,b.keterangan keterangan FROM data_cabang a join rpt_harian_ej b on a.db=b.cabang where a.status_rbc='Y' and (a.nama_cabang!='Bontang' and a.nama_cabang!='Banjarmasin') and b.tanggal='$tanggal_isi' ORDER BY $urut $urutan LIMIT ".(int)$page*(int)$varbaris.",$varbaris";   
$result=mysqli_query($koneksi,$sql);  
$sql_tot = "SELECT a.nama_cabang,b.id id,b.kirim_ej kirim_ej,b.download download,b.upload upload,b.tgl_jam_kirim tgl_jam_kirim,ifnull(b.total_isi,0) total_isi,ifnull(b.ej_komplit,0) ej_komplit,ifnull(b.ej_pending,0) ej_pending,b.keterangan keterangan FROM data_cabang a join rpt_harian_ej b on a.db=b.cabang where a.status_rbc='Y' and (a.nama_cabang!='Bontang' and a.nama_cabang!='Banjarmasin') and b.tanggal='$tanggal_isi'" ;    
$result_tot = mysqli_query($koneksi,$sql_tot);

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
 
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$spreadsheet->getActiveSheet()->getPageSetup()->setFitToPage(1)->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
 
// buat nama sheetnya
$sheet->setTitle('CMB');

// nama kolom dibaris pertama
$sheet->setCellValue('A1', 'LAPORAN DATA EJ CABANG PT. CAKRAWALA MITRA BERSAMA');
$sheet->setCellValue('A4', 'PENGISIAN TANGGAL : '.get_tanggal_text($tanggal_isi));    
$sheet->setCellValue('A5', 'NO');    
$sheet->setCellValue('B5', 'CABANG');    
$sheet->setCellValue('C5', 'PENGIRIMAN DATA EJ');    
$sheet->setCellValue('D5', 'PROSES');    
$sheet->setCellValue('F5', 'TGL & JAM PENGIRIMAN');    
$sheet->setCellValue('G5', 'TOTAL ISI');    
$sheet->setCellValue('H5', 'EJ KOMPLIT');    
$sheet->setCellValue('I5', 'EJ PENDING');    
$sheet->setCellValue('J5', 'KETERANGAN');    
$sheet->setCellValue('D6', 'DOWNLOAD');    
$sheet->setCellValue('E6', 'UPLOAD');    

$spreadsheet->getActiveSheet()->getStyle("A1")->getFont()->setBold( true );
$spreadsheet->getActiveSheet()->getStyle("A4")->getFont()->setBold( true );
$spreadsheet->getActiveSheet()->getStyle("A5:J5")->getFont()->setBold( true );
$spreadsheet->getActiveSheet()->getStyle("D6:E6")->getFont()->setBold( true );

$spreadsheet->getActiveSheet()->mergeCells("A1:J1");
$spreadsheet->getActiveSheet()->mergeCells("D5:E5");
$spreadsheet->getActiveSheet()->mergeCells("A5:A6");
$spreadsheet->getActiveSheet()->mergeCells("B5:B6");
$spreadsheet->getActiveSheet()->mergeCells("C5:C6");
$spreadsheet->getActiveSheet()->mergeCells("F5:F6");
$spreadsheet->getActiveSheet()->mergeCells("G5:G6");
$spreadsheet->getActiveSheet()->mergeCells("H5:H6");
$spreadsheet->getActiveSheet()->mergeCells("I5:I6");
$spreadsheet->getActiveSheet()->mergeCells("J5:J6");
$spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal('center');
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(40);

$styleArray = array(
  'borders' => array(
      'outline' => array(
          'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
          'color' => array('argb' => '0000'),
      ),
  ),
);
$array=array('A','B','C','D','E','F','G','H','I','J');
foreach($array as $abj):
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.'5')->applyFromArray($styleArray);
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.'6')->applyFromArray($styleArray);
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.'5')->getAlignment()->setHorizontal('center');
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.'6')->getAlignment()->setHorizontal('center');
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.'5')->getAlignment()->setWrapText(true);
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.'6')->getAlignment()->setWrapText(true);
endforeach;

$spreadsheet->getActiveSheet()->getStyle('A5:J5')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF7CFC00');
$spreadsheet->getActiveSheet()->getStyle('A6:J6')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF7CFC00');

$r = 7;
$no = 1;
$total_isi=0;   
$total_ek=0;   
$total_ep=0;   
while($record = mysqli_fetch_array($result))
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
    $array=array('A','B','C','D','E','F','G','H','I','J');
    foreach($array as $abj):
      $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->applyFromArray($styleArray);
      if($abj!=='J'){
        $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->getAlignment()->setHorizontal('center');
      }
      $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->getAlignment()->setWrapText(true);
    endforeach;

    $kirim_ej="";
    if($record[kirim_ej]=='Y')
      $kirim_ej='✓';
    
    $download="";
    if($record[download]=='Y')
      $download='✓';

    $upload="";
    if($record[upload]=='Y')
      $upload='✓';

    $sheet->setCellValue('A'.$r, $no++);
    $sheet->setCellValue('B'.$r, $record['nama_cabang']);
    $sheet->setCellValue('C'.$r, $kirim_ej);
    $sheet->setCellValue('D'.$r, $download);
    $sheet->setCellValue('E'.$r, $upload);
    $sheet->setCellValue('F'.$r, $record['tgl_jam_kirim']);
    $sheet->setCellValue('G'.$r, $record['total_isi']);
    $sheet->setCellValue('H'.$r, $record['ej_komplit']);
    $sheet->setCellValue('I'.$r, $record['ej_pending']);
    $sheet->setCellValue('J'.$r, $record['keterangan']);
    $r+=1;
    $total_isi=$total_isi+$record['total_isi'];
    $total_ek=$total_ek+$record['ej_komplit'];
    $total_ep=$total_ep+$record['ej_pending'];
}

$rs=$r;
$sheet->setCellValue('A'.$rs.'', 'TOTAL');
$sheet->setCellValue('G'.$rs.'', $total_isi);
$sheet->setCellValue('H'.$rs.'', $total_ek);
$sheet->setCellValue('I'.$rs.'', $total_ep);

$styleArray = array(
  'borders' => array(
      'outline' => array(
          'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
          'color' => array('argb' => '0000'),
      ),
  ),
);
$array=array('A','B','C','D','E','F','G','H','I','J');
foreach($array as $abj):
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->applyFromArray($styleArray);
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->getAlignment()->setHorizontal('center');
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->getAlignment()->setWrapText(true);
endforeach;
$spreadsheet->getActiveSheet()->getStyle('A'.$rs.':J'.$rs.'')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF7CFC00');
$spreadsheet->getActiveSheet()->getStyle('A'.$rs.':J'.$rs.'')->getFont()->setBold( true );
$spreadsheet->getActiveSheet()->mergeCells('A'.$rs.':F'.$rs.'');


$writer = new Xls($spreadsheet);
// set header agar file di download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Transfer-Encoding: Binary");
header('Content-disposition: attachment; filename="Laporan_EJ_Harian_'.str_replace(" ","_",get_tanggal_text($tanggal_isi)).'.xls"');
header('Cache-Control: max-age=0');
$writer->save("php://output");

?>  

