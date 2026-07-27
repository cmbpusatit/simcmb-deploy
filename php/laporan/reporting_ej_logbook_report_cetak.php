<?php    
require_once("../../include/sessionchecker.php");  
// require_once("../../include/include/db_functions.php");     
require_once("../../include/mainconfig.php");     
require_once("../../include/common.php");   
require '../../include/PhpSpreadsheet/vendor/autoload.php';  
// require_once("../../include/include/getheader.php");  

$s_user = $_SESSION['login'];  
$cabang="";   
if (isset($_REQUEST["cabang"]))   
  $cabang=$_REQUEST["cabang"];   
$urut = $_REQUEST["urut"];     
$urutan = $_REQUEST["urutan"];   
$varbaris = $_REQUEST["varbaris"];     
$page = $_REQUEST["page"];   
$total = $_REQUEST["total"];

$sql="SELECT a.* FROM rpt_logbook_ej a WHERE cabang='$cabang' ORDER BY $urut $urutan LIMIT ".(int)$page*(int)$varbaris.",$varbaris";   
$result=mysqli_query($koneksi,$sql);  
$sql_tot = "SELECT a.* FROM rpt_logbook_ej a WHERE cabang='$cabang'" ;    
$result_tot = mysqli_query($koneksi,$sql_tot);

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
 
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$spreadsheet->getActiveSheet()->getPageSetup()->setFitToPage(1)->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
 
// buat nama sheetnya
$sheet->setTitle('CMB');

$drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
$drawing->setName('Paid');
$drawing->setDescription('Paid');
$drawing->setPath('header_img.jpeg'); // put your path and image here
$drawing->setCoordinates('A1');
$drawing->setWidth(30)->setHeight(30);
$drawing->setWorksheet($spreadsheet->getActiveSheet());

// nama kolom dibaris pertama
$sheet->setCellValue('A1', 'LOOK BOOK PENGAMBILAN EJ PT. CAKRAWALA MITRA BERSAMA');
$sheet->setCellValue('A2', 'NO');    
$sheet->setCellValue('B2', 'TGL');    
$sheet->setCellValue('C2', 'ID ATM');    
$sheet->setCellValue('D2', 'LOKASI');    
$sheet->setCellValue('E2', 'REVISI');    
$sheet->setCellValue('H2', 'KETERANGAN');    
$sheet->setCellValue('E3', 'LENGKAP');    
$sheet->setCellValue('F3', 'TIDAK LENGKAP');    
$sheet->setCellValue('G3', 'TIDAK ADA');    

$spreadsheet->getActiveSheet()->getStyle("A1")->getFont()->setBold( true );
$spreadsheet->getActiveSheet()->getStyle("A2:H2")->getFont()->setBold( true );
$spreadsheet->getActiveSheet()->getStyle("E3:G3")->getFont()->setBold( true );

$spreadsheet->getActiveSheet()->mergeCells("A1:H1");
$spreadsheet->getActiveSheet()->mergeCells("E2:G2");
$spreadsheet->getActiveSheet()->mergeCells("A2:A3");
$spreadsheet->getActiveSheet()->mergeCells("B2:B3");
$spreadsheet->getActiveSheet()->mergeCells("C2:C3");
$spreadsheet->getActiveSheet()->mergeCells("D2:D3");
$spreadsheet->getActiveSheet()->mergeCells("H2:H3");
$spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal('center');
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(15);
$styleArray = [
  'alignment' => [
      'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
      'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
  ]
];
$spreadsheet->getActiveSheet()->getRowDimension('1')->setRowHeight(30);
$spreadsheet->getActiveSheet()->getStyle('A1')->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('A2:H2')->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('E3:G3')->applyFromArray($styleArray);


$styleArray = array(
  'borders' => array(
      'outline' => array(
          'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
          'color' => array('argb' => '0000'),
      ),
  ),
);
$array=array('A','B','C','D','E','F','G','H');
foreach($array as $abj):
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.'2')->applyFromArray($styleArray);
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.'3')->applyFromArray($styleArray);
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.'2')->getAlignment()->setHorizontal('center');
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.'3')->getAlignment()->setHorizontal('center');
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.'2')->getAlignment()->setWrapText(true);
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.'3')->getAlignment()->setWrapText(true);
endforeach;

$spreadsheet->getActiveSheet()->getStyle('A2:H2')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF538DD5');
$spreadsheet->getActiveSheet()->getStyle('A3:H3')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF538DD5');

$r = 4;
$no = 1;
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
    $array=array('A','B','C','D','E','F','G','H');
    foreach($array as $abj):
      $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->applyFromArray($styleArray);
      if($abj!=='H'){
        $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->getAlignment()->setHorizontal('center');
      }
      $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->getAlignment()->setWrapText(true);
    endforeach;

    $lengkap="";
    if($record['lengkap']=='Y')
      $lengkap='✓';

    $tidak_lengkap="";
    if($record['tidak_lengkap']=='Y')
      $tidak_lengkap='✓';

    $tidak_ada="";
    if($record['tidak_ada']=='Y')
      $tidak_ada='✓';

    $sheet->setCellValue('A'.$r, $no++);
    $sheet->setCellValue('B'.$r, get_tanggal_text($record['tanggal']));
    $sheet->setCellValue('C'.$r, $record['id_atm']);
    $sheet->setCellValue('D'.$r, $record['lokasi']);
    $sheet->setCellValue('E'.$r, $lengkap);
    $sheet->setCellValue('F'.$r, $tidak_lengkap);
    $sheet->setCellValue('G'.$r, $tidak_ada);
    $sheet->setCellValue('H'.$r, $record['keterangan']);

    $spreadsheet->getActiveSheet()->getStyle('C'.$r.'')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF7CFC00');

    $r+=1;
}

$rs=$r+1;

$spreadsheet->getActiveSheet()->getStyle('A'.$rs.'')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF7CFC00');
$sheet->setCellValue('B'.$rs, 'EJ Lengkap');
$spreadsheet->getActiveSheet()->getStyle("B".$rs."")->getFont()->setBold( true );

$writer = new Xls($spreadsheet);
// set header agar file di download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Transfer-Encoding: Binary");
header('Content-disposition: attachment; filename="Laporan_EJ_Logbook_'.str_replace(" ","_",$cabang).'.xls"');
header('Cache-Control: max-age=0');
$writer->save("php://output");

?>  

