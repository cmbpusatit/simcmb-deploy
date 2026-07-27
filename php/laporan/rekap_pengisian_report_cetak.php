<?php    
require_once("../../include/sessionchecker.php");  
// require_once("../../include/include/db_functions.php");     
require_once("../../include/mainconfig.php");     
require_once("../../include/common.php");   
require '../../include/PhpSpreadsheet/vendor/autoload.php';  
// require_once("../../include/include/getheader.php");  

$s_user = $_SESSION['login'];  

$cabang ="cmb_bandung||BANDUNG||Vendor-CAKBDG";   
if (isset($_REQUEST["cabang"]))   
  $cabang=$_REQUEST["cabang"];

$tanggal_awal =date("Y-m-d");    
if (isset($_REQUEST["p_tanggal_awal"]))   
  $tanggal_awal=$_REQUEST["p_tanggal_awal"];      

$tanggal_akhir =date("Y-m-d");    
if (isset($_REQUEST["p_tanggal_akhir"]))   
  $tanggal_akhir=$_REQUEST["p_tanggal_akhir"];    

$sum_pengisian=0;
$sum_total_team=0;

$q="select nama_cabang,db_cabang,vendor from database_cabang_2021_v where db_cabang like 'cmb%' order by nama_cabang asc";
$result=mysqli_query($koneksi,$q);    

$begin = new DateTime(date('Y-m-d',strtotime($tanggal_awal)));
$end = new DateTime(date('Y-m-d',strtotime($tanggal_akhir. "+1 days")));

$interval = DateInterval::createFromDateString('1 day');
$period = new DatePeriod($begin, $interval, $end);

$cabange=explode('||',$cabang);
$nama_cabang=str_replace('_',' ',$cabange[1]);
$db_cabang=$cabange[0];
$vendor_cabang=$cabange[2];

if($db_cabang=='cmb_jatinegara' || $db_cabang=='cmb_jaksel' || $db_cabang=='cmb_surabaya'){
  $wh="$db_cabang.get_vendor(a.id_atm) ='$vendor_cabang'";
}else{
  $wh="1=1";
}

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
 
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$spreadsheet->getActiveSheet()->getPageSetup()->setFitToPage(1)->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
 
// buat nama sheetnya
$sheet->setTitle('CMB');

// nama kolom dibaris pertama
$sheet->setCellValue('A1', 'LAPORAN PENGISIAN CABANG PT. CAKRAWALA MITRA BERSAMA');
$sheet->setCellValue('A4', 'PERIODE : '.get_tanggal_text($tanggal_awal).' s/d '.get_tanggal_text($tanggal_akhir));    
$sheet->setCellValue('A5', 'NO');    
$sheet->setCellValue('B5', 'CABANG');    
$sheet->setCellValue('C5', 'TANGGAL');    
$sheet->setCellValue('D5', 'PENGISIAN');    
$sheet->setCellValue('E5', 'TOTAL TEAM');    
$sheet->setCellValue('F5', 'KETERANGAN');

$spreadsheet->getActiveSheet()->getStyle("A1")->getFont()->setBold( true );
$spreadsheet->getActiveSheet()->getStyle("A4")->getFont()->setBold( true );
$spreadsheet->getActiveSheet()->getStyle("A5:F5")->getFont()->setBold( true );

$spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal('center');
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(40);
$spreadsheet->getActiveSheet()->mergeCells('A1:F1');

$styleArray = array(
  'borders' => array(
      'outline' => array(
          'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
          'color' => array('argb' => '0000'),
      ),
  ),
);
$array=array('A','B','C','D','E','F');
foreach($array as $abj):
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.'5')->applyFromArray($styleArray);
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.'5')->getAlignment()->setHorizontal('center');
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.'5')->getAlignment()->setWrapText(true);
endforeach;

$spreadsheet->getActiveSheet()->getStyle('A5:F5')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF538DD5');

$r = 6;
$no = 1;
foreach ($period as $dt) :

  $tgl=$dt->format("Y-m-d");

  $q_ret_isi="select id_atm from $db_cabang.data_schedule_daily_v_2022 a where a.realisasi_tanggal ='$tgl' and $wh";

  $pengisian=GetValue("($q_ret_isi) AA","COUNT(DISTINCT id_atm)","1=1");
  $team_cr=GetValue("(select realisasi_petugas from $db_cabang.data_schedule_daily_v_2022 a where a.realisasi_tanggal ='$tgl' and $wh and realisasi_petugas is not null group by realisasi_petugas) AA","COUNT(1)","1=1");

  $arr_cab_cit=array('JAKARTA SELATAN','JATINEGARA');
  $team_cr=$team_cr;;
  if (date('D', strtotime($tgl)) !== 'Sun' && date('D', strtotime($tgl)) !== 'Sat') {
    // $spreadsheet->getActiveSheet()->getStyle('C'.$r)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFFFFF');
    if(in_array($nama_cabang,$arr_cab_cit)){
      $team_cit=1;
    }
  }else{
    $spreadsheet->getActiveSheet()->getStyle('C'.$r)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFFF0000');
    $team_cit=0;
  }

  $keterangan="$team_cr Team CR";
  if($team_cit > 0){
    $keterangan.=" + $team_cit Team CIT";
  }

  $total_team=($team_cr+$team_cit);

  $sum_pengisian=$sum_pengisian+$pengisian;
  $sum_total_team=$sum_total_team+$total_team;

  $rs=$r;
  $styleArray = array(
    'borders' => array(
        'outline' => array(
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
            'color' => array('argb' => '0000'),
        ),
    ),
  );
  $array=array('A','B','C','D','E','F');
  foreach($array as $abj):
    $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->applyFromArray($styleArray);
    if($abj!=='F'){
      $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->getAlignment()->setHorizontal('center');
    }
    $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->getAlignment()->setWrapText(true);
  endforeach;

  $sheet->setCellValue('A'.$r, $no);
  $sheet->setCellValue('B'.$r, $nama_cabang);
  $sheet->setCellValue('C'.$r, $tgl);
  $sheet->setCellValue('D'.$r, $pengisian);
  $sheet->setCellValue('E'.$r, $total_team);
  $sheet->setCellValue('F'.$r, $keterangan);
  $r+=1;

  $no++;

endforeach;
$rs=$r;
$sheet->setCellValue('A'.$rs.'', 'TOTAL');
$sheet->setCellValue('D'.$rs.'', $sum_pengisian);
$sheet->setCellValue('E'.$rs.'', $sum_total_team);
$sheet->setCellValue('F'.$rs.'', '');

$styleArray = array(
  'borders' => array(
      'outline' => array(
          'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
          'color' => array('argb' => '0000'),
      ),
  ),
);
$array=array('A','B','C','D','E','F');
foreach($array as $abj):
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->applyFromArray($styleArray);
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->getAlignment()->setHorizontal('center');
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->getAlignment()->setWrapText(true);
endforeach;
$spreadsheet->getActiveSheet()->getStyle('A'.$rs.':F'.$rs.'')->getFont()->setBold( true );
$spreadsheet->getActiveSheet()->mergeCells('A'.$rs.':C'.$rs.'');


$writer = new Xls($spreadsheet);
// set header agar file di download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Transfer-Encoding: Binary");
header('Content-disposition: attachment; filename="Laporan_Pengisian_Cabang_'.$tanggal_awal.'_'.$tanggal_akhir.' Exported On '.date('YmdHis').'.xls"');
header('Cache-Control: max-age=0');
$writer->save("php://output");

?>  

