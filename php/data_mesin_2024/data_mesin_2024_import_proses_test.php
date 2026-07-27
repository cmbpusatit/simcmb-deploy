<?php
require_once ("../../include/sessionchecker.php");
require_once ("../../include/mainconfig.php");
require_once ("../../include/db_functions.php");
require '../../include/PhpSpreadsheet/vendor/autoload.php';
$s_user = $_SESSION['login'];

error_reporting(E_ALL);

use PhpOffice\PhpSpreadsheet\IOFactory;

function xls_to_xlsx($filePath){

    //These four lines are the entire script
    require_once "../../include/vendor/autoload.php";

    $objPHPExcel = PHPExcel_IOFactory::load($filePath);
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter->save(str_replace('.xls', '.xlsx', $filePath));

    return str_replace('.xls', '.xlsx', $filePath);
}

function remove_file($filePath,$filePath_xlsx){

    if(file_exists($filePath)){
        unlink($filePath);
    }

    if(file_exists($filePath_xlsx)){
        unlink($filePath_xlsx);
    }

    return true;

}

function check_machine($terminal)
{

    global $koneksi;

    $q = "select 1 val from terminal_temp where trim(terminal_id) = '$terminal'";
    $sql = $koneksi->query($q);
    $data = mysqli_fetch_array($sql);

    return (empty($data['val']) ? 0 : $data['val']*1);
}

function get_denom($index, $terminal)
{

    global $koneksi;

    $q = "select ifnull(denomination_$index,0) val from terminal_temp where trim(terminal_id) = '$terminal'";
    $sql = $koneksi->query($q);
    $data = mysqli_fetch_array($sql);

    return $data['val'];
}

function cleaned_filename($filename)
{
    // Regular expression pattern to match the dynamic part
    $pattern = '/\s*\(Exported on \d{2}-\w{3}-\d{4} \d{2}-\d{2} (AM|PM)\)/';

    // Remove the dynamic part from the filename
    $cleanedFilename = preg_replace($pattern, '', $filename);

    // Return the cleaned filename
    return $cleanedFilename;
}

function xmlToArray($xmlObject) {
    $array = [];
    foreach ($xmlObject->children() as $element) {
        if ($element->children()->count() > 0) {
            $array[$element->getName()][] = xmlToArray($element);
        } else {
            $array[$element->getName()] = (string) $element;
        }
    }
    return $array;
}

mysqli_query($koneksi, "delete from terminal_file_temp where created_by='$s_user'");
$filePath_xlsx = null;
for ($i = 0; $i < count($_FILES['userfile']['name']); $i++) {
    $userfile = "";
    $fileName = $_FILES["userfile"]["name"][$i];
    $fileSize = $_FILES["userfile"]["size"][$i];
    $fileError = $_FILES["userfile"]["error"][$i];
    $fileType = strtoupper(substr($fileName, -3));
    $created = date("YmdHis");
    $fileName2 = $created . "_" . cleaned_filename($fileName);
    $move = move_uploaded_file($_FILES["userfile"]["tmp_name"][$i], "../../upload/" . $fileName2);
    if ($move) {
        $filePath = "../../upload/" . $fileName2;
        // Ambil ekstensi file
        $fileExtension = pathinfo($fileName2, PATHINFO_EXTENSION);
        if($fileExtension == 'xls' && in_array(cleaned_filename($fileName), ['Saldo CRM.xls','All Terminal.xls']))
        {
            $filePath_xlsx = xls_to_xlsx($filePath);
        }

        mysqli_query($koneksi, "insert into terminal_file_temp set dir='$filePath',dir_xlsx = '$filePath_xlsx',created_by='$s_user'");
        // chmod($filePath, 0777);
    }
}

$q = "select
*
from
(select 
dir,
dir_xlsx,
case
    when upper(dir) like '%ALL TERMINAL%' then 3
    when upper(dir) like '%SALDO CRM%' then 2
    else 1
end type_file
from terminal_file_temp 
where 
created_by='$s_user') a
order by type_file asc";
$sql = mysqli_query($koneksi, $q);

