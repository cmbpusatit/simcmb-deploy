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

?>
<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <link rel="stylesheet" type="text/css" href="../style/style.css">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Map Filter</title>
    <script src="../script/SpryValidationSelect.js" type="text/javascript"></script>
    <link href="../script/SpryValidationSelect.css" rel="stylesheet" type="text/css" />
    <script language="javascript" src="../script/ajax.js"></script>
    <script language="javascript" src="../script/tables.js"></script>
    <script language="javascript" src="../script/tools.js"></script>
    <script language="javascript">

        function pilih_vendor() {
            var p_vendor = document.getElementById('p_vendor').value;
            document.location.href = "map_filter.php?p_vendor=" + p_vendor;
            parent.map_menu.location.href = "map_menu.php?p_vendor=" + p_vendor;
            parent.map_content.location.href = "map_content.php?p_vendor=" + p_vendor+"&t=<?php echo date('YmdHis')?>";
        }

        function cari_mesin() {
            var p_vendor = document.getElementById('p_vendor').value;
            var p_cari = document.getElementById('p_cari').value;
            parent.map_menu.location.href = "map_menu.php?p_vendor=" + p_vendor+"&p_cari="+p_cari;
        }

    </script>
</head>

<body onload="document.getElementById('p_vendor').focus()" style="background-color: #f5f5f5;">

    <table border="0" width="100%" align="center">
        <!-- TABLE CENTER -->
        <tr>
            <td align="left" valign="top">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" align="left">
                    <!-- TABLE LINK -->
                    <tr>
                        <td align="left" width="20%">
                            <p><strong>Vendor&nbsp;</strong></p>
                        </td>
                        <td align="left" width="80%">
                            <select name="p_vendor" id="p_vendor" onchange="pilih_vendor()">
                                <option value="ALL" <?=($p_vendor == 'ALL' ? 'selected' : '')?>>
                                    Semua Vendor
                                </option>
                                <?php
                                $sql = "SELECT
                                    DISTINCT
                                    vendor
                                FROM
                                    tMapContent
                                WHERE
                                    urut = 3";
                                $result = $koneksi->query($sql);
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        ?>
                                        <option value="<?php echo $row['vendor']; ?>" <?=($p_vendor == $row['vendor'] ? 'selected' : '')?>>
                                            <?php echo $row['vendor']; ?>
                                        </option>
                                        <?php
                                    }
                                }
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" width="20%">
                            <p><strong>Pencarian&nbsp;</strong></p>
                        </td>
                        <td align="left" width="80%">
                            <input type="text" name="p_cari" id="p_cari" placeholder="Cari Mesin, Lokasi, Alamat..." oninput="cari_mesin()"/>
                        </td>
                    </tr>

                </table> 
                <!-- <table style="width:100%">
                    <tr style="height: 30px;color:white;text-align:center">
                        <td align="center" background="../style/style/formbg2.gif" colspan="2"><strong>DAFTAR MESIN</strong></td>
                    </tr>
                </table> -->
            </td>
        </tr>
        <!-- END TABLE CENTER -->
    </table>

</body>

</html>
<script language="javascript">
    var spryselect1 = new Spry.Widget.ValidationSelect("p_vendor");
</script>
<?php
$koneksi->close();
?>