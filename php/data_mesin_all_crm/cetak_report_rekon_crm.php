<?php
// require_once ("../../include/sessionchecker.php");
require_once ("../../include/mainconfig.php");
require_once ("../../include/common.php");
require '../../include/PhpSpreadsheet/vendor/autoload.php';

$cabang = "cmb_surabaya";
if (isset($_REQUEST["cabang"]))
    $cabang = $_REQUEST["cabang"];

$nama_cabang = GetValue("data_cabang","nama_cabang","db='$cabang'");

$tanggal_isi = date("Y-m-d");
$tanggal_isi = GetValue("dual", "DATE_ADD('$tanggal_isi', INTERVAL -1 DAY)", "1=1");
if (isset($_REQUEST["tanggal_isi"]))
    $tanggal_isi = $_REQUEST["tanggal_isi"];

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$spreadsheet->getActiveSheet()->getPageSetup()->setFitToPage(1)->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);

// buat nama sheetnya
$sheet->setTitle('Rekap EJ Pending');

// nama kolom dibaris pertama
$sheet->setCellValue('A1', 'EJ PENDING PT. CAKRAWALA MITRA BERSAMA CABANG '.strtoupper($nama_cabang));
$sheet->setCellValue('A2', 'NO');
$sheet->setCellValue('B2', 'TGL. RETURN');
$sheet->setCellValue('C2', 'ID MESIN');
$sheet->setCellValue('D2', 'LOKASI');
$sheet->setCellValue('E2', 'KETERANGAN');

// buat huruf tebal untuk header dan judul
$spreadsheet->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
$spreadsheet->getActiveSheet()->getStyle("A2:E2")->getFont()->setBold(true);

//merge cell A1-E1 (judul)
$spreadsheet->getActiveSheet()->mergeCells("A1:E1");

//set judul jadi center
$spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal('center');

//set width column
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(30);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(25);

//set justify konten
$styleArray = [
    'alignment' => [
        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
    ]
];
$spreadsheet->getActiveSheet()->getRowDimension('1')->setRowHeight(30);
$spreadsheet->getActiveSheet()->getStyle('A1')->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('A2:E2')->applyFromArray($styleArray);

//buat border untuk header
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

//buat background color header
$spreadsheet->getActiveSheet()->getStyle('A2:E2')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF538DD5');

//konten
$sum_begining_cash = 0;
$sum_begining_cash_now = 0;
$sum_return_total_fisik = 0;
$sum_return_remaining = 0;
$sum_remaining_ej = 0;
$sum_hnp = 0;
$sum_selisih_bc = 0;
$sum_selisih_ej = 0;
$sum_selisih_hnp = 0;

$db2 = GetValue("data_cabang", "db_2", "db='$cabang'");
$vendor = GetValue("data_cabang", "vendor", "db='$cabang'");

if ($db2 == 'cmb_surabaya' || $db2 == 'cmb_jaksel' || $db2 == 'cmb_jatinegara') {
    $add_vendor = " and $db2.get_vendor(a.id_atm)='$vendor'";
} else {
    $add_vendor = '';
}

$sql = "
SELECT
*
FROM
(
    SELECT
	a.id,
	a.id_atm,
	b.id_proses,
	(
	select
		max(remark)
	from
		remark_lap_ej
	where
		id_hdr = a.id
		and vendor = '$vendor'
		and type = 'CRM') remarknya
    FROM
        $db2.data_schedule_daily_v_2022 a
    left join data_struk_atm_ej_recon_crm b on
        (trim(a.id_atm) = REPLACE(REPLACE(b.id_atm, ' ', ''), '\t', '')
            and a.realisasi_tanggal = b.tanggal_ej)
    where
        substr(a.id_atm, 1, 3) = 'S1R'
        and a.realisasi_tanggal = '$tanggal_isi' $add_vendor
    group by
        a.id_atm
    ORDER BY
        b.id_proses desc
    ) aa
WHERE
    (aa.remarknya like '%EJ TDK LENGKAP%' OR aa.remarknya like '%EJ TDK ADA%')";

$result = mysqli_query($koneksi, $sql);

$r = 3;
$no = 1;
while($record = mysqli_fetch_array($result))
{
    $rs = $r;
    $styleArray = array(
        'borders' => array(
            'outline' => array(
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                'color' => array('argb' => '0000'),
            ),
        ),
        'alignment' => [
            'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        ]
    );
    $array = array('A', 'B', 'C', 'D', 'E');
    foreach ($array as $abj):
        $spreadsheet->getActiveSheet()->getStyle('' . $abj . $rs)->applyFromArray($styleArray);
        // if ($abj !== 'E') {
        //     $spreadsheet->getActiveSheet()->getStyle('' . $abj . $rs)->getAlignment()->setHorizontal('center');
        // }
        $spreadsheet->getActiveSheet()->getStyle('' . $abj . $rs)->getAlignment()->setWrapText(true);
    endforeach;

    $lokasi = GetValue("(select ifnull(max(lokasi),min(lokasi)) lokasi from $db2.data_schedule_daily_v_2022  where id_atm='$record[id_atm]') aa", "lokasi", "1=1");

    $sheet->setCellValue('A' . $r, $no++);
    $sheet->setCellValue('B' . $r, get_tanggal_text($tanggal_isi));
    $sheet->setCellValue('C' . $r, $record['id_atm']);
    $sheet->setCellValue('D' . $r, $lokasi);
    $sheet->setCellValue('E' . $r, $record['remarknya']);

    $r += 1;
}

$writer = new Xls($spreadsheet);
// set header agar file di download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Transfer-Encoding: Binary");
header('Content-disposition: attachment; filename="Rekap_EJ_Pending_' . str_replace(" ", "_", $nama_cabang) . '_Exported_On_'.date('YmdHis').'.xls"');
header('Cache-Control: max-age=0');
$writer->save("php://output");