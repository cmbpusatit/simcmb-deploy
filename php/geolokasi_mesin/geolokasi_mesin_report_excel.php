<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/mainconfig.php");     
require_once("../../include/common.php");   
require '../../include/PhpSpreadsheet/vendor/autoload.php';  

$vendor = isset($_REQUEST["vendor"]) ? $_REQUEST["vendor"] : "";   
$is_active = isset($_REQUEST["is_active"]) ? $_REQUEST["is_active"] : "";   

$vendor_txt = $vendor <> '' ? strtoupper($vendor) : '';

$sql = "SELECT 
    DISTINCT
    a.id,
    a.id_mesin,
    a.lokasi,
    a.alamat,
    concat(a.latitude,', ',a.longitude) koordinat,
    a.keterangan,
    a.is_active,
    case when a.is_active = 1 then 'AKTIF' else 'TIDAK AKTIF' end status_aktif
FROM cmb_admin2.geolokasi_mesin a  
LEFT JOIN cmb_admin2.tMapContent b ON TRIM(a.id_mesin) = TRIM(b.name)
where 1=1 ";

if ($is_active != '') {
    $sql .= " and is_active='$is_active'";
}

if ($vendor != '') {
    $sql .= " and b.vendor='$vendor'";
}

$sql.= " ORDER BY 2";

$result = mysqli_query($koneksi, $sql);  

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("GEOLOKASI MESIN");

// Header
$sheet->setCellValue('A1', 'GEOLOKASI MESIN PT. CAKRAWALA MITRA BERSAMA ' . $vendor_txt);
$sheet->setCellValue('A2', 'NO');    
$sheet->setCellValue('B2', 'ID MESIN');    
$sheet->setCellValue('C2', 'LOKASI');    
$sheet->setCellValue('D2', 'ALAMAT');    
$sheet->setCellValue('E2', 'KOORDINAT');    
$sheet->setCellValue('F2', 'STATUS');        

$spreadsheet->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
$spreadsheet->getActiveSheet()->getStyle("A2:F2")->getFont()->setBold(true);
$spreadsheet->getActiveSheet()->mergeCells("A1:F1");
$spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal('center');

$spreadsheet->getActiveSheet()->getStyle('A1:F2')->getAlignment()->setWrapText(true);

$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(5);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(15);


$r = 3;
$no = 1;
while ($record = mysqli_fetch_array($result)) {

    $sheet->setCellValue('A' . $r, $no);
    $sheet->setCellValue('B' . $r, $record['id_mesin']);
    $sheet->setCellValue('C' . $r, $record['lokasi']);
    $sheet->setCellValue('D' . $r, $record['alamat']);
    $sheet->setCellValue('E' . $r, $record['koordinat']);
    $sheet->setCellValue('F' . $r, $record['status_aktif']);

    $r++;
    $no++;
}

// Set header agar file di download
$writer = new Xls($spreadsheet);
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Transfer-Encoding: Binary");
header("Content-Disposition: attachment; filename=Geolokasi Mesin ".ucwords(strtolower($vendor_txt))." Exported On " . date('YmdHis') . ".xls");
header('Cache-Control: max-age=0');
$writer->save("php://output");
