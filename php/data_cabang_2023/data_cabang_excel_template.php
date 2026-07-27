<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/include/db_functions.php");
require_once("../../include/include/common.php");
require_once("../../include/mainconfig.php");
require_once("../../include/include/getheader.php");
$s_user = $_SESSION['login'];
OpenDb();

$id_cabang = "";
if (isset($_REQUEST["id_cabang"]))
  $id_cabang = $_REQUEST["id_cabang"];

$nama_cabang = "";
if (isset($_REQUEST["nama_cabang"]))
  $nama_cabang = $_REQUEST["nama_cabang"];

$folder = "";
if (isset($_REQUEST["folder"]))
  $folder = $_REQUEST["folder"];

$alamat = "";
if (isset($_REQUEST["alamat"]))
  $alamat = $_REQUEST["alamat"];

$telp = "";
if (isset($_REQUEST["telp"]))
  $telp = $_REQUEST["telp"];

$fax = "";
if (isset($_REQUEST["fax"]))
  $fax = $_REQUEST["fax"];

$situs = "";
if (isset($_REQUEST["situs"]))
  $situs = $_REQUEST["situs"];

$email = "";
if (isset($_REQUEST["email"]))
  $email = $_REQUEST["email"];

$kepala_cabang = "";
if (isset($_REQUEST["kepala_cabang"]))
  $kepala_cabang = $_REQUEST["kepala_cabang"];

$nik_kepala_cabang = "";
if (isset($_REQUEST["nik_kepala_cabang"]))
  $nik_kepala_cabang = $_REQUEST["nik_kepala_cabang"];

$remark = "";
if (isset($_REQUEST["remark"]))
  $remark = $_REQUEST["remark"];

$created_by = "";
if (isset($_REQUEST["created_by"]))
  $created_by = $_REQUEST["created_by"];

$created_date = "";
if (isset($_REQUEST["created_date"]))
  $created_date = $_REQUEST["created_date"];

$updated_by = "";
if (isset($_REQUEST["updated_by"]))
  $updated_by = $_REQUEST["updated_by"];

$updated_date = "";
if (isset($_REQUEST["updated_date"]))
  $updated_date = $_REQUEST["updated_date"];


$urut = $_REQUEST["urut"];
$urutan = $_REQUEST["urutan"];
$varbaris = $_REQUEST["varbaris"];
$page = $_REQUEST["page"];
$total = $_REQUEST["total"];
header("Content-Type: application/vnd.ms-excel"); //IE and Opera    
header("Content-Type: application/x-msexcel"); // Other browsers    
header("Content-Disposition: attachment; filename=data_cabang_template_20191010055841.xls");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
OpenDb();
$sql = "SELECT * FROM data_cabang limit 10";
$result = mysqli_query($koneksi, $sql);
$sql_tot = "SELECT * FROM data_cabang limit 10 ";
$result_tot = mysqli_query($koneksi, $sql_tot);

?>
<html>

<head>
    <title>
        Adm_Role
    </title>
    <style type="text/css">
    <!--  
    .style1 {
        color: #FFFFFF
    }

    .style2 {
        font-size: 14px
    }
    -->
    </style>
</head>

<body>
    <table width="900" border="0">
        <tr>
            <td>
                <table border="0">
                    <tr HEIGHT="1">
                        <td colspan="6"></td>
                    </tr>
                    <tr bgcolor=yellow>
                        <td colspan="6">
                            <div align="center">
                                <FONT SIZE="5" COLOR="">TEMPLATE DATA CABANG </FONT>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="6"></td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td>
                <table border="1" id="table" class="tab" bordercolor="#000000">
                    <tr HEIGHT="30" BGCOLOR="#808080">
                        <th>NO</th>
                        <th>NAMA CABANG</th>
                        <th>FOLDER</th>
                        <th>ALAMAT</th>
                        <th>TELP</th>
                        <th>FAX</th>
                        <th>SITUS</th>
                        <th>EMAIL</th>
                        <th>KEPALA CABANG</th>
                        <th>NIK KEPALA CABANG</th>
                        <th>KETERANGGAN</th>
                    </tr>
                    <?php
          $no = 0;
          if (@mysqli_num_rows($result) <> 0) {
            while ($row = @mysqli_fetch_array($result)) {
              ?>
                    <tr height="25">
                        <td>
                            <?php echo $no++ ?>
                        </td>
                        <td>
                            <?php echo $row[nama_cabang] ?>
                        </td>
                        <td>
                            <?php echo $row[folder] ?>
                        </td>
                        <td>
                            <?php echo $row[alamat] ?>
                        </td>
                        <td>
                            <?php echo $row[telp] ?>
                        </td>
                        <td>
                            <?php echo $row[fax] ?>
                        </td>
                        <td>
                            <?php echo $row[situs] ?>
                        </td>
                        <td>
                            <?php echo $row[email] ?>
                        </td>
                        <td>
                            <?php echo $row[kepala_cabang] ?>
                        </td>
                        <td>
                            <?php echo $row[nik_kepala_cabang] ?>
                        </td>
                        <td>
                            <?php echo $row[remark] ?>
                        </td>
                    </tr>
                    <?php
              $cnt++;
            }
            ?>
                    <?php
          }
          CloseDb();
          ?>
                </table>
            </td>
        </tr>

    </table>
</body>

</html>