// Mulai transaksi
$oksukses = 0;
$okgagal = 0;

//delete data terminal_temp
$koneksi->query("delete from terminal_temp where created_by = '$s_user'");

//truncate data mesin
$koneksi->query("truncate table data_mesin_2024");

$koneksi->begin_transaction();
while ($data_file = mysqli_fetch_array($sql)) {
    $filePath = $data_file['dir'];
    $filePath_xlsx = $data_file['dir_xlsx'];
    $typeFile = $data_file['type_file'];

    if ($typeFile == 1) {

        $get_data = file_get_contents($filePath);

        // Memisahkan konten file menjadi baris-baris
        $rows = explode(PHP_EOL, $get_data);

        foreach(array_slice($rows, 28) as $row):

            $string = preg_replace('/<[^>]+>/', '', $row);
            $terminal_id = trim(substr($string,0,8));
            $denomination_1 = trim(str_replace('V', '', substr($string,8,6)));
            $denomination_2 = 0;
            $denomination_3 = 0;
            $denomination_4 = 0;

            if(substr($terminal_id,0,3) == 'S1A'){

                $insert = $koneksi->query("insert into terminal_temp set
                    terminal_id = '$terminal_id',
                    denomination_1 = '$denomination_1',
                    denomination_2 = '$denomination_2',
                    denomination_3 = '$denomination_3',
                    denomination_4 = '$denomination_4',
                    created_by = '$s_user'
                ");

            }
        endforeach;

        // $spreadsheet = IOFactory::load($filePath_xlsx);
        // //sheet 1
        // $sheet = $spreadsheet->getSheet(0);
        // $data = $sheet->toArray();

        // // Mulai membaca data dari baris kedua (indeks 1)
        // foreach (array_slice($data, 1) as $d):

        //     $terminal_id = trim($d[0]);
        //     $denomination_1 = trim(str_replace(',', '', $d[1]));
        //     $denomination_2 = 0;
        //     $denomination_3 = 0;
        //     $denomination_4 = 0;

        //     $insert = $koneksi->query("insert into terminal_temp set
        //         terminal_id = '$terminal_id',
        //         denomination_1 = '$denomination_1',
        //         denomination_2 = '$denomination_2',
        //         denomination_3 = '$denomination_3',
        //         denomination_4 = '$denomination_4',
        //         created_by = '$s_user'
        //         ");

        // endforeach;

    }

    if($typeFile == 2){
        $spreadsheet = IOFactory::load($filePath_xlsx);

        //sheet 1
        $sheet = $spreadsheet->getSheet(0);
        $data = $sheet->toArray();

        // var_dump($data);
        // die;

        // Mulai membaca data dari baris kedua (indeks 1)
        foreach (array_slice($data, 4) as $d):

            $terminal_id = trim($d[0]);
            $denomination_1 = trim(str_replace(',', '', $d[2]));
            $denomination_2 = trim(str_replace(',', '', $d[3]));

            $denom_1 = '50000';
            $denom_2 = '100000';
            $denom_3 = '0';
            $denom_4 = '0';

            if (($denomination_1 * 1) <> 50000) {
                $denom_3 = $denomination_1;
            }

            if (($denomination_2 * 1) <> 100000) {
                $denom_4 = $denomination_2;
            }

            $insert = $koneksi->query("insert into terminal_temp set
            terminal_id = '$terminal_id',
            denomination_1 = '$denom_1',
            denomination_2 = '$denom_2',
            denomination_3 = '$denom_3',
            denomination_4 = '$denom_4',
            created_by = '$s_user'
            ");

        endforeach;
    }

    if ($typeFile == 3) {

        $spreadsheet = IOFactory::load($filePath);

        //sheet 1
        $sheet = $spreadsheet->getSheet(0);
        $data = $sheet->toArray();

        // Mulai membaca data dari baris kedua (indeks 1)
        foreach (array_slice($data, 1) as $d):

            $terminal_id = trim($d[2]);
            $terminal_location = trim($d[0]);
            $terminal_location = fn_petik(str_replace('$', '', $terminal_location));
            $flm_vendor = trim($d[7]);
            $denomination_1 = get_denom(1, $terminal_id);
            $denomination_2 = get_denom(2, $terminal_id);
            $denomination_3 = get_denom(3, $terminal_id);
            $denomination_4 = get_denom(4, $terminal_id);
            $zona = trim($d[16]);
            $remote_addr = trim($d[3]);
            $machine_type = trim($d[5]);
            $machine_make = trim($d[6]);
            $kanwil = trim($d[10]);
            $area = trim($d[11]);
            $serial_number = trim($d[12]);
            $service_hours = trim($d[13]);
            $jenis_aplikasi = trim($d[15]);
            $connectivity_type = trim($d[8]);
            $connectivity_vendor = trim($d[9]);
            $is_active = check_machine($terminal_id);
            $created_by = $_SESSION['login'];
            $created_at = date('Y-m-d H:i:s');

            $insert = $koneksi->query("insert into data_mesin_2024 set
                terminal_id = '$terminal_id',
                terminal_location = '$terminal_location',
                flm_vendor = '$flm_vendor',
                denomination_1 = '$denomination_1',
                denomination_2 = '$denomination_2',
                denomination_3 = '$denomination_3',
                denomination_4 = '$denomination_4',
                remote_addr = '$remote_addr',
                machine_type = '$machine_type',
                machine_make = '$machine_make',
                kanwil = '$kanwil',
                area = '$area',
                zona = '$zona',
                serial_number = '$serial_number',
                service_hours = '$service_hours',
                jenis_aplikasi = '$jenis_aplikasi',
                connectivity_type = '$connectivity_type',
                connectivity_vendor = '$connectivity_vendor',
                is_active = '$is_active',
                created_by = '$created_by',
                created_at = '$created_at'
                ");

            if ($insert) {
                $oksukses += 1;
            } else {
                $okgagal += 1;
            }

        endforeach;
        // end sheet 1

    }

    remove_file($filePath,$filePath_xlsx);

}

// // Commit transaksi
$koneksi->commit();
?>
<script language=javascript>
    opener.refresh();
</script>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" type="text/css" href="../../style/style/style.css">
    <title>Proses Upload DATA MESIN 2024</title>
    <script language="javascript" src="../../script/script/tables.js"></script>
    <script language="javascript" src="../../script/script/tools.js"></script>
</head>

<body>
    <TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0">
        <!-- Start Content -->
        <TR valign=top>
            <TD colspan=2 width="100%">
                <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%" align="center"
                    bordercolor="#000000" cellpadding="10">
                    <tr>
                        <td colspan=3>
                            <h3>Proses Upload DATA MESIN 2024</h3>
                        </td>
                    </tr>
                    <tr>
                        <td width="60%">Jumlah Record yang sukses diimport</td>
                        <td width="5%">:</td>
                        <td width="*">
                            <?php echo $oksukses ?>
                        </td>
                    </tr>
                    <tr>
                        <td width="30%">Jumlah Record yang gagal diimport</td>
                        <td width="5%">:</td>
                        <td width="*">
                            <?php echo $okgagal ?><br>
                            <?php echo $txt ?>
                        </td>
                    </tr>
                    <tr>
                        <td width="30%">Petugas</td>
                        <td width="5%">:</td>
                        <td width="*">
                            <?php echo $s_user ?>
                        </td>
                    </TR>
                    <tr>
                        <td colspan=3><input type=button value="Tutup" class="but" onclick="javascript:window.close()">
                        </td>
                    </TR>
                </table>
            </TD>
        </TR>
    </TABLE>
</BODY>

</HTML>