<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/mainconfig.php");     
require_once("../../include/common.php");   
require '../../include/PhpSpreadsheet/vendor/autoload.php';  

$s_user = $_SESSION['login'];  
OpenDb();   

$id_proses ="";   
if (isset($_REQUEST["id_proses"]))   
  $id_proses=$_REQUEST["id_proses"];      

$urut = $_REQUEST["urut"];     
$urutan = $_REQUEST["urutan"];   
$varbaris = $_REQUEST["varbaris"];     
$page = $_REQUEST["page"];   
$total = $_REQUEST["total"];


$start_record = GetValue_New($koneksi,"data_struk_atm_ej_recon","penarikan_start","id_proses='$id_proses'");
$end_record = GetValue_New($koneksi,"data_struk_atm_ej_recon","penarikan_end","id_proses='$id_proses'");
$tanggal_isi = GetValue_New($koneksi,"data_struk_atm_ej_recon","pengisian_waktu","id_proses='$id_proses'");
$tanggal_ej = GetValue_New($koneksi,"data_struk_atm_ej_recon","tanggal_ej","id_proses='$id_proses'");

$sql="SELECT * FROM data_struk_atm_penarikan where id_proses='$id_proses' and (waktu between '$start_record' and '$end_record') order by waktu";
$result=mysqli_query($koneksi,$sql);
$row_data=mysqli_fetch_array($result);

$db = GetValue_New($koneksi,"(select db_2 from data_cabang where db='".$row_data['cabang']."') a","a.db_2","1=1");

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
 
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$spreadsheet->getActiveSheet()->getPageSetup()->setFitToPage(1)->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
 
// buat nama sheetnya
$sheet->setTitle("PENARIKAN");

// nama kolom dibaris pertama
$sheet->setCellValue('A1', 'PENARIKAN '.$row_data['id_atm'].' PERIODE '.date('Y-m-d',strtotime($start_record)).' s/d '.date('Y-m-d',strtotime($end_record)));
$sheet->setCellValue('A2', 'NO');    
$sheet->setCellValue('B2', 'ID MESIN');    
$sheet->setCellValue('C2', 'TGL & JAM');    
$sheet->setCellValue('D2', 'JENIS TRX');    
$sheet->setCellValue('E2', 'TRACE');    
$sheet->setCellValue('F2', 'URUT');    
$sheet->setCellValue('G2', 'RESI');    
$sheet->setCellValue('H2', 'JUMLAH');    

$spreadsheet->getActiveSheet()->getStyle("A1")->getFont()->setBold( true );
$spreadsheet->getActiveSheet()->getStyle("A2:H2")->getFont()->setBold( true );

$spreadsheet->getActiveSheet()->mergeCells("A1:H1");
$spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal('center');
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(12);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(12);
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
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.'2')->getAlignment()->setHorizontal('center');
  $spreadsheet->getActiveSheet()->getStyle(''.$abj.'2')->getAlignment()->setWrapText(true);
endforeach;

$spreadsheet->getActiveSheet()->getStyle('A2:H2')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF538DD5');

$r = 3;
$no = 1;
$jml=0;

// echo $sql;
// die;
while($record = mysqli_fetch_array($result))
{

    $sheet->setCellValue('A'.$r, $no++);
    $sheet->setCellValue('B'.$r, $record['id_atm']);
    $sheet->setCellValue('C'.$r, $record['waktu']);
    $sheet->setCellValue('D'.$r, $record['remark']);
    $sheet->setCellValue('E'.$r, $record['trace']);
    $sheet->setCellValue('F'.$r, $record['urut']);
    $sheet->setCellValue('G'.$r, $record['record']);
    $sheet->setCellValue('H'.$r, $record['nominal_penarikan']);

    $sheet->getStyle('H'.$r)->getNumberFormat()->setFormatCode('#,##0.00');

    $jml=$jml+$record['nominal_penarikan'];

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
      $spreadsheet->getActiveSheet()->getStyle(''.$abj.$r)->applyFromArray($styleArray);
      if($abj!=='H')
      {
        $spreadsheet->getActiveSheet()->getStyle(''.$abj.$r)->getAlignment()->setHorizontal('center');
      }
      $spreadsheet->getActiveSheet()->getStyle(''.$abj.$r)->getAlignment()->setWrapText(true);
    endforeach;

    // $spreadsheet->getActiveSheet()->getStyle('C'.$r.'')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF7CFC00');

    $r+=1;
}

