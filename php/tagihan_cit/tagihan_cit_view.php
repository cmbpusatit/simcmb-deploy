<?php
require_once("../../include/mainconfig.php");

function getBulanRomawi($bulan)
{

    $bulan = ($bulan * 1);

    $romawi = [
        1 => 'I',
        2 => 'II',
        3 => 'III',
        4 => 'IV',
        5 => 'V',
        6 => 'VI',
        7 => 'VII',
        8 => 'VIII',
        9 => 'IX',
        10 => 'X',
        11 => 'XI',
        12 => 'XII'
    ];

    return $romawi[$bulan] ?? 'Bulan tidak valid';
}

$p_bulan = date('m');
if (isset($_REQUEST['p_bulan']))
    $p_bulan = $_REQUEST['p_bulan'];

$p_tahun = date('Y');
if (isset($_REQUEST['p_tahun']))
    $p_tahun = $_REQUEST['p_tahun'];

?>
<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="pragma" content="no-cache">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Tagihan</title>

    <?php include('tagihan_cit_css.php') ?>

</head>

<body>

    <!-- dialog form -->
    <div id="dialog-form" title="Form Input" style="display:none;">
        <form id="popupForm" name="popupForm" method="post" enctype="multipart/form-data">
            <table border="0" width="100%" cellpadding="2" cellspacing="2" align="center">
                <!-- TABLE CONTENT -->
                <input type="hidden" name="p_id" id="p_id" value="">
                <input type="hidden" name="p_periode" id="p_periode" value="">
                <tr>
                    <td><strong>Tgl. Surat</strong></td>
                    <td><input type="date" name="p_tgl_surat" id="p_tgl_surat" value="<?= date('Y-m-d') ?>"
                            maxlength="100" size="30" onKeyPress="return focusNext('p_tgl_surat', event)"
                            onFocus="panggil('p_tgl_surat')" autocomplete="off" style="width:100%"></td>
                </tr>
                <tr>
                    <td><strong>Nomor Surat</strong></td>
                    <td>
                        <input type="number" name="p_nomor_surat" id="p_nomor_surat" value="" maxlength="100"
                            onKeyPress="return focusNext('p_nomor_surat', event)" onFocus="panggil('p_nomor_surat')"
                            autocomplete="off" style="width:25%">
                        <input type="text" name="p_nomor_surat_2" id="p_nomor_surat_2"
                            value="<?php echo '/' . getBulanRomawi(date('m')) . '/CMB.KP/' . date('Y') ?>"
                            maxlength="100" onKeyPress="return focusNext('p_nomor_surat_2', event)"
                            onFocus="panggil('p_nomor_surat_2')" autocomplete="off" readonly>
                    </td>
                </tr>
                <tr>
                    <td><strong>Kepada</strong></td>
                    <td><textarea name="p_surat_kepada" id="p_surat_kepada" size="30"
                            onKeyPress="return focusNext('p_surat_kepada', event)" onFocus="panggil('p_surat_kepada')"
                            autocomplete="off" style="width:100%"></textarea></td>
                </tr>
                <tr>
                    <td><strong>U.P Nama</strong></td>
                    <td><input type="text" name="p_up_nama" id="p_up_nama" value="" maxlength="100" size="30"
                            onKeyPress="return focusNext('p_up_nama', event)" onFocus="panggil('p_up_nama')"
                            autocomplete="off" style="width:100%"></td>
                </tr>
            </table>
        </form>
    </div>

    <!-- dialog confirm -->
    <div id="dialog-confirm" title="Konfirmasi" style="display:none;">
        <p id="dialog-text">..</p>
    </div>

    <!-- dialog view -->
    <div id="dialog-view" title="Detail Data" style="display:none;">
        <table border="0" width="100%" cellpadding="2" cellspacing="2" align="center">
            <tr>
                <td colspan="6">
                    <input type="text" id="searchBox2" placeholder="Search..."
                        style="margin-bottom: 10px; padding: 5px; width: 200px;">
                    <table id="grid2" class="main-table2"></table>
                    <div id="pager2"></div>
                </td>
            </tr>
        </table>
    </div>

    <table border="0" width="100%" height="100%">
        <tr>
            <td align="center" valign="top">

                <table border="0" width="100%" align="center">
                    <tr>
                        <td align="left" valign="top">

                            <table border="0" width="95%" align="center">
                                <tr>
                                    <td align="left">
                                        <font size="4" face="Verdana, Arial, Helvetica, sans-serif"
                                            style="background-color:#133959">&nbsp;</font>&nbsp;
                                        <font size="4" face="Verdana, Arial, Helvetica, sans-serif" color="Gray">Tagihan Periodik
                                        </font>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left">
                                        <a href="../../01master.php?modul=C">
                                            <font size="1" color="#000000"><b>CIT</b></font>
                                        </a>&nbsp;>&nbsp;
                                        <font size="1" color="#000000"><b>Tagihan Periodik</b></font>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left">&nbsp;</td>
                                </tr>
                            </table>

                            <table border="0" width="100%" align="center">
                                <tr>
                                    <td style="width:50%">
                                        <form id="filterForm" name="filterForm" method="post"
                                            action="tagihan_cit_view.php">
                                            <table width="100%">
                                                <tr>
                                                    <td width="30%" align="right"><strong>Periode</strong></td>
                                                    <td width="30%" colspan="2">
                                                        <select name="p_bulan" onchange="this.form.submit()">
                                                            <?php
                                                            $q = "SELECT 
                                                                kode,
                                                                nama
                                                                FROM 
                                                                adm_system
                                                                WHERE 
                                                                kategori = 'BULAN'
                                                                ORDER BY 
                                                                kode asc";
                                                            $sql = mysqli_query($koneksi, $q);
                                                            while ($row = mysqli_fetch_array($sql)) {
                                                                ?>
                                                                <option value="<?php echo $row['kode'] ?>" <?php echo ($p_bulan == $row['kode'] ? 'selected' : '') ?>>
                                                                    <?php echo $row['nama'] ?></option>
                                                                <?php
                                                            }
                                                            ?>
                                                        </select>
                                                        <select name="p_tahun" onchange="this.form.submit()">
                                                            <?php
                                                            $tahun_ini = date('Y');
                                                            for ($i = $tahun_ini - 4; $i <= $tahun_ini; $i++) {
                                                                ?>
                                                                <option value="<?php echo $i ?>" <?php echo ($p_tahun == $i ? 'selected' : '') ?>>
                                                                    <?php echo $i ?>
                                                                </option>
                                                                <?php
                                                            }
                                                            ?>
                                                        </select>

                                                    </td>
                                                </tr>
                                            </table>
                                        </form>
                                    </td>
                                    <td align="right">
                                        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0"
                                                onMouseOver="showhint('Refresh!', this, event, '50px')" />&nbsp;Refresh</a>
                                    </td>
                                </tr>
                            </table>
                            <br />
                            <input type="text" id="searchBox" placeholder="Search..."
                                style="margin-bottom: 10px; padding: 5px; width: 200px;">
                            <table id="grid" class="main-table"></table>
                            <div id="pager"></div>
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>

    <?php include('tagihan_cit_view_js.php') ?>

</body>

</html>