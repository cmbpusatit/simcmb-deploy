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

$oksukses = 0;
$okgagal = 0;
$upload_by = $_SESSION['login'];
$upload_at = date('Y-m-d H:i:s');

$p_id = '';
if (isset($_REQUEST["p_id"]))
    $p_id = $_REQUEST["p_id"];

for ($i = 0; $i < count($_FILES['userfile']['name']); $i++) {
    $filePath = "";
    $fileName = $_FILES["userfile"]["name"][$i];
    $fileSize = $_FILES["userfile"]["size"][$i];
    $fileError = $_FILES["userfile"]["error"][$i];
    $fileType = strtoupper(substr($fileName, -3));
    $created = date("YmdHis");
    $fileName2 = $created . "_" . $fileName;
    $move = move_uploaded_file($_FILES["userfile"]["tmp_name"][$i], "../../upload/" . $fileName2);
    if ($move) {
        $fileName = $fileName2;


        // SLA HARIAN
        $spreadsheet = IOFactory::load("../../upload/" . $fileName);

        //hidden sheet userinput
        $userinput = $spreadsheet->getSheetByName('userinput');
        $tanggal = $userinput->getCell('B3')->getValue();
        $tanggal = substr($tanggal, 0, 10);

        //delete duplicate
        $koneksi->query("delete from detail_sla_harian_2024 where tanggal = '$tanggal' and id_hdr = '$p_id'");
        $koneksi->query("delete from file_sla_harian_2024 where tanggal = '$tanggal' and id_hdr = '$p_id'");

        //insert file
        $koneksi->query("insert into file_sla_harian_2024 set id_hdr = '$p_id', tanggal = '$tanggal', upload_by='$upload_by'");

        //sheet 1 ==> Data
        $sheet = $spreadsheet->getSheet(0);
        $data = $sheet->toArray();


        // Mulai membaca data dari baris kedua (indeks 1)
        foreach (array_slice($data, 1) as $d):
            $terminal_id = trim($d[0]);
            $pengelola = trim($d[4]);
            $opr_hours = trim($d[6]);
            $in_service = trim(str_replace(',', '.', $d[21]));

            $insert = $koneksi->query("insert into detail_sla_harian_2024 set
            id_hdr = '$p_id',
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

    }
}

//END SLA HARIAN
?>
<script language=javascript>
    opener.refresh();
</script>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" type="text/css" href="../../style/style/style.css">
    <title>Proses UPLOAD SLA HARIAN 2024</title>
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
                            <h3>Proses Upload UPLOAD SLA HARIAN 2024</h3>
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
                        <td colspan=3><input type=button value="Tutup" class="but" onclick="opener.upload_detail(<?php echo $p_id?>)">
                        </td>
                    </TR>
                </table>
            </TD>
        </TR>
    </TABLE>
</BODY>

</HTML>