$rs=$r; #jml penarikan
$rs1=$r+1; #jml pengisian
$rs2=$r+2; #sisa uang
$rs3=$r+3; #fisik CPC
$rs4=$r+4; #selisih

$spreadsheet->getActiveSheet()->getStyle('H'.$rs.':H'.$rs4)->getNumberFormat()->setFormatCode('#,##0.00');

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
    $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs.':'.$abj.$rs4.'')->applyFromArray($styleArray);
    if($abj!=='H')
    {
        $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs.':'.$abj.$rs4.'')->getAlignment()->setHorizontal('center');
    }
    $spreadsheet->getActiveSheet()->getStyle(''.$abj.$rs.':'.$abj.$rs4.'')->getAlignment()->setWrapText(true);
endforeach;

$spreadsheet->getActiveSheet()->getStyle("A".$rs.":G".$rs4)->getFont()->setBold( true );
$spreadsheet->getActiveSheet()->getStyle("A".$rs.":G".$rs4)->getAlignment()->setHorizontal('center');

$spreadsheet->getActiveSheet()->mergeCells("A".$rs.":G".$rs);
$spreadsheet->getActiveSheet()->mergeCells("A".$rs1.":G".$rs1);
$spreadsheet->getActiveSheet()->mergeCells("A".$rs2.":G".$rs2);
$spreadsheet->getActiveSheet()->mergeCells("A".$rs3.":G".$rs3);
$spreadsheet->getActiveSheet()->mergeCells("A".$rs4.":G".$rs4);

//penarikan
$sheet->setCellValue('A'.$rs, 'A. JUMLAH PENARIKAN NASABAH');
$sheet->setCellValue('H'.$rs, '=SUM(H3:H'.($rs-1).')');

//pengisian
$pengisian=GetValue_New($koneksi,"(select isi_jumlah from $db.data_schedule_daily_v_2022 where id_atm='".$row_data['id_atm']."' and realisasi_tanggal < '".$tanggal_ej."' order by realisasi_tanggal desc limit 1) a","ifnull(a.isi_jumlah,0)","1=1");
// $pengisian=0;
$sheet->setCellValue('A'.$rs1, 'B. JUMLAH PENGISIAN');
$sheet->setCellValue('H'.$rs1, $pengisian);

//uang sisa
// $uang_sisa=($pengisian-$jml);
$sheet->setCellValue('A'.$rs2, 'C. SISA UANG SEHARUSNYA (B - A)');
$sheet->setCellValue('H'.$rs2, '=MIN(H'.$rs1.'-H'.$rs.')');

//fisik cpc
// $return_cpc=0;
$return_cpc=GetValue_New($koneksi,"(select ((return_riject1+return_kaset1+return_kaset2+return_kaset3+return_kaset4+return_kaset5)*denom) return_jml from $db.data_schedule_daily_v_2022 where id_atm='".$row_data['id_atm']."' and realisasi_tanggal < '".date('Y-m-d',strtotime($tanggal_isi))."' order by realisasi_tanggal desc limit 1) a","ifnull(a.return_jml,0)","1=1");
$sheet->setCellValue('A'.$rs3, 'D. FISIK UANG DI CPC');
$sheet->setCellValue('H'.$rs3, $return_cpc);

//selisih
$selisih=($uang_sisa-$return_cpc);
$sheet->setCellValue('A'.$rs4, 'E. SELISIH (C - D)');
$sheet->setCellValue('H'.$rs4, '=MIN(H'.$rs2.'-H'.$rs3.')');


$writer = new Xls($spreadsheet);
// set header agar file di download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Transfer-Encoding: Binary");
header("Content-disposition: attachment; filename=penarikan_".$row_data['id_atm']."_".$start_record."_".$end_record."_Exported_On_".date('YmdHis').".xls");
header('Cache-Control: max-age=0');
$writer->save("php://output");

?>  

