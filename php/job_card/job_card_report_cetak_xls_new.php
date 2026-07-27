<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/mainconfig.php");     
require_once("../../include/common.php");   
require '../../include/PhpSpreadsheet/vendor/autoload.php';  

function menit($awal,$timestamp)
{
    $selisih = strtotime($awal) - strtotime($timestamp);
    if(strtotime($timestamp) > strtotime($awal)){
      $timestamp=strtotime('24:00:00')-strtotime($timestamp);
      $awal=strtotime($awal)-strtotime('00:00:01');
      $selisih=$awal+$timestamp;
    }
    $detik = $selisih ;
    $menit = round($selisih / 60 );
    $jam = round($selisih / 3600 );
    $hari = round($selisih / 86400 );
    $minggu = round($selisih / 604800 );
    $bulan = round($selisih / 2419200 );
    $tahun = round($selisih / 29030400 );
    if ($detik <= 60) {
        $waktu = $detik.' detik';
    } else if ($menit <= 60) {
        $waktu = $menit.' menit';
    } else if ($jam <= 24) {
        $waktu = $jam.' jam';
    } else if ($hari <= 7) {
        $waktu = $hari.' hari';
    } else{
      $waktu="";
    }
    return $waktu;
}

$s_user = $_SESSION['login'];  
$tanggal ="";   
if (isset($_REQUEST["tanggal"]))   
  $tanggal=$_REQUEST["tanggal"];   
$tanggal_akhir ="";   
if (isset($_REQUEST["tanggal_akhir"]))   
  $tanggal_akhir=$_REQUEST["tanggal_akhir"];   
$pegawai ="";   
if (isset($_REQUEST["pegawai"]))   
  $pegawai=$_REQUEST["pegawai"];   
$vendor ="";   
if (isset($_REQUEST["vendor"]))   
  $vendor=$_REQUEST["vendor"];   
$urut = $_REQUEST["urut"];     
$urutan = $_REQUEST["urutan"];   
$varbaris = $_REQUEST["varbaris"];     
$page = $_REQUEST["page"];   
$total = $_REQUEST["total"];


$title_vdr = 'Pusat';


$sql="SELECT * FROM job_card  where (tanggal between '$tanggal' and '$tanggal_akhir')";     
if($pegawai!==""){
  $sql.=" and petugas_flm='$pegawai'";
}
$sql.=" order by tanggal asc";

$result=mysqli_query($koneksi,$sql);  

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
 
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$spreadsheet->getActiveSheet()->getPageSetup()->setFitToPage(1)->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
 
// buat nama sheetnya
$sheet->setTitle("JOB CARD");

// nama kolom dibaris pertama
$sheet->setCellValue('A1', 'JOB CARD DIGITAL PT. CAKRAWALA MITRA BERSAMA '.$tanggal.' s/d '.$tanggal_akhir);
$sheet->setCellValue('A2', 'NO');    
$sheet->setCellValue('B2', 'TANGGAL');    
$sheet->setCellValue('C2', 'NAMA PETUGAS');    
$sheet->setCellValue('D2', 'ID ATM');    
$sheet->setCellValue('E2', 'LOKASI');    
$sheet->setCellValue('F2', 'VENDOR');    
$sheet->setCellValue('G2', 'KEGIATAN');    
$sheet->setCellValue('H2', 'START KEGIATAN');    
$sheet->setCellValue('I2', 'JAM PENGERJAAN');    
$sheet->setCellValue('J2', 'JAM SELESAI');    
$sheet->setCellValue('K2', 'DURASI');    
$sheet->setCellValue('L2', 'SECURITY');    
$sheet->setCellValue('M2', 'KETERANGAN');    

$spreadsheet->getActiveSheet()->getStyle("A1")->getFont()->setBold( true );
$spreadsheet->getActiveSheet()->getStyle("A2:M2")->getFont()->setBold( true );

$spreadsheet->getActiveSheet()->mergeCells("A1:M1");
$spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal('center');
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('K')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('L')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('M')->setWidth(25);
$styleArray = [
  'alignment' => [
      'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
      'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
  ]
];
$spreadsheet->getActiveSheet()->getRowDimension('1')->setRowHeight(30);
$spreadsheet->getActiveSheet()->getStyle('A1')->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('A2:M2')->applyFromArray($styleArray);


$styleArray = array(
  'borders' => array(
      'outline' => array(
          'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
          'color' => array('argb' => '0000'),
      ),
  ),
);

$array=array('A','B','C','D','E','F','G','H','I','J','K','L','M');
foreach($array as $abj):
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.'2')->applyFromArray($styleArray);
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.'2')->getAlignment()->setHorizontal('center');
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.'2')->getAlignment()->setWrapText(true);
endforeach;

$spreadsheet->getActiveSheet()->getStyle('A2:M2')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF538DD5');

$r = 3;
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
    $array=array('A','B','C','D','E','F','G','H','I','J','K','L','M');
    foreach($array as $abj):
      $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->applyFromArray($styleArray);
      if($abj!=='M'){
        $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->getAlignment()->setHorizontal('center');
      }
      $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->getAlignment()->setWrapText(true);
    endforeach;

    $sp=$record['start_problem'];
    $js=$record['jam_selesai'];
    $menit=menit($js,$sp);

    $sel="$menit";

    $db_2 = GetValue("data_cabang","db_2","vendor='".$record['vendor']."'");

    $sheet->setCellValue('A'.$r, $no++);
    $sheet->setCellValue('B'.$r, $record['tanggal']);
    $sheet->setCellValue('C'.$r, GetValue("data_pegawai","nama_pegawai","id_pegawai='".$record['petugas_flm']."'"));
    $sheet->setCellValue('D'.$r, $record['id_atm']);
    $sheet->setCellValue('E'.$r, GetValue("$db_2.data_mesin","lokasi","id_atm='".$record['id_atm']."'"));
    $sheet->setCellValue('F'.$r, $record['vendor']);
    $sheet->setCellValue('G'.$r, $record['problem']);
    $sheet->setCellValue('H'.$r, $record['start_problem']);
    $sheet->setCellValue('I'.$r, $record['jam_mulai']);
    $sheet->setCellValue('J'.$r, $record['jam_selesai']);
    $sheet->setCellValue('K'.$r, $sel);
    $sheet->setCellValue('L'.$r, $record['security']);
    $sheet->setCellValue('M'.$r, $record['keterangan']);

    $spreadsheet->getActiveSheet()->getStyle('C'.$r.'')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF7CFC00');

    $r+=1;
}

$rs=$r+1;

$writer = new Xls($spreadsheet);
// set header agar file di download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Transfer-Encoding: Binary");
header("Content-disposition: attachment; filename=Job Card ".$title_vdr." ".$tanggal." sd ".$tanggal_akhir." Exported On ".date('YmdHis').".xls");
header('Cache-Control: max-age=0');
$writer->save("php://output");
