<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$data = getKursNew(date('Y-m-d'));

?>
<html>

<head>
    <title>SIM [LOV Kurs Valas <?=date('d-m-Y')?>]</title>
    <script src="../script/SpryValidationSelect.js" type="text/javascript"></script>
    <link href="../script/SpryValidationSelect.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="../style/style.css">
    <link rel="stylesheet" type="text/css" href="../style/tooltips.css">
    <script language="javascript" src="../script/tooltips.js"></script>
    <script language="javascript" src="../script/tables.js"></script>
    <script language="javascript" src="../script/tools.js"></script>
    <script language="JavaScript">

        function set_kurs(mts, tengah) {
            opener.set_kurs_valas(mts, tengah);
            window.close()
        }

    </script>
</head>

<body topmargin="0" leftmargin="0" marginheight="0" marginwidth="0" style="background-color:#dcdfc4">
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr height="58">
            <td width="28" background="../images/default/bgpop_01.jpg">&nbsp;</td>
            <td width="*" background="../images/default/bgpop_02a.jpg">
                <div align="center" style="color:#FFFFFF; font-size:16px; font-weight:bold">
                    .: LOV Kurs Valas <?=date('d-m-Y')?> :.
                </div>
            </td>
            <td width="28" background="../images/default/bgpop_03.jpg">&nbsp;</td>
        </tr>
        <tr height="150">
            <td width="28" background="../images/default/bgpop_04a.jpg">&nbsp;</td>
            <td width="0" style="background-color:#FFFFFF">
                <!-- CONTENT GOES HERE //--->
                *) sumber data <a href="https://www.bi.go.id/biwebservice/wskursbi.asmx/getSubKursAsing2?tgl=<?=date('Y-m-d')?>" target="_blank">https://www.bi.go.id/</a>
                <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%"
                    align="center" bordercolor="#000000" cellpadding="3" cellspacing="0">
                    <tr height="30" align="center" class="header">
                        <td width="20" align="center" background="../style/style/formbg2.gif">KODE</td>
                        <td width="20" align="center" background="../style/style/formbg2.gif">KURS_TENGAH</td>
                    </tr>
                    <?php

                    $total = count($data);

                    if ($total == 0) {
                        echo '<tr height="25"><td colspan=2 align=center style="font-weight:bold">Data tidak ditemukan</td></tr>';
                    } else {
                        $no = 1;
                        foreach ($data as $row) {

                            $tengah_bersih = str_replace(',', '', $row['tengah']); // Hapus koma
                            $tengah_format = number_format((float)$tengah_bersih, 2, '.', ','); 

                            ?>
                            <tr height="25" onclick="set_kurs('<?=trim($row['mts'])?>', '<?=$tengah_format?>')">
                                <td>
                                    <a href="javascript:set_kurs('<?=trim($row['mts'])?>', '<?=$tengah_format?>')">
                                    <?php
                                    echo trim($row['mts']);
                                    ?>
                                    </a>
                                </td>
                                <td align="right">
                                    <a href="javascript:set_kurs('<?=trim($row['mts'])?>', '<?=$tengah_format?>')">
                                    <?php
                                    echo $tengah_format;
                                    ?>
                                    </a>
                                </td>
                            </tr>
                            <?php
                            $no += 1;
                        }
                    }

                    ?>
                    <!-- END TABLE CONTENT -->
                </table>
                <script language='JavaScript'>
                    Tables('table', 1, 0);
                </script>
            </td>
            <td width="28" background="../images/default/bgpop_06a.jpg">&nbsp;</td>
        </tr>
        <tr height="28">
            <td width="28" background="../images/default/bgpop_07.jpg">&nbsp;</td>
            <td width="*" background="../images/default/bgpop_08a.jpg">&nbsp;</td>
            <td width="28" background="../images/default/bgpop_09.jpg">&nbsp;</td>
        </tr>
    </table>
</body>

</html>