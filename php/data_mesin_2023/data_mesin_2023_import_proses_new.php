<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/theme.php");
require_once("../../include/sessioninfo.php");
require '../../include/PhpSpreadsheet/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;


$userfile = "";
$fileName = $_FILES["userfile"]["name"];
$fileSize = $_FILES["userfile"]["size"];
$fileError = $_FILES["userfile"]["error"];
$fileType = strtoupper(substr($fileName, -3));
if ($fileSize > 0 && $fileError == 0) {
    $created = date("YmdHis");
    $s_user = $_SESSION['login'];
    $fileName2 = $created . "_" . $s_user . "_" . $fileName;
    $move = move_uploaded_file($_FILES["userfile"]["tmp_name"], "../../upload/" . $fileName2);
    if ($move) {
        $fileName = $fileName2;
    } else {
        $fileName = "xxx1";
    }
} else {
    $fileName = "xxx2";
}
$cover_foto = $fileName;

$nama_file = $fileName;

$spreadsheet = IOFactory::load("../../upload/" . $fileName);

$oksukses = 0;
$okgagal = 0;

//sheet 1
$sheet = $spreadsheet->getSheet(0);
$data = $sheet->toArray();

// Mulai membaca data dari baris kedua (indeks 1)
foreach (array_slice($data, 1) as $d):

    $terminal_id = trim($d[0]);

    $koneksi->query("delete from data_mesin_2023 where terminal_id = '$terminal_id'");

    $terminal_location = trim($d[1]);
    $terminal_location = fn_petik(str_replace('$', '', $terminal_location));
    $flm_vendor = trim($d[2]);
    $denomination_1 = trim(str_replace(',', '', $d[3]));
    $denomination_2 = trim(str_replace(',', '', $d[4]));
    $denomination_3 = trim(str_replace(',', '', $d[5]));
    $denomination_4 = trim(str_replace(',', '', $d[6]));
    $zona = trim($d[7]);
    $remote_addr = trim($d[9]);
    $machine_type = trim($d[11]);
    $machine_make = trim($d[12]);
    $kanwil = trim($d[15]);
    $area = trim($d[16]);
    $serial_number = trim($d[17]);
    $service_hours = trim($d[18]);
    $jenis_aplikasi = trim($d[20]);
    $created_by = $_SESSION['login'];
    $created_at = date('Y-m-d H:i:s');

    #cek kanwil,area,zona sudah ada didatabase atau belum
    // $cek_kanwil=GetValue("data_region","ifnull(count(1),0)","trim(nama)='$kanwil'");
    // $cek_area=GetValue("data_area","ifnull(count(1),0)","trim(nama)='$area'");
    // $cek_zona=GetValue("data_zona","ifnull(count(1),0)","trim(nama)='$zona'");

    $insert = $koneksi->query("insert into data_mesin_2023 set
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
    created_by = '$created_by',
    created_at = '$created_at'
    ");

    if ($insert) {
        $oksukses += 1;
    } else {
        $okgagal += 1;

        $case_desc = "(Kode Kesalahan: " . $koneksi->errno . "): " . $koneksi->error;
        $case_desc = fn_petik(str_replace('$', '', $case_desc));

        $insert_log = $koneksi->query("insert into log_data_mesin_2023
        set
        terminal_id = '$terminal_id',
        flm_vendor = '$flm_vendor',
        case_desc = '$case_desc',
        created_by = '$created_by'
        ");
    }

endforeach;
// end sheet 1

//update status otomatis (aktif / tidak aktif) dari denom 1 & 2
$q = "select terminal_id from data_mesin_2023 where denomination_1 = 0 and denomination_2 = 0 and denomination_3 = 0 and denomination_4 = 0";
$sql = $koneksi->query($q);
while ($data = mysqli_fetch_array($sql)) {
    $terminal_id = $data['terminal_id'];

    $update = $koneksi->query("update data_mesin_2023 set is_active =0 where denomination_1 = 0 and denomination_2 = 0 and denomination_3 = 0 and denomination_4 = 0");
}

unlink("../../upload/" . $fileName);

?>
<script language=javascript>
opener.refresh();
</script>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" type="text/css" href="../../style/style/style.css">
    <title>Proses Upload DATA MESIN NEW</title>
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
                            <h3>Proses Upload Data Mesin New</h3>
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