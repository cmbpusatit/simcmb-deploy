<?php
require_once ("../../include/sessionchecker.php");
require_once ("../../include/mainconfig.php");
require_once ("../../include/db_functions.php");
require_once("../../include/excel_reader2.php");
$s_user = $_SESSION['login'];

function remove_file($filePath, $filePath_xlsx)
{
    if (file_exists($filePath) && !unlink($filePath)) {
        echo "Error deleting $filePath";
    }

    if (file_exists($filePath_xlsx) && !unlink($filePath_xlsx)) {
        echo "Error deleting $filePath_xlsx";
    }

    return true;
}

function cleaned_filename($filename)
{
    return str_replace(' ', '_', $filename);
}

mysqli_query($koneksi, "DELETE FROM geolokasi_file_temp WHERE created_by='$s_user'");
$fileName = $_FILES["userfile"]["name"];
$fileSize = $_FILES["userfile"]["size"];
$fileError = $_FILES["userfile"]["error"];
$fileType = strtoupper(substr($fileName, -3));
$created = date("YmdHis");
$fileName2 = $created . "_" . cleaned_filename($fileName);
$move = move_uploaded_file($_FILES["userfile"]["tmp_name"], "../../upload/" . $fileName2);

if ($move) {
    $filePath = "../../upload/" . $fileName2;
    $fileExtension = pathinfo($fileName2, PATHINFO_EXTENSION);

    mysqli_query($koneksi, "INSERT INTO geolokasi_file_temp SET dir='$filePath', dir_xlsx='$filePath', created_by='$s_user'");
}

$q = "SELECT dir, dir_xlsx FROM geolokasi_file_temp WHERE created_by='$s_user' ORDER BY dir ASC";
$sql = mysqli_query($koneksi, $q);

// Mulai transaksi
$koneksi->begin_transaction();
$oksukses = 0;
$okgagal = 0;

while ($data_file = mysqli_fetch_array($sql)) {
    $filePath = $data_file['dir'];
    $filePath_xlsx = $data_file['dir_xlsx'];

    try {

        $data = new Spreadsheet_Excel_Reader($filePath); 
        // membaca jumlah baris dari data excel
        $baris = $data->rowcount($sheet_index=0);

        for ($i=2; $i<=$baris; $i++)
        {
            $id_mesin = trim(fn_petik(str_replace('$','',$data->val($i, 1))));
            $lokasi = trim(fn_petik(str_replace('$','',$data->val($i, 2))));
            $alamat = trim(fn_petik(str_replace('$','',$data->val($i, 3))));
            $koordinat = trim(fn_petik(str_replace('$','',$data->val($i, 4))));
            $vendor = trim(fn_petik(str_replace('$','',$data->val($i, 5))));
            $keterangan = trim(fn_petik(str_replace('$','',$data->val($i, 6))));
            

            list($latitude, $longitude) = explode(", ",$koordinat);

            $koneksi->query("delete from geolokasi_mesin where id_mesin='$id_mesin'");

            $query = "insert into geolokasi_mesin set  
            id_mesin = '$id_mesin',
            lokasi = '$lokasi',
            alamat = '$alamat',
            latitude = '$latitude',
            longitude = '$longitude',
            keterangan = '$keterangan',
            vendor = '$vendor',
            created_by = '$s_user'"; 

            $result = mysqli_query($koneksi,$query) ;    

            if ($result) $oksukses++;
            else $okgagal++;

        }

        // Hapus file setelah selesai
        remove_file($filePath, $filePath_xlsx);

    } catch (Exception $e) {
        echo "Error loading file: " . $e->getMessage();
        $koneksi->rollback();
        exit;
    }
}

// Commit transaksi
$koneksi->commit();

?>
<script language=javascript>
opener.refresh();
</script>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" type="text/css" href="../../style/style/style.css">
    <title>Proses Upload GEOLOKASI MESIN</title>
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
                            <h3>Proses Upload GEOLOKASI MESIN</h3>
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