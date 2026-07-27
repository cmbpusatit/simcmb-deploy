<?php    
require_once("../../include/sessionchecker.php");    
require_once("../../include/mainconfig.php");     
require_once("../../include/common.php");   
require '../../include/PhpSpreadsheet/vendor/autoload.php';  

$s_user = $_SESSION[login];  

$p_tahun="";   
if (isset($_REQUEST["p_tahun"]))   
  $p_tahun=$_REQUEST["p_tahun"];   

$p_bulan="";   
if (isset($_REQUEST["p_bulan"]))   
  $p_bulan=$_REQUEST["p_bulan"];

$g_wh="(tanggal_data like '$p_tahun-$p_bulan%')";

$urut = $_REQUEST["urut"];     
$urutan = $_REQUEST["urutan"];   
$varbaris = $_REQUEST["varbaris"];     
$page = $_REQUEST["page"];   
$total = $_REQUEST["total"];

$kalender=CAL_GREGORIAN;
$hari=cal_days_in_month($kalender,$p_bulan,$p_tahun);
$min_hari=1;
$max_hari=date('d');
// $max_hari=$hari;

if(substr($p_bulan,0,1)=='0'){
  $p_bulan=substr($p_bulan,1,1);
}

$sql_tot = "select 
a.*,
(
  select
  FORMAT(ifnull(AVG(100-(aa.hf_pengelola+aa.hf_vendor_mesin+aa.cd_pengelola+aa.cash_out)),0),2)
  from
  rekap_sla_v aa
  WHERE
  aa.db_cabang=a.db_cabang and
  aa.cabang=a.nama_cabang and
  $g_wh
) in_service
from rpt_sla_harian a where a.tahun='$p_tahun' AND a.bulan='$p_bulan'";
$sql_tot.=" GROUP BY a.nama_cabang 
ORDER BY in_service DESC";   
$sql="select 
  a.*,
  (
    select
    FORMAT(ifnull(AVG(100-(aa.hf_pengelola+aa.hf_vendor_mesin+aa.cd_pengelola+aa.cash_out)),0),2)
    from
    rekap_sla_v aa
    WHERE
    aa.db_cabang=a.db_cabang and
    aa.cabang=a.nama_cabang and
    $g_wh
  ) in_service
  from rpt_sla_harian a where a.tahun='$p_tahun' AND a.bulan='$p_bulan'";
$sql.=" GROUP BY a.nama_cabang 
ORDER BY in_service DESC";

$result=mysqli_query($koneksi,$sql);  
$result_tot = mysqli_query($koneksi,$sql_tot);

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
 
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$spreadsheet->getActiveSheet()->getPageSetup()->setFitToPage(1)->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
 
// buat nama sheetnya
$sheet->setTitle('REKAP SLA HARIAN');

// $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
// $drawing->setName('Paid');
// $drawing->setDescription('Paid');
// $drawing->setPath('header_img.jpeg'); // put your path and image here
// $drawing->setCoordinates('A1');
// $drawing->setWidth(30)->setHeight(30);
// $drawing->setWorksheet($spreadsheet->getActiveSheet());

// nama kolom dibaris pertama
$sheet->setCellValue('A1', 'KINERJA SLA HARIAN CMB BULAN '.getBulanSingkat($p_bulan).' '.$p_tahun.' ( ESTIMASI )');
$sheet->setCellValue('A2', 'TANGGAL');

$tgl=1;
for ($i = 5; $i <= ($max_hari+4); $i++) {
  $y = ($i / 26);
  if ($y >= 1) {
      $y = intval($y);
      $ch=chr($y+64).chr($i-$y*26 + 65);
  } else {
      $ch=chr($i+65);
  }

  $sheet->setCellValue($ch.'2', $tgl);

  $tgl+=1;
}

$sheet->setCellValue('A3', 'Rank');    
$sheet->setCellValue('B3', 'Cabang & Service Point');    
$sheet->setCellValue('C3', 'Kepala Cabang & Kordinator');    
$sheet->setCellValue('D3', 'Jumlah ATM');    
$sheet->setCellValue('E3', 'Average');    
$sheet->setCellValue('F3', 'SLA Harian');    

$spreadsheet->getActiveSheet()->getStyle("A1")->getFont()->setBold( true )->setSize(16);
$spreadsheet->getActiveSheet()->getStyle("A2:".$ch."2")->getFont()->setBold( true );
$spreadsheet->getActiveSheet()->getStyle("A3:".$ch."3")->getFont()->setBold( true );

// $spreadsheet->getActiveSheet()->mergeCells("A1:D1");
$spreadsheet->getActiveSheet()->mergeCells("A2:E2");
$spreadsheet->getActiveSheet()->mergeCells("F3:".$ch."3");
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
// $spreadsheet->getActiveSheet()->getStyle('A1')->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('A2:'.$ch.'2')->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('A3:'.$ch.'3')->applyFromArray($styleArray);


