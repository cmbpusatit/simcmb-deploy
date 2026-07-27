<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/theme.php");
require_once("../../include/sessioninfo.php");

$p_vendor = "ALL";
if(isset($_REQUEST["p_vendor"]))
    $p_vendor = $_REQUEST["p_vendor"];

$p_cari = "";
if(isset($_REQUEST["p_cari"]))
    $p_cari = $_REQUEST["p_cari"];

?>
<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <link rel="stylesheet" type="text/css" href="../style/style.css">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Map Menu</title>
    <script src="../script/SpryValidationSelect.js" type="text/javascript"></script>
    <link href="../script/SpryValidationSelect.css" rel="stylesheet" type="text/css" />
    <script language="javascript" src="../script/ajax.js"></script>
    <script language="javascript" src="../script/tables.js"></script>
    <script language="javascript" src="../script/tools.js"></script>
    <script language="javascript">
        function pilih(id, name, vendor) {
            parent.map_content.location.href = "map_content.php?p_id=" + id+"&p_name="+name+ "&p_vendor="+vendor+"&t=" + new Date().getTime();
        }
    </script>
</head>

<body style="background-color: #f5f5f5;">

    <table border="0" width="100%" align="center">
        <!-- TABLE CENTER -->
        <tr>
            <td align="left" valign="top">
                <table class="tab" id="table" border="1"
                    style="border-collapse:collapse; border-width: 1px; border-color: #f5f5f5;" width="100%"
                    align="left" bordercolor="#000000">
                    <!-- TABLE CONTENT -->

                    <?php
                    $sql = "SELECT
                        DISTINCT
                        id,
                        name id_mesin,
                        lokasi
                    FROM
                        tMapContent
                    WHERE
                        urut = 3
                    ";

                    $result_tot = $koneksi->query($sql);
                    
                    if($p_vendor != 'ALL')
                    {
                        $sql.= " AND (vendor = '$p_vendor')";
                    }

                    if($p_cari != '')
                    {
                        $sql.= " AND (lower(name) like '%".strtolower($p_cari)."%' or lower(lokasi) like '%".strtolower($p_cari)."%' OR lower(alamat) like '%".strtolower($p_cari)."%')";
                    }

                    $result = $koneksi->query($sql);
                    if ($result->num_rows > 0) {
                        ?>
                        <tr height="25">
                            <td align="left" colspan="2"><strong>SUB TOTAL</strong> <?=$result->num_rows?></td>
                        </tr>
                        <tr height="25">
                            <td align="left" colspan="2"><strong>GRAND TOTAL</strong> <?=$result_tot->num_rows?></td>
                        </tr>
                        <?php
                        while ($row = $result->fetch_assoc()) {
                            ?>
                            <tr height="25" onClick="pilih('<?=$row['id']?>','<?=$row['id_mesin']?>', '<?=$p_vendor?>')" style="cursor:pointer;">
                                <td align="left"><a href="Javascript:pilih('<?=$row['id']?>','<?=$row['id_mesin']?>', '<?=$p_vendor?>')"><?php echo $row['id_mesin'] ?></a>
                                </td>
                                <td align="left"><?php echo $row['lokasi'] ?></td>
                            </tr>
                            <?php
                        }
                    }
                    else{
                        ?>
                        <tr height="25" style="cursor:pointer;">
                            <td align="center" colspan="2">Data tidak ditemukan</td>
                        </tr>
                        <?php
                    }
                    ?>
                    <!-- END TABLE CONTENT -->
                </table>
                <script language='JavaScript'>
                    Tables('table', 1, 0);
                </script>

            </td>
        </tr>
        <!-- END TABLE CENTER -->
    </table>

</body>

</html>
<?php
$koneksi->close();
?>