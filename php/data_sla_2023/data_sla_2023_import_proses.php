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

//file sla
$fileName = $_FILES["userfile"]["name"];
$fileSize = $_FILES["userfile"]["size"];
$fileError = $_FILES["userfile"]["error"];
$fileType = strtoupper(substr($fileName, -3));
$dir = "";
if ($fileSize > 0 && $fileError == 0) {
    $created = date("YmdHis");
    $s_user = $_SESSION['login'];
    $fileName2 = $created . "_" . $s_user . "_" . $fileName;
    $dir = "upload/" . $fileName2;
    $move = move_uploaded_file($_FILES["userfile"]["tmp_name"], "../../upload/" . $fileName2);
    if ($move) {
        $fileName = $fileName2;
    } else {
        $fileName = "xxx1";
    }
} else {
    $fileName = "xxx2";
}

//file sla periodik
$fileName2 = $_FILES["userfile2"]["name"];
$fileSize2 = $_FILES["userfile2"]["size"];
$fileError2 = $_FILES["userfile2"]["error"];
$fileType2 = strtoupper(substr($fileName2, -3));
$dir2 = "";
if ($fileSize2 > 0 && $fileError2 == 0) {
    $created = date("YmdHis");
    $s_user = $_SESSION['login'];
    $fileName22 = $created . "_" . $s_user . "_" . $fileName2;
    $dir2 = "upload/" . $fileName22;
    $move = move_uploaded_file($_FILES["userfile2"]["tmp_name"], "../../upload/" . $fileName22);
    if ($move) {
        $fileName2 = $fileName22;
    } else {
        $fileName2 = "xxx1";
    }
} else {
    $fileName2 = "xxx2";
}

$oksukses = 0;
$okgagal = 0;
$upload_by = $_SESSION['login'];
$upload_at = date('Y-m-d H:i:s');

// SLA HARIAN
$spreadsheet = IOFactory::load("../../upload/" . $fileName);

//hidden sheet userinput
$userinput = $spreadsheet->getSheetByName('userinput');
$tanggal = $userinput->getCell('B3')->getValue();
$tanggal = substr($tanggal, 0, 10);


$get_bulan = date('m', strtotime($tanggal));
$get_tahun = date('Y', strtotime($tanggal));

//insert header
$hdr = $koneksi->query("insert into header_sla_2023 
set 
upload_by='$upload_by',
upload_at='$upload_at',
tanggal='$tanggal',
namafile_1='$fileName',
urlfile_1='$dir',
namafile_2='$fileName2',
urlfile_2='$dir2',
status='START'
");

$id_hdr = $koneksi->insert_id;

//sheet 1 ==> Data
$sheet = $spreadsheet->getSheet(0);
$data = $sheet->toArray();


// Mulai membaca data dari baris kedua (indeks 1)
foreach (array_slice($data, 1) as $d):
    $terminal_id = trim($d[0]);
    $pengelola = trim($d[4]);
    $opr_hours = trim($d[6]);
    $in_service = trim(str_replace(',', '.', $d[21]));

    $koneksi->query("delete from detail_sla_harian where terminal_id = '$terminal_id' and tanggal='$tanggal'");

    $insert = $koneksi->query("insert into detail_sla_harian set
    id_hdr = '$id_hdr',
    tanggal = '$tanggal',
    terminal_id = '$terminal_id',
    pengelola = '$pengelola',
    opr_hours = '$opr_hours',
    in_service = '$in_service'
    ");

    if ($insert) {
        $oksukses += 1;
    } else {
        $okgagal += 1;
    }

endforeach;
// end sheet 1 ==>Data

unlink("../../upload/" . $fileName);

//END SLA HARIAN

// SLA PERIODIK
$spreadsheet = IOFactory::load("../../upload/" . $fileName2);

//hidden sheet userinput
$userinput = $spreadsheet->getSheetByName('userinput');
$from_date = $userinput->getCell('B3')->getValue();
$from_date = substr($from_date, 0, 10);
$to_date = $userinput->getCell('B4')->getValue();
$to_date = substr($to_date, 0, 10);

//sheet 1 ==> Data
$sheet = $spreadsheet->getSheet(0);
$data = $sheet->toArray();


// Mulai membaca data dari baris kedua (indeks 1)
foreach (array_slice($data, 1) as $d):
    $terminal_id = trim($d[0]);
    $pengelola = trim($d[4]);
    $opr_hours = trim($d[6]);
    $in_service = trim(str_replace(',', '.', $d[21]));

    $koneksi->query("delete from detail_sla_periodik where terminal_id = '$terminal_id' and from_date='$from_date' and to_date='$to_date'");

    $insert = $koneksi->query("insert into detail_sla_periodik set
    id_hdr = '$id_hdr',
    from_date = '$from_date',
    to_date = '$to_date',
    terminal_id = '$terminal_id',
    pengelola = '$pengelola',
    opr_hours = '$opr_hours',
    in_service = '$in_service'
    ");

    if ($insert) {
        $oksukses += 1;
    } else {
        $okgagal += 1;
    }

endforeach;
// end sheet 1 ==>Data

unlink("../../upload/" . $fileName2);

//END SLA PERIODIK

//update hdr
$update_hdr = $koneksi->query("update header_sla_2023 
set 
upload_end='$upload_at',
status='END'
where
id='$id_hdr'
");

//rekap_sla_harian
// $rsh = $koneksi->query("CALL proc_rekap_sla_harian('$get_tahun','$get_bulan');");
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