$styleArray = array(
  'borders' => array(
      'outline' => array(
          'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
          'color' => array('argb' => '0000'),
      ),
  ),
);
// $array=array('A','B','C','D','E','F','G','H');
// foreach($array as $abj):
//   $spreadsheet->getActiveSheet()->getStyle(''.$abj.'2')->applyFromArray($styleArray);
//   $spreadsheet->getActiveSheet()->getStyle(''.$abj.'3')->applyFromArray($styleArray);
//   $spreadsheet->getActiveSheet()->getStyle(''.$abj.'2')->getAlignment()->setHorizontal('center');
//   $spreadsheet->getActiveSheet()->getStyle(''.$abj.'3')->getAlignment()->setHorizontal('center');
//   $spreadsheet->getActiveSheet()->getStyle(''.$abj.'2')->getAlignment()->setWrapText(true);
//   $spreadsheet->getActiveSheet()->getStyle(''.$abj.'3')->getAlignment()->setWrapText(true);
// endforeach;

$spreadsheet->getActiveSheet()->getStyle('A2:'.$ch.'2')->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('A3:'.$ch.'3')->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('A2:'.$ch.'2')->getAlignment()->setHorizontal('center');
$spreadsheet->getActiveSheet()->getStyle('A3:'.$ch.'3')->getAlignment()->setHorizontal('center');
$spreadsheet->getActiveSheet()->getStyle('A2:'.$ch.'2')->getAlignment()->setWrapText(true);
$spreadsheet->getActiveSheet()->getStyle('A3:'.$ch.'3')->getAlignment()->setWrapText(true);

$spreadsheet->getActiveSheet()->getStyle('A2:'.$ch.'2')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('808080');
$spreadsheet->getActiveSheet()->getStyle('A3:'.$ch.'3')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF538DD5');

$r = 4;
$no = 1;
$sum_id_atm=0;
while($row = mysqli_fetch_array($result))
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
    // foreach(range('A',$ch) as $abj):
    //   $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->applyFromArray($styleArray);
    //   if($abj!==$ch){
    //     $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->getAlignment()->setHorizontal('center');
    //   }
    //   $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->getAlignment()->setWrapText(true);
    // endforeach;

    $spreadsheet->getActiveSheet()->getStyle('A'.$rs.':'.$ch.$rs)->applyFromArray($styleArray);
    // if($abj!==$ch){
    //   $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs)->getAlignment()->setHorizontal('center');
    // }

    $spreadsheet->getActiveSheet()->getStyle('A'.$rs)->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('D'.$rs)->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('E'.$rs)->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('A'.$rs.':'.$ch.$rs)->getAlignment()->setWrapText(true);

    $db_cabang=$row['db_cabang'];
    $nama_cabang=$row['cabang'];
    $c_id_atm=$row['jumlah_atm'];
    $sum_id_atm=$sum_id_atm+$c_id_atm;

    $sum_jml=$row['in_service'];  

    $kacab=$row['kacab'];

    $sheet->setCellValue('A'.$r, $no++);
    $sheet->setCellValue('B'.$r, $row['vendor']);
    $sheet->setCellValue('C'.$r, $kacab);
    $sheet->setCellValue('D'.$r, $c_id_atm);
    $sheet->setCellValue('E'.$r, number_format($sum_jml,2));

    $sum_jml=0;
    for($i=$min;$i<=$max;$i++){
      $tanggal="$p_tahun-$p_bulan-$i";
      $tgl2="tgl_".sprintf("%02s", $i);
      $jml = $row[$tgl2];  
      if($jml==0)
        $jml=null;
      $jml2 = GetValue("data_sla","ifnull(AVG(100-(hf_pengelola+hf_vendor_mesin+cd_pengelola+cash_out)),0)","tanggal_data='$tanggal' and id_atm in (select id_atm from db_wilayah_mesin_2021_v group by id_atm)");  
      $sum_jml=$sum_jml+$jml;

      // $y2 = ($i / 26);
      // if ($y2 >= 1) {
      //     $y2 = intval($y2);
      //     $ch2=chr($y2+64).chr($i-$y2*26 + 65);
      // } else {
      //     $ch2=chr($i+65);
      // }
    
      // $sheet->setCellValue($ch2.$r, number_format($jml,2));

    }

    // $spreadsheet->getActiveSheet()->getStyle('C'.$r.'')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF7CFC00');

    $r+=1;
}

$rs=$r+1;

// $spreadsheet->getActiveSheet()->getStyle('A'.$rs.'')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF7CFC00');
// $sheet->setCellValue('B'.$rs, 'EJ Lengkap');
// $spreadsheet->getActiveSheet()->getStyle("B".$rs."")->getFont()->setBold( true );

$writer = new Xls($spreadsheet);
// set header agar file di download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Transfer-Encoding: Binary");
header('Content-disposition: attachment; filename="Rekap_SLA_Harian_'.$p_tahun.'-'.$p_bulan.'.xls"');
header('Cache-Control: max-age=0');
$writer->save("php://output");

?